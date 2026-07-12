<?php
// App/Model/Login.php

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

    public function authenticate($email, $password)
    {
        $stmt = $this->pdo->prepare("
            SELECT Id_user, Nom, Prenom, Email, Password, Section
            FROM User
            WHERE Email = ?
        ");
        $stmt->execute([$email]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($user && $user['Section'] === 'employer') 
        {
            if ($password === $user['Password']) 
            {
                return $user;
            }
        }
        return false;
    }
}