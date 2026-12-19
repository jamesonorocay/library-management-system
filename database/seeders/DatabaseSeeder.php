<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Demo accounts (password for all of them: "password"):
     *   admin@example.com   - admin (can also delete)
     *   staff@example.com   - librarian
     *   member@example.com  - member / borrower
     *   juan@example.com    - member / borrower
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        User::factory()->create([
            'name' => 'Staff Librarian',
            'email' => 'staff@example.com',
            'role' => 'staff',
        ]);
        User::factory()->create([
            'name' => 'Maria Santos',
            'email' => 'member@example.com',
            'role' => 'member',
        ]);
        User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'email' => 'juan@example.com',
            'role' => 'member',
        ]);

        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
            LoanSeeder::class,
        ]);
    }
}
