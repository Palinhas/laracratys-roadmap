<?php

namespace App\Filament\Resources\Features\Pages;

use App\Filament\Resources\Features\FeatureResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;


class ListFeatures extends ListRecords
{
    protected static string $resource = FeatureResource::class;

    protected function getHeaderActions(): array
    {
        return [
           // CreateAction::make(),
           // custom action to create a feature with a specific type
            Action::make('import_from_clickup')
                ->label('Import from ClickUp')
                ->modalContent(view('import_table_view'))
                ->modalSubmitAction(false),
        ];
    }
}
