<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Run car types seeder
        $this->call(CarTypeSeeder::class);
        
        // Run car seeder
        $this->call(CarSeeder::class);
    }
}