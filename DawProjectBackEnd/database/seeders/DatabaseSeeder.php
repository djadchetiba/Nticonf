<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $organizerUser = User::firstOrCreate(
            ['email' => 'organizer@example.com'],
            [
                'name' => 'Organizer User',
                'password' => Hash::make('Organizer@123'),
            ]
        );

        $organizerRole = Role::find(2);
        if ($organizerRole) {
            $organizerUser->roles()->syncWithoutDetaching([$organizerRole->id]);
        }
    }
}
