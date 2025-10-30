<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceProviderLevel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ServiceProviderLevelsSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'name' => 'Level 0',
                'label' => 'New Service Provider',
                'badge_icon' => 'level0.png',
                'min_completed_bookings' => 0,
                'min_positive_reviews' => 0,
                'min_rating' => 0,
                'min_on_time_pct' => 0,
                'no_unresolved_complaints' => false,
                'required_response_within_hours' => null,
                'priority' => 0,
            ],
            [
                'name' => 'Level 1',
                'label' => 'Reliable Starter',
                'badge_icon' => 'level1.png',
                'min_completed_bookings' => 1,
                'min_positive_reviews' => 1,
                'min_rating' => 4.0,
                'min_on_time_pct' => 0,
                'no_unresolved_complaints' => false,
                'required_response_within_hours' => null,
                'priority' => 1,
            ],
            [
                'name' => 'Level 2',
                'label' => 'Verified Service Provider',
                'badge_icon' => 'level2.png',
                'min_completed_bookings' => 5,
                'min_positive_reviews' => 4,
                'min_rating' => 4.0,
                'min_on_time_pct' => 90,
                'no_unresolved_complaints' => false,
                'required_response_within_hours' => null,
                'priority' => 2,
            ],
            [
                'name' => 'Level 3',
                'label' => 'Trusted Provider',
                'badge_icon' => 'level3.png',
                'min_completed_bookings' => 15,
                'min_positive_reviews' => 10,
                'min_rating' => 4.5,
                'min_on_time_pct' => 0,
                'no_unresolved_complaints' => true,
                'required_response_within_hours' => 24,
                'priority' => 3,
            ],
            [
                'name' => 'Level 4',
                'label' => 'Premium Provider',
                'badge_icon' => 'level4.png',
                'min_completed_bookings' => 30,
                'min_positive_reviews' => 25,
                'min_rating' => 4.7,
                'min_on_time_pct' => 100,
                'no_unresolved_complaints' => true,
                'required_response_within_hours' => 24,
                'priority' => 4,
            ],
            [
                'name' => 'Level 5',
                'label' => 'Elite Provider',
                'badge_icon' => 'level5.png',
                'min_completed_bookings' => 50,
                'min_positive_reviews' => 40,
                'min_rating' => 4.8,
                'min_on_time_pct' => 100,
                'no_unresolved_complaints' => true,
                'required_response_within_hours' => 24,
                'priority' => 5,
            ],
        ];


        foreach ($levels as $level) {
            ServiceProviderLevel::updateOrCreate(
                ['name' => $level['name']],
                $level
            );
        }
    }
}
