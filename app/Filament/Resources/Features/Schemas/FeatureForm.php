<?php

namespace App\Filament\Resources\Features\Schemas;

use App\Enums\Feature\FeatureStatus;
use App\Enums\Feature\FeatureType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Slider\Enums\PipsMode;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class FeatureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Tabs::make('Feature Tabs')
                    ->columnSpanFull()
                    ->tabs([
                Tab::make('General')
                ->columns(3)
                ->schema(self::getGeneralTableSchema()),
               Tab::make('Effort & Cost')
                ->columns(2)
                ->schema(self::getEffortAndCostSchema()),               
               Tab::make('Milestone') 
                ->schema([
                    Repeater::make('milestones')
                        ->label('Milestones')
                        ->relationship('milestones')
                        ->compact()
                        ->columns(3)
                        ->minItems(1)
                        ->maxItems(5)
                        ->table([
                            Repeater\TableColumn::make('title'),
                            Repeater\TableColumn::make('due_date'),
                            Repeater\TableColumn::make('is_completed'),
                        ])
                        ->label('Milestones')
                        ->nullable()
                        ->schema([
                            TextInput::make('title')
                                ->required(),
                            DatePicker::make('due_date')
                                ->required(),
                            Toggle::make('is_completed')
                                ->label('Completed')
                                ->default(false),    
                        ]),
                    ]),        
                ]),               
            ]);
    }

private static function getGeneralTableSchema(): array
    {
        return [
                TextInput::make('name')
                    ->required(),
                Select::make('status')
                    ->live()
                    ->options( FeatureStatus::class )
                    ->enum(FeatureStatus::class)
                    ->searchable()
                    ->required()
                    ->default(FeatureStatus::Proposed->value),
                Slider::make('priority')
                    ->extraFieldWrapperAttributes(['class' => 'pl-3 pr-3'])
                    ->required()
                    ->pips(PipsMode::Steps)
                    ->minValue(1)
                    ->maxValue(10)
                    ->step(1)
                    ->fillTrack()
                    ->default(1),
                // ->required()
                // ->visible(function (Get $get) {
                //     return $get('status') === FeatureStatus::Completed ||
                //            $get('status') === FeatureStatus::InProgress;
                // }),
                ToggleButtons::make('type')
                    ->hiddenLabel()
                    ->extraFieldWrapperAttributes(['class' => 'pt-7'])
                    ->options( FeatureType::class )
                    ->inline()
                    ->required()
                    ->default(FeatureType::Feature->value),
                DatePicker::make('target_delivery_date')
                ->rules([
                    function (Get $get) {
                        return Rule::requiredIf($get('status') === FeatureStatus::Planned ||
                                                $get('status') === FeatureStatus::InProgress);
                    }
                ])
                ->visibleJs(
                    <<<'JS'
                        $get('status') === 'Planned' ||
                        $get('status') === 'In Progress'
                    JS
                ),
                DateTimePicker::make('delivered_at')
                ->visibleJs(
                    <<<'JS'
                        $get('status') === 'Completed'
                    JS
                ),
                RichEditor::make('description')
                ->extraInputAttributes(['class' => 'min-h-[200px]'])
                    ->columnSpanFull()
                    ->required(),
                ];
    }

    private static function getEffortAndCostSchema(): array
    {
        return [
            TextInput::make('effort_in_days')
                ->required()
                ->numeric()
                ->afterStateUpdatedJs(
                    <<<'JS'
                    const isHighCost = $get('is_high_cost');
                    const effort = $state;
                    const costPerDay = isHighCost ? 1500 : 1000;
                    $set('cost', effort * costPerDay);
                    JS
                ),
            TextInput::make('cost')
                ->required()
                ->numeric()
                ->default(0)
                ->prefix('€'),
            Toggle::make('is_high_cost')
                ->label('High Cost')
                ->dehydrated(false)
                ->afterStateUpdatedJs(
                    <<<'JS'
                    const isHighCost = $state;
                    const effort = $get('effort_in_days') || 0;
                    const costPerDay = isHighCost ? 1500 : 1000;
                    $set('cost', effort * costPerDay);
                    JS
                )
                ->default(false),
        ];
    }
}
