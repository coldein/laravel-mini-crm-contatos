<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Infrastructure\Eloquent\Models\ContactModel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactModel>
 */
final class ContactModelFactory extends Factory
{
    protected $model = ContactModel::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '(11) 98888-7777',
            'score' => 0,
            'status' => 'pending',
            'processed_at' => null,
        ];
    }
}
