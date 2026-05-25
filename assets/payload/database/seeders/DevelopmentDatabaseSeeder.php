<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\App;

class DevelopmentDatabaseSeeder extends Seeder
{
    /**
     * Seed database records intended for local development only.
     */
    public function run(): void
    {
        if (! App::environment(['local', 'development'])) {
            return;
        }

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
