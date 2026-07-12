<?php
    class Dashboard
    {
        private $pdo;

        public function __construct()
        {
            $root = dirname(dirname(__DIR__));
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }

        public function getStats()
        {
            $stats = [];

            $stmt = $this->pdo->query("SELECT COALESCE(SUM(Montant), 0) AS total FROM Paiement");
            $stats['revenu_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("
                SELECT COALESCE(SUM(Montant), 0) AS total FROM Paiement
                WHERE MONTH(Date) = MONTH(CURDATE()) AND YEAR(Date) = YEAR(CURDATE())
            ");
            $stats['revenu_mois'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM Logement");
            $stats['logements_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM Logement WHERE Statut = 'Occupé'");
            $stats['logements_occupes'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stats['taux_occupation'] = $stats['logements_total'] > 0
                ? round(($stats['logements_occupes'] / $stats['logements_total']) * 100)
                : 0;

            $stmt = $this->pdo->query("
                SELECT Statut, COUNT(*) AS nb FROM Reservation GROUP BY Statut
            ");
            $stats['reservations_par_statut'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM Reservation");
            $stats['reservations_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("
                SELECT COUNT(*) AS total FROM Reservation WHERE Statut = 'En attente'
            ");
            $stats['reservations_en_attente'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM Client");
            $stats['clients_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM Employer");
            $stats['employes_total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            return $stats;
        }

        public function getEmployes()
        {
            $stmt = $this->pdo->query("
                SELECT e.CIN, e.Poste, e.Salaire, u.Nom, u.Prenom, u.Email,
                    (
                        SELECT MAX(p.Date)
                        FROM Pointage p
                        WHERE p.CIN_employer = e.CIN
                    ) AS Dernier_pointage_date,
                    (
                        SELECT p.Heure_arrivee
                        FROM Pointage p
                        WHERE p.CIN_employer = e.CIN
                        ORDER BY p.Date DESC, p.Heure_arrivee DESC
                        LIMIT 1
                    ) AS Derniere_arrivee,
                    (
                        SELECT p.Heure_depart
                        FROM Pointage p
                        WHERE p.CIN_employer = e.CIN
                        ORDER BY p.Date DESC, p.Heure_arrivee DESC
                        LIMIT 1
                    ) AS Dernier_depart
                FROM Employer e
                JOIN User u ON u.Id_user = e.Id_user
                ORDER BY u.Nom ASC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getReservationsRecentes($limite = 5)
        {
            $stmt = $this->pdo->prepare("
                SELECT r.Id_reservation, r.Date_reservation, r.Statut,
                    u.Nom, u.Prenom, l.Type_logement, l.Numero
                FROM Reservation r
                JOIN Client c ON c.CIN = r.CIN_client
                JOIN User u ON u.Id_user = c.Id_user
                LEFT JOIN Logement l ON l.Id_logement = r.Id_logement
                ORDER BY r.Date_reservation DESC
                LIMIT ?
            ");
            $stmt->bindValue(1, $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
?>