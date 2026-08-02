<?php

    class Reservation 
    {
        
        private $pdo;
        
        public function __construct() 
        {
            $root = dirname(dirname(__DIR__));
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }
        
        public function getAll() 
        {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        r.Id_reservation,
                        r.CIN_client,
                        r.Id_logement,
                        r.Date_reservation,
                        r.Date_arrivee_prevu as Date_arrivee,
                        r.Date_depart_prevu as Date_depart,
                        r.Nombre_client,
                        r.Statut,
                        u.Nom,
                        u.Prenom,
                        u.Email,
                        l.Numero as Logement_numero,
                        l.Type_logement,
                        l.Statut as Logement_statut
                    FROM Reservation r
                    LEFT JOIN Client c ON r.CIN_client = c.CIN
                    LEFT JOIN User u ON c.Id_user = u.Id_user
                    LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                    ORDER BY 
                        CASE r.Statut
                            WHEN 'En attente' THEN 1
                            WHEN 'confirmée' THEN 2
                            WHEN 'service_uniquement' THEN 3
                            WHEN 'refusée' THEN 4
                            WHEN 'annulée' THEN 5
                            ELSE 6
                        END,
                        r.Date_reservation DESC
                ");
                $stmt->execute();
                $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
                return $result ?: [];
            } catch (PDOException $e) {
                error_log("Erreur getAll: " . $e->getMessage());
                return [];
            }
        }

        public function getById($id_reservation) 
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        r.*,
                        u.Nom,
                        u.Prenom,
                        u.Email,
                        c.CIN,
                        c.Numero,
                        c.Adresse,
                        l.Numero as Logement_numero,
                        l.Type_logement,
                        l.Prix_jour,
                        l.Prix_semaine,
                        l.Prix_mois
                    FROM Reservation r
                    JOIN Client c ON r.CIN_client = c.CIN
                    JOIN User u ON c.Id_user = u.Id_user
                    LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                    WHERE r.Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return null;
            }
        }

        public function getAllForPaiement() 
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        r.Id_reservation,
                        r.CIN_client,
                        r.Statut,
                        u.Nom,
                        u.Prenom,
                        u.Email,
                        l.Numero as Logement_numero,
                        l.Type_logement,
                        l.Prix_jour,
                        l.Prix_semaine,
                        l.Prix_mois
                    FROM Reservation r
                    JOIN Client c ON r.CIN_client = c.CIN
                    JOIN User u ON c.Id_user = u.Id_user
                    LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                    WHERE r.Statut IN ('confirmée', 'En attente')
                    ORDER BY r.Date_reservation DESC
                ");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return [];
            }
        }

        public function getServicesByReservation($id_reservation) 
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        a.Id_service,
                        a.Quantite,
                        a.Date_service,
                        s.Nom,
                        s.Prix
                    FROM Associer a
                    JOIN Service s ON a.Id_service = s.Id_service
                    WHERE a.Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return [];
            }
        }

        public function accepter($id_reservation) 
        {
            try 
            {
                $this->pdo->beginTransaction();
                
                $stmt = $this->pdo->prepare("
                    SELECT Id_logement FROM Reservation WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$reservation) {
                    throw new Exception('Réservation non trouvée');
                }
                
                if ($reservation['Id_logement']) 
                {
                    $stmt = $this->pdo->prepare("
                        SELECT Statut FROM Logement WHERE Id_logement = ?
                    ");
                    $stmt->execute([$reservation['Id_logement']]);
                    $logement = $stmt->fetch(PDO::FETCH_ASSOC);
                    
                    if ($logement && $logement['Statut'] !== 'Disponible') {
                        throw new Exception('Ce logement n\'est plus disponible');
                    }
                    
                    $stmt = $this->pdo->prepare("
                        UPDATE Logement SET Statut = 'Occupé' WHERE Id_logement = ?
                    ");
                    $stmt->execute([$reservation['Id_logement']]);
                }
                
                $stmt = $this->pdo->prepare("
                    UPDATE Reservation SET Statut = 'confirmée' WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                
                $this->pdo->commit();
                
                return ['success' => true, 'message' => 'Réservation acceptée avec succès'];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function refuser($id_reservation) {
            try {
                $stmt = $this->pdo->prepare("
                    UPDATE Reservation SET Statut = 'refusée' WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                return ['success' => true, 'message' => 'Réservation refusée'];
            } catch (Exception $e) {
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function annuler($id_reservation) {
            try {
                $this->pdo->beginTransaction();
                
                $stmt = $this->pdo->prepare("
                    SELECT Id_logement FROM Reservation WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $stmt = $this->pdo->prepare("
                    UPDATE Reservation SET Statut = 'annulée' WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                
                if ($reservation && $reservation['Id_logement']) {
                    $stmt = $this->pdo->prepare("
                        UPDATE Logement SET Statut = 'Disponible' WHERE Id_logement = ?
                    ");
                    $stmt->execute([$reservation['Id_logement']]);
                }
                
                $this->pdo->commit();
                return ['success' => true, 'message' => 'Réservation annulée avec succès'];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function getPaiement($id_reservation) {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT * FROM Paiement WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return null;
            }
        }

        public function terminer($id_reservation) {
            try {
                $this->pdo->beginTransaction();
                
                $stmt = $this->pdo->prepare("
                    SELECT p.Id_paiement
                    FROM Paiement p
                    JOIN Facture f ON f.Id_paiement = p.Id_paiement
                    WHERE p.Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                $facture = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (!$facture) {
                    throw new Exception('Veuillez générer la facture avant de terminer');
                }
                
                $stmt = $this->pdo->prepare("
                    SELECT Id_logement FROM Reservation WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $stmt = $this->pdo->prepare("
                    UPDATE Reservation SET Statut = 'terminée' WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                
                if ($reservation && $reservation['Id_logement']) {
                    $stmt = $this->pdo->prepare("
                        UPDATE Logement SET Statut = 'Disponible' WHERE Id_logement = ?
                    ");
                    $stmt->execute([$reservation['Id_logement']]);
                }
                
                $this->pdo->commit();
                return ['success' => true, 'message' => 'Réservation terminée avec succès'];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }
?>