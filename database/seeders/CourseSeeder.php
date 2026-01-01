<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'title' => 'Mastering Laravel 10',
                'description' => 'Learn the ins and outs of the most popular PHP framework.',
                'price' => 99.99,
            ],
            [
                'title' => 'Vue.js for Beginners',
                'description' => 'Build reactive user interfaces with ease.',
                'price' => 49.50,
            ],
            [
                'title' => 'Fullstack SaaS Development',
                'description' => 'Complete guide to building and scaling a SaaS product.',
                'price' => 199.00,
            ],
            [
                'title' => 'Advanced CSS & Animations',
                'description' => 'Design stunning web experiences with modern CSS.',
                'price' => 29.99,
            ],
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}
