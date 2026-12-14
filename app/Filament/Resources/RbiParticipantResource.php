<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RbiParticipantResource\Pages;
use App\Mail\RbiDPConfirmation;
use App\Mail\RbiPaymentComplete;
use App\Models\RbiParticipant;
use App\Models\RbiPayment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Mail;

class RbiParticipantResource extends Resource
{
    protected static ?string $model = RbiParticipant::class;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationLabel = 'Peserta RBI';
    protected static ?string $navigationGroup = 'RBI Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('registration_number')
                ->label('Nomor Registrasi')
                ->disabled(),
            Forms\Components\TextInput::make('full_name')
                ->label('Nama Lengkap')
                ->required(),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required(),
            Forms\Components\TextInput::make('phone')
                ->label('No. Telepon')
                ->required(),
            Forms\Components\Select::make('training_schedule_id')
                ->label('Jadwal Pelatihan')
                ->relationship('trainingSchedule', 'name')
                ->required(),
            Forms\Components\TextInput::make('work_experience_years')
                ->label('Pengalaman Kerja (Tahun)')
                ->numeric()
                ->required(),
            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'pending' => 'Pending',
                    'dp_paid' => 'DP Dibayar',
                    'full_paid' => 'Lunas',
                ])
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('registration_number')
                    ->label('No. Registrasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('trainingSchedule.name')
                    ->label('Jadwal Pelatihan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('trainingSchedule.start_date')
                    ->label('Tanggal Mulai')
                    ->date('d M Y'),
                Tables\Columns\TextColumn::make('work_experience_years')
                    ->label('Pengalaman')
                    ->suffix(' Tahun'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'gray',
                        'dp_paid' => 'warning',
                        'full_paid' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pending',
                        'dp_paid' => 'DP Dibayar',
                        'full_paid' => 'Lunas',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Daftar')
                    ->dateTime(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'dp_paid' => 'DP Dibayar',
                        'full_paid' => 'Lunas',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),

                Tables\Actions\Action::make('confirm_dp')
                    ->label('Konfirmasi DP')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (RbiParticipant $record): bool => $record->status === 'pending')
                    ->form([
                        Forms\Components\TextInput::make('invoice_number')
                            ->label('Nomor Invoice')
                            ->required(),
                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Tanggal Pembayaran')
                            ->required()
                            ->default(now()),
                        Forms\Components\TextInput::make('dp_amount')
                            ->label('Jumlah DP')
                            ->numeric()
                            ->default(1000000)
                            ->required(),
                    ])
                    ->action(function (array $data, RbiParticipant $record): void {
                        $record->update(['status' => 'dp_paid']);

                        $remainingAmount = max(0, $record->price - (float) $data['dp_amount']);

                        $payment = RbiPayment::updateOrCreate(
                            [
                                'rbi_participant_id' => $record->id,
                                'payment_type' => 'dp',
                            ],
                            [
                                'invoice_number' => $data['invoice_number'],
                                'payment_date' => $data['payment_date'],
                                'amount' => $data['dp_amount'],
                                'remaining_amount' => $remainingAmount,
                                'status' => 'confirmed',
                            ]
                        );

                        Mail::to($record->email)->send(new RbiDPConfirmation($record, $payment));

                        Notification::make()
                            ->success()
                            ->title('DP Dikonfirmasi')
                            ->body('Email konfirmasi telah dikirim dengan link upload berkas.')
                            ->send();
                    }),

                Tables\Actions\Action::make('confirm_full_payment')
                    ->label('Konfirmasi Pelunasan')
                    ->icon('heroicon-o-currency-dollar')
                    ->color('success')
                    ->visible(fn (RbiParticipant $record): bool => $record->status === 'dp_paid')
                    ->form([
                        Forms\Components\TextInput::make('invoice_number')
                            ->label('Nomor Invoice')
                            ->required(),
                        Forms\Components\DatePicker::make('payment_date')
                            ->label('Tanggal Pelunasan')
                            ->required()
                            ->default(now()),
                    ])
                    ->action(function (array $data, RbiParticipant $record): void {
                        $record->update(['status' => 'full_paid']);

                        $dpPayment = $record->payments()->where('payment_type', 'dp')->first();
                        $remaining = $dpPayment ? $dpPayment->remaining_amount : $record->price;

                        $fullPayment = RbiPayment::create([
                            'rbi_participant_id' => $record->id,
                            'invoice_number' => $data['invoice_number'],
                            'payment_type' => 'full',
                            'amount' => $remaining,
                            'remaining_amount' => 0,
                            'payment_date' => $data['payment_date'],
                            'status' => 'confirmed',
                        ]);

                        Mail::to($record->email)->send(new RbiPaymentComplete($record, $fullPayment));

                        Notification::make()
                            ->success()
                            ->title('Pelunasan Dikonfirmasi')
                            ->body('Peserta telah lunas, email konfirmasi telah dikirim.')
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRbiParticipants::route('/'),
            'create' => Pages\CreateRbiParticipant::route('/create'),
            'edit' => Pages\EditRbiParticipant::route('/{record}/edit'),
        ];
    }
}
