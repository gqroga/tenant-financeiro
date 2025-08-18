<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory
{
    public function definition(): array
    {
        $statuses = ['Em processamento', 'Aprovada', 'Negada'];

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'value' => fake()->randomFloat(2, 1, 1000),
            'cpf' => fake()->unique()->numerify('###.###.###-##'),
            'document' => fake()->uuid() . '.pdf',
            'status' => fake()->randomElement($statuses),
        ];
    }   
}
