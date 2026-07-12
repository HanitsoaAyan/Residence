<?php

class Pointage
{
    private $pdo;

    public function __construct()
    {
        $root = dirname(dirname(__DIR__)); 
        require_once $root . '/Config.php';
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getEmployerByCIN($cin) 
    {
        $cin = strtoupper(trim($cin));
        
        $stmt = $this->pdo->prepare("
            SELECT e.CIN, e.Poste, e.Salaire, u.Id_user, u.Nom, u.Prenom
            FROM Employer e
            JOIN User u ON e.Id_user = u.Id_user
            WHERE e.CIN = ?
        ");
        $stmt->execute([$cin]);
        $result = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        error_log("Recherche CIN: " . $cin . " - Résultat: " . print_r($result, true));
        
        return $result;
    }

   
    public function getTodayPointage($cin) 
    {
        $cin = strtoupper(trim($cin));
        $date = date('Y-m-d');
        
        $stmt = $this->pdo->prepare("
            SELECT * FROM Pointage
            WHERE CIN_employer = ? AND Date = ?
        ");
        $stmt->execute([$cin, $date]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function createArrivee($cin, $date, $heure) 
    {
        $cin = strtoupper(trim($cin));
        $stmt = $this->pdo->prepare("
            INSERT INTO Pointage (CIN_employer, Date, Heure_arrivee)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$cin, $date, $heure]);
    }

   
    public function updateDepart($id_pointage, $heure) 
    {
        $stmt = $this->pdo->prepare("
            UPDATE Pointage 
            SET Heure_depart = ?
            WHERE Id_pointage = ?
        ");
        return $stmt->execute([$heure, $id_pointage]);
    }

   public function getAll() 
    {
        $stmt = $this->pdo->prepare("
            SELECT p.*, e.Poste, e.Salaire, u.Nom, u.Prenom
            FROM Pointage p
            LEFT JOIN Employer e ON p.CIN_employer = e.CIN
            LEFT JOIN User u ON e.Id_user = u.Id_user
            ORDER BY p.Date DESC, p.Id_pointage DESC
            LIMIT 100
        ");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    
    public function getByCIN($cin) 
    {
        $cin = strtoupper(trim($cin));
        $stmt = $this->pdo->prepare("
            SELECT p.*, e.Poste, e.Salaire, u.Nom, u.Prenom
            FROM Pointage p
            JOIN Employer e ON p.CIN_employer = e.CIN
            JOIN User u ON e.Id_user = u.Id_user
            WHERE p.CIN_employer = ?
            ORDER BY p.Date DESC
        ");
        $stmt->execute([$cin]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getStats() 
    {
        $stats = [];
        
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM Pointage");
        $stats['total'] = $stmt->fetch(\PDO::FETCH_ASSOC)['total'];
        
        $stmt = $this->pdo->prepare("SELECT COUNT(*) as today FROM Pointage WHERE Date = ?");
        $stmt->execute([date('Y-m-d')]);
        $stats['today'] = $stmt->fetch(\PDO::FETCH_ASSOC)['today'];
        
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as en_cours 
            FROM Pointage 
            WHERE Date = ? AND Heure_depart IS NULL
        ");
        $stmt->execute([date('Y-m-d')]);
        $stats['en_cours'] = $stmt->fetch(\PDO::FETCH_ASSOC)['en_cours'];
        
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as termine 
            FROM Pointage 
            WHERE Date = ? AND Heure_depart IS NOT NULL
        ");
        $stmt->execute([date('Y-m-d')]);
        $stats['termine'] = $stmt->fetch(\PDO::FETCH_ASSOC)['termine'];
        
        return $stats;
    }
}