<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'name'    => 'Jannatul Ferdous',
            'title'   => 'Student, Computer Science & Engineering',
            'summary' => 'I am a student and a beginner in the tech field. I am trying to develop my skills and activities. By entering new projects I can learn and improve my skills.',
            'phone'   => '+8801757159814',
            'email'   => 'jannataroni14@gmail.com',
            'address' => '267 West Monipur, Mirpur, Dhaka.',
            'image'   => 'images/jannatul.jpg',
        ]);
    }
}
