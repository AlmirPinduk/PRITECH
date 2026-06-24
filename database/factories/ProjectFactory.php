<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'owner_id' => User::factory(),
            'name' => ucwords(fake()->words(3, true)).' Project',
            'description' => fake()->paragraph(),
            'start_date' => $start,
            'deadline' => fake()->dateTimeBetween($start, '+3 months'),
        ];
    }
}
