<?php
// App/Controller/FactureController.php

require_once __DIR__ . '/../Model/Facture.php';
require_once __DIR__ . '/../Model/Paiement.php';

class FactureController
{
    private $factureModel;
    private $paiementModel;

    public function __construct()
    {
        $this->factureModel = new Facture();
        $this->paiementModel = new Paiement();
    }

    public function index()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $factures = $this->factureModel->getAll();
        $stats = $this->factureModel->getStats();
        $user = session_get_user();

        require_once __DIR__ . '/../View/Facture/Facture.php';
    }

    public function generer()
    {
        header('Content-Type: application/json');
        session_require_login();

        if (!session_has_access(['employer', 'admin'])) {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }

        $id_paiement = $_POST['id_paiement'] ?? null;
        if (!$id_paiement) {
            echo json_encode(['success' => false, 'message' => 'ID paiement manquant']);
            return;
        }

        $result = $this->factureModel->generer($id_paiement);
        echo json_encode($result);
    }

    public function details()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $id_facture = $_GET['id'] ?? null;
        if (!$id_facture) {
            header('Location: /facture');
            exit;
        }

        $facture = $this->factureModel->getById($id_facture);
        if (!$facture) {
            $_SESSION['error'] = 'Facture non trouvée';
            header('Location: /facture');
            exit;
        }

        require_once __DIR__ . '/../View/Facture/Detail.php';
    }

    public function telecharger()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $id_facture = $_GET['id'] ?? null;
        if (!$id_facture) {
            header('Location: /facture');
            exit;
        }

        $facture = $this->factureModel->getById($id_facture);
        if (!$facture || !file_exists($facture['Chemin_fichier'])) {
            $_SESSION['error'] = 'Fichier PDF non trouvé';
            header('Location: /facture');
            exit;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($facture['Chemin_fichier']) . '"');
        readfile($facture['Chemin_fichier']);
        exit;
    }

    public function visualiser()
    {
        session_require_login();
        if (!session_has_access(['employer', 'admin'])) {
            header('Location: /login');
            exit;
        }

        $id_facture = $_GET['id'] ?? null;
        if (!$id_facture) {
            header('Location: /facture');
            exit;
        }

        $facture = $this->factureModel->getById($id_facture);
        if (!$facture || !file_exists($facture['Chemin_fichier'])) {
            $_SESSION['error'] = 'Fichier PDF non trouvé';
            header('Location: /facture');
            exit;
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($facture['Chemin_fichier']) . '"');
        readfile($facture['Chemin_fichier']);
        exit;
    }

    public function renvoyer()
    {
        header('Content-Type: application/json');
        session_require_login();

        if (!session_has_access(['employer', 'admin'])) {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }

        $id_facture = $_POST['id_facture'] ?? null;
        if (!$id_facture) {
            echo json_encode(['success' => false, 'message' => 'ID facture manquant']);
            return;
        }

        $result = $this->factureModel->renvoyer($id_facture);
        echo json_encode($result);
    }
}