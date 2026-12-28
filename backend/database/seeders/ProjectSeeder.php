<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Personal Portfolio Website',
            'slug' => 'personal-portfolio-website',
            'description' => 'A personal portfolio website showcasing my background, skills, hobbies, and projects.',
            'image' => 'images/Personal Portfolio website.jpg.png',
            'technologies' => ['HTML', 'CSS', 'GitHub'],
            'project_url' => null,
            'github_url' => 'https://github.com/Bross-stack/My-110-Portfolio',
            'is_featured' => true,
            'sort_order' => 1,
        ]);

        Project::create([
            'title' => 'Student Information System',
            'slug' => 'student-information-system',
            'description' => 'A sample system concept for organizing and managing student information.',
            'image' => 'images/student-system.jpg.png',
            'technologies' => ['HTML', 'CSS', 'JavaScript'],
            'project_url' => null,
            'github_url' => null,
            'is_featured' => false,
            'sort_order' => 2,
        ]);

        Project::create([
            'title' => 'Inventory Management System',
            'slug' => 'inventory-management-system',
            'description' => 'A sample system concept for tracking products and managing inventory records.',
            'image' => 'images/inventory-system.jpg.png',
            'technologies' => ['HTML', 'CSS', 'Python'],
            'project_url' => null,
            'github_url' => null,
            'is_featured' => false,
            'sort_order' => 3,
        ]);
    }
}
