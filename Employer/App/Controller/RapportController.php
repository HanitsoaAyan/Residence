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

        // Étape 1 : choisir son nom dans la liste
        public function selection()
        {
            $employers = $this->rapportModel->getAllEmployers();
            $erreur = null;
            require_once __DIR__ . '/../View/Rapport/Selection.php';
        }

        public function choisir()
        {
            $cin = $_POST['cin'] ?? '';
            if (empty($cin)) {
                header('Location: /rapport/selection');
                exit;
            }
            $_SESSION['rapport_cin_employer'] = $cin;
            header('Location: /rapport');
            exit;
        }

        private function getCinConnecte()
        {
            return $_SESSION['rapport_cin_employer'] ?? null;
        }

        public function index()
        {
            $cin = $this->getCinConnecte();
            if (!$cin) {
                header('Location: /rapport/selection');
                exit;
            }

            $employer = $this->rapportModel->getEmployerByCIN($cin);
            if (!$employer) {
                header('Location: /rapport/selection');
                exit;
            }

            $rapports = $this->rapportModel->getAllByEmployer($cin);

            $succes = null;
            if (isset($_SESSION['flash_succes'])) {
                $succes = $_SESSION['flash_succes'];
                unset($_SESSION['flash_succes']);
            }

            require_once __DIR__ . '/../View/Rapport/Liste.php';
        }

        public function creer()
        {
            $cin = $this->getCinConnecte();
            if (!$cin) {
                header('Location: /rapport/selection');
                exit;
            }

            $employer = $this->rapportModel->getEmployerByCIN($cin);
            $directeur = $this->rapportModel->getDirecteur();
            $erreur = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $objet   = trim($_POST['objet'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');

                if (empty($objet) || empty($contenu)) {
                    $erreur = "Veuillez remplir l'objet et le message.";
                } elseif (!$directeur) {
                    $erreur = "Aucun directeur n'est enregistré dans le système.";
                } else {
                    $ok = $this->rapportModel->creer($cin, $directeur['Id_directeur'], $objet, $contenu);

                    if ($ok) {
                        $_SESSION['flash_succes'] = "Rapport envoyé avec succès.";
                        header('Location: /rapport');
                        exit;
                    } else {
                        $erreur = "Une erreur est survenue lors de l'envoi. Veuillez réessayer.";
                    }
                }
            }

            require_once __DIR__ . '/../View/Rapport/Creer.php';
        }

        public function voir()
        {
            $cin = $this->getCinConnecte();
            if (!$cin) {
                header('Location: /rapport/selection');
                exit;
            }

            $id_rapport = $_GET['id'] ?? null;
            if (!$id_rapport) {
                header('Location: /rapport');
                exit;
            }

            $rapport = $this->rapportModel->getById($id_rapport, $cin);
            if (!$rapport) {
                header('Location: /rapport');
                exit;
            }

            require_once __DIR__ . '/../View/Rapport/Voir.php';
        }

        public function changerEmployer()
        {
            unset($_SESSION['rapport_cin_employer']);
            header('Location: /rapport/selection');
            exit;
        }
    }
?>