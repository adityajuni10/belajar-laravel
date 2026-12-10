<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pesan>
 */
class PesanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama' => fake('id_ID')->name(),
            'pesan' => fake()->sentence(12),
            'gambar' => null,
        ];
    }
}
