<?php

class Reserver
{
    private $pdo;

    public function __construct()
    {
        $root = dirname(dirname(__DIR__));
        require_once $root . '/Config.php';
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getLogements()
    {
        $stmt = $this->pdo->prepare("
            SELECT Id_logement, Type_logement, Numero FROM Logement WHERE Statut = 'Disponible'
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLogement($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Logement WHERE Id_logement = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getServices()
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Service WHERE Statut = 'Disponible'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCIN($id_user)
    {
        $stmt = $this->pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
        $stmt->execute([$id_user]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $row['CIN'] : null;
    }

    public function calculerSejour($id_logement, $date_arrivee, $date_depart)
    {
        $logement = $this->getLogement($id_logement);

        $debut = new DateTime($date_arrivee);
        $fin   = new DateTime($date_depart);
        $jours = $debut->diff($fin)->days;

        if ($jours >= 28 && $logement['Prix_mois']) 
        {
            $mois = round($jours / 30);
            return [
                'sejour'     => 'mois',
                'duree'      => $mois,
                'prix_total' => $mois * $logement['Prix_mois'],
            ];
        } 
        elseif ($jours >= 7 && $logement['Prix_semaine']) 
        {
            $semaines = round($jours / 7);
            return [
                'sejour'     => 'semaine',
                'duree'      => $semaines,
                'prix_total' => $semaines * $logement['Prix_semaine'],
            ];
        } else {
            return [
                'sejour'     => 'jour',
                'duree'      => $jours,
                'prix_total' => $jours * $logement['Prix_jour'],
            ];
        }
    }

    public function reserver($cin, $id_logement, $date_arrivee, $date_depart, $nombre_client, $sejour)
    {
        $this->pdo->beginTransaction();

        $stmt = $this->pdo->prepare("SELECT MAX(Id_reservation) as max FROM Reservation FOR UPDATE");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $id = ($row['max'] ?? 0) + 1;

        $stmt = $this->pdo->prepare("
            INSERT INTO Reservation 
            (Id_reservation, CIN_client, Id_logement, Date_reservation, Date_arrivee_prevu, Date_depart_prevu, Nombre_client, Statut)
            VALUES (?, ?, ?, CURDATE(), ?, ?, ?, 'En attente')
        ");
        $stmt->execute([$id, $cin, $id_logement, $date_arrivee, $date_depart, $nombre_client]);

        $this->pdo->commit();
        return $id;
    }

    public function reserverService($cin, $services_quantites, $date_service)
    {
        $this->pdo->beginTransaction();

        $stmt = $this->pdo->prepare("SELECT MAX(Id_reservation) as max FROM Reservation FOR UPDATE");
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $id_reservation = ($row['max'] ?? 0) + 1;

        // Id_logement, Date_arrivee_prevu, Date_depart_prevu et Nombre_client
        // sont explicitement NULL : réservation de service seul, sans logement.
        $stmt = $this->pdo->prepare("
            INSERT INTO Reservation 
            (Id_reservation, CIN_client, Id_logement, Date_reservation, Date_arrivee_prevu, Date_depart_prevu, Nombre_client, Statut)
            VALUES (?, ?, NULL, CURDATE(), NULL, NULL, NULL, 'En attente')
        ");
        $stmt->execute([$id_reservation, $cin]);

        foreach ($services_quantites as $id_service => $quantite) {
            $stmt = $this->pdo->prepare("
                INSERT INTO Associer (Id_reservation, Id_service, Quantite, Date_service)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$id_reservation, $id_service, $quantite, $date_service]);
        }

        $this->pdo->commit();
        return $id_reservation;
    }

    public function associerService($id_reservation, $services_quantites, $date_service)
    {
        foreach ($services_quantites as $id_service => $quantite) {
            $stmt = $this->pdo->prepare("
                INSERT INTO Associer (Id_reservation, Id_service, Quantite, Date_service)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$id_reservation, $id_service, $quantite, $date_service]);
        }
    }

    public function annulerReservation($id_reservation, $cin)
    {
        $stmt = $this->pdo->prepare("
            UPDATE Reservation SET Statut = 'Annulée'
            WHERE Id_reservation = ? AND CIN_client = ?
        ");
        $stmt->execute([$id_reservation, $cin]);
        return $stmt->rowCount() > 0;
    }
}
