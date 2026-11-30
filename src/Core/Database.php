<?php

declare(strict_types=1);

class Database
{
    // la propriété appartient à la classe et non plus à un objet instancier car elle est statique
    private static PDO|null $pdo = null;

    public static function getConnexion(): PDO
    {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO(
                    "mysql:host=localhost;dbname=netflux",
                    "root",
                    "",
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
}
