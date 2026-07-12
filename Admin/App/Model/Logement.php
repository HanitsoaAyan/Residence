<?php
    class Logement
    {
        private $pdo;

        public function __construct()
        {
            $root = dirname(dirname(__DIR__));
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }

        public function getAll($filter = 'all')
        {
            try {
                $sql = "SELECT * FROM Logement";
                
                if ($filter !== 'all') {
                    $sql .= " WHERE Statut = ?";
                }
                
                $sql .= " ORDER BY Id_logement DESC";
                
                $stmt = $this->pdo->prepare($sql);
                
                if ($filter !== 'all') {
                    $stmt->execute([$filter]);
                } else {
                    $stmt->execute();
                }
                
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }

        public function getById($id)
        {
            try {
                $stmt = $this->pdo->prepare("SELECT * FROM Logement WHERE Id_logement = ?");
                $stmt->execute([$id]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return null;
            }
        }

        public function create($data)
        {
            try {
                $stmt = $this->pdo->prepare("
                    INSERT INTO Logement (
                        Id_logement, Id_admin, Type_logement, Numero, Superficie,
                        Capacite_max, Capacite_fille, Capacite_garcon, Statut,
                        Prix_jour, Prix_semaine, Prix_mois
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                return $stmt->execute([
                    $data['id_logement'],
                    $data['id_admin'],
                    $data['type_logement'],
                    $data['numero'],
                    $data['superficie'],
                    $data['capacite_max'],
                    $data['capacite_fille'],
                    $data['capacite_garcon'],
                    $data['statut'],
                    $data['prix_jour'],
                    $data['prix_semaine'],
                    $data['prix_mois']
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function update($id, $data)
        {
            try {
                $stmt = $this->pdo->prepare("
                    UPDATE Logement SET
                        Type_logement = ?,
                        Numero = ?,
                        Superficie = ?,
                        Capacite_max = ?,
                        Capacite_fille = ?,
                        Capacite_garcon = ?,
                        Statut = ?,
                        Prix_jour = ?,
                        Prix_semaine = ?,
                        Prix_mois = ?
                    WHERE Id_logement = ?
                ");
                return $stmt->execute([
                    $data['type_logement'],
                    $data['numero'],
                    $data['superficie'],
                    $data['capacite_max'],
                    $data['capacite_fille'],
                    $data['capacite_garcon'],
                    $data['statut'],
                    $data['prix_jour'],
                    $data['prix_semaine'],
                    $data['prix_mois'],
                    $id
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete($id)
        {
            try {
                $stmt = $this->pdo->prepare("DELETE FROM Logement WHERE Id_logement = ?");
                return $stmt->execute([$id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function getStats()
        {
            try {
                $stmt = $this->pdo->query("
                    SELECT 
                        COUNT(*) as total,
                        SUM(CASE WHEN Statut = 'Disponible' THEN 1 ELSE 0 END) as disponible,
                        SUM(CASE WHEN Statut = 'Occupé' THEN 1 ELSE 0 END) as occupe
                    FROM Logement
                ");
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return ['total' => 0, 'disponible' => 0, 'occupe' => 0];
            }
        }

        public function getLastId()
        {
            try {
                $stmt = $this->pdo->query("SELECT MAX(Id_logement) as max FROM Logement");
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return ($row['max'] ?? 0) + 1;
            } catch (PDOException $e) {
                return 1;
            }
        }
    }
?>
