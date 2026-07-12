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

        public function getRecent($limit = 5)
        {
            try {
                $stmt = $this->pdo->prepare("
                    SELECT 
                        p.Id_pointage,
                        p.CIN_employer,
                        p.Date,
                        p.Heure_arrivee,
                        p.Heure_depart,
                        u.Nom,
                        u.Prenom,
                        e.Poste
                    FROM Pointage p
                    JOIN Employer e ON p.CIN_employer = e.CIN
                    JOIN User u ON e.Id_user = u.Id_user
                    ORDER BY p.Date DESC, p.Heure_arrivee DESC
                    LIMIT ?
                ");
                $stmt->execute([$limit]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }

        public function getStats()
        {
            try {
                $stats = [];

                // Total pointages aujourd'hui
                $stmt = $this->pdo->prepare("
                    SELECT COUNT(*) as total 
                    FROM Pointage 
                    WHERE Date = ?
                ");
                $stmt->execute([date('Y-m-d')]);
                $stats['today'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

                // En cours (arrivé mais pas parti)
                $stmt = $this->pdo->prepare("
                    SELECT COUNT(*) as en_cours 
                    FROM Pointage 
                    WHERE Date = ? AND Heure_depart IS NULL
                ");
                $stmt->execute([date('Y-m-d')]);
                $stats['en_cours'] = $stmt->fetch(PDO::FETCH_ASSOC)['en_cours'] ?? 0;

                // Terminé aujourd'hui
                $stmt = $this->pdo->prepare("
                    SELECT COUNT(*) as termine 
                    FROM Pointage 
                    WHERE Date = ? AND Heure_depart IS NOT NULL
                ");
                $stmt->execute([date('Y-m-d')]);
                $stats['termine'] = $stmt->fetch(PDO::FETCH_ASSOC)['termine'] ?? 0;

                return $stats;
            } catch (PDOException $e) {
                return ['today' => 0, 'en_cours' => 0, 'termine' => 0];
            }
        }

        public function getEmployesWithLastPointage()
        {
            try {
                $stmt = $this->pdo->query("
                    SELECT 
                        u.Nom,
                        u.Prenom,
                        e.Poste,
                        e.Salaire,
                        p.Date as Dernier_pointage,
                        p.Heure_arrivee,
                        p.Heure_depart
                    FROM Employer e
                    JOIN User u ON e.Id_user = u.Id_user
                    LEFT JOIN Pointage p ON p.CIN_employer = e.CIN
                        AND p.Date = (
                            SELECT MAX(Date) 
                            FROM Pointage 
                            WHERE CIN_employer = e.CIN
                        )
                    ORDER BY u.Nom ASC
                ");
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }
    }
?>