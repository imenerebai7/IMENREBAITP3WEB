<?php declare(strict_types=1);

namespace App\GraphQL\Mutations;

use App\Models\Critic;
use App\Models\FilmStatistic;

final readonly class CreateCritic
{
    public function __invoke(null $_, array $args)
    {
        Critic::create($args);

        $stat = FilmStatistic::firstOrNew(['film_id' => $args['film_id']]);
        $votes = $stat->votes ?? 0;
        $total = ($stat->average_score ?? 0) * $votes + $args['score'];

        $stat->votes = $votes + 1;
        $stat->average_score = $total / $stat->votes;
        $stat->save();

        return $stat;
    }
}