<?php
    require_once __DIR__ . '/../Model/User.php';
    require_once __DIR__ . '/../Model/Logement.php';
    require_once __DIR__ . '/../Model/Service.php';
    require_once __DIR__ . '/../Model/Reservation.php';
    require_once __DIR__ . '/../Model/Pointage.php'; 

    class DashboardController
    {
        private $userModel;
        private $logementModel;
        private $serviceModel;
        private $reservationModel;
        private $pointageModel;

        public function __construct()
        {
            $this->userModel = new User();
            $this->logementModel = new Logement();
            $this->serviceModel = new Service();
            $this->reservationModel = new Reservation();
            $this->pointageModel = new Pointage();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['admin'])) 
            {
                header('Location: /login');
                exit;
            }

            $user = session_get_user();

            $stats = [
                'total_users' => count($this->userModel->getAll()),
                'total_logements' => count($this->logementModel->getAll()),
                'total_services' => count($this->serviceModel->getAll()),
                'total_reservations' => count($this->reservationModel->getAll()),
                'users_by_section' => $this->userModel->countBySection(),
                'logement_stats' => $this->logementModel->getStats(),
                'reservation_stats' => $this->reservationModel->getStats(),
                'recent_reservations' => $this->reservationModel->getRecent(5),
                'pointage_stats' => $this->pointageModel->getStats(),
            'recent_pointages' => $this->pointageModel->getRecent(5),
            'employes_pointage' => $this->pointageModel->getEmployesWithLastPointage()
            ];

            require_once __DIR__ . '/../View/Dashboard/Dashboard.php';
        }
    }
?>