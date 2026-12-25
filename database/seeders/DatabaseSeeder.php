<?php

namespace Database\Seeders;

use App\Models\Status;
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
        foreach (Status::ALL as $name) {
            Status::create(['name' => $name]);
        }

        User::create([
            'lastname' => 'Администратор',
            'firstname' => 'Клиники',
            'middlename' => 'MedLine',
            'tel' => '+7 (000) 000-00-00',
            'email' => 'admin@medline.local',
            'login' => 'administrator',
            'password' => Hash::make('administrator'),
            'role' => 'admin',
        ]);
    }
}
