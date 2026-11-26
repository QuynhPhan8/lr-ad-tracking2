<?php

namespace App\Modules\Auth\Factories;

use App\Models\Team;
use App\Modules\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Laravel\Jetstream\Features;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $first_name = $this->faker->firstName();
        if (config('app.faker_locale') === 'vi_VN') {
            $last_name = $this->faker->lastName().' '.$this->faker->middleName();
        } else {
            $last_name = $this->faker->lastName();
        }
        $username = str($first_name . ' ' . $last_name)->slug()->replace('-', '_');
        $email = $username . '@example.com';

        return [
            'username' => $username->value(),
            'name' => $last_name . ' ' . $first_name,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
            'profile_photo_path' => null,
            'deactived_at' => null,
            'created_at' => $this->faker->dateTimeBetween('-2 months'),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
