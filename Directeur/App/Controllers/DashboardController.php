<?php
    require_once __DIR__ . '/../Model/Dashboard.php';
    require_once __DIR__ . '/../Core/Session.php';

    class DashboardController
    {
        private $model;

        public function __construct()
        {
            $this->model = new Dashboard();
        }

        public function directeur()
        {
            if (!session_is_logged()) {
                header('Location: /login');
                exit;
            }

            $user = session_get_user();
            if ($user['Section'] !== 'directeur') {
                header('Location: /login');
                exit;
            }

            $stats        = $this->model->getStats();
            $employes     = $this->model->getEmployes();
            $reservations = $this->model->getReservationsRecentes();

            require_once __DIR__ . '/../View/Dashboard/Dashboard.php';
        }
    }
?>