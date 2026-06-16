<?php
    class LogementController 
    {

        public function index()
        {
            require_once dirname(__DIR__) . '/Model/Logement.php';

            $model    = new Logement();
            $logement = $model->getAll();

            $user = session_get_user();

            require_once dirname(__DIR__) . '/View/Logement/Logement.php';
        }
    }
?>