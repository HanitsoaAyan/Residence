<?php
class Budget
{
    private $pdo;

    public function __construct()
    {
        $root = dirname(dirname(__DIR__));
        require_once $root . '/Config.php';
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getAll($id_directeur)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM Budget
            WHERE Id_directeur = ?
            ORDER BY Periode DESC
        ");
        $stmt->execute([$id_directeur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function creer($type, $montant, $periode, $statut, $id_directeur)
    {
        // Génère le prochain Id_budget (format B001, B002...)
        $stmt = $this->pdo->query("
            SELECT Id_budget FROM Budget ORDER BY Id_budget DESC LIMIT 1
        ");
        $dernier = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($dernier) {
            $numero = (int) substr($dernier['Id_budget'], 1) + 1;
        } else {
            $numero = 1;
        }
        $id_budget = 'B' . str_pad($numero, 3, '0', STR_PAD_LEFT);

        $stmt = $this->pdo->prepare("
            INSERT INTO Budget (Id_budget, Id_directeur, Montant, Periode, Type, Statut)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$id_budget, $id_directeur, $montant, $periode, $type, $statut]);
        return $id_budget;
    }

    public function marquerRealise($id_budget, $id_directeur)
    {
        $stmt = $this->pdo->prepare("
            UPDATE Budget SET Statut = 'Réalisé'
            WHERE Id_budget = ? AND Id_directeur = ?
        ");
        $stmt->execute([$id_budget, $id_directeur]);
    }

    public function supprimer($id_budget, $id_directeur)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM Budget WHERE Id_budget = ? AND Id_directeur = ?
        ");
        $stmt->execute([$id_budget, $id_directeur]);
    }

    public function getTotaux($id_directeur)
    {
        $stmt = $this->pdo->prepare("
            SELECT Statut, COALESCE(SUM(Montant), 0) AS total
            FROM Budget
            WHERE Id_directeur = ?
            GROUP BY Statut
        ");
        $stmt->execute([$id_directeur]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totaux = ['Prévu' => 0, 'Réalisé' => 0];
        foreach ($rows as $r) {
            $totaux[$r['Statut']] = $r['total'];
        }
        return $totaux;
    }

    public function getTotauxParType($id_directeur)
    {
        $stmt = $this->pdo->prepare("
            SELECT Type,
                   SUM(CASE WHEN Statut = 'Prévu' THEN Montant ELSE 0 END) AS Prevu,
                   SUM(CASE WHEN Statut = 'Réalisé' THEN Montant ELSE 0 END) AS Realise
            FROM Budget
            WHERE Id_directeur = ?
            GROUP BY Type
            ORDER BY Type ASC
        ");
        $stmt->execute([$id_directeur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}