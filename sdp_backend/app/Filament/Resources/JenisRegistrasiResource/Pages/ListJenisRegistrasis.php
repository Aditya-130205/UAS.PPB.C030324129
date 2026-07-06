<?php

namespace App\Filament\Resources\JenisRegistrasiResource\Pages;

use App\Filament\Resources\JenisRegistrasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListJenisRegistrasis extends ListRecords
{
    protected static string $resource = JenisRegistrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
