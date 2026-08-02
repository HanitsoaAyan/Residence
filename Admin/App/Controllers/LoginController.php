<?php
    require_once __DIR__ . '/../Model/Login.php';
    require_once __DIR__ . '/../Core/Session.php';

    class LoginController
    {
        private $model;

        public function __construct()
        {
            $this->model = new Login();
        }

        public function index()
        {
           if (session_is_logged()) 
            {
                $user = session_get_user();
                $this->redirigerSelonSection($user['Section']);
            }

            $erreur = null;
            if (($_GET['erreur'] ?? '') === 'acces_refuse') {
                $erreur = "Ce portail est réservé aux administrateurs.";
            }

            require_once __DIR__ . '/../View/Login/Login.php';
        }

        public function authenticate()
        {
            $erreur = null;

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
            {
                header('Location: /login');
                exit;
            }

            $email = trim($_POST['email'] ?? '');
            $pwd   = $_POST['password'] ?? '';

            if (empty($email) || empty($pwd)) 
            {
                $erreur = "Veuillez remplir tous les champs.";
                require_once __DIR__ . '/../View/Login/Login.php';
                return;
            }

            $user = $this->model->signin($email, $pwd);

            if ($user) 
            {
                session_create($user['Id_user']);
                $this->redirigerSelonSection($user['Section']);
            } 
            else 
            {
                $erreur = "Email ou mot de passe incorrect.";
                require_once __DIR__ . '/../View/Login/Login.php';
            }
        }

        public function logout()
        {
            session_destroy_user();
            header('Location: /login');
            exit;
        }
        private function redirigerSelonSection($section)
        {
            if ($section === 'admin') 
            {
                header('Location: /admin/dashboard');
                exit;
            }

            session_destroy_user();
            header('Location: /login?erreur=acces_refuse');
            exit;
        }
    }
?>