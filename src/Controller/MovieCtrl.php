<?php

declare(strict_types=1);

class MovieCtrl
{

    private string|null $msgError = null;

    private string|null $msgSuccess = null;

    private array $movies = [];

    private MovieModel $movieModel;


    private OmdbService $omdbService;


    private string $search = "";

    private array $searchResult = [];


    public function __construct()
    {
        $this->movieModel = new MovieModel();
    }

    public function manage(): void
    {
        if (!isset($_SESSION["user"])) {
            header("Location: index.php?=user&action=signin");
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
        $this->searchOmdb();
        require_once 'src/view/addMovie.php';
    }

    private function searchOmdb(): void
    {
        $search = filter_input(INPUT_GET, 'search');
        $this->search = is_string($search) ? trim($search) : '';

        if ($this->search === '') {
            return;
        }

        $this->omdbService = new OmdbService();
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
