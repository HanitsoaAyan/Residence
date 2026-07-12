<?php
    class User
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
                $sql = "
                    SELECT Id_user, Nom, Prenom, Email, Section
                    FROM User
                ";
                
                if ($filter !== 'all') {
                    $sql .= " WHERE Section = ?";
                }
                
                $sql .= " ORDER BY Id_user DESC";
                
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
                $stmt = $this->pdo->prepare("
                    SELECT Id_user, Nom, Prenom, Email, Section
                    FROM User WHERE Id_user = ?
                ");
                $stmt->execute([$id]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return null;
            }
        }

        public function create($nom, $prenom, $email, $password, $section, $cin = null)
        {
            try {
                $this->pdo->beginTransaction();

                $stmt = $this->pdo->prepare("
                    INSERT INTO User (Nom, Prenom, Email, Password, Section)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nom, $prenom, $email, $password, $section]);

                $id_user = $this->pdo->lastInsertId();

                if ($section === 'employer' && $cin) {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO Employer (CIN, Id_user, Poste)
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([$cin, $id_user, 'Employé']);
                } elseif ($section === 'admin') {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO Admin (Id_admin)
                        VALUES (?)
                    ");
                    $stmt->execute([$id_user]);
                } elseif ($section === 'directeur') {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO Directeur (Id_directeur)
                        VALUES (?)
                    ");
                    $stmt->execute([$id_user]);
                }

                $this->pdo->commit();
                return true;
            } catch (PDOException $e) {
                $this->pdo->rollBack();
                return false;
            }
        }

        public function update($id, $nom, $prenom, $email, $section, $password = null)
        {
            try {
                $sql = "UPDATE User SET Nom = ?, Prenom = ?, Email = ?, Section = ?";
                $params = [$nom, $prenom, $email, $section];
                
                if (!empty($password)) {
                    $sql .= ", Password = ?";
                    $params[] = $password;
                }
                
                $sql .= " WHERE Id_user = ?";
                $params[] = $id;
                
                $stmt = $this->pdo->prepare($sql);
                return $stmt->execute($params);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function delete($id)
        {
            try {
                $stmt = $this->pdo->prepare("DELETE FROM User WHERE Id_user = ?");
                return $stmt->execute([$id]);
            } catch (PDOException $e) {
                return false;
            }
        }

        public function countBySection()
        {
            try {
                $stmt = $this->pdo->query("
                    SELECT Section, COUNT(*) as total
                    FROM User
                    GROUP BY Section
                ");
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                return [];
            }
        }
    }
?>