<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewLikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereIn('email', [
            'yamada@example.com',
            'suzuki@example.com',
            'tanaka@example.com',
            'sato@example.com',
            'takahashi@example.com',
        ])->orderBy('id')->get();

        $reviews = Review::orderBy('id')->get();

        foreach ($reviews as $index => $review) {
            $userIds = $users
                ->where('id', '!=', $review->user_id)
                ->take($index % 4)
                ->pluck('id')
                ->all();

            $review->likes()->syncWithoutDetaching($userIds);
        }
    }
}
