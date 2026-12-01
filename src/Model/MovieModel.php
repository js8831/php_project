<?php
// premiere instruction pour déclarer le typage fort
declare(strict_types=1);
class MovieModel extends Model
{
    protected string $table = "movie";

    public function addMovie(string $title, string $summary, int $year, int|null $minutes, string|null $picture, int|null $category): bool
    {
        try {
            $request = $this->pdo->prepare('INSERT INTO movie(
            movie_title,
            movie_summary,
            movie_year,
            movie_time,
            movie_picture,
            id_category
            ) VALUES (?,?,?,?,?,?)');
            return $request->execute([$title, $summary, $year, $minutes, $picture, $category]);
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            return false;
        }
    }
}
