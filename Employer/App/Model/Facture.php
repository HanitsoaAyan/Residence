<?php
// App/Model/Facture.php

require_once __DIR__ . '/../Core/PDFGenerator.php';
require_once __DIR__ . '/../Core/MailSender.php';

class Facture
{
    private $pdo;
    private $pdfGenerator;
    private $mailSender;

    public function __construct()
    {
        $root = dirname(dirname(__DIR__));
        require_once $root . '/Config.php';
        global $pdo;
        $this->pdo = $pdo;
        $this->pdfGenerator = new PDFGenerator();
        $this->mailSender = new MailSender();
    }

    public function getAll()
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    f.*,
                    u.Nom,
                    u.Prenom,
                    u.Email,
                    r.Id_reservation,
                    p.Montant as Montant_paiement,
                    p.Mode_paiement,
                    p.Date as Date_paiement,
                    p.Reference as Paiement_reference
                FROM Facture f
                JOIN Paiement p ON f.Id_paiement = p.Id_paiement
                JOIN Reservation r ON p.Id_reservation = r.Id_reservation
                JOIN Client c ON r.CIN_client = c.CIN
                JOIN User u ON c.Id_user = u.Id_user
                ORDER BY f.Date DESC
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    public function getById($id_facture)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT 
                    f.*,
                    u.Nom,
                    u.Prenom,
                    u.Email,
                    u.Section,
                    c.CIN,
                    c.Numero,
                    c.Adresse,
                    r.Id_reservation,
                    r.Date_arrivee_prevu,
                    r.Date_depart_prevu,
                    r.Nombre_client,
                    p.Montant as Montant_paiement,
                    p.Mode_paiement,
                    p.Date as Date_paiement,
                    p.Reference as Paiement_reference,
                    l.Numero as Logement_numero,
                    l.Type_logement
                FROM Facture f
                JOIN Paiement p ON f.Id_paiement = p.Id_paiement
                JOIN Reservation r ON p.Id_reservation = r.Id_reservation
                JOIN Client c ON r.CIN_client = c.CIN
                JOIN User u ON c.Id_user = u.Id_user
                LEFT JOIN Logement l ON r.Id_logement = l.Id_logement
                WHERE f.Id_facture = ?
            ");
            $stmt->execute([$id_facture]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getByPaiement($id_paiement)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT * FROM Facture WHERE Id_paiement = ?
            ");
            $stmt->execute([$id_paiement]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    public function generer($id_paiement)
    {
        try {
            $this->pdo->beginTransaction();

            // Vérifier si le paiement existe
            $stmt = $this->pdo->prepare("
                SELECT * FROM Paiement WHERE Id_paiement = ?
            ");
            $stmt->execute([$id_paiement]);
            $paiement = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$paiement) {
                throw new Exception('Paiement non trouvé');
            }

            // Vérifier si une facture existe déjà
            $stmt = $this->pdo->prepare("SELECT * FROM Facture WHERE Id_paiement = ?");
            $stmt->execute([$id_paiement]);
            if ($stmt->fetch()) {
                throw new Exception('Une facture existe déjà pour ce paiement');
            }

            // Récupérer les détails complets
            $details = $this->getDetailsPaiement($id_paiement);
            if (!$details) {
                throw new Exception('Impossible de récupérer les détails du paiement');
            }

            // Générer la référence
            $reference = 'FACT-' . date('Y') . '-' . str_pad($id_paiement, 6, '0', STR_PAD_LEFT);

            // Générer le PDF
            $pdf_path = $this->pdfGenerator->genererFacture($details, $reference);

            // Insérer la facture
            $stmt = $this->pdo->prepare("
                INSERT INTO Facture (
                    CIN_client,
                    Id_paiement,
                    Reference,
                    Date,
                    Montant,
                    Chemin_fichier,
                    Envoye,
                    Statut_envoi
                ) VALUES (?, ?, ?, NOW(), ?, ?, 0, 'en_attente')
            ");
            $stmt->execute([
                $details['CIN'],
                $id_paiement,
                $reference,
                $details['Montant'],
                $pdf_path
            ]);

            $id_facture = $this->pdo->lastInsertId();

            // Envoyer la facture par email
            $email_sent = $this->envoyerFacture($id_facture, $details);

            $this->pdo->commit();

            return [
                'success' => true,
                'id_facture' => $id_facture,
                'reference' => $reference,
                'pdf_path' => $pdf_path,
                'email_sent' => $email_sent,
                'message' => 'Facture générée avec succès' . ($email_sent ? ' et envoyée par email' : '')
            ];
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    private function getDetailsPaiement($id_paiement)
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

    private function envoyerFacture($id_facture, $details)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM Facture WHERE Id_facture = ?");
            $stmt->execute([$id_facture]);
            $facture = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$facture || !file_exists($facture['Chemin_fichier'])) {
                return false;
            }

            $envoye = $this->mailSender->envoyerFacture($details, $facture);

            $stmt = $this->pdo->prepare("
                UPDATE Facture 
                SET Envoye = ?,
                    Statut_envoi = ?,
                    Date_envoi = NOW()
                WHERE Id_facture = ?
            ");
            $stmt->execute([
                $envoye ? 1 : 0,
                $envoye ? 'envoyé' : 'échec',
                $id_facture
            ]);

            return $envoye;
        } catch (Exception $e) {
            return false;
        }
    }

    public function renvoyer($id_facture)
    {
        try {
            $facture = $this->getById($id_facture);
            if (!$facture) {
                return ['success' => false, 'message' => 'Facture non trouvée'];
            }

            if (!file_exists($facture['Chemin_fichier'])) {
                return ['success' => false, 'message' => 'Fichier PDF introuvable'];
            }

            $details = $this->getDetailsPaiement($facture['Id_paiement']);
            if (!$details) {
                return ['success' => false, 'message' => 'Détails du paiement introuvables'];
            }

            $envoye = $this->mailSender->envoyerFacture($details, $facture);

            $stmt = $this->pdo->prepare("
                UPDATE Facture 
                SET Envoye = ?,
                    Statut_envoi = ?,
                    Date_envoi = NOW()
                WHERE Id_facture = ?
            ");
            $stmt->execute([
                $envoye ? 1 : 0,
                $envoye ? 'renvoyé' : 'échec',
                $id_facture
            ]);

            return [
                'success' => $envoye,
                'message' => $envoye ? 'Facture renvoyée avec succès' : 'Erreur lors de l\'envoi'
            ];
        } catch (Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function getStats()
    {
        try {
            $stats = [];

            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Facture");
            $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

            $stmt = $this->pdo->query("SELECT COUNT(*) as envoye FROM Facture WHERE Envoye = 1");
            $stats['envoye'] = $stmt->fetch(PDO::FETCH_ASSOC)['envoye'];

            $stmt = $this->pdo->query("SELECT SUM(Montant) as total FROM Facture");
            $stats['total_montant'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

            return $stats;
        } catch (PDOException $e) {
            return ['total' => 0, 'envoye' => 0, 'total_montant' => 0];
        }
    }
}