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
            if (!session_is_logged()) 
            {
                header('Location: /login');
                exit;
            }

            $user     = session_get_user();
            $logements = $this->model->getLogements();
            $services  = $this->model->getServices();
            $erreur   = null;
            $succes   = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $id_logement    = $_POST['id_logement'] ?? '';
                $date_arrivee   = $_POST['date_arrivee'] ?? '';
                $date_depart    = $_POST['date_depart'] ?? '';
                $nombre_client  = $_POST['nombre_client'] ?? '';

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

                    if (!$cin) 
                    {
                        $erreur = "Votre compte client est introuvable.";
                    } 
                    else 
                    {
                        $logement = $this->model->getLogement($id_logement);
                        if ($nombre_client > $logement['Capacite_max']) 
                        {
                            $erreur = "Ce logement accepte maximum " . $logement['Capacite_max'] . " personnes.";
                        } 
                        else 
                        {
                            $this->model->reserver($cin, $id_logement, $date_arrivee, $date_depart, $nombre_client);
                            $succes = "Réservation effectuée avec succès !";
                        }
                    }
                }
            }

            
            require_once __DIR__ . '/../View/Reserver/Reserver.php';
        }
    }
?>