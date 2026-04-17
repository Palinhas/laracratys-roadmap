<?php

namespace App\Enums\Feature;

use App\Enums\Feature\Traits\UseValueAsLabel;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum FeatureType: string implements HasLabel, HasColor, HasIcon
{
    use UseValueAsLabel;

    case Feature = 'Feature';
    case Integration = 'Integration';
    case Bug = 'Bug';

    public function getLabel(): string
    {
        return match ($this) {
            self::Feature => 'Feature',
            self::Integration => 'Integration',
            self::Bug => 'Bug',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Feature => 'info',
            self::Integration => 'success',
            self::Bug => 'warning',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::Feature => 'heroicon-o-star',
            self::Integration => 'heroicon-o-puzzle-piece',
            self::Bug => 'heroicon-o-bug-ant',
        };
    }


}
