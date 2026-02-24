<?php

namespace App\Filament\Resources\MemberPackages\Pages;

use App\Filament\Resources\MemberPackages\MemberPackageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMemberPackages extends ListRecords
{
    protected static string $resource = MemberPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
