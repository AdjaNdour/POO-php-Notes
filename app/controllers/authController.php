<?php

require_once PATHBASE . "/app/core/Controller.php";
require_once PATHBASE . "/app/models/userModel.php";

class AuthController extends Controller
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
           
            $email = $_POST["email"] ?? "";
            $password = $_POST["password"] ?? "";

            $user = $this->userModel->findUserByEmail($email);

            if (!empty($user) && password_verify($password, $user["password"])) {
                SessionManager::saveData(KEY_USERCONNECT, $user);
                $this->redirectToRoute('notes');
            } else {
                $error = "Adresse email ou mot de passe incorrect.";
            }
        }
        $this->renderView('auth/login', [
            'error' => $error
        ]);
    }

    public function logout(): void
    {
        SessionManager::removeData(KEY_USERCONNECT);
        $this->redirectToRoute('login');
    }
}
