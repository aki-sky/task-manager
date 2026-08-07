<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('ja_JP');

        return [
            'content' => $faker->word(),
        ];
    }
}
