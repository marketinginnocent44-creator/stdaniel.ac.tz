<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsData = [
            [
                'title' => 'Admissions Open for 2025-2026 Academic Year',
                'content' => 'We are excited to announce that admissions are now open for the 2025-2026 academic year. Apply now to secure your place in our prestigious programs. Early bird discounts available for applications submitted before January 31st.',
                'published_at' => Carbon::now(),
                'expires_at' => Carbon::now()->addMonths(3),
                'is_active' => true,
                'order' => 1
            ],
            [
                'title' => 'Annual Sports Day - March 15, 2025',
                'content' => 'Join us for our Annual Sports Day featuring athletics, team sports, and cultural performances. All students, faculty, and families are invited to participate and cheer for their favorite teams. Registration for participants opens February 1st.',
                'published_at' => Carbon::now()->subDays(2),
                'expires_at' => Carbon::parse('2025-03-15'),
                'is_active' => true,
                'order' => 2
            ],
            [
                'title' => 'New Computer Science Lab Inaugurated',
                'content' => 'Excellence College is proud to announce the inauguration of our state-of-the-art Computer Science Laboratory equipped with the latest technology and software. The lab features 50 high-performance workstations, dedicated servers, and cutting-edge networking equipment to enhance hands-on learning experience.',
                'published_at' => Carbon::now()->subDays(5),
                'expires_at' => null,
                'is_active' => true,
                'order' => 3
            ],
            [
                'title' => 'Scholarship Opportunities for Meritorious Students',
                'content' => 'We are offering merit-based scholarships covering up to 100% tuition fees for outstanding students. Applications are now being accepted for various scholarship programs including Academic Excellence, Sports Achievement, and Community Service scholarships.',
                'published_at' => Carbon::now()->subWeek(),
                'expires_at' => Carbon::now()->addMonths(2),
                'is_active' => true,
                'order' => 4
            ],
            [
                'title' => 'Career Fair 2025 - Connect with Top Employers',
                'content' => 'Our annual Career Fair brings together leading companies and organizations looking to recruit talented graduates. Meet recruiters, attend workshops, and explore career opportunities across various industries. Scheduled for February 20-21, 2025.',
                'published_at' => Carbon::now()->subDays(10),
                'expires_at' => Carbon::parse('2025-02-21'),
                'is_active' => true,
                'order' => 5
            ]
        ];

        foreach ($newsData as $news) {
            News::create($news);
        }

        $this->command->info('Sample news created successfully!');
    }
}
