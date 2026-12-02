<?php

declare(strict_types=1);

class Database
{
    // la propriété appartient à la classe et non plus à un objet instancier car elle est statique
    private static PDO|null $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            // self pour indiquer la classe ou on est car on est dans une function statique ????
            $config = self::loadConfig();

            try {
                self::$pdo = new PDO(
                    'mysql:host=' . $config['host'] . ';dbname=' . $config['dbname'],
                    $config['user'],
                    $config['password'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die("Echec connexion BDD" . $e->getMessage());
            }
        };
        return self::$pdo;
    }

    // Static permet d'appeler la méthode sans instancier un objet, elle appartient à la classe elle même
    private static function loadConfig(): array
    {
        // DIR : à partir de là ou on est 
        $configFile = __DIR__ . '/../../config/database.php';

        if (!is_file($configFile)) {
            // Le die pour : ...
            die('configuration manquante : Copiez config/database.exemple.php en' .
                'congig/database.php et renseignez vos identifiants');
        }
        return require $configFile;
    }
}
