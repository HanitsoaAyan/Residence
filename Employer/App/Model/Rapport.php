<?php
// App/Model/Rapport.php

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

    public function getCINEmployer($id_user)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT CIN, Poste FROM Employer WHERE Id_user = ?");
            $stmt->execute([$id_user]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERREUR Rapport::getCINEmployer() -> " . $e->getMessage());
            return null;
        }
    }

    public function getDirecteur()
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT d.Id_directeur, u.Nom, u.Prenom
                FROM Directeur d
                JOIN User u ON u.Id_user = d.Id_directeur
                LIMIT 1
            ");
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERREUR Rapport::getDirecteur() -> " . $e->getMessage());
            return null;
        }
    }

    public function creer($cin_employer, $id_directeur, $objet, $contenu)
    {
        try 
        {
            $stmt = $this->pdo->prepare("
                INSERT INTO Rapport
                    (CIN_employer, Id_directeur, Expediteur, Objet, Contenu, Statut)
                VALUES
                    (?, ?, 'employer', ?, ?, 'Envoyé')
            ");
            $stmt->execute([$cin_employer, $id_directeur, $objet, $contenu]);
            return true;
        } 
        catch (PDOException $e) 
        {
            error_log("ERREUR Rapport::creer() -> " . $e->getMessage());
            return false;
        }
    }

    public function getAllEmployers()
    {
        try {
            $stmt = $this->pdo->query("
                SELECT e.CIN, e.Poste, u.Nom, u.Prenom
                FROM Employer e
                JOIN User u ON u.Id_user = e.Id_user
                ORDER BY u.Nom ASC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Récupère un employé précis par son CIN
    public function getEmployerByCIN($cin)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT e.CIN, e.Poste, u.Nom, u.Prenom
                FROM Employer e
                JOIN User u ON u.Id_user = e.Id_user
                WHERE e.CIN = ?
            ");
            $stmt->execute([$cin]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }

    // Liste des rapports envoyés par un employer (boîte d'envoi)
    public function getAllByEmployer($cin_employer)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT r.Id_rapport, r.Objet, r.Date_envoi, r.Statut, r.Date_lecture,
                    u.Nom AS Directeur_nom, u.Prenom AS Directeur_prenom
                FROM Rapport r
                JOIN Directeur d ON d.Id_directeur = r.Id_directeur
                JOIN User u ON u.Id_user = d.Id_directeur
                WHERE r.CIN_employer = ?
                ORDER BY r.Date_envoi DESC
            ");
            $stmt->execute([$cin_employer]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERREUR Rapport::getAllByEmployer() -> " . $e->getMessage());
            return [];
        }
    }

    public function getById($id_rapport, $cin_employer)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT r.*,
                    ue.Nom AS Employer_nom, ue.Prenom AS Employer_prenom, ue.Email AS Employer_email,
                    e.Poste,
                    ud.Nom AS Directeur_nom, ud.Prenom AS Directeur_prenom, ud.Email AS Directeur_email
                FROM Rapport r
                JOIN Employer e ON e.CIN = r.CIN_employer
                JOIN User ue ON ue.Id_user = e.Id_user
                JOIN Directeur d ON d.Id_directeur = r.Id_directeur
                JOIN User ud ON ud.Id_user = d.Id_directeur
                WHERE r.Id_rapport = ? AND r.CIN_employer = ?
            ");
            $stmt->execute([$id_rapport, $cin_employer]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("ERREUR Rapport::getById() -> " . $e->getMessage());
            return null;
        }
    }
}
?>