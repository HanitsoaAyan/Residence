<?php
    class Service{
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
            $liste = "SELECT * FROM Service";
            $result = $this->pdo->prepare($liste);

            $result->execute();

            return $result->fetchAll(PDO::FETCH_ASSOC);
        }

        public function getById($id) 
        {
            $sqlId = "SELECT * FROM Service WHERE Id_service = :id";
            $resultId = $this->pdo->prepare($sqlId);

            $resultId->execute([':id' => $id]);

            return $resultId->fetch(PDO::FETCH_ASSOC);
        }
    }
?>