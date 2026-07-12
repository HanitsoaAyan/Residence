<?php
class ReservationStatusController
{
    public function verifier()
    {
        header('Content-Type: application/json');
        require_once __DIR__ . '/../Core/Session.php';

        if (!session_is_logged()) {
            echo json_encode(['error' => 'not_logged']);
            exit;
        }

        $user = session_get_user();
        require_once __DIR__ . '/../Model/Client.php';
        $clientModel = new Client();
        $cin = $clientModel->getCIN($user['Id_user']);

        if (!$cin) {
            echo json_encode(['error' => 'no_client']);
            exit;
        }

        require_once __DIR__ . '/../Model/Reservation.php';
        $reservationModel = new Reservation();

        $root = dirname(__DIR__, 2);
        require_once $root . '/Config.php';
        global $pdo;

        $stmt = $pdo->prepare("SELECT Id_reservation, Statut FROM Reservation WHERE CIN_client = ?");
        $stmt->execute([$cin]);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }
}