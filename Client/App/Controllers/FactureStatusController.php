<?php
class FactureStatusController
{
    public function verifier()
    {
        header('Content-Type: application/json; charset=utf-8');
        require_once __DIR__ . '/../Core/Session.php';

        if (!session_is_logged()) {
            echo json_encode(['error' => 'not_logged']);
            exit;
        }

        $user = session_get_user();
        $root = dirname(__DIR__, 2);
        require_once $root . '/Config.php';
        global $pdo;

        $stmt = $pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
        $stmt->execute([$user['Id_user']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $cin = $row['CIN'] ?? null;

        if (!$cin) {
            echo json_encode(['error' => 'no_client']);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT 
                f.Id_facture,
                f.Reference,
                f.Date,
                f.Montant,
                p.Mode_paiement,
                p.Id_reservation
            FROM Facture f
            LEFT JOIN Paiement p ON p.Id_paiement = f.Id_paiement
            WHERE f.CIN_client = ?
            ORDER BY f.Date DESC, f.Id_facture DESC
        ");
        $stmt->execute([$cin]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    public function detail()
    {
        header('Content-Type: application/json; charset=utf-8');
        require_once __DIR__ . '/../Core/Session.php';

        if (!session_is_logged()) {
            echo json_encode(['error' => 'not_logged']);
            exit;
        }

        $user = session_get_user();
        $root = dirname(__DIR__, 2);
        require_once $root . '/Config.php';
        global $pdo;

        $stmt = $pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
        $stmt->execute([$user['Id_user']]);
        $cin = $stmt->fetch(PDO::FETCH_ASSOC)['CIN'] ?? null;

        if (!$cin) {
            echo json_encode(['error' => 'no_client']);
            exit;
        }

        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode(['error' => 'missing_id']);
            exit;
        }

        $stmt = $pdo->prepare("
            SELECT 
                f.Id_facture, f.Reference, f.Date, f.Montant, f.CIN_client,
                p.Mode_paiement, p.Id_reservation, p.Date AS Date_paiement,
                r.Date_arrivee_prevu, r.Date_depart_prevu, r.Nombre_client,
                u.Nom, u.Prenom, u.Email,
                c.Numero, c.Adresse,
                l.Type_logement, l.Numero AS Logement_numero
            FROM Facture f
            LEFT JOIN Paiement p ON p.Id_paiement = f.Id_paiement
            LEFT JOIN Reservation r ON r.Id_reservation = p.Id_reservation
            LEFT JOIN Client c ON c.CIN = f.CIN_client
            LEFT JOIN User u ON u.Id_user = c.Id_user
            LEFT JOIN Logement l ON l.Id_logement = r.Id_logement
            WHERE f.Id_facture = ? AND f.CIN_client = ?
        ");
        $stmt->execute([$id, $cin]);
        $facture = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$facture) {
            echo json_encode(['error' => 'not_found']);
            exit;
        }

        $services = [];
        if (!empty($facture['Id_reservation'])) {
            $stmt = $pdo->prepare("
                SELECT s.Nom, a.Quantite, s.Prix, a.Date_service
                FROM Associer a
                INNER JOIN Service s ON s.Id_service = a.Id_service
                WHERE a.Id_reservation = ?
            ");
            $stmt->execute([$facture['Id_reservation']]);
            $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $facture['services'] = $services;
        echo json_encode($facture);
        exit;
    }
}
?>