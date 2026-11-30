<?php

declare(strict_types=1);

class UserModel extends Model
{

    protected string $table = "user";

    public function getUserByEmail(string $email): array|false|null
    {
        try {
            $request = $this->pdo->prepare("SELECT * FROM user WHERE user_email = ?");
            $request->execute([$email]);
            $result = $request->fetch();
            return $result;
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            return null;
        }
    }

    public function getUserByPseudo(string $email): array|false|null
    {
        try {
            $request = $this->pdo->prepare("SELECT * FROM user WHERE user_pseudo = ?");
            $request->execute([$email]);
            $result = $request->fetch();
            return $result;
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            return null;
        }
    }

    public function addUser(string $email, string $password, string $pseudo): string|false
    {
        try {
            $id = bin2hex(random_bytes(4));

            $request = $this->pdo->prepare("INSERT INTO user (user_id, user_email, user_pswrd, user_pseudo) VALUES (?,?,?,?)");

            $request->execute([$id, $email, $password, $pseudo]);

            return $id;
        } catch (PDOException $e) {
            var_dump($e->getMessage());
            return false;
        }
    }

    public function selectUser(string $email, string $password): array|false|null {}
}
