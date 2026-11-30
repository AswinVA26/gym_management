<?php

namespace Database\Factories;

use App\Models\Tenant;
use App\Models\User;
use App\Support\PasswordHash;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= PasswordHash::make('password'),
            'role' => User::ROLE_GYM_ADMIN,
            'status' => true,
            'remember_token' => Str::random(10),
        ];
    }

    public function superAdmin(): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_SUPER_ADMIN,
            'tenant_id' => null,
        ]);
    }

    public function gymAdmin(?Tenant $tenant = null): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_GYM_ADMIN,
            'tenant_id' => $tenant?->id,
        ]);
    }

    public function trainer(?Tenant $tenant = null): static
    {
        return $this->state(fn () => [
            'role' => User::ROLE_TRAINER,
            'tenant_id' => $tenant?->id,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
