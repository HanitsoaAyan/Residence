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
            $stmt = $this->pdo->query("
                SELECT 
                    r.*,
                    u.Nom,
                    u.Prenom,
                    u.Email,
                    l.Numero as Logement_numero,
                    l.Type_logement
                FROM Reservation r
                LEFT JOIN Client c ON r.CIN_client = c.CIN
                LEFT JOIN User u ON c.Id_user = u.Id_user
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                ORDER BY r.Date_reservation DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getById($id)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    r.*,
                    u.Nom,
                    u.Prenom,
                    u.Email,
                    l.Numero as Logement_numero,
                    l.Type_logement,
                    l.Superficie,
                    l.Capacite_max
                FROM Reservation r
                LEFT JOIN Client c ON r.CIN_client = c.CIN
                LEFT JOIN User u ON c.Id_user = u.Id_user
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                WHERE r.Id_reservation = ?
            ");
            $stmt->execute([$id]);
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
                    s.Prix,
                    s.Heure_service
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

    public function getStatsComplet()
    {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN Statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN Statut = 'confirmée' THEN 1 ELSE 0 END) as confirmee,
                    SUM(CASE WHEN Statut = 'refusée' THEN 1 ELSE 0 END) as refusee,
                    SUM(CASE WHEN Statut = 'annulée' THEN 1 ELSE 0 END) as annulee,
                    SUM(CASE WHEN Statut = 'terminée' THEN 1 ELSE 0 END) as terminee
                FROM Reservation
            ");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['total' => 0, 'en_attente' => 0, 'confirmee' => 0, 'refusee' => 0, 'annulee' => 0, 'terminee' => 0];
        }
    }
   public function getRecent($limit = 5)
    {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    r.Id_reservation,
                    r.Date_reservation,
                    r.Statut,
                    u.Nom,
                    u.Prenom,
                    l.Numero as Logement_numero
                FROM Reservation r
                LEFT JOIN Client c ON r.CIN_client = c.CIN
                LEFT JOIN User u ON c.Id_user = u.Id_user
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                ORDER BY r.Date_reservation DESC
                LIMIT 5
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur getRecent: " . $e->getMessage());
            return [];
        }
    }

    public function getStats()
    {
        try {
            $stmt = $this->pdo->query("
                SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN Statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
                    SUM(CASE WHEN Statut = 'confirmée' THEN 1 ELSE 0 END) as confirmee,
                    SUM(CASE WHEN Statut = 'refusée' THEN 1 ELSE 0 END) as refusee,
                    SUM(CASE WHEN Statut = 'annulée' THEN 1 ELSE 0 END) as annulee
                FROM Reservation
            ");
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return ['total' => 0, 'en_attente' => 0, 'confirmee' => 0, 'refusee' => 0, 'annulee' => 0];
        }
    }

    public function getByClient($id_user)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    r.*,
                    l.Numero as Logement_numero,
                    l.Type_logement
                FROM Reservation r
                JOIN Client c ON r.CIN_client = c.CIN
                JOIN User u ON c.Id_user = u.Id_user
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                WHERE u.Id_user = ?
                ORDER BY r.Date_reservation DESC
            ");
            $stmt->execute([$id_user]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }
}