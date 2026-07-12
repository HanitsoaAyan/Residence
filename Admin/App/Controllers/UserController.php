<?php
    require_once __DIR__ . '/../Model/User.php';

    class UserController
    {
        private $userModel;

        public function __construct()
        {
            $this->userModel = new User();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $filter = $_GET['filter'] ?? 'all';
            $users = $this->userModel->getAll($filter);
            $user = session_get_user();

            require_once __DIR__ . '/../View/User/index.php';
        }

        public function ajouter()
        {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }

            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $section = $_POST['section'] ?? '';
                $cin = trim($_POST['cin'] ?? '');

                if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($section)) 
                {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } 
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
                {
                    $erreur = "Email invalide.";
                } 
                elseif (strlen($password) < 6) 
                {
                    $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
                } 
                else 
                {
                    $result = $this->userModel->create($nom, $prenom, $email, $password, $section, $cin);
                    if ($result) 
                    {
                        $succes = "Utilisateur ajouté avec succès.";
                    } 
                    else 
                    {
                        $erreur = "Erreur lors de l'ajout. Email peut-être déjà utilisé.";
                    }
                }
            }

            require_once __DIR__ . '/../View/User/ajouter.php';
        }

        public function modifier()
        {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }

            $id = $_GET['id'] ?? null;
            if (!$id) {
                header('Location: /admin/users');
                exit;
            }

            $user = $this->userModel->getById($id);
            if (!$user) {
                header('Location: /admin/users');
                exit;
            }

            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $nom = trim($_POST['nom'] ?? '');
                $prenom = trim($_POST['prenom'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $section = $_POST['section'] ?? '';
                $password = $_POST['password'] ?? '';

                if (empty($nom) || empty($prenom) || empty($email) || empty($section)) {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } 
                elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $erreur = "Email invalide.";
                } 
                else {
                    $result = $this->userModel->update($id, $nom, $prenom, $email, $section, $password);
                    if ($result) {
                        $succes = "Utilisateur modifié avec succès.";
                        $user = $this->userModel->getById($id);
                    } 
                    else {
                        $erreur = "Erreur lors de la modification.";
                    }
                }
            }

            require_once __DIR__ . '/../View/User/modifier.php';
        }

        public function supprimer()
        {
            header('Content-Type: application/json');
            session_require_login();

            if (!session_has_access(['admin'])) {
                echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                return;
            }

            $id = $_POST['id'] ?? null;
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'ID manquant']);
                return;
            }

            $user = $this->userModel->getById($id);
            if (!$user) {
                echo json_encode(['success' => false, 'message' => 'Utilisateur non trouvé']);
                return;
            }

            // Empêcher la suppression de l'admin connecté
            $current = session_get_user();
            if ($current['Id_user'] == $id) {
                echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas supprimer votre propre compte']);
                return;
            }

            // Empêcher la suppression des comptes "normaux" (client)
            if ($user['Section'] === 'client') {
                echo json_encode(['success' => false, 'message' => 'Les comptes clients ne peuvent pas être supprimés par l\'admin']);
                return;
            }

            $result = $this->userModel->delete($id);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Utilisateur supprimé']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
            }
        }
    }
?>