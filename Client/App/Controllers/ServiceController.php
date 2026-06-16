<?php
    class ServiceController 
    {
        public function index()
        {
            require_once dirname(__DIR__) . '/Model/Service.php';

            $model = new Service();
            $service = $model->getAll();

            $user = session_get_user();

            require_once dirname(__DIR__) . '/View/Service/Service.php';
        }
    }
?>