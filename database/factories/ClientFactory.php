<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    /**
     * Define the model's default state.
     * Q6 - méthode definition() avec fake()
     */
    public function definition(): array
    {
        return [
            'nom'          => fake()->name(),
            'telephone'    => fake()->phoneNumber(),
            'adresse'      => fake()->streetAddress(),
            'ville'        => fake()->city(),
            'code_postale' => fake()->postcode(),
            'pays'         => fake()->country(),
        ];
    }
}
