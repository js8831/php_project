<?php

declare(strict_types=1);

class UserCtrl
{

    private string|null $msgError = null;

    private string|null $msgSuccess = null;

    private UserModel $userModel;
    // a l'instanciation de UserCtrl on instancie auto UserModel
    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function manage(): void
    {
        $action = filter_input(INPUT_GET, "action");
        if ($action === "signin") {
            $this->showSignIn();
        } else if ($action === 'signup') {
            $this->showSignUp();
        } else if ($action === 'adduser') {
            $this->signUp();
        } else {
            header('Location: index.php');
            exit();
        }
    }
    private function showSignIn(): void
    {
        require_once 'src/view/signin.php';
    }
    private function showSignUp(): void
    {
        require_once 'src/view/signup.php';
    }
    private function signUp(): void
    {
        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'pswrd');
        $pseudo = filter_input(INPUT_POST, 'pseudo');

        $email = is_string($email) ? trim($email) : '';
        $pseudo = is_string($pseudo) ? trim($pseudo) : '';
        $password = is_string($password) ? ($password) : '';

        if (empty($email) || empty($password) || empty($pseudo)) {
            $this->msgError('Veuillez remplir tous les champs');
        }
    }
}
