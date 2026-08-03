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
            try 
            {
                $sql = "SELECT Id_user, Nom, Prenom, Email, Section FROM User";
                if ($filter !== 'all') 
                {
                    $sql .= " WHERE Section = ?";
                }
                $sql .= " ORDER BY Id_user DESC";
                $stmt = $this->pdo->prepare($sql);
                if ($filter !== 'all') 
                {
                    $stmt->execute([$filter]);
                } 
                else 
                {
                    $stmt->execute();
                }
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return [];
            }
        }

        public function getById($id)
        {
            try 
            {
                $stmt = $this->pdo->prepare("
                    SELECT Id_user, Nom, Prenom, Email, Section
                    FROM User WHERE Id_user = ?
                ");
                $stmt->execute([$id]);
                return $stmt->fetch(PDO::FETCH_ASSOC);
            } 
            catch (PDOException $e) 
            {
                return null;
            }
        }

        public function create($nom, $prenom, $email, $password, $section, $cin = null)
        {
            try 
            {
                $this->pdo->beginTransaction();

                $stmt = $this->pdo->prepare("
                    INSERT INTO User (Nom, Prenom, Email, Password, Section)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$nom, $prenom, $email, $password, $section]);
                $id_user = $this->pdo->lastInsertId();

                if ($section === 'employer' && $cin)
                {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO Employer (CIN, Id_user, Poste)
                        VALUES (?, ?, ?)
                    ");
                    $stmt->execute([$cin, $id_user, 'Employé']);
                } elseif ($section === 'admin') {
                    $stmt = $this->pdo->prepare("INSERT INTO Admin (Id_admin) VALUES (?)");
                    $stmt->execute([$id_user]);
                } elseif ($section === 'directeur') {
                    $stmt = $this->pdo->prepare("INSERT INTO Directeur (Id_directeur) VALUES (?)");
                    $stmt->execute([$id_user]);
                } elseif ($section === 'client' && $cin) {
                    $stmt = $this->pdo->prepare("
                        INSERT INTO Client (CIN, Id_user) VALUES (?, ?)
                    ");
                    $stmt->execute([$cin, $id_user]);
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

        /**
         * Suppression robuste : nettoie d'abord les dépendances (Pointage, Rapport, etc.)
         * @return array{ok:bool, message:string}
         */
        public function delete($id)
        {
            try {
                $user = $this->getById($id);
                if (!$user) {
                    return ['ok' => false, 'message' => 'Utilisateur introuvable'];
                }

                $this->pdo->beginTransaction();

                $section = strtolower($user['Section'] ?? '');

                // Sessions actives
                $this->pdo->prepare("DELETE FROM Session WHERE Id_user = ?")->execute([$id]);

                if ($section === 'employer') {
                    $stmt = $this->pdo->prepare("SELECT CIN FROM Employer WHERE Id_user = ?");
                    $stmt->execute([$id]);
                    $cin = $stmt->fetchColumn();
                    if ($cin) {
                        // Dépendances Employer
                        $this->safeDelete("DELETE FROM Pointage WHERE CIN_employer = ?", [$cin]);
                        $this->safeDelete("DELETE FROM Rapport WHERE CIN_employer = ?", [$cin]);
                        $this->pdo->prepare("DELETE FROM Employer WHERE Id_user = ?")->execute([$id]);
                    }
                } elseif ($section === 'admin') {
                    // Détacher logements / services (pas de CASCADE)
                    $this->safeDelete("UPDATE Logement SET Id_admin = NULL WHERE Id_admin = ?", [$id]);
                    $this->safeDelete("UPDATE Service SET Id_admin = NULL WHERE Id_admin = ?", [$id]);
                    $this->pdo->prepare("DELETE FROM Admin WHERE Id_admin = ?")->execute([$id]);
                } elseif ($section === 'directeur') {
                    $this->safeDelete("DELETE FROM Rapport WHERE Id_directeur = ?", [$id]);
                    $this->safeDelete("DELETE FROM TableauDeBord WHERE Id_directeur = ?", [$id]);
                    $this->safeDelete("DELETE FROM Budget WHERE Id_directeur = ?", [$id]);
                    $this->pdo->prepare("DELETE FROM Directeur WHERE Id_directeur = ?")->execute([$id]);
                } elseif ($section === 'client') {
                    // En général bloqué côté contrôleur, mais au cas où
                    $stmt = $this->pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
                    $stmt->execute([$id]);
                    $cin = $stmt->fetchColumn();
                    if ($cin) {
                        // Ne pas supprimer si réservations / factures existent
                        $check = $this->pdo->prepare("SELECT COUNT(*) FROM Reservation WHERE CIN_client = ?");
                        $check->execute([$cin]);
                        if ((int)$check->fetchColumn() > 0) {
                            $this->pdo->rollBack();
                            return ['ok' => false, 'message' => 'Impossible : ce client a des réservations'];
                        }
                        $this->pdo->prepare("DELETE FROM Client WHERE Id_user = ?")->execute([$id]);
                    }
                }

                $stmt = $this->pdo->prepare("DELETE FROM User WHERE Id_user = ?");
                $stmt->execute([$id]);

                $this->pdo->commit();
                return ['ok' => true, 'message' => 'Utilisateur supprimé avec succès'];
            } catch (PDOException $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                return ['ok' => false, 'message' => 'Erreur : ' . $e->getMessage()];
            }
        }

        private function safeDelete($sql, $params)
        {
            try {
                $this->pdo->prepare($sql)->execute($params);
            } catch (PDOException $e) {
                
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