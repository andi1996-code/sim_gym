<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('download_card')
                ->label('Lihat Kartu')
                ->url(route('members.card.preview', [$this->record->id]))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
