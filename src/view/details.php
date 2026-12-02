<?php
require_once "src/view/partial/_head.php";
require_once "src/view/partial/_header.php";
require_once "src/view/partial/_alert.php";
?>

<?php
// ce this fait reference à l'attribut movie dans le controlleur
// on y accède ici grâce au require
if ($this->movie) {
?>

    <main class="container">
        <h1><?= htmlspecialchars($this->movie['movie_title']) ?></h1>

        <!-- Affiche du film -->

        <?php if ($this->movie["movie_picture"] != null) { ?>
            <div class="wrapper_img">
                <img src="<?= htmlspecialchars(($this->movie["movie_picture"])) ?>" alt="Affiche du film">
            </div>
        <?php } else { ?>
            <img src="public/picture/noimage.jpg" alt="Affiche du film">
        <?php } ?>

        <!-- Détails du film -->

        <p>Catégorie : <?= htmlspecialchars($this->movie['category_name']) ?></p>
        <p>Année de sortie : <?= htmlspecialchars($this->movie["movie_year"]) ?></p>
        <p>Durée : <?= htmlspecialchars($this->movie["movie_time"]) ?></p>
        <p>Résumé : <?= htmlspecialchars($this->movie["movie_summary"]) ?></p>

        <!-- Trailer du film -->

        <h2>Bande annonce du film :</h2>
        <?php
        if ($this->movie["movie_trailer"] !== null) { ?>
            <div>
                <iframe src="<?= htmlspecialchars("https://www.youtube.com/embed/$movie[movie_trailer]")  ?>" loading="lazy" title="Video trailer du film"></iframe>
            </div>
        <?php } else { ?>
            <p>Trailer indisponible</p>
        <?php } ?>

        <!-- formulaire pour modifier la note du film -->

        <form action="" method="post">
            <div class="form-group">
                <label for="rank">Modifier la note :</label>
                <select name="rank" id="rank" class="form-control">
                    <option value="">Veuillez choisir une note</option>
                    <?php
                    for ($i = 1; $i <= 5; $i++) { ?>
                        <option value="<?= $i ?>"
                            <?php if ($this->movie["movie_rank"] == $i) {
                                echo "selected";
                            } ?>><?= "$i étoile(s)" ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button name="save_rank" type="submit" class="btn btn-primary mt-2">Enregistrer</button>
        </form>

        <!-- Statut de visionnage -->

        <?php if ($this->movie["movie_is_watched"] === 1) { ?>
            <p class="mt-3">Statut de visionnage : vu</p>
        <?php } else { ?>
            <p class="mt-3">Statut de visionnage : non vu</p>
        <?php } ?>

        <form action="" method="post" class="mt-3 mb-3">
            <div class="form-group">
                <button name="toggle_watched" type="submit" class="btn btn-primary">
                    <?php if ($this->movie["movie_is_watched"] === 1) { ?>
                        Marquer comme non vu
                    <?php } else { ?>
                        Marquer comme vu
                    <?php } ?>
                </button>
            </div>
        </form>

        <!-- Note du film -->
        <p>Note du film :</p>
        <?php
        if (empty($movie["movie_rank"])) { ?>
            <p>Pas encore noté</p>
            <?php } else {
            for ($i = 1; $i <= 5; $i++) {
                if ($movie["movie_rank"] >= $i) { ?>
                    <span>★</span>
                <?php } else { ?>
                    <span>☆</span>
                <?php } ?>
            <?php } ?>
        <?php } ?>
        <!-- Suppression du film -->
        <form action="" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer ce film ?');">
            <div class="form-group">
                <button type="submit" name="delete" class="btn btn-danger mt-3">Supprimer</button>
            </div>
        </form>
    </main>
<?php } ?>


<?php
require_once "src/view/partial/_footer.php";

?>