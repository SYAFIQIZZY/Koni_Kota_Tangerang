<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Cabor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateCaborUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cabors = Cabor::all();

        foreach ($cabors as $cabor) {
            // Buat email dari slug nama cabor
            $email = Str::slug(strtolower($cabor->nama)) . '@koni.go.id';
            
            // Cek apakah user sudah ada dengan email ini
            $existingUser = User::where('email', $email)->first();
            
            if (!$existingUser) {
                // Buat password dari singkatan cabor (lowercase) atau default
                $password = $cabor->singkatan 
                    ? strtolower($cabor->singkatan) . '123' 
                    : Str::slug(strtolower($cabor->nama)) . '123';
                
                User::create([
                    'name' => 'Admin ' . $cabor->nama,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => 'cabor',
                    'cabor_id' => $cabor->id,
                ]);

                // Output informasi untuk reference
                echo "✓ User created: {$cabor->nama}\n";
                echo "  Email: {$email}\n";
                echo "  Password: {$password}\n\n";
            } else {
                // Update existing user jika belum ada cabor_id
                if (!$existingUser->cabor_id) {
                    $existingUser->update([
                        'cabor_id' => $cabor->id,
                        'role' => 'cabor',
                    ]);
                    echo "✓ User updated: {$cabor->nama} (Email: {$email})\n\n";
                } else {
                    echo "⊘ User already exists: {$cabor->nama} (Email: {$email})\n\n";
                }
            }
        }

        echo "\n=== Summary ===\n";
        echo "Total Cabor: " . $cabors->count() . "\n";
        echo "Users created/updated for Cabor management.\n";
    }
}
