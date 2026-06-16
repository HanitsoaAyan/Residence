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
            $logement = $this->pdo->prepare("
                SELECT * FROM Logement WHERE Statut = 'Disponible'
            ");
            $logement->execute();

            return $logement->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getLogement($id)
        {
            $obtenir = $this->pdo->prepare("SELECT * FROM Logement WHERE Id_logement = ?");
            $obtenir->execute([$id]);

            return $obtenir->fetch(PDO::FETCH_ASSOC);
        }

        public function getServices()
        {
            $stmt = $this->pdo->prepare("
                SELECT * FROM Service WHERE Statut = 'Disponible'
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getCIN($id_user)
        {
            $cin = $this->pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
            $cin->execute([$id_user]);

            $row = $cin->fetch(PDO::FETCH_ASSOC);

            return $row ? $row['CIN'] : null;
        }

        public function reserverService($cin, $id_service, $date_service, $quantite)
        {
            $stmt = $this->pdo->prepare("SELECT MAX(Id_reservation) as max FROM Reservation");
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $id_reservation = ($row['max'] ?? 0) + 1;

            $stmt = $this->pdo->prepare("
                INSERT INTO Reservation (Id_reservation, CIN_client, Date_reservation, Statut)
                VALUES (?, ?, CURDATE(), 'En attente')
            ");
            $stmt->execute([$id_reservation, $cin]);

            $stmt = $this->pdo->prepare("
                INSERT INTO Associer (Id_reservation, Id_service, Quantite, Date_service)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$id_reservation, $id_service, $quantite, $date_service]);

            return $id_reservation;
        }
    }


?>