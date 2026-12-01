<?php

declare(strict_types=1);

class MovieCtrl
{

    private array $omdbGenres = [
        "Action" => "Action",
        "Adventure" => "Aventure",
        "Comedy" => "Comedi",
        "Drama" => "Drame",
        "Horror" => "Horreur",
        "Romance" => "Romance",
        "Sci-Fi" => "SF",
        "Thriller" => "Thriller",
        "Western" => "Western",
        "Fantasy" => "Fantastique",
    ];

    private string|null $msgError = null;

    private string|null $msgSuccess = null;

    private array $movies = [];

    private MovieModel $movieModel;


    private OmdbService $omdbService;


    private string $search = "";

    private array $searchResult = [];

    private CategoryModel $categoryModel;

    private array $categories = [];

    public function __construct()
    {
        $this->movieModel = new MovieModel();
    }

    public function manage(): void
    {
        if (!isset($_SESSION["user"])) {
            header("Location: index.php?page=user&action=signin");
            exit();
        }

        $action = filter_input(INPUT_GET, "action");

        if ($action === "getallmovies") {
            $this->showList();
        } else if ($action === "addMovie") {
            $this->showAddMovie();
        }
    }

    private function showAddMovie(): void
    {
        $this->omdbService = new OmdbService();
        $this->categoryModel = new CategoryModel();
        $categories = $this->categoryModel->getAll();

        if ($categories === null) {
            $this->msgError = "Impossible de récupérer les catégories";
            $this->categories = [];
        } else {
            $this->categories = $categories;
        }

        $imdbId = filter_input(INPUT_POST, "imdbID");

        if (is_string($imdbId)) {
            $this->addMovieFromOmdb(trim($imdbId));
        }

        $this->searchOmdb();
        require_once 'src/view/addMovie.php';
    }

    private function addMovieFromOmdb(string $imdbId): void
    {


        $movie = $this->omdbService->getMovie($imdbId);

        var_dump($movie);

        if ($movie === null) {
            $this->msgError = 'Ce film est introuvable sur Omdb';
            return;
        }
        $this->findCategory($movie['genres']);
    }

    private function findCategory(array $genres): array|null
    {
        foreach ($genres as $genre) {
            $categoryName = $this->omdbGenres[$genre] ?? null;
            foreach ($this->categories as $category) {
                if ($category['category_name'] === $categoryName) {
                    return $category;
                }
            }
        }
        return null;
    }

    private function searchOmdb(): void
    {
        $search = filter_input(INPUT_GET, 'search');
        $this->search = is_string($search) ? trim($search) : '';

        if ($this->search === '') {
            return;
        }

        $this->searchResult = $this->omdbService->search($this->search);

        if (empty($this->searchResult)) {
            $this->msgError = "Aucun film trouvé pour : $this->search";
        }
    }

    private function showList(): void

    {
        // Methode du parent (Model) getAll hérité par l'enfant (movieModel)
        $movies = $this->movieModel->getAll();

        if ($movies === null) {
            $this->msgError = "Impossible de charger la liste des films";
        } else if ($movies === false) {
            $this->msgError = "Aucun film trouvé";
        } else {
            $this->movies = $movies;
            $nbrMovies = count($movies);
            $this->msgSuccess = "Il y a $nbrMovies film" . ($nbrMovies > 1 ? "s" : "");
        }
        require_once 'src/view/list.php';
    }
}
