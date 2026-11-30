<?php

declare(strict_types=1);

// Une classe qu'on ne peut pas instancier
abstract class Model
{
    // Comme private mais les enfants peuvent avoir accès
    protected PDO $pdo;

    protected string $table;

    public function __construct()
    {
        $this->pdo = Database::getConnexion();
    }

    public function getAll(): array|false|null
    {
        try {
            $request = $this->pdo->query("SELECT * FROM" . $this->table);
            return $request->fetchAll();
        } catch (PDOException $e) {

            return null;
        }
    }
}
