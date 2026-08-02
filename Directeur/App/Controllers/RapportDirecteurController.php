<?php
    class RapportDirecteurController
    {
        private $rapportModel;

        public function __construct()
        {
            require_once __DIR__ . '/../Model/Rapport.php';
            require_once __DIR__ . '/../Core/Session.php';
            $this->rapportModel = new Rapport();

            if (session_status() === PHP_SESSION_NONE) 
            {
                session_start();
            }
        }

        private function requireDirecteur()
        {
            session_require_login();
            if (!session_has_access(['directeur'])) 
            {
                header('Location: /login');
                exit;
            }
            return session_get_user();
        }

        public function index()
        {
            $user = $this->requireDirecteur();
            $id_directeur = (int) $user['Id_user'];

            $rapports  = $this->rapportModel->getAllForDirecteur($id_directeur);
            $stats     = $this->rapportModel->getStatsForDirecteur($id_directeur);
            $employers = $this->rapportModel->getAllEmployersForDirecteur();

            $succes = null;
            if (isset($_SESSION['flash_succes'])) 
            {
                $succes = $_SESSION['flash_succes'];
                unset($_SESSION['flash_succes']);
            }

            require_once __DIR__ . '/../View/Rapport/Liste.php';
        }

        public function voir()
        {
            $user = $this->requireDirecteur();
            $id_directeur = (int) $user['Id_user'];

            $id_rapport = $_GET['id'] ?? null;
            if (!$id_rapport) 
            {
                header('Location: /directeur/rapport');
                exit;
            }

            $rapport = $this->rapportModel->getByIdForDirecteur($id_rapport, $id_directeur);
            if (!$rapport) 
            {
                header('Location: /directeur/rapport');
                exit;
            }

            if ($rapport['Statut'] === 'Envoyé') 
            {
                $this->rapportModel->marquerLu($id_rapport, $id_directeur);
                $rapport['Statut'] = 'Lu';
                $rapport['Date_lecture'] = date('Y-m-d H:i:s');
            }

            require_once __DIR__ . '/../View/Rapport/Voir.php';
        }

        public function envoyer()
        {
            $user = $this->requireDirecteur();
            $id_directeur = (int) $user['Id_user'];

            $employers = $this->rapportModel->getAllEmployersForDirecteur();
            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $cin_employer = trim($_POST['cin_employer'] ?? $_POST['id_destinataire'] ?? '');
                $objet   = trim($_POST['objet'] ?? '');
                $contenu = trim($_POST['contenu'] ?? '');

                if ($cin_employer === '' || $objet === '' || $contenu === '') 
                {
                    $erreur = "Veuillez remplir tous les champs.";
                } 
                else 
                {
                    $ok = $this->rapportModel->creerRapportDirecteur(
                        $id_directeur,
                        $cin_employer,
                        $objet,
                        $contenu
                    );

                    if ($ok) 
                    {
                        $_SESSION['flash_succes'] = "Rapport envoyé avec succès.";
                        header('Location: /directeur/rapport');
                        exit;
                    }
                    $erreur = "Erreur lors de l'envoi.";
                }
            }
            require_once __DIR__ . '/../View/Rapport/Envoyer.php';
        }
    }
?>