<?php
// App/Controllers/ApiController.php

class ApiController 
{
    public function payer() 
    {
        header('Content-Type: application/json');
        
        require_once __DIR__ . '/../Core/Session.php';
        require_once __DIR__ . '/../Model/Reservation.php';
        require_once __DIR__ . '/../Model/Client.php';
        
        if (!session_is_logged()) {
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            return;
        }
        
        $user = session_get_user();
        if ($user['Section'] !== 'client') {
            echo json_encode(['success' => false, 'message' => 'Accès non autorisé']);
            return;
        }
        
        $id_reservation = $_POST['id_reservation'] ?? null;
        $mode_paiement = $_POST['mode_paiement'] ?? 'carte';
        
        if (!$id_reservation) {
            echo json_encode(['success' => false, 'message' => 'ID réservation manquant']);
            return;
        }
        
        $clientModel = new Client();
        $cin = $clientModel->getCIN($user['Id_user']);
        
        $reservationModel = new Reservation();
        $reservation = $reservationModel->getById($id_reservation);
        
        if (!$reservation || $reservation['CIN_client'] !== $cin) {
            echo json_encode(['success' => false, 'message' => 'Réservation non trouvée']);
            return;
        }
        
        if ($reservation['Statut'] !== 'confirmée') {
            echo json_encode(['success' => false, 'message' => 'Cette réservation doit être confirmée avant paiement']);
            return;
        }
        
        global $pdo;
        try {
            $pdo->beginTransaction();
            
            // Calculer le montant total
            $montant = 0;
            
            // 1. Calculer le montant du logement si présent
            if ($reservation['Id_logement']) {
                $date_arrivee = new DateTime($reservation['Date_arrivee_prevu']);
                $date_depart = new DateTime($reservation['Date_depart_prevu']);
                $nb_jours = $date_arrivee->diff($date_depart)->days;
                
                $stmt = $pdo->prepare("SELECT Prix_jour, Prix_semaine, Prix_mois FROM Logement WHERE Id_logement = ?");
                $stmt->execute([$reservation['Id_logement']]);
                $logement = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($nb_jours >= 30 && $logement['Prix_mois']) {
                    $montant += ceil($nb_jours / 30) * $logement['Prix_mois'];
                } elseif ($nb_jours >= 7 && $logement['Prix_semaine']) {
                    $montant += ceil($nb_jours / 7) * $logement['Prix_semaine'];
                } else {
                    $montant += $nb_jours * ($logement['Prix_jour'] ?? 0);
                }
            }
            
            // 2. Calculer le montant des services associés
            $services = $reservationModel->getServicesByReservation($id_reservation);
            foreach ($services as $service) {
                $montant += $service['Prix'] * $service['Quantite'];
            }
            
            // Créer le paiement
            $stmt = $pdo->prepare("
                INSERT INTO Paiement (Id_reservation, Date, Mode_paiement, Montant, Statut)
                VALUES (?, NOW(), ?, ?, 'payé')
            ");
            $stmt->execute([$id_reservation, $mode_paiement, $montant]);
            
            $pdo->commit();
            
            echo json_encode([
                'success' => true,
                'message' => 'Paiement effectué avec succès',
                'montant' => $montant
            ]);
            
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
}