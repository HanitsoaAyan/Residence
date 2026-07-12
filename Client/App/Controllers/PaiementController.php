<?php
// App/Controllers/PaiementController.php

class PaiementController 
{
    public function index() 
    {
        require_once __DIR__ . '/../Core/Session.php';
        
        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }
        
        $user = session_get_user();
        if ($user['Section'] !== 'client') {
            header('Location: /home');
            exit;
        }
        
        $id_reservation = $_GET['id_reservation'] ?? null;
        
        if (!$id_reservation) {
            header('Location: /home');
            exit;
        }
        
        require_once __DIR__ . '/../Model/Reservation.php';
        $reservationModel = new Reservation();
        $reservation = $reservationModel->getById($id_reservation);
        
        // Vérifier que la réservation appartient au client
        require_once __DIR__ . '/../Model/Client.php';
        $clientModel = new Client();
        $cin = $clientModel->getCIN($user['Id_user']);
        
        if (!$reservation || $reservation['CIN_client'] !== $cin) {
            header('Location: /home');
            exit;
        }
        
        // Calculer le montant total
        $montant = 0;
        
        // 1. Calculer le montant du logement si présent
        if ($reservation['Id_logement']) {
            $date_arrivee = new DateTime($reservation['Date_arrivee_prevu']);
            $date_depart = new DateTime($reservation['Date_depart_prevu']);
            $nb_jours = $date_arrivee->diff($date_depart)->days;
            
            if ($nb_jours >= 30 && $reservation['Prix_mois']) {
                $montant += ceil($nb_jours / 30) * $reservation['Prix_mois'];
            } elseif ($nb_jours >= 7 && $reservation['Prix_semaine']) {
                $montant += ceil($nb_jours / 7) * $reservation['Prix_semaine'];
            } else {
                $montant += $nb_jours * ($reservation['Prix_jour'] ?? 0);
            }
        }
        
        // 2. Calculer le montant des services associés
        $services = $reservationModel->getServicesByReservation($id_reservation);
        $total_services = 0;
        foreach ($services as $service) {
            $total_services += $service['Prix'] * $service['Quantite'];
        }
        $montant += $total_services;
        
        // Si le montant est 0, on met un montant par défaut pour les services
        if ($montant == 0 && !empty($services)) {
            $montant = $total_services;
        }
        
        require_once __DIR__ . '/../View/Paiement/Paiement.php';
    }
}