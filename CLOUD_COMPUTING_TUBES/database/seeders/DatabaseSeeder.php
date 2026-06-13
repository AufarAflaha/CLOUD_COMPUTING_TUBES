<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kelompok;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'password' => Hash::make('admin123'),
        ]);

        // Group Members
        $members = [
            [
                'nama' => 'Ariel Putra Alfisyah',
                'nim' => '102022300229',
                'jobdesk' => 'Cloud Engineer',
                'foto_url' => 'images/foto/Ariel Putra Alfisyah_102022300229.jpeg',
            ],
            [
                'nama' => 'AUFAR AKYAS AFLAHA',
                'nim' => '102022300139',
                'jobdesk' => 'Web Developer',
                'foto_url' => 'images/foto/AUFAR AKYAS AFLAHA_102022300139.jpeg',
            ],
            [
                'nama' => 'Hamzah Zhafar Ramadhan',
                'nim' => '102022300090',
                'jobdesk' => 'Database Admin',
                'foto_url' => 'images/foto/Hamzah Zhafar Ramadhan_102022300090.jpeg',
            ],
            [
                'nama' => 'Moehammad Mifthahuz Dzaki',
                'nim' => '102022330365',
                'jobdesk' => 'QA & System',
                'foto_url' => 'images/foto/Moehammad Mifthahuz Dzaki_102022330365.jpeg',
            ],
            [
                'nama' => 'Salman Alfarisy',
                'nim' => '102022300180',
                'jobdesk' => 'Project Manager',
                'foto_url' => 'images/foto/Salman Alfarisy_102022300180.jpeg',
            ],
        ];

        foreach ($members as $member) {
            Kelompok::create($member);
        }
    }
}
