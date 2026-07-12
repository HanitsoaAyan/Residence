<?php
// App/Controller/ReservationController.php

require_once __DIR__ . '/../Model/Reservation.php';

class ReservationController {
    
    private $reservationModel;
    
    public function __construct() {
        $this->reservationModel = new Reservation();
    }
    
    public function index() {
        session_require_login();
        if (!session_has_access(['employer'])) {
            header('Location: /login');
            exit;
        }
        
        // Récupérer toutes les réservations (logements + services)
        $reservations = $this->reservationModel->getAll();
        
        // Récupérer l'utilisateur
        $user = session_get_user();
        
        // Inclure la vue avec les données
        require_once __DIR__ . '/../View/Reservation/Reservation.php';
    }
    
    public function accepter() {
        header('Content-Type: application/json');
        session_require_login();
        
        if (!session_has_access(['employer'])) {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }
        
        $id_reservation = $_POST['id_reservation'] ?? null;
        
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'message' => 'ID réservation manquant']);
            return;
        }
        
        try {
            $result = $this->reservationModel->accepter($id_reservation);
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function refuser() {
        header('Content-Type: application/json');
        session_require_login();
        
        if (!session_has_access(['employer'])) {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }
        
        $id_reservation = $_POST['id_reservation'] ?? null;
        
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'message' => 'ID réservation manquant']);
            return;
        }
        
        try {
            $result = $this->reservationModel->refuser($id_reservation);
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    public function annuler() {
        header('Content-Type: application/json');
        session_require_login();
        
        if (!session_has_access(['employer'])) {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }
        
        $id_reservation = $_POST['id_reservation'] ?? null;
        
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'message' => 'ID réservation manquant']);
            return;
        }
        
        try {
            $result = $this->reservationModel->annuler($id_reservation);
            echo json_encode($result);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}