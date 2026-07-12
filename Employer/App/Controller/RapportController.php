<?php
// App/Controller/RapportController.php

    require_once __DIR__ . '/../Model/Rapport.php';

    class RapportController
    {
        private $rapportModel;

        public function __construct()
        {
            $this->rapportModel = new Rapport();
        }

        // Boite d'envoi : liste des rapports envoyes par l'employer connecte
        public function index()
        {
            session_require_login();
            if (!session_has_access(['employer'])) {
                header('Location: /login');
                exit;
            }

            $user = session_get_user();
            $employer = $this->rapportModel->getCINEmployer($user['Id_user']);

            $rapports = [];
            if ($employer) {
                $rapports = $this->rapportModel->getAllByEmployer($employer['CIN']);
            }

            $succes = null;
            if (isset($_SESSION['flash_succes'])) {
                $succes = $_SESSION['flash_succes'];
                unset($_SESSION['flash_succes']);
            }

            require_once __DIR__ . '/../View/Rapport/Liste.php';
        }

        // Formulaire de redaction, style compose email
        public function creer()
        {
            session_require_login();
            if (!session_has_access(['employer'])) {
                header('Location: /login');
                exit;
            }

            $user = session_get_user();
            $directeur = $this->rapportModel->getDirecteur();
            $erreur = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $objet   = trim($_POST['objet'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');

                if (empty($objet) || empty($contenu)) {
                    $erreur = "Veuillez remplir l'objet et le message.";
                } elseif (!$directeur) {
                    $erreur = "Aucun directeur n'est enregistre dans le systeme.";
                } else {
                    $employer = $this->rapportModel->getCINEmployer($user['Id_user']);

                    if (!$employer) {
                        $erreur = "Votre compte employe est introuvable.";
                    } else {
                        $ok = $this->rapportModel->creer(
                            $employer['CIN'],
                            $directeur['Id_directeur'],
                            $objet,
                            $contenu
                        );

                        if ($ok) {
                            $_SESSION['flash_succes'] = "Rapport envoye avec succes.";
                            header('Location: /rapport');
                            exit;
                        } else {
                            $erreur = "Une erreur est survenue lors de l'envoi. Veuillez reessayer.";
                        }
                    }
                }
            }

            require_once __DIR__ . '/../View/Rapport/Creer.php';
        }

        // Affichage d'un rapport, presente comme un email
        public function voir()
        {
            session_require_login();
            if (!session_has_access(['employer'])) {
                header('Location: /login');
                exit;
            }

            $user = session_get_user();
            $employer = $this->rapportModel->getCINEmployer($user['Id_user']);

            $id_rapport = $_GET['id'] ?? null;

            if (!$id_rapport || !$employer) {
                header('Location: /rapport');
                exit;
            }

            $rapport = $this->rapportModel->getById($id_rapport, $employer['CIN']);

            if (!$rapport) {
                header('Location: /rapport');
                exit;
            }

            require_once __DIR__ . '/../View/Rapport/Voir.php';
        }
    }
?>