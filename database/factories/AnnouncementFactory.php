<?php

namespace Database\Factories;

use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Announcement>
 */
class AnnouncementFactory extends Factory
{
    protected $model = Announcement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['General', 'Academic', 'Sports', 'Events', 'Emergency', 'Administration',];
        $priorities = ['low', 'normal', 'high', 'urgent'];

        return [
            'title' => fake()->sentence(rand(4, 8)),
            'category' => fake()->randomElement($categories),
            'date' => fake()->dateTimeBetween('-1 month', '+2 months')->format('Y-m-d'),
            'content' => fake()->paragraphs(rand(1, 3), true),
            'priority' => fake()->randomElement($priorities),
            'is_published' => true,
        ];
    }
}
