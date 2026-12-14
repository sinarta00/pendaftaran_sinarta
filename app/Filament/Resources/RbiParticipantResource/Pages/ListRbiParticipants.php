<?php

namespace App\Filament\Resources\RbiParticipantResource\Pages;

use App\Filament\Resources\RbiParticipantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRbiParticipants extends ListRecords
{
    protected static string $resource = RbiParticipantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
