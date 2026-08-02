<?php
    class Rapport
    {
        private $pdo;

        public function __construct()
        {
            $root = dirname(dirname(__DIR__));
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }
        public function getAllForDirecteur($id_directeur)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT
                        r.Id_rapport,
                        r.CIN_employer,
                        r.Id_directeur,
                        r.Objet,
                        r.Contenu,
                        r.Date_envoi,
                        r.Statut,
                        r.Date_lecture,
                        e.Nom    AS Employe_nom,
                        e.Prenom AS Employe_prenom,
                        emp.Poste
                    FROM Rapport r
                    JOIN Employer emp ON emp.CIN = r.CIN_employer
                    JOIN User e       ON e.Id_user = emp.Id_user
                    WHERE r.Id_directeur = ?
                    ORDER BY r.Date_envoi DESC
                ");
                $stmt->execute([$id_directeur]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                error_log('Rapport::getAllForDirecteur -> ' . $e->getMessage());
                return [];
            }
        }

        public function getByIdForDirecteur($id_rapport, $id_directeur)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT
                        r.*,
                        e.Nom    AS Employe_nom,
                        e.Prenom AS Employe_prenom,
                        e.Email  AS Employe_email,
                        emp.Poste,
                        ud.Nom   AS Directeur_nom,
                        ud.Prenom AS Directeur_prenom,
                        ud.Email AS Directeur_email
                    FROM Rapport r
                    JOIN Employer emp ON emp.CIN = r.CIN_employer
                    JOIN User e       ON e.Id_user = emp.Id_user
                    JOIN Directeur d  ON d.Id_directeur = r.Id_directeur
                    JOIN User ud      ON ud.Id_user = d.Id_directeur
                    WHERE r.Id_rapport = ?
                    AND r.Id_directeur = ?
                ");
                $stmt->execute([$id_rapport, $id_directeur]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return $row ?: null;
            } 
            catch (PDOException $e) 
            {
                error_log('Rapport::getByIdForDirecteur -> ' . $e->getMessage());
                return null;
            }
        }

        public function marquerLu($id_rapport, $id_directeur)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    UPDATE Rapport
                    SET Statut = 'Lu', Date_lecture = NOW()
                    WHERE Id_rapport = ?
                    AND Id_directeur = ?
                    AND Statut = 'Envoyé'
                ");
                return $stmt->execute([$id_rapport, $id_directeur]);
            } 
            
            catch (PDOException $e) 
            {
                error_log('Rapport::marquerLu -> ' . $e->getMessage());
                return false;
            }
        }

        public function getStatsForDirecteur($id_directeur)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT
                        COUNT(*) AS total,
                        SUM(CASE WHEN Statut = 'Envoyé' THEN 1 ELSE 0 END) AS envoye,
                        SUM(CASE WHEN Statut = 'Lu'     THEN 1 ELSE 0 END) AS lu
                    FROM Rapport
                    WHERE Id_directeur = ?
                ");
                $stmt->execute([$id_directeur]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return [
                    'total'  => (int) ($row['total']  ?? 0),
                    'envoye' => (int) ($row['envoye'] ?? 0),
                    'lu'     => (int) ($row['lu']     ?? 0),
                ];
            } catch (PDOException $e) 
            {
                error_log('Rapport::getStatsForDirecteur -> ' . $e->getMessage());
                return ['total' => 0, 'envoye' => 0, 'lu' => 0];
            }
        }

        public function getAllEmployersForDirecteur()
        {
            try 
            {
                $stmt = $this->pdo->query("
                    SELECT e.CIN, u.Nom, u.Prenom, e.Poste
                    FROM Employer e
                    JOIN User u ON e.Id_user = u.Id_user
                    ORDER BY u.Nom ASC
                ");
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return [];
            }
        }

        public function creerRapportDirecteur($id_directeur, $cin_employer, $objet, $contenu)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    INSERT INTO Rapport
                        (CIN_employer, Id_directeur, Expediteur, Objet, Contenu, Date_envoi, Statut)
                    VALUES
                        (?, ?, 'directeur', ?, ?, NOW(), 'Envoyé')
                ");
                return $stmt->execute([$cin_employer, $id_directeur, $objet, $contenu]);
            } 
            catch (PDOException $e) 
            {
                error_log('Rapport::creerRapportDirecteur -> ' . $e->getMessage());
                return false;
            }
        }
        
    }
?>