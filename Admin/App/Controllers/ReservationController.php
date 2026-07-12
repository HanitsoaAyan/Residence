<?php
    require_once __DIR__ . '/../Model/Reservation.php';
    require_once __DIR__ . '/../Model/Paiement.php';

    class ReservationController
    {
        private $reservationModel;
        private $paiementModel;

        public function __construct()
        {
            $this->reservationModel = new Reservation();
            $this->paiementModel = new Paiement();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $filter = $_GET['filter'] ?? 'all';
            $reservations = $this->reservationModel->getAll($filter);
            $stats = $this->reservationModel->getStats();
            $user = session_get_user();

            require_once __DIR__ . '/../View/Reservation/index.php';
        }

        public function details()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $id = $_GET['id'] ?? null;
            if (!$id) {
                header('Location: /admin/reservations');
                exit;
            }

            $reservation = $this->reservationModel->getById($id);
            if (!$reservation) {
                header('Location: /admin/reservations');
                exit;
            }

            $paiements = $this->paiementModel->getByReservation($id);
            $services = $this->reservationModel->getServicesByReservation($id);

            require_once __DIR__ . '/../View/Reservation/details.php';
        }
    }
?>