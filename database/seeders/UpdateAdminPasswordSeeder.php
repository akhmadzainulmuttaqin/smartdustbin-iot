<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UpdateAdminPasswordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'admin@gmail.com')->first();
        
        if ($user) {
            $user->password = Hash::make('admin');
            $user->save();
            echo "Password updated!\n";
            echo "Email: admin@gmail.com\n";
            echo "Password: admin\n";
        } else {
            echo "User not found!\n";
        }
    }
}
