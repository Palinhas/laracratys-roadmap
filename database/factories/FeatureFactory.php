<?php

namespace Database\Factories;

use App\Enums\Feature\FeatureStatus;
use App\Enums\Feature\FeatureType;
use App\Models\Feature;
use Illuminate\Database\Eloquent\Factories\Factory;

use function Symfony\Component\Clock\now;

/**
 * @extends Factory<Feature>
 */
class FeatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(3),
            'status' => $this->faker->randomElement(array_map(
                static fn (FeatureStatus $status): string => $status->value,
                FeatureStatus::cases()
            )),
            'type' => $this->faker->randomElement(array_map(
                static fn (FeatureType $type): string => $type->value,
                FeatureType::cases()
            )),
            'description' => $this->faker->paragraph(),
            //'milestones' => null,
            'effort_in_days' => $this->faker->numberBetween(1, 300),
            'priority' => $this->faker->numberBetween(1, 10),
            'cost' => $this->faker->randomFloat(2, 2000, 2000000),
            'target_delivery_date' => $this->faker->optional()->dateTimeBetween(
                startDate: 'now',
                endDate: '+1 year'
            ),
            'delivered_at' => null,
        ];
    }
}
