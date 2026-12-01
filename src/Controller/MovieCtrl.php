<?php

declare(strict_types=1);

class MovieCtrl
{

    private string|null $msgError = null;

    private string|null $msgSuccess = null;

    private array $movies = [];

    private MovieModel $movieModel;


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
