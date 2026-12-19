<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Reservation;
use App\Models\Review;

class DemoReviewSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where(
            'email',
            'customer@havenpalais.com'
        )->firstOrFail();

        $ratings = [5, 4, 5, 4, 5, 3, 5, 4];

        foreach ($ratings as $i => $rating) {

            $reservation = Reservation::firstOrCreate(

                [
                    'booking_code' =>
                    'HP-DEMO-REVIEW-' . ($i + 1)
                ],

                [
                    'user_id' => $user->id,

                    'check_in' => now()
                        ->subDays(30 + $i * 3)
                        ->toDateString(),

                    'check_out' => now()
                        ->subDays(29 + $i * 3)
                        ->toDateString(),

                    'status' => 'checked_out',
                ]

            );

            Review::withTrashed()->firstOrCreate(

                [
                    'reservation_id' => $reservation->id
                ],

                [
                    'user_id' => $user->id,
                    'rating' => $rating,
                    'comment' => '[DATA DEMO] Contoh ulasan pengujian website ' . ($i + 1),
                    'status' => 'approved',
                    'moderated_at' => now(),
                ]

            );
        }
    }
}
