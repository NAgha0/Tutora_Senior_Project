<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Services\BadgeService;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name' => 'First Session',
                'slug' => BadgeService::SLUG_FIRST_SESSION,
                'short_label' => 'Milestone',
                'description' => 'Completed your first tutoring session on the platform.',
                'unlock_hint' => 'Complete your first tutoring session.',
                'icon' => 'bi-flag-fill',
                'accent_color' => '#1d4ed8',
                'category' => 'milestone',
                'sort_order' => 10,
                'criteria_key' => 'sessions_min',
                'criteria_value' => ['min' => 1],
            ],
            [
                'name' => 'Consistent Tutor',
                'slug' => BadgeService::SLUG_CONSISTENT_TUTOR,
                'short_label' => '10 sessions',
                'description' => 'Demonstrated commitment by completing ten tutoring sessions.',
                'unlock_hint' => 'Complete 10 tutoring sessions.',
                'icon' => 'bi-calendar-check',
                'accent_color' => '#0d9488',
                'category' => 'consistency',
                'sort_order' => 20,
                'criteria_key' => 'sessions_min',
                'criteria_value' => ['min' => 10],
            ],
            [
                'name' => 'Session Expert',
                'slug' => BadgeService::SLUG_SESSION_EXPERT,
                'short_label' => '25 sessions',
                'description' => 'A strong track record of delivered sessions and student support.',
                'unlock_hint' => 'Complete 25 tutoring sessions.',
                'icon' => 'bi-mortarboard',
                'accent_color' => '#7c3aed',
                'category' => 'milestone',
                'sort_order' => 30,
                'criteria_key' => 'sessions_min',
                'criteria_value' => ['min' => 25],
            ],
            [
                'name' => 'Fast Responder',
                'slug' => BadgeService::SLUG_FAST_RESPONDER,
                'short_label' => 'Responsiveness',
                'description' => 'Responded quickly to tutoring requests when students needed you.',
                'unlock_hint' => 'Earn 10 quick responses (within one hour of a request).',
                'icon' => 'bi-lightning-charge',
                'accent_color' => '#ca8a04',
                'category' => 'responsiveness',
                'sort_order' => 40,
                'criteria_key' => 'quick_response_min',
                'criteria_value' => ['min' => 10],
            ],
            [
                'name' => 'Reliable Tutor',
                'slug' => BadgeService::SLUG_RELIABLE_TUTOR,
                'short_label' => 'Quality',
                'description' => 'High session volume with very few cancellations.',
                'unlock_hint' => 'Complete at least 15 sessions with at most 2 cancellations.',
                'icon' => 'bi-shield-check',
                'accent_color' => '#0369a1',
                'category' => 'quality',
                'sort_order' => 50,
                'criteria_key' => 'reliable',
                'criteria_value' => ['sessions_min' => 15, 'cancellations_max' => 2],
            ],
            [
                'name' => 'Top Rated',
                'slug' => BadgeService::SLUG_TOP_RATED,
                'short_label' => 'Excellence',
                'description' => 'Sustained excellent ratings across multiple student evaluations.',
                'unlock_hint' => 'Reach an average evaluation of 4.5+ across at least 5 evaluations.',
                'icon' => 'bi-star-fill',
                'accent_color' => '#b45309',
                'category' => 'quality',
                'sort_order' => 60,
                'criteria_key' => 'top_rated',
                'criteria_value' => ['avg_min' => 4.5, 'evaluations_min' => 5],
            ],
            [
                'name' => 'Dedicated Tutor',
                'slug' => BadgeService::SLUG_DEDICATED_TUTOR,
                'short_label' => '7-day streak',
                'description' => 'Opened your tutor profile seven days in a row.',
                'unlock_hint' => 'Maintain a 7-day daily visit streak from your profile.',
                'icon' => 'bi-fire',
                'accent_color' => '#c2410c',
                'category' => 'consistency',
                'sort_order' => 70,
                'criteria_key' => 'streak_min',
                'criteria_value' => ['min' => 7],
            ],
        ];

        foreach ($rows as $row) {
            Badge::query()->updateOrCreate(
                ['slug' => $row['slug']],
                $row
            );
        }
    }
}
