<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->developer()->create([
            'name' => 'Developer',
            'email' => 'developer@example.com',
        ]);

        User::factory()->editor()->create([
            'name' => 'Editor',
            'email' => 'editor@example.com',
        ]);
    }
}
