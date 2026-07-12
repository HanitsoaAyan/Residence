<?php
// App/Controllers/LoginController.php

require_once __DIR__ . '/../Model/Login.php';
require_once __DIR__ . '/../Core/Session.php';  // ← Seulement Session.php

class LoginController
{
    private $model;

    public function __construct()
    {
        $this->model = new Login();
    }

    public function signin()
    {
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['mdp'] ?? '';

            if (empty($email) || empty($password)) {
                $erreur = "Veuillez remplir tous les champs.";
            } else {
                $user = $this->model->signin($email, $password);
                if ($user) {
                    session_create($user['Id_user']);
                    header('Location: /home');
                    exit;
                } else {
                    $erreur = "Email ou mot de passe incorrect.";
                }
            }
        }

        require_once __DIR__ . '/../View/Login/Login.php';
    }

    public function register()
    {
        $erreur = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom      = trim($_POST['nom'] ?? '');
            $prenom   = trim($_POST['prenom'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm'] ?? '';
            $section  = $_POST['section'] ?? '';
            $cin      = trim($_POST['cin'] ?? '');
            $numero   = $_POST['numero'] ?? null;
            $adresse  = $_POST['adresse'] ?? null;
            $poste    = $_POST['poste'] ?? null;

            if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($section) || empty($cin)) {
                $erreur = "Veuillez remplir tous les champs obligatoires.";
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erreur = "L'adresse email n'est pas valide.";
            } elseif (strlen($password) < 6) {
                $erreur = "Le mot de passe doit contenir au moins 6 caractères.";
            } elseif ($password !== $confirm) {
                $erreur = "Les mots de passe ne correspondent pas.";
            } else {
                $id_user = $this->model->register($nom, $prenom, $email, $password, $section, $cin, $numero, $adresse, $poste);
                if ($id_user) {
                    session_create($id_user);
                    header('Location: /home');
                    exit;
                } else {
                    $erreur = "Cet email est déjà utilisé ou une erreur est survenue.";
                }
            }
        }

        require_once __DIR__ . '/../View/Login/Login.php';
    }

    public function logout()
    {
        session_destroy_user();
        header('Location: /login');
        exit;
    }
}