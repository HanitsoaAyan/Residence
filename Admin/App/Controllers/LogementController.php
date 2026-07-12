<?php
    require_once __DIR__ . '/../Model/Logement.php';

    class LogementController
    {
        private $logementModel;

        public function __construct()
        {
            $this->logementModel = new Logement();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $filter = $_GET['filter'] ?? 'all';
            $logements = $this->logementModel->getAll($filter);
            $stats = $this->logementModel->getStats();
            $user = session_get_user();

            require_once __DIR__ . '/../View/Logement/index.php';
        }

        public function ajouter()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = [
                    'id_logement' => $_POST['id_logement'] ?? null,
                    'id_admin' => 6,
                    'type_logement' => $_POST['type_logement'] ?? '',
                    'numero' => $_POST['numero'] ?? '',
                    'superficie' => $_POST['superficie'] ?? 0,
                    'capacite_max' => $_POST['capacite_max'] ?? 0,
                    'capacite_fille' => $_POST['capacite_fille'] ?? null,
                    'capacite_garcon' => $_POST['capacite_garcon'] ?? null,
                    'statut' => $_POST['statut'] ?? 'Disponible',
                    'prix_jour' => $_POST['prix_jour'] ?? null,
                    'prix_semaine' => $_POST['prix_semaine'] ?? null,
                    'prix_mois' => $_POST['prix_mois'] ?? null
                ];

                if (empty($data['id_logement']) || empty($data['type_logement']) || empty($data['numero'])) {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    $result = $this->logementModel->create($data);
                    if ($result) {
                        $succes = "Logement ajouté avec succès.";
                    } else {
                        $erreur = "Erreur lors de l'ajout. L'ID existe peut-être déjà.";
                    }
                }
            }

            require_once __DIR__ . '/../View/Logement/ajouter.php';
        }

        public function modifier()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $id = $_GET['id'] ?? null;
            if (!$id) {
                header('Location: /admin/logements');
                exit;
            }

            $logement = $this->logementModel->getById($id);
            if (!$logement) {
                header('Location: /admin/logements');
                exit;
            }

            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $data = [
                    'type_logement' => $_POST['type_logement'] ?? '',
                    'numero' => $_POST['numero'] ?? '',
                    'superficie' => $_POST['superficie'] ?? 0,
                    'capacite_max' => $_POST['capacite_max'] ?? 0,
                    'capacite_fille' => $_POST['capacite_fille'] ?? null,
                    'capacite_garcon' => $_POST['capacite_garcon'] ?? null,
                    'statut' => $_POST['statut'] ?? 'Disponible',
                    'prix_jour' => $_POST['prix_jour'] ?? null,
                    'prix_semaine' => $_POST['prix_semaine'] ?? null,
                    'prix_mois' => $_POST['prix_mois'] ?? null
                ];

                if (empty($data['type_logement']) || empty($data['numero'])) {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    $result = $this->logementModel->update($id, $data);
                    if ($result) {
                        $succes = "Logement modifié avec succès.";
                        $logement = $this->logementModel->getById($id);
                    } else {
                        $erreur = "Erreur lors de la modification.";
                    }
                }
            }

            require_once __DIR__ . '/../View/Logement/modifier.php';
        }

        public function supprimer()
        {
            header('Content-Type: application/json');
            session_require_login();

            if (!session_has_access(['admin'])) {
                echo json_encode(['success' => false, 'message' => 'Non autorisé']);
                return;
            }

            $id = $_POST['id'] ?? null;
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'ID manquant']);
                return;
            }

            $logement = $this->logementModel->getById($id);
            if (!$logement) {
                echo json_encode(['success' => false, 'message' => 'Logement non trouvé']);
                return;
            }

            $result = $this->logementModel->delete($id);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Logement supprimé']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
            }
        }
    }
?>