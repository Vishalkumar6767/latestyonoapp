<?php

namespace Database\Seeders;

use App\Models\AppListing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AppListingSeeder extends Seeder
{
    public function run(): void
    {
        $apps = [
            [
                'title' => 'Yono SBI Earn', 'signup_bonus' => 150, 'min_withdrawal' => 200,
                'rating' => 4.80, 'download_count' => '1M+', 'is_hot' => true,
            ],
            [
                'title' => 'CashKaro Rewards', 'signup_bonus' => 100, 'min_withdrawal' => 250,
                'rating' => 4.60, 'download_count' => '500K', 'is_hot' => true,
            ],
            [
                'title' => 'TaskBucks Money', 'signup_bonus' => 50, 'min_withdrawal' => 100,
                'rating' => 4.40, 'download_count' => '100K+', 'is_hot' => false,
            ],
            [
                'title' => 'RozDhan Lite', 'signup_bonus' => 75, 'min_withdrawal' => 150,
                'rating' => 4.30, 'download_count' => '250K', 'is_hot' => false,
            ],
            [
                'title' => 'Winzo Daily', 'signup_bonus' => 0, 'min_withdrawal' => 100,
                'rating' => 4.10, 'download_count' => '50K', 'is_hot' => false,
            ],
            // --- Additional hot / trending listings ---
            [
                'title' => 'Dream11 Pro', 'signup_bonus' => 151, 'min_withdrawal' => 100,
                'rating' => 4.90, 'download_count' => '5M+', 'is_hot' => true,
            ],
            [
                'title' => 'MPL Winner', 'signup_bonus' => 120, 'min_withdrawal' => 150,
                'rating' => 4.70, 'download_count' => '2M+', 'is_hot' => true,
            ],
            [
                'title' => 'Rush Gold', 'signup_bonus' => 200, 'min_withdrawal' => 100,
                'rating' => 4.85, 'download_count' => '1M+', 'is_hot' => true,
            ],
            [
                'title' => 'Zupee Ludo Cash', 'signup_bonus' => 110, 'min_withdrawal' => 50,
                'rating' => 4.65, 'download_count' => '3M+', 'is_hot' => true,
            ],
            [
                'title' => 'Probo Trade', 'signup_bonus' => 90, 'min_withdrawal' => 250,
                'rating' => 4.55, 'download_count' => '800K', 'is_hot' => true,
            ],
            [
                'title' => 'Groww Refer', 'signup_bonus' => 130, 'min_withdrawal' => 300,
                'rating' => 4.75, 'download_count' => '900K', 'is_hot' => true,
            ],
            // --- Additional standard listings ---
            [
                'title' => 'Upstox Earn', 'signup_bonus' => 80, 'min_withdrawal' => 200,
                'rating' => 4.45, 'download_count' => '600K', 'is_hot' => false,
            ],
            [
                'title' => 'Meesho Refer', 'signup_bonus' => 60, 'min_withdrawal' => 100,
                'rating' => 4.25, 'download_count' => '700K', 'is_hot' => false,
            ],
        ];

        foreach ($apps as $data) {
            AppListing::query()->updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                array_merge($data, [
                    'download_url' => 'https://play.google.com/store/apps/details?id=' . Str::slug($data['title'], '.'),
                    'review_text'  => $data['title'] . ' is a trusted earning application offering quick payouts and a generous signup bonus. Complete simple tasks and refer friends to maximise your rewards.',
                    'is_active'    => true,
                ])
            );
        }
    }
}
