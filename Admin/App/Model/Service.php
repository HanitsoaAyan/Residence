<?php
    class Service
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
                    SELECT * FROM Service 
                    ORDER BY Id_service DESC
                ");
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }

        public function getById($id)
        {
            try {
                $stmt = $this->pdo->prepare("SELECT * FROM Service WHERE Id_service = ?");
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
                    INSERT INTO Service (Id_service, Id_admin, Nom, Heure_service, Statut, Prix)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                return $stmt->execute([
                    $data['id_service'],
                    $data['id_admin'],
                    $data['nom'],
                    $data['heure_service'],
                    $data['statut'],
                    $data['prix']
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function update($id, $data)
        {
            try {
                $stmt = $this->pdo->prepare("
                    UPDATE Service SET
                        Nom = ?,
                        Heure_service = ?,
                        Statut = ?,
                        Prix = ?
                    WHERE Id_service = ?
                ");
                return $stmt->execute([
                    $data['nom'],
                    $data['heure_service'],
                    $data['statut'],
                    $data['prix'],
                    $id
                ]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete($id)
        {
            try {
                $stmt = $this->pdo->prepare("DELETE FROM Service WHERE Id_service = ?");
                return $stmt->execute([$id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function getLastId()
        {
            try {
                $stmt = $this->pdo->query("SELECT MAX(Id_service) as max FROM Service");
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                return ($row['max'] ?? 0) + 1;
            } catch (PDOException $e) {
                return 1;
            }
        }
    }
?>