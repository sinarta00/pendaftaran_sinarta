<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RbiDocumentUploadResource\Pages;
use App\Models\RbiDocumentUpload;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RbiDocumentUploadResource extends Resource
{
    protected static ?string $model = RbiDocumentUpload::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-arrow-up';
    protected static ?string $navigationLabel = 'Dokumen RBI';
    protected static ?string $navigationGroup = 'RBI Management';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('participant.full_name')
                ->label('Nama Peserta')
                ->disabled(),
            Forms\Components\TextInput::make('ktp_number')
                ->label('Nomor KTP')
                ->disabled(),
            Forms\Components\TextInput::make('diploma_number')
                ->label('Nomor Ijazah')
                ->disabled(),

            Forms\Components\Section::make('Dokumen Upload')
                ->schema([
                    Forms\Components\FileUpload::make('scan_ktp')
                        ->label('Scan KTP')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('cv_file')
                        ->label('CV')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('photo_file')
                        ->label('Photo 4x6 Background Merah')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('scan_diploma')
                        ->label('Ijazah Minimal SMA/SMK')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('integrity_pact')
                        ->label('Pakta Integritas')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('health_certificate')
                        ->label('Surat Keterangan Sehat')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                    Forms\Components\FileUpload::make('work_experience_letter')
                        ->label('Surat Pengalaman Kerja min. 3 Tahun')
                        ->disk('public')
                        ->downloadable()
                        ->disabled(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('participant.registration_number')
                    ->label('No. Registrasi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('participant.full_name')
                    ->label('Nama Peserta')
                    ->searchable(),
                Tables\Columns\TextColumn::make('ktp_number')
                    ->label('No. KTP')
                    ->searchable(),
                Tables\Columns\IconColumn::make('scan_ktp')
                    ->label('KTP')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('cv_file')
                    ->label('CV')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('photo_file')
                    ->label('Foto')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('scan_diploma')
                    ->label('Ijazah')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('integrity_pact')
                    ->label('Pakta')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('health_certificate')
                    ->label('Sehat')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\IconColumn::make('work_experience_letter')
                    ->label('Pengalaman')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Upload')
                    ->dateTime(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRbiDocumentUploads::route('/'),
            'view' => Pages\ViewRbiDocumentUpload::route('/{record}'),
        ];
    }
}
