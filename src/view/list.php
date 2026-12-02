<?php
require_once "src/view/partial/_head.php";
require_once "src/view/partial/_header.php";
require_once "src/view/partial/_alert.php";

?>


<main class="container">
    <h1>Liste des films</h1>
    <div style="display: flex; flex-wrap: wrap; justify-content: space-between">

        <?php foreach ($this->movies as $movie) { ?>

            <div class="card mb-4" style="width: 18rem;">
                <img class="card-img-top" src="<?= ($movie["movie_picture"]) ?>" alt="image du film">
                <div class="card-body ">
                    <h5 class="card-title"><?= htmlspecialchars($movie["movie_title"]) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($movie["movie_summary"]) ?></p>
                    <a href="index.php?page=movie&action=showMovieDetails&id=<?= $movie["movie_id"] ?>" class="btn btn-primary">Consulter</a>
                </div>
            </div>
        <?php } ?>
    </div>

</main>


<?php
require_once "src/view/partial/_footer.php";

?>