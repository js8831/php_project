    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="#">NETFLUX</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                    <a class="nav-link" href="index.php">Home <span class="sr-only">(current)</span></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=movie&action=addMovie">Ajouter</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?page=movie&action=getallmovies">Liste</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Compte
                    </a>
                    <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <?php if (!isset($_SESSION["user"])) { ?>
                            <a class="dropdown-item" href="index.php?page=user&action=signin.php">Connexion</a>
                            <a class="dropdown-item" href="index.php?page=user&action=signup.php">Création de compte</a>
                        <?php } else { ?>
                            <a class="dropdown-item" href="index.php?page=user&action=logout">Déconnexion</a>
                        <?php } ?>
                    </div>
                </li>
                <li class="nav-item"> <a href="category.php" class="nav-link">Categorie</a>
                </li>
                <?php if (isset($_SESSION['user'])) { ?>
                    <li class="nav-item">
                        <a class="nav-link disabled" href="#"><?= $_SESSION['user']['pseudo'] ?></a>
                    </li>
                <?php } ?>
            </ul>

        </div>
    </nav>