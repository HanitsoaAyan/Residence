<?php
    final class Login 
    {
        private $pdo;

        public function __construct()
        {
            $root = dirname(dirname(__DIR__)); 
            require_once $root . '/Config.php';
            global $pdo;
            $this->pdo = $pdo;
        }

        public function signin($email, $pwd)
        {
            $recupere = $this->pdo->prepare("
                SELECT Id_user, Nom, Prenom, Email, Password, Section
                FROM User
                WHERE Email = ? AND Section IN ('admin', 'directeur')
            ");
            $recupere->execute([$email]);
            $user = $recupere->fetch(PDO::FETCH_ASSOC);

            if ($user && $pwd === $user['Password']) 
            {
                return $user;
            }
            return false;
        }
    }
?>