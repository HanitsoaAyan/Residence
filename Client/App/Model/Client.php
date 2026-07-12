<?php
// App/Model/Client.php

class Client
{
    private $pdo;

    public function __construct()
    {
        $root = dirname(dirname(__DIR__));
        require_once $root . '/Config.php';
        global $pdo;
        $this->pdo = $pdo;
    }

    public function getCIN($id_user)
    {
        try {
            $stmt = $this->pdo->prepare("SELECT CIN FROM Client WHERE Id_user = ?");
            $stmt->execute([$id_user]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? $row['CIN'] : null;
        } catch (PDOException $e) {
            return null;
        }
    }

    public function getById($id_user)
    {
        try {
            $stmt = $this->pdo->prepare("
                SELECT u.*, c.CIN, c.Numero, c.Adresse
                FROM User u
                JOIN Client c ON c.Id_user = u.Id_user
                WHERE u.Id_user = ?
            ");
            $stmt->execute([$id_user]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return null;
        }
    }
}