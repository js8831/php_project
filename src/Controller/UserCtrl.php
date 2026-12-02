<?php

declare(strict_types=1);

class UserCtrl implements ControllerInterface
{

    private string|null $msgError = null;

    private string|null $msgSuccess = null;

    private UserModel $userModel;
    // a l'instanciation de UserCtrl on instancie auto UserModel grace à cette methode magique (__)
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
        } else if ($action === 'getuser') {
            $this->signIn();
        } else if ($action === 'logout') {
            $this->logout();
        } else {
            header('Location: index.php');
            exit();
        }
    }

    private function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: index.php');
        exit();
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
        $password = filter_input(INPUT_POST, 'password');
        $pseudo = filter_input(INPUT_POST, 'pseudo');

        $email = is_string($email) ? trim($email) : '';
        $pseudo = is_string($pseudo) ? trim($pseudo) : '';
        $password = is_string($password) ? ($password) : '';

        if (empty($email) || empty($password) || empty($pseudo)) {
            $this->msgError = 'Veuillez remplir tous les champs';
        } else {
            $userEmail = $this->userModel->getUserByEmail($email);
            $userPseudo = $this->userModel->getUserByPseudo($pseudo);

            if ($userEmail === null || $userPseudo === null) {
                $this->msgError = "Impossible de vérifier votre compte";
            } else if ($userEmail || $userPseudo) {
                $this->msgError = "Un utilisateur existe déjà avec ce pseudo ou cet email";
            } else {
                $pswrd = password_hash($password, PASSWORD_DEFAULT);
                $userId = $this->userModel->addUser($email, $pswrd, $pseudo);

                var_dump($userId);

                if ($userId !== false) {
                    $_SESSION["user"] = [
                        "id" => $userId,
                        "pseudo" => $pseudo,
                        "isAdmin" => false,
                    ];
                    header("Location: index.php");
                    exit();
                }
                $this->msgError = "Impossible d'ajouter l'utilisateur";
            }
        }
        require_once 'src/view/signup.php';
    }

    private function signIn(): void
    {
        $email = filter_input(INPUT_POST, 'email');
        $password = filter_input(INPUT_POST, 'password');

        $email = is_string($email) ? trim($email) : '';
        $password = is_string($password) ? $password : '';
        if (empty($email) || empty($password)) {
            $this->msgError = 'Veuillez remplir tous les champs';
        } else {

            $user = $this->userModel->getUserByEmail($email);

            if ($user === null) {
                $this->msgError = 'Impossible de verifier votre compte';
            } else if (!$user || !password_verify($password, $user['user_pswrd'])) {
                $this->msgError = "Email ou mot de passe incorrect";
            } else {
                $_SESSION["user"] = [
                    "id" => $user["user_id"],
                    "pseudo" => $user["user_pseudo"],
                    "is_admin" => false,
                ];
                header("Location: index.php?page=movie&action=getallmovies");
                exit();
            }
        }
        require_once 'src/view/signin.php';
    }
}
