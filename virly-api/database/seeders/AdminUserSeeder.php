<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = (string) env('ADMIN_EMAIL', 'muhammadvirly350@gmail.com');
        $password = (string) env('ADMIN_PASSWORD', 'virlywebporto251102');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name'              => 'Muhammad Virly',
                'password'          => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $setting = SiteSetting::first();
        if ($setting && ($setting->profile_email === 'admin@gmail.com' || empty($setting->profile_email))) {
            $setting->update(['profile_email' => $email]);
        }
    }
}
