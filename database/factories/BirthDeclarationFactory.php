<?php

namespace Database\Factories;

use App\Models\BirthDeclaration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BirthDeclarationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BirthDeclaration::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $birthDate = $this->faker->dateTimeBetween('-30 days', 'now');
        
        return [
            'user_id' => User::factory(),
            'dossier_number' => $this->faker->unique()->numerify('D-########'),
            'mother_full_name' => $this->faker->name('female'),
            'mother_cni_number' => $this->faker->numerify('##########'),
            'child_sex' => $this->faker->randomElement(['M', 'F']),
            'child_weight_kg' => $this->faker->randomFloat(2, 2.0, 4.5),
            'delivery_type' => $this->faker->randomElement(['normal', 'cesarienne', 'instrumental']),
            'birth_date' => Carbon::instance($birthDate)->toDateString(),
            'birth_time' => $this->faker->time('H:i'),
            'doctor_name' => $this->faker->name('male'),
            'department' => $this->faker->word(),
            'certificate_path' => null,
            'status' => $this->faker->randomElement([
                BirthDeclaration::STATUS_DRAFT,
                BirthDeclaration::STATUS_SENDING,
                BirthDeclaration::STATUS_VALIDATED,
            ]),
            'rejection_reason' => null,
            'transmitted_at' => null,
            'validated_at' => null,
        ];
    }

    /**
     * État: Brouillon
     */
    public function draft(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => BirthDeclaration::STATUS_DRAFT,
                'transmitted_at' => null,
                'validated_at' => null,
            ];
        });
    }

    /**
     * État: En transmission
     */
    public function sending(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => BirthDeclaration::STATUS_SENDING,
                'transmitted_at' => now(),
                'validated_at' => null,
            ];
        });
    }

    /**
     * État: Validée
     */
    public function validated(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => BirthDeclaration::STATUS_VALIDATED,
                'transmitted_at' => now()->subDay(),
                'validated_at' => now(),
            ];
        });
    }

    /**
     * État: Rejetée
     */
    public function rejected(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => BirthDeclaration::STATUS_REJECTED,
                'rejection_reason' => 'Informations manquantes ou incorrectes',
                'transmitted_at' => now()->subDay(),
            ];
        });
    }
}
