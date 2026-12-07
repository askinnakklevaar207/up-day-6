<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Course;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'login' => 'Admin26',
            'fio'=>'Администратор системы',
            'email' => 'test@example.com',
            'phone'=>'+7(900)000-00-00',
            'password'=>Hash::make('Demo20'),
        ]);

        $courses=[
            [
                'title' => 'Охрана труда для руководителей и специалистов',
                'type' => 'safety',
                'duration_hours' => 72,
                'price' => 4500,
                'description' => 'Курс по охране труда для руководителей и специалистов организации.',
                'image' => 'images/banners/security.png',
            ],
            [
                'title' => 'Повышение квалификации педагогов',
                'type' => 'upscale',
                'duration_hours' => 108,
                'price' => 5500,
                'description' => 'Программа повышения квалификации для педагогических работников.',
                'image' => 'images/banners/teachers.jpg',
            ],
            [
                'title' => 'Информационные системы и программирование',
                'type' => 'reload',
                'duration_hours' => 256,
                'price' => 12000,
                'description' => 'Профессиональная переподготовка по направлению ИС и программирование.',
                'image' => 'images/people/workers-pc.jpg',
            ],
            [
                'title' => 'Электробезопасность',
                'type' => 'safety',
                'duration_hours' => 72,
                'price' => 4000,
                'description' => 'Курс по электробезопасности для электротехнического персонала.',
                'image' => 'images/rooms/geo.webp',
            ],
            [
                'title' => 'Веб-разработка на Laravel',
                'type' => 'reload',
                'duration_hours' => 144,
                'price' => 8500,
                'description' => 'Профессиональная переподготовка по веб-разработке.',
                'image' => 'images/people/office-comp.jpg',
            ],
            [
                'title' => 'Дистанционное обучение: методика и технологии',
                'type' => 'upscale',
                'duration_hours' => 72,
                'price' => 3500,
                'description' => 'Курс по организации дистанционного обучения.',
                'image' => 'images/banners/distance.webp',
            ],
        ];

        foreach($courses as $c){
            Course::create($c);
        }
    }
}
