<?php

namespace App\Enums\Feature;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum FeatureStatus: string implements HasLabel, HasColor, HasIcon
{
    use Traits\UseValueAsLabel;

    case Proposed = 'Proposed';
    case Planned = 'Planned';
    case InProgress = 'In Progress';
    case Completed = 'Completed';
    case Cancelled = 'Cancelled';



    public function getColor(): string
    {
        return match ($this) {
            self::Proposed => 'gray',
            self::Planned => 'info',
            self::InProgress => 'primary',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Proposed => 'heroicon-o-light-bulb',
            self::Planned => 'heroicon-o-calendar',
            self::InProgress => 'heroicon-o-cog',
            self::Completed => 'heroicon-o-check-circle',
            self::Cancelled => 'heroicon-o-x-circle',
        };
    }
}
