<?php

declare(strict_types=1);

class UserModel
{

    private PDO|null $pdo = null;

    public function __construct()
    {
        $this->pdo = new PDO("mysql:host=localhost;dbname=netflux", "root", "");
    }

    public function getUserByEmail(string $email): array|false|null
    {
        return false;
    }
    public function getUserByPseudo(string $pseudo): array|false|null
    {
        return false;
    }
}
