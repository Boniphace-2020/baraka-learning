<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Programming', 'Design', 'Business', 'Marketing', 'Data Science', 'AI & ML'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => str()->slug($cat),
                'description' => "Courses about {$cat}",
            ]);
        }

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $instructor = User::factory()->create([
            'name' => 'Instructor',
            'email' => 'instructor@example.com',
            'password' => bcrypt('password'),
            'role' => 'instructor',
        ]);

        User::factory()->create([
            'name' => 'Student',
            'email' => 'student@example.com',
            'password' => bcrypt('password'),
            'role' => 'student',
        ]);

        $courseData = [
            ['title' => 'Introduction to Python', 'slug' => 'intro-to-python', 'category' => 'Programming', 'price' => 49.99],
            ['title' => 'Advanced JavaScript', 'slug' => 'advanced-javascript', 'category' => 'Programming', 'price' => 79.99],
            ['title' => 'UI/UX Design Fundamentals', 'slug' => 'ui-ux-design-fundamentals', 'category' => 'Design', 'price' => 59.99],
            ['title' => 'Digital Marketing 101', 'slug' => 'digital-marketing-101', 'category' => 'Marketing', 'price' => 39.99],
            ['title' => 'Machine Learning Basics', 'slug' => 'machine-learning-basics', 'category' => 'Data Science', 'price' => 89.99],
            ['title' => 'React for Beginners', 'slug' => 'react-for-beginners', 'category' => 'Programming', 'price' => 69.99],
        ];

        foreach ($courseData as $data) {
            Course::create([
                'user_id' => $instructor->id,
                'category_id' => Category::where('name', $data['category'])->first()->id,
                'title' => $data['title'],
                'slug' => $data['slug'],
                'description' => "Learn {$data['title']} from scratch. This comprehensive course covers everything you need to know.",
                'thumbnail' => 'https://placehold.co/600x400/indigo/white?text=' . urlencode($data['title']),
                'price' => $data['price'],
                'status' => 'published',
            ]);
        }
    }
}
