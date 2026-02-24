<?php

namespace App\Filament\Resources\MemberPackages;

use App\Filament\Resources\MemberPackages\Pages\CreateMemberPackage;
use App\Filament\Resources\MemberPackages\Pages\EditMemberPackage;
use App\Filament\Resources\MemberPackages\Pages\ListMemberPackages;
use App\Filament\Resources\MemberPackages\Schemas\MemberPackageForm;
use App\Filament\Resources\MemberPackages\Tables\MemberPackagesTable;
use App\Models\MemberPackage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MemberPackageResource extends Resource
{
    protected static ?string $model = MemberPackage::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Paket Member';
    protected static ?string $label = 'Paket Member';
    protected static ?string $pluralLabel = 'Paket Member';

    public static function form(Schema $schema): Schema
    {
        return MemberPackageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberPackagesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberPackages::route('/'),
            'create' => CreateMemberPackage::route('/create'),
            'edit' => EditMemberPackage::route('/{record}/edit'),
        ];
    }
}
