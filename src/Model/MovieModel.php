<?php
// Le modele s'occupe d'interagir avec la base de données et de récupérer les data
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
    // Méthode chargé de recupérer le bon film avec l' id passé en paramètre
    // Elle renvoit un array (si ok) ou false (si la requete échoue car fetch occupe ce role) ou null comme choisi dans catch s'il y a une erreur
    public function getMovieById(int $id): array|false|null
    {
        try {
            $request = $this->pdo->prepare("SELECT movie.*, category_name 
            FROM movie 
            LEFT JOIN category 
            ON movie.id_category = category.category_id 
            WHERE movie_id = ? ");
            $request->execute([$id]);
            $movie = $request->fetch();
            return $movie;
        } catch (PDOException $e) {
            return null;
        }
    }
}
