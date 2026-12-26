<?php

namespace Database\Seeders;

use App\Models\FilmStatistic;
use Illuminate\Database\Seeder;

class FilmStatisticSeeder extends Seeder
{
    public function run(): void
    {
        $json = file_get_contents(database_path('seeders/data_source.json'));

        foreach (json_decode($json, true)['data'] as $film) {
            $total = 0;
            $votes = 0;

            foreach ($film['reviews'] as $review) {
                $total += $review['score'] * $review['votes'];
                $votes += $review['votes'];
            }

            FilmStatistic::create([
                'film_id' => $film['id'],
                'average_score' => $votes > 0 ? $total / $votes : 0,
                'votes' => $votes,
            ]);
        }
    }
}