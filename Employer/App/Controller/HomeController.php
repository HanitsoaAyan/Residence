<?php
// App/Controller/HomeController.php

class HomeController {
    
    public function index(): void {
        // Vérifier que l'utilisateur est connecté et est un réceptionniste
        session_require_login();
        
        if (!session_has_access(['receptionniste'])) {
            // Si l'utilisateur n'est pas un réceptionniste, le rediriger
            header('Location: /access-denied');
            exit;
        }
        
        // Récupérer les statistiques pour le dashboard
        $stats = $this->getDashboardStats();
        
        // Récupérer les réservations récentes
        $recentReservations = $this->getRecentReservations();
        
        // Charger la vue
        $user = session_get_user();
        require_once APP_ROOT . '/App/View/Home.php';
    }
    
    private function getDashboardStats(): array {
        global $pdo;
        
        try {
            // Nombre total de réservations
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation");
            $totalReservations = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Nombre de réservations en attente
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation WHERE Statut = 'en_attente'");
            $pendingReservations = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Nombre de réservations confirmées
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM Reservation WHERE Statut = 'confirmée'");
            $confirmedReservations = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Revenus totaux (si vous avez une table Paiement)
            $stmt = $pdo->query("SELECT SUM(Montant) as total FROM Paiement WHERE Statut = 'payé'");
            $totalRevenue = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            
            // Nombre de clients
            $stmt = $pdo->query("SELECT COUNT(*) as total FROM User WHERE Section = 'client'");
            $totalClients = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            return [
                'totalReservations' => $totalReservations,
                'pendingReservations' => $pendingReservations,
                'confirmedReservations' => $confirmedReservations,
                'totalRevenue' => $totalRevenue,
                'totalClients' => $totalClients
            ];
            
        } catch (PDOException $e) {
            
            return [
                'totalReservations' => 0,
                'pendingReservations' => 0,
                'confirmedReservations' => 0,
                'totalRevenue' => 0,
                'totalClients' => 0
            ];
        }
    }
    
    private function getRecentReservations(int $limit = 5): array {
        global $pdo;
        
        try {
            $stmt = $pdo->prepare("
                SELECT 
                    r.Id_reservation,
                    r.Date_arrivee,
                    r.Date_depart,
                    r.Statut,
                    u.Nom,
                    u.Prenom,
                    c.Numero as Chambre_numero,
                    c.Type as Chambre_type
                FROM Reservation r
                JOIN User u ON r.Id_user = u.Id_user
                JOIN Chambre c ON r.Id_chambre = c.Id_chambre
                ORDER BY r.Date_reservation DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            return [];
        }
    }
}