<?php

namespace Database\Factories;

use App\Models\Centre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class CentreFactory extends Factory
{
    protected $model = Centre::class;

    public function definition(): array
    {
        $id = $this->faker->unique()->numberBetween(10000, 99999);

        return [
            'center_code' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{4}'),
            'center_type' => $this->faker->randomElement(['primary', 'secondary']),
            'username' => "centre_{$id}",
            'password' => Hash::make('Password123!'),
            'agent_role' => $this->faker->randomElement(['officer', 'assistant', 'archivist', 'cashier', 'maire', 'director']),
            'townhall_name' => $this->faker->company(),
            'nom' => $this->faker->company(),
            'municipality' => $this->faker->city(),
            'commune' => $this->faker->randomElement(['Yaoundé', 'Douala', 'Bafoussam', 'Garoua']),
            'approval_number' => $this->faker->unique()->regexify('[A-Z]{3}-[0-9]{4}'),
            'region' => $this->faker->randomElement(['Centre', 'Littoral', 'Ouest', 'Nord', 'Sud']),
            'city' => $this->faker->city(),
            'type' => 'state_civil_registry',
            'office_name' => $this->faker->word(),
            'neighborhood' => $this->faker->word(),
        ];
    }

    public function primary(): static
    {
        return $this->state(fn (array $attributes) => [
            'center_type' => 'primary',
        ]);
    }

    public function secondary(): static
    {
        return $this->state(fn (array $attributes) => [
            'center_type' => 'secondary',
        ]);
    }
}
