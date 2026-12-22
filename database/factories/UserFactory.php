<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $nim = (string) fake()->unique()->numerify('24########');

        return [
            'name' => fake()->name(),
            'username' => $nim,
            'email' => fake()->unique()->safeEmail(),
            'nim' => $nim,
            'nidn_nip' => null,
            'role' => User::ROLE_MAHASISWA,
            'department' => 'Teknik Informatika',
            'is_active' => true,
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }
}
