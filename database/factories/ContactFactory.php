<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('ja_JP');
        return [
            'category_id' => Category::factory(),
            'first_name' => $faker->firstName(),
            'last_name' => $faker->lastName(),
            'gender' => $faker->randomElement([1, 2, 3]),
            'email' => $faker->safeEmail(),
            'tel' => $faker->regexify('0\d{9,10}'),
            'address' => $faker->address(),
            'building' => $faker->optional()->secondaryAddress(),
            'detail' => $faker->text(120),
        ];
    }
}
