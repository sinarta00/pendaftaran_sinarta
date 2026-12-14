<?php

namespace App\Filament\Resources\RbiParticipantResource\Pages;

use App\Filament\Resources\RbiParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRbiParticipant extends EditRecord
{
    protected static string $resource = RbiParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
