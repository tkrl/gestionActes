<?php

namespace Database\Factories;

use App\Models\CentreSante;
use Illuminate\Database\Eloquent\Factories\Factory;

class CentreSanteFactory extends Factory
{
    protected $model = CentreSante::class;

    public function definition(): array
    {
        $id = $this->faker->unique()->numberBetween(1000, 9999);
        
        return [
            'nom' => $this->faker->company(),
            'type' => 'hopital',
            'code_agrement' => $this->faker->unique()->regexify('[A-Z]{3}-[0-9]{4}'),
            'directeur' => $this->faker->name(),
            'region' => $this->faker->randomElement(['Centre', 'Littoral', 'Ouest', 'Nord', 'Sud']),
            'departement' => $this->faker->word(),
            'ville' => $this->faker->city(),
            'commune' => $this->faker->randomElement(['Yaoundé', 'Douala', 'Bafoussam', 'Garoua']),
            'quartier' => $this->faker->word(),
            'email' => "centre{$id}@example.com",
            'telephone' => "+237{'$id'}",
            'status' => 'actif',
        ];
    }
}
