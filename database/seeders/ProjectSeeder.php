<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'Food Waste Management Platform',
            'description' => 'A web app to connect restaurants with NGOs to reduce food waste.',
            'tech' => 'Laravel, MySQL, Bootstrap',
            'link' => 'https://github.com/your-username/food-waste',
        ]);

        Project::create([
            'title' => 'E-commerce Landing Page',
            'description' => 'Simple and responsive landing page for an online store.',
            'tech' => 'HTML, CSS, JavaScript',
            'link' => 'https://github.com/your-username/ecommerce-landing',
        ]);

        Project::create([
            'title' => 'Personal Portfolio Website',
            'description' => 'Portfolio website to showcase my work and skills.',
            'tech' => 'Laravel, Tailwind CSS',
            'link' => 'https://github.com/your-username/portfolio',
        ]);
    }
}

