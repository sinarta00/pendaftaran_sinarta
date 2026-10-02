<?php
// app/Filament/Resources/ReferralCodeResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralCodeResource\Pages;
use App\Filament\Resources\ReferralCodeResource\RelationManagers\ParticipantsRelationManager;
use App\Models\ReferralCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReferralCodeResource extends Resource
{
    protected static ?string $model = ReferralCode::class;
    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Kode Referral';
    protected static ?string $pluralModelLabel = 'Kode Referral';
    protected static ?string $modelLabel = 'Kode Referral';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Kode & Pemilik')
                ->description('Tentukan kode referral dan pemiliknya (Perusahaan / Perorangan)')
                ->schema([
                    Forms\Components\TextInput::make('code')
                        ->label('Kode Referral')
                        ->placeholder('Contoh: MITRAK3 / BUDI50K')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Forms\Components\Select::make('owner_type')
                        ->label('Tipe Pemilik')
                        ->options([
                            'individual' => 'Perorangan / Alumni / Agen',
                            'company' => 'Perusahaan / Instansi',
                        ])
                        ->default('individual')
                        ->required(),

                    Forms\Components\TextInput::make('owner_name')
                        ->label('Nama Pemilik')
                        ->placeholder('Nama Perusahaan atau Nama Pemilik Kode')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('owner_phone')
                        ->label('No. Telepon / WA Pemilik')
                        ->placeholder('Contoh: 081234567890')
                        ->tel()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('owner_email')
                        ->label('Email Pemilik')
                        ->email()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('description')
                        ->label('Deskripsi / Catatan')
                        ->placeholder('Catatan internal mengenai kode ini')
                        ->columnSpanFull()
                        ->maxLength(255),
                ])->columns(2),

            Forms\Components\Section::make('Potongan Harga Peserta (Diskon)')
                ->description('Nominal atau persentase diskon yang didapat oleh calon peserta')
                ->schema([
                    Forms\Components\TextInput::make('discount_amount')
                        ->label('Diskon Nominal (Rupiah)')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0),

                    Forms\Components\TextInput::make('discount_percentage')
                        ->label('Diskon Persentase (%)')
                        ->numeric()
                        ->suffix('%')
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0),
                ])->columns(2),

            Forms\Components\Section::make('Komisi / Benefit Pemilik Kode')
                ->description('Nominal atau persentase benefit yang didapat oleh pemilik kode per pendaftaran peserta')
                ->schema([
                    Forms\Components\TextInput::make('commission_amount')
                        ->label('Komisi Nominal (Rupiah)')
                        ->numeric()
                        ->prefix('Rp')
                        ->default(0),

                    Forms\Components\TextInput::make('commission_percentage')
                        ->label('Komisi Persentase (%)')
                        ->numeric()
                        ->suffix('%')
                        ->minValue(0)
                        ->maxValue(100)
                        ->default(0),

                    Forms\Components\TextInput::make('usage_limit')
                        ->label('Batas Penggunaan (Kosongkan jika unlimited)')
                        ->numeric()
                        ->nullable(),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Status Aktif')
                        ->default(true)
                        ->inline(false),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label('Kode')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('owner_name')
                    ->label('Pemilik Kode')
                    ->searchable()
                    ->description(fn (ReferralCode $record): string => $record->owner_type === 'company' ? '🏢 Perusahaan' : '👤 Perorangan'),

                Tables\Columns\TextColumn::make('discount_amount')
                    ->label('Diskon Peserta')
                    ->formatStateUsing(function (ReferralCode $record) {
                        if ($record->discount_amount > 0) {
                            return 'Rp ' . number_format($record->discount_amount, 0, ',', '.');
                        }
                        if ($record->discount_percentage > 0) {
                            return $record->discount_percentage . '%';
                        }
                        return 'Rp 0';
                    }),

                Tables\Columns\TextColumn::make('commission_amount')
                    ->label('Komisi Pemilik')
                    ->formatStateUsing(function (ReferralCode $record) {
                        if ($record->commission_amount > 0) {
                            return 'Rp ' . number_format($record->commission_amount, 0, ',', '.');
                        }
                        if ($record->commission_percentage > 0) {
                            return $record->commission_percentage . '%';
                        }
                        return 'Rp 0';
                    }),

                Tables\Columns\TextColumn::make('participants_count')
                    ->label('Total Peserta')
                    ->counts('participants')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
                Tables\Filters\SelectFilter::make('owner_type')
                    ->label('Tipe Pemilik')
                    ->options([
                        'individual' => 'Perorangan',
                        'company' => 'Perusahaan',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ParticipantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReferralCodes::route('/'),
            'create' => Pages\CreateReferralCode::route('/create'),
            'edit' => Pages\EditReferralCode::route('/{record}/edit'),
        ];
    }
}