<?php

namespace App\Enums\Feature\Traits;

trait UseValueAsLabel
{
      public function getLabel(): string
    {
       return str_replace('_', ' ', $this->value);
    }
}
