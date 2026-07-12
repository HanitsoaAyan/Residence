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
            try {
                $stmt = $this->pdo->query("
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
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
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
                return null;
            }
        }

        public function getByReservation($id_reservation)
        {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT * FROM Paiement 
                    WHERE Id_reservation = ?
                    ORDER BY Date DESC
                ");
                $stmt->execute([$id_reservation]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }

        public function create($data)
        {
            try {
                $this->pdo->beginTransaction();

                $reference = 'PAY-' . date('Y') . '-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);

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
                    $data['statut'] ?? 'Payé',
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

        public function updateStatut($id_paiement, $statut, $commentaire = null)
        {
            try {
                $this->pdo->beginTransaction();

                $stmt = $this->pdo->prepare("
                    UPDATE Paiement 
                    SET Statut = ?, Date_modification = NOW() 
                    WHERE Id_paiement = ?
                ");
                $stmt->execute([$statut, $id_paiement]);

                $this->pdo->commit();

                return ['success' => true];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }

        public function delete($id_paiement)
        {
            try {
                $paiement = $this->getById($id_paiement);
                if (!$paiement) {
                    return ['success' => false, 'message' => 'Paiement non trouvé'];
                }

                if (!in_array($paiement['Statut'], ['En attente', 'Annulé'])) {
                    return ['success' => false, 'message' => 'Ce paiement ne peut pas être supprimé car il est ' . $paiement['Statut']];
                }

                $this->pdo->beginTransaction();

                $stmt = $this->pdo->prepare("DELETE FROM Paiement WHERE Id_paiement = ?");
                $stmt->execute([$id_paiement]);

                $this->pdo->commit();

                return ['success' => true];
            } catch (Exception $e) {
                $this->pdo->rollBack();
                return ['success' => false, 'message' => $e->getMessage()];
            }
        }
    }
?>