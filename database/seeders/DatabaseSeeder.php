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
        $this->call(RoleAndPermissionSeeder::class);

        $admin = User::firstOrCreate([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ], [
            'password' => bcrypt('password123'),
        ]);

        $admin->assignRole('admin');

        $this->call(OrderSeeder::class);

        User::where('email', 'ana.reyes@example.com')->first()?->assignRole('manager');
        User::where('email', 'maria.santos@example.com')->first()?->assignRole('staff');
        User::where('email', 'jasmine.cruz@example.com')->first()?->assignRole('user');
    }
}
