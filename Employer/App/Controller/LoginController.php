<?php
// App/Controller/LoginController.php

require_once __DIR__ . '/../Model/Login.php';
require_once __DIR__ . '/../Core/Session.php';

class LoginController
{
    private $loginModel;

    public function __construct()
    {
        $this->loginModel = new Login();
    }

    public function index()
    {
        if (session_is_logged()) {
            header('Location: /home');
            exit;
        }
        require_once __DIR__ . '/../View/Login/Login.php';
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }

        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = 'Veuillez remplir tous les champs.';
            require_once __DIR__ . '/../View/Login/Login.php';
            return;
        }

        $user = $this->loginModel->authenticate($email, $password);

        if ($user) {
            session_create($user['Id_user']);
            header('Location: /home');
            exit;
        } else {
            $error = 'Email ou mot de passe incorrect.';
            require_once __DIR__ . '/../View/Login/Login.php';
        }
    }

    public function logout()
    {
        session_destroy_user();
        header('Location: /login');
        exit;
    }
}