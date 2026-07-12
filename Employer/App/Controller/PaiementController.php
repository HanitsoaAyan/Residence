<?php
// App/Controller/PaiementController.php

require_once __DIR__ . '/../Model/Paiement.php';
require_once __DIR__ . '/../Model/Reservation.php';

class PaiementController
{
    private $paiementModel;
    private $reservationModel;

    public function __construct()
    {
        $this->paiementModel = new Paiement();
        $this->reservationModel = new Reservation();
    }

    public function index()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        // S'assurer que $paiements est toujours un tableau
        $paiements = $this->paiementModel->getAll();
        if ($paiements === null) {
            $paiements = [];
        }
        
        $user = session_get_user();

        require_once __DIR__ . '/../View/Paiement/Paiement.php';
    }

    public function ajouter()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $reservations = $this->reservationModel->getAllForPaiement();
        if ($reservations === null) {
            $reservations = [];
        }
        
        $user = session_get_user();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'id_reservation' => $_POST['id_reservation'] ?? null,
                'date' => $_POST['date'] ?? date('Y-m-d'),
                'mode_paiement' => $_POST['mode_paiement'] ?? 'carte',
                'montant' => $_POST['montant'] ?? 0,
                'statut' => $_POST['statut'] ?? 'Payé',
                'commentaire' => $_POST['commentaire'] ?? null
            ];

            if (empty($data['id_reservation']) || empty($data['montant'])) {
                $_SESSION['error'] = 'Veuillez remplir tous les champs obligatoires';
            } else {
                $result = $this->paiementModel->create($data);
                if ($result['success']) {
                    $_SESSION['success'] = 'Paiement créé avec succès. Référence: ' . $result['reference'];
                    header('Location: /paiement');
                    exit;
                } else {
                    $_SESSION['error'] = $result['message'];
                }
            }
        }

        require_once __DIR__ . '/../View/Paiement/Ajouter.php';
    }

    public function details()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $id_paiement = $_GET['id'] ?? null;
        if (!$id_paiement) {
            header('Location: /paiement');
            exit;
        }

        $paiement = $this->paiementModel->getById($id_paiement);
        if (!$paiement) {
            $_SESSION['error'] = 'Paiement non trouvé';
            header('Location: /paiement');
            exit;
        }

        require_once __DIR__ . '/../View/Paiement/Detail.php';
    }
}