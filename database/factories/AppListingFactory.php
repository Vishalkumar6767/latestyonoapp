<?php

namespace Database\Factories;

use App\Models\AppListing;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AppListing>
 */
class AppListingFactory extends Factory
{
    protected $model = AppListing::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(2, true)) . ' App';

        return [
            'title'          => $title,
            'slug'           => Str::slug($title) . '-' . $this->faker->unique()->numberBetween(1, 99999),
            'logo_path'      => null,
            'signup_bonus'   => $this->faker->randomElement([0, 25, 50, 100, 150]),
            'min_withdrawal' => $this->faker->randomElement([100, 200, 500]),
            'rating'         => $this->faker->randomFloat(2, 3.5, 5),
            'download_count' => $this->faker->randomElement(['10K', '50K', '100K+', '1M+']),
            'download_url'   => $this->faker->url(),
            'review_text'    => $this->faker->paragraphs(2, true),
            'is_hot'         => $this->faker->boolean(30),
            'is_active'      => true,
        ];
    }

    public function hot(): static
    {
        return $this->state(fn () => ['is_hot' => true]);
    }
}
