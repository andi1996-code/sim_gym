<?php

namespace App\Filament\Resources\MemberPackages\Pages;

use App\Filament\Resources\MemberPackages\MemberPackageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMemberPackage extends EditRecord
{
    protected static string $resource = MemberPackageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
