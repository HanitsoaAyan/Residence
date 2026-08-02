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
                    f.Id_facture, f.CIN_client, f.Id_paiement,
                    f.Reference, f.Date, f.Montant,
                    u.Nom, u.Prenom, u.Email
                FROM Facture f
                INNER JOIN Client c ON c.CIN = f.CIN_client
                INNER JOIN User u   ON u.Id_user = c.Id_user
                ORDER BY f.Date DESC, f.Id_facture DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getById($id_facture)
        {
            $stmt = $this->pdo->prepare("
                SELECT f.*, u.Nom, u.Prenom, u.Email, c.Numero, c.Adresse
                FROM Facture f
                INNER JOIN Client c ON c.CIN = f.CIN_client
                INNER JOIN User u   ON u.Id_user = c.Id_user
                WHERE f.Id_facture = ?
            ");
            $stmt->execute([$id_facture]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function getStats()
        {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) AS total, COALESCE(SUM(Montant), 0) AS total_montant
                FROM Facture
            ");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }

        public function existePourPaiement($id_paiement)
        {
            $stmt = $this->pdo->prepare("SELECT Id_facture FROM Facture WHERE Id_paiement = ?");
            $stmt->execute([$id_paiement]);
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        }

        private function genererReference()
        {
            $annee = date('Y');
            $stmt = $this->pdo->prepare("SELECT COUNT(*) as nb FROM Facture WHERE YEAR(Date) = ?");
            $stmt->execute([$annee]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $numero = str_pad(($row['nb'] ?? 0) + 1, 6, '0', STR_PAD_LEFT);
            return "FAC-{$annee}-{$numero}";
        }

        public function genererDepuisPaiement($id_paiement)
        {
            if ($this->existePourPaiement($id_paiement)) 
            {
                return false; 
            }

            $stmt = $this->pdo->prepare("
                SELECT p.Id_paiement, p.Montant, p.Statut, r.CIN_client
                FROM Paiement p
                INNER JOIN Reservation r ON r.Id_reservation = p.Id_reservation
                WHERE p.Id_paiement = ?
            ");
            $stmt->execute([$id_paiement]);
            $paiement = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$paiement || strtolower($paiement['Statut']) !== 'payé') 
            {
                return false;
            }

            $reference = $this->genererReference();

            $stmt = $this->pdo->prepare("
                INSERT INTO Facture (CIN_client, Id_paiement, Reference, Date, Montant)
                VALUES (?, ?, ?, CURDATE(), ?)
            ");
            $stmt->execute([$paiement['CIN_client'], $id_paiement, $reference, $paiement['Montant']]);

            return $this->pdo->lastInsertId();
        }
    }
?>