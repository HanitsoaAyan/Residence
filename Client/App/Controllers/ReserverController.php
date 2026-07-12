<?php

class ReserverController
{
    private $model;

    public function __construct()
    {
        require_once __DIR__ . '/../Model/Reserver.php';
        require_once __DIR__ . '/../Core/Session.php';
        $this->model = new Reserver();
    }

    public function index()
    {
        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }

        $user      = session_get_user();
        $logements = $this->model->getLogements();
        $services  = $this->model->getServices();
        $erreur    = null;
        $succes    = null;

        // Récupère un message flash laissé par une redirection précédente
        if (isset($_SESSION['flash_succes'])) {
            $succes = $_SESSION['flash_succes'];
            unset($_SESSION['flash_succes']);
        }
        if (isset($_SESSION['flash_erreur'])) {
            $erreur = $_SESSION['flash_erreur'];
            unset($_SESSION['flash_erreur']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $type = $_POST['type'] ?? '';

            if ($type === 'logement') {

                $id_logement   = $_POST['id_logement'] ?? '';
                $date_arrivee  = $_POST['date_arrivee'] ?? '';
                $date_depart   = $_POST['date_depart'] ?? '';
                $nombre_client = $_POST['nombre_client'] ?? '';

                if (empty($id_logement) || empty($date_arrivee) || empty($date_depart) || empty($nombre_client)) 
                {
                    $erreur = "Veuillez remplir tous les champs.";
                } 
                elseif ($date_arrivee >= $date_depart) 
                {
                    $erreur = "La date de départ doit être après la date d'arrivée.";
                } 
                else 
                {
                    $cin = $this->model->getCIN($user['Id_user']);
                    if (!$cin) {
                        $erreur = "Votre compte client est introuvable.";
                    } 
                    else 
                    {
                        $logement = $this->model->getLogement($id_logement);
                        if ((int)$nombre_client > (int)$logement['Capacite_max']) 
                        {
                            $erreur = "Ce logement accepte maximum " . $logement['Capacite_max'] . " personnes.";
                        } 
                        else 
                        {
                            $sejour = $this->model->calculerSejour($id_logement, $date_arrivee, $date_depart);
                            $this->model->reserver($cin, $id_logement, $date_arrivee, $date_depart, $nombre_client, $sejour['sejour']);
                            $this->redirigerAvecSucces("Réservation de logement effectuée. Elle est en attente de confirmation.");
                        }
                    }
                }

            } elseif ($type === 'service') {

                $services_coches = $_POST['services'] ?? [];
                $quantites       = $_POST['quantites'] ?? [];
                $date_service    = $_POST['date_service'] ?? '';

                if (empty($services_coches) || empty($date_service)) {
                    $erreur = "Veuillez choisir au moins un service et une date.";
                } else {
                    $cin = $this->model->getCIN($user['Id_user']);
                    if (!$cin) {
                        $erreur = "Votre compte client est introuvable.";
                    } else {
                        $services_quantites = [];
                        foreach ($services_coches as $id_service) {
                            $services_quantites[$id_service] = $quantites[$id_service] ?? 1;
                        }
                        $this->model->reserverService($cin, $services_quantites, $date_service);
                        $this->redirigerAvecSucces("Réservation de service effectuée. Elle est en attente de confirmation.");
                    }
                }

            } elseif ($type === 'both') {

                $id_logement     = $_POST['id_logement'] ?? '';
                $date_arrivee    = $_POST['date_arrivee'] ?? '';
                $date_depart     = $_POST['date_depart'] ?? '';
                $nombre_client   = $_POST['nombre_client'] ?? '';
                $services_coches = $_POST['services'] ?? [];
                $quantites       = $_POST['quantites'] ?? [];
                $date_service    = $_POST['date_service'] ?? '';

                if (empty($id_logement) || empty($date_arrivee) || empty($date_depart)
                    || empty($nombre_client) || empty($services_coches) || empty($date_service)) {
                    $erreur = "Veuillez remplir tous les champs.";
                } elseif ($date_arrivee >= $date_depart) {
                    $erreur = "La date de départ doit être après la date d'arrivée.";
                } else {
                    $cin = $this->model->getCIN($user['Id_user']);
                    if (!$cin) {
                        $erreur = "Votre compte client est introuvable.";
                    } else {
                        $logement = $this->model->getLogement($id_logement);
                        if ((int)$nombre_client > (int)$logement['Capacite_max']) {
                            $erreur = "Ce logement accepte maximum " . $logement['Capacite_max'] . " personnes.";
                        } else {
                            $sejour = $this->model->calculerSejour($id_logement, $date_arrivee, $date_depart);
                            $id_reservation = $this->model->reserver($cin, $id_logement, $date_arrivee, $date_depart, $nombre_client, $sejour['sejour']);

                            $services_quantites = [];
                            foreach ($services_coches as $id_service) {
                                $services_quantites[$id_service] = $quantites[$id_service] ?? 1;
                            }
                            $this->model->associerService($id_reservation, $services_quantites, $date_service);
                            $this->redirigerAvecSucces("Réservation de logement et service effectuée. Elle est en attente de confirmation.");
                        }
                    }
                }
            }
        }

        require_once __DIR__ . '/../View/Reserver/Reserver.php';
    }

    private function redirigerAvecSucces($message)
    {
        $_SESSION['flash_succes'] = $message;
        header('Location: /reserver');
        exit;
    }
    public function annuler()
    {
        if (!session_is_logged()) {
            header('Location: /login');
            exit;
        }

        $user = session_get_user();
        $cin  = $this->model->getCIN($user['Id_user']);
        $id_reservation = $_POST['id_reservation'] ?? '';

        if ($cin && $id_reservation) {
            $this->model->annulerReservation($id_reservation, $cin);
        }

        $_SESSION['flash_annulation'] = true;
        header('Location: /reserver');
        exit;
    }
}