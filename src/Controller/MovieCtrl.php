<?php

declare(strict_types=1);

class MovieCtrl implements ControllerInterface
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

    private array $movie = [];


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
        } else if ($action === "showMovieDetails") {
            $this->showMovieDetails();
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

        if ($movie === null) {
            $this->msgError = 'Ce film est introuvable sur Omdb';
            return;
        }

        $category = $this->findCategory($movie['genres']);

        $added = $this->movieModel->addMovie(
            $movie['title'],
            $movie['summary'],
            $movie['year'],
            $movie['time'],
            $movie['picture'],
            $category['category_id'] ?? null
        );

        if ($added) {
            $this->msgSuccess = "Film " . $movie['title'] . " ajouté" . ($category ? " dans la catégorie " . $category['category_name'] : ", sans categorie.");
        } else {
            $this->msgError =  "Le film" . $movie["title"] . "n'a pas pu être enregistré.";
        }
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

    public function showMovieDetails(): void
    {
        // Méthode qui recupère l'id et contrôle s'il est valide puis appel la méthode dans le modele qui fait la requete SQL 
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id === null) {
            $this->msgError = 'Aucun identifiant de film renseigné';
        } else if ($id === false || $id < 1) {
            $this->msgError = 'Identifiant de film invalide';
        } else {
            $movie = $this->movieModel->getMovieById($id);

            // Ensuite si les validations sont passées, on contrôle que la variable movie contient bien une valeur
            if ($movie === null) {
                $this->msgError = 'Film introuvable';
            } else if ($movie === false) {
                $this->msgError = 'Film introuvable';
            } else {
                $this->movie = $movie;
            }
        }

        // Si toutes les validations sont passées (le ctrl et le model renvoyé) on intègre la vue
        require_once 'src/view/details.php';
    }
}
