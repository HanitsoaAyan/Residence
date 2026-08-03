<?php
    class Paiement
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
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        p.*,
                        r.Id_reservation,
                        u.Nom,
                        u.Prenom,
                        u.Email,
                        l.Numero as Logement_numero,
                        l.Type_logement,
                        f.Id_facture,
                        f.Reference as Facture_reference
                    FROM Paiement p
                    JOIN Reservation r ON p.Id_reservation = r.Id_reservation
                    JOIN Client c ON r.CIN_client = c.CIN
                    JOIN User u ON c.Id_user = u.Id_user
                    LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                    LEFT JOIN Facture f ON f.Id_paiement = p.Id_paiement
                    ORDER BY p.Date DESC
                ");
                $stmt->execute();
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                error_log("ERREUR Paiement::getAll() -> " . $e->getMessage());
                return [];
            }
        }

        public function getById($id_paiement)
        {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        p.*,
                        r.Id_reservation,
                        r.Date_arrivee_prevu,
                        r.Date_depart_prevu,
                        r.Nombre_client,
                        u.Nom,
                        u.Prenom,
                        u.Email,
                        c.CIN,
                        c.Numero,
                        c.Adresse,
                        l.Numero as Logement_numero,
                        l.Type_logement
                    FROM Paiement p
                    JOIN Reservation r ON p.Id_reservation = r.Id_reservation
                    JOIN Client c ON r.CIN_client = c.CIN
                    JOIN User u ON c.Id_user = u.Id_user
                    LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                    WHERE p.Id_paiement = ?
                ");
                $stmt->execute([$id_paiement]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("ERREUR Paiement::getById() -> " . $e->getMessage());
                return null;
            }
        }

        public function getByReservation($id_reservation)
        {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT * FROM Paiement WHERE Id_reservation = ?
                ");
                $stmt->execute([$id_reservation]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                error_log("ERREUR Paiement::getByReservation() -> " . $e->getMessage());
                return [];
            }
        }

        public function create($data)
        {
            try {
                $this->pdo->beginTransaction();

                $reference = 'PAY-' . date('Y') . '-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);

                // Toujours "En attente" par défaut (sauf si le formulaire envoie autre chose)
                $statut = $data['statut'] ?? 'En attente';
                if ($statut === '' || $statut === null) {
                    $statut = 'En attente';
                }

                $stmt = $this->pdo->prepare("
                    INSERT INTO Paiement (
                        Id_reservation,
                        Date,
                        Mode_paiement,
                        Montant,
                        Statut,
                        Reference,
                        Commentaire
                    ) VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $data['id_reservation'],
                    $data['date'] ?? date('Y-m-d'),
                    $data['mode_paiement'],
                    $data['montant'],
                    $statut,
                    $reference,
                    $data['commentaire'] ?? null
                ]);

                $id_paiement = $this->pdo->lastInsertId();

                $this->pdo->commit();

                return [
                    'success' => true,
                    'id_paiement' => $id_paiement,
                    'reference' => $reference
                ];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function confirmer($id_paiement)
        {
            try {
                // Accepte toutes les variantes de "en attente"
                $stmt = $this->pdo->prepare("
                    UPDATE Paiement
                    SET Statut = 'Payé'
                    WHERE Id_paiement = ?
                    AND (
                        LOWER(REPLACE(REPLACE(REPLACE(Statut, 'é', 'e'), 'É', 'e'), '_', ' ')) LIKE '%attente%'
                        OR LOWER(Statut) IN ('en attente', 'en_attente', 'enattente')
                    )
                    AND LOWER(Statut) NOT LIKE '%pay%'
                ");
                $stmt->execute([$id_paiement]);
                return $stmt->rowCount() > 0;
            } catch (PDOException $e) {
                error_log('Paiement::confirmer -> ' . $e->getMessage());
                return false;
            }
        }
    }
?>