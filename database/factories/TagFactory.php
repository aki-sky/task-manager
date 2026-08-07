<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TagFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('ja_JP');

        return [
            'name' => $faker->word(),
        ];
    }
}
