<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@boket.com'],
            [
                'name' => 'BOKET Admin',
                'email' => 'admin@boket.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_verified' => true,
                'verified_at' => now(),
                'email_verified_at' => now(),
            ]
        );

        // Update existing user to be admin if exists
        $existingUser = User::first();
        if ($existingUser && $existingUser->email !== 'admin@boket.com') {
            $existingUser->update([
                'role' => 'admin',
                'is_verified' => true,
                'verified_at' => now(),
            ]);
        }

        // Set all existing users as verified by default
        User::where('is_verified', false)->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        // Update all existing properties to be approved
        \App\Models\Property::where('approval_status', 'pending')
            ->update([
                'approval_status' => 'approved',
                'approved_at' => now(),
                'approved_by' => User::where('role', 'admin')->first()->id ?? 1,
                'is_active' => true
            ]);
    }
}
