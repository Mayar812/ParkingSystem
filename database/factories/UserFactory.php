<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * Matches our users table: full_name, email, password_hash, role.
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Hash once and reuse it, so creating many users stays fast.
     */
    protected static ?string $password;

    /**
     * Default: a student whose password is "password".
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password_hash' => static::$password ??= Hash::make('password'),
            'role' => 'Student',
        ];
    }

    /**
     * An administrator instead of a student.
     */
    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'Administrator',
        ]);
    }
}
