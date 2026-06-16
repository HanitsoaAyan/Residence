<?php

    class Login 
    {
        private $pdo;

        public function __construct()
        {
            $root = dirname(dirname(__DIR__)); 
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }

        public function signin($email, $password)
        {
            $verifie = $this->pdo->prepare("SELECT * FROM User WHERE Email = ?");
            $verifie->execute([$email]);

            $user = $verifie->fetch(PDO::FETCH_ASSOC);

            if($user && $password === $user['Password']) 
            {
                return $user;
            }
            return false;
        }

        public function register($nom, $prenom, $email, $password, $section, $cin, $numero = null, $adresse = null, $poste = null)
        {
            try 
            {
                $this->pdo->beginTransaction();

                $ajout = "INSERT INTO User(Nom,Prenom,Email,Password,Section) VALUES (?,?,?,?,?)";
                $prepare = $this->pdo->prepare($ajout);
                $prepare->execute([$nom, $prenom, $email, $password, $section]);

                $id_user = $this->pdo->lastInsertId();

                if ($section === 'client') 
                {
                    $stmt = $this->pdo->prepare("INSERT INTO Client (CIN, Id_user, Numero, Adresse) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$cin, $id_user, $numero, $adresse]);
                } 
                elseif ($section === 'employer') 
                {
                    $stmt = $this->pdo->prepare("INSERT INTO Employer (CIN, Id_user, Poste) VALUES (?, ?, ?)");
                    $stmt->execute([$cin, $id_user, $poste]);
                }

                $this->pdo->commit();
                return $id_user;
            } 
            catch (PDOException $e) 
            {
                $this->pdo->rollBack();
                return false;
            }
        }
    }
?>