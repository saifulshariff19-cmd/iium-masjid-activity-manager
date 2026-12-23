<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@iium.test'],
            [
                'name' => 'Masjid Admin',
                'matric_no' => 'ADMIN001',
                'phone' => '0123456789',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'student@iium.test'],
            [
                'name' => 'Sample Student',
                'matric_no' => '2325009',
                'phone' => '0111111111',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $names = [
            'Lecture' => 'Talks and classes by guest speakers',
            'Halaqah' => 'Small group Quran and knowledge circles',
            'Community Service' => 'Volunteer and charity programs',
            'Youth Program' => 'Activities for students and youth',
        ];

        foreach ($names as $name => $description) {
            Category::firstOrCreate(['name' => $name], ['description' => $description]);
        }

        $lecture = Category::where('name', 'Lecture')->first();
        $halaqah = Category::where('name', 'Halaqah')->first();

        Event::firstOrCreate(
            ['title' => 'Friday Night Lecture'],
            [
                'category_id' => $lecture->id,
                'user_id' => $admin->id,
                'description' => 'A weekly lecture after Maghrib prayer. Everyone is welcome.',
                'speaker' => 'Ustaz Ahmad',
                'venue' => 'IIUM Gombak Masjid, Main Hall',
                'event_date' => now()->addDays(7)->toDateString(),
                'start_time' => '20:30',
                'end_time' => '22:00',
                'capacity' => 100,
            ]
        );

        Event::firstOrCreate(
            ['title' => 'Quran Halaqah'],
            [
                'category_id' => $halaqah->id,
                'user_id' => $admin->id,
                'description' => 'A small group class to read and learn the Quran together.',
                'speaker' => 'Ustazah Aminah',
                'venue' => 'IIUM Gombak Masjid, Sisters Area',
                'event_date' => now()->addDays(10)->toDateString(),
                'start_time' => '17:00',
                'end_time' => '18:30',
                'capacity' => 30,
            ]
        );
    }
}