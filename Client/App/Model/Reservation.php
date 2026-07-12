<?php
// App/Model/Reservation.php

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

    public function getById($id_reservation)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    r.*,
                    l.Type_logement,
                    l.Numero as Logement_numero,
                    l.Prix_jour,
                    l.Prix_semaine,
                    l.Prix_mois,
                    c.CIN
                FROM Reservation r
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                LEFT JOIN Client c ON r.CIN_client = c.CIN
                WHERE r.Id_reservation = ?
            ");
            $stmt->execute([$id_reservation]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getServicesByReservation($id_reservation)
    {
        try {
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
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getByClient($id_user)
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
                    l.Numero as Logement_numero,
                    l.Type_logement,
                    l.Prix_jour,
                    l.Prix_semaine,
                    l.Prix_mois,
                    (SELECT COUNT(*) FROM Associer a WHERE a.Id_reservation = r.Id_reservation) as nb_services
                FROM Reservation r
                JOIN Client c ON r.CIN_client = c.CIN
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                WHERE c.Id_user = ?
                ORDER BY r.Date_reservation DESC
            ");
            $stmt->execute([$id_user]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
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
                        WHEN 'en_attente' THEN 1
                        WHEN 'confirmée' THEN 2
                        WHEN 'service_uniquement' THEN 3
                        WHEN 'refusée' THEN 4
                        WHEN 'annulée' THEN 5
                        ELSE 6
                    END,
                    r.Date_reservation DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getCIN($id_user)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
            $stmt->execute([$id_user]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $row['CIN'] : null;
        } catch (PDOException $e) {
            return null;
        }
    }
    public function creerPaiement($id_reservation, $mode_paiement, $montant)
    {
        try {
            $stmt = $this->pdo->prepare("
                INSERT INTO Paiement (Id_reservation, Date, Mode_paiement, Montant, Statut)
                VALUES (?, CURDATE(), ?, ?, 'Payé')
            ");
            $stmt->execute([$id_reservation, $mode_paiement, $montant]);
            return $this->pdo->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function getPaiement($id_reservation)
    {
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
}