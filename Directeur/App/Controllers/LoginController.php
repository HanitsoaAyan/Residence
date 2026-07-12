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

                if ($user && $user['Section'] === 'directeur')
                {
                    header('Location: /directeur/dashboard');
                    exit;
                }

                // Session existante mais invalide pour cette application
                // (ex: session partagee avec un autre projet sur un autre port).
                // On la nettoie pour eviter une boucle de redirection.
                session_destroy_user();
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

            if (!$user)
            {
                $erreur = "Email ou mot de passe incorrect.";
                require_once __DIR__ . '/../View/Login/Login.php';
                return;
            }

            if ($user['Section'] !== 'directeur')
            {
                $erreur = "Cet espace est reserve aux directeurs.";
                require_once __DIR__ . '/../View/Login/Login.php';
                return;
            }

            session_create($user['Id_user']);
            header('Location: /directeur/dashboard');
            exit;
        }

        public function logout()
        {
            session_destroy_user();
            header('Location: /login');
            exit;
        }
    }
?>