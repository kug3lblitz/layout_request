<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LayoutRequest>
 */
class LayoutRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => $this->faker->randomElement(['open', 'claimed', 'closed']),
            'is_draft' => false,
            'type' => $this->faker->randomElement(['new_pool', 'renovation', 'spa']),
            'express' => $this->faker->boolean(20), // 20% chance of being express
            'priority' => $this->faker->randomElement(['normal', 'high', 'urgent']),
            'dealer' => $this->faker->company(),
            'order' => $this->faker->randomNumber(6),
            'order_number' => 'ORD-' . $this->faker->randomNumber(5),
            'customer' => $this->faker->name(),
            'entered_by' => User::factory(),
            'serial' => $this->faker->regexify('[A-Z]{2}[0-9]{6}'),
            'dwg' => null,
            'closed_on' => null,
            'claimed_by' => null,
            'closing_comment' => null,
            'notification_emails' => null,
            'completed_drawing' => null,
            'description' => $this->faker->paragraph(),
            'pool_shape' => $this->faker->randomElement(['rectangle', 'oval', 'kidney', 'freeform']),
            'width_feet' => $this->faker->numberBetween(12, 40),
            'width_inches' => $this->faker->numberBetween(0, 11),
            'length_feet' => $this->faker->numberBetween(16, 50),
            'length_inches' => $this->faker->numberBetween(0, 11),
            'shallow_depth_feet' => $this->faker->numberBetween(3, 5),
            'shallow_depth_inches' => $this->faker->numberBetween(0, 11),
            'deep_depth_feet' => $this->faker->numberBetween(6, 10),
            'deep_depth_inches' => $this->faker->numberBetween(0, 11),
            'panel_line' => $this->faker->randomElement(['standard', 'premium', 'deluxe']),
            'dig_type' => $this->faker->randomElement(['full_dig', 'semi_inground', 'above_ground']),
            'corners' => $this->faker->randomElement(['radius', 'buttress', 'straight']),
            'corner_size' => $this->faker->randomElement(['2ft', '3ft', '4ft']),
            'coping' => $this->faker->randomElement(['polymer', 'aluminum', 'stone']),
            'deck_support' => $this->faker->boolean(60),
            'deck_support_quantity' => $this->faker->numberBetween(1, 8),
            'auto_cover' => $this->faker->boolean(30),
            'steps' => $this->faker->boolean(80),
            'benches' => $this->faker->boolean(40),
            'tanning_ledge' => $this->faker->boolean(35),
            'tanning_ledge_primary_location' => $this->faker->randomElement(['shallow_end', 'deep_end', 'side']),
            'tanning_ledge_secondary_location' => null,
            'skimmers' => $this->faker->numberBetween(1, 3),
            'inlets' => $this->faker->numberBetween(2, 6),
            'lights' => $this->faker->numberBetween(1, 4),
            'ladders' => $this->faker->numberBetween(1, 2),
            'layout_type' => $this->faker->randomElement(['standard', 'custom', 'template']),
            'express_kit' => $this->faker->boolean(15), // 15% chance of being express kit
        ];
    }

    /**
     * Indicate that the layout request is a draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_draft' => true,
            'status' => 'draft',
        ]);
    }

    /**
     * Indicate that the layout request is claimed.
     */
    public function claimed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'claimed',
            'claimed_by' => User::factory(),
        ]);
    }

    /**
     * Indicate that the layout request is closed.
     */
    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'closed',
            'claimed_by' => User::factory(),
            'closed_on' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'closing_comment' => $this->faker->sentence(),
        ]);
    }

    /**
     * Indicate that the layout request is an express request.
     */
    public function express(): static
    {
        return $this->state(fn (array $attributes) => [
            'express' => true,
            'express_kit' => true,
            'priority' => 'urgent',
        ]);
    }
}