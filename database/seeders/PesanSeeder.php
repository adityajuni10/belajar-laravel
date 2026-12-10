<?php

namespace Database\Seeders;

use App\Models\Pesan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PesanSeeder extends Seeder
{
    public function run(): void
    {
        $dummyUsers = User::factory(5)->create();

        for ($i = 0; $i < 20; $i++){
            $user = $dummyUsers->random();

            Pesan::factory()->create([
                'user_id' => $user->id,
                'nama' => $user->name,
            ]);
        }

        // Pesan::factory(20)->recycle($users)->create();
    }
}
