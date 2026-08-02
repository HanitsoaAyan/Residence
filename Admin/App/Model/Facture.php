<?php
class Facture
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
        $stmt = $this->pdo->prepare("
            SELECT 
                f.Id_facture,
                f.Reference,
                f.Date,
                f.Montant,
                f.CIN_client,
                f.Id_paiement,
                u.Nom,
                u.Prenom,
                u.Email,
                p.Mode_paiement,
                p.Id_reservation
            FROM Facture f
            LEFT JOIN Client c ON c.CIN = f.CIN_client
            LEFT JOIN User u ON u.Id_user = c.Id_user
            LEFT JOIN Paiement p ON p.Id_paiement = f.Id_paiement
            ORDER BY f.Date DESC, f.Id_facture DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                f.*,
                u.Nom, u.Prenom, u.Email,
                c.Numero, c.Adresse,
                p.Mode_paiement, p.Id_reservation,
                r.Date_arrivee_prevu, r.Date_depart_prevu, r.Nombre_client,
                l.Type_logement, l.Numero AS Logement_numero
            FROM Facture f
            LEFT JOIN Client c ON c.CIN = f.CIN_client
            LEFT JOIN User u ON u.Id_user = c.Id_user
            LEFT JOIN Paiement p ON p.Id_paiement = f.Id_paiement
            LEFT JOIN Reservation r ON r.Id_reservation = p.Id_reservation
            LEFT JOIN Logement l ON l.Id_logement = r.Id_logement
            WHERE f.Id_facture = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function countAll()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM Facture");
        return (int) $stmt->fetchColumn();
    }

    public function totalMontant()
    {
        $stmt = $this->pdo->query("SELECT COALESCE(SUM(Montant), 0) FROM Facture");
        return (float) $stmt->fetchColumn();
    }
}
?>