<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Carlos Bicho',
            'email' => 'carlosserranobicho@gmail.com',
            'is_admin' => true,
        ]);

        Feature::factory()->count(50)->create();
    }
}
