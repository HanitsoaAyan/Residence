<?php
    require_once __DIR__ . '/../Model/Service.php';

    class ServiceController
    {
        private $serviceModel;

        public function __construct()
        {
            $this->serviceModel = new Service();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['admin'])) {
                header('Location: /login');
                exit;
            }

            $services = $this->serviceModel->getAll();
            $user = session_get_user();

            require_once __DIR__ . '/../View/Service/index.php';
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
                $id_service = $_POST['id_service'] ?? null;
                $nom = trim($_POST['nom'] ?? '');
                $heure_service = $_POST['heure_service'] ?? '';
                $statut = $_POST['statut'] ?? 'Disponible';
                $prix = $_POST['prix'] ?? 0;

                if (empty($id_service) || empty($nom) || empty($heure_service) || empty($prix)) {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    $data = [
                        'id_service' => $id_service,
                        'id_admin' => 6,
                        'nom' => $nom,
                        'heure_service' => $heure_service,
                        'statut' => $statut,
                        'prix' => $prix
                    ];

                    $result = $this->serviceModel->create($data);
                    if ($result) {
                        $succes = "Service ajouté avec succès.";
                    } else {
                        $erreur = "Erreur lors de l'ajout. L'ID existe peut-être déjà.";
                    }
                }
            }

            require_once __DIR__ . '/../View/Service/ajouter.php';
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
                header('Location: /admin/services');
                exit;
            }

            $service = $this->serviceModel->getById($id);
            if (!$service) {
                header('Location: /admin/services');
                exit;
            }

            $erreur = null;
            $succes = null;

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $nom = trim($_POST['nom'] ?? '');
                $heure_service = $_POST['heure_service'] ?? '';
                $statut = $_POST['statut'] ?? 'Disponible';
                $prix = $_POST['prix'] ?? 0;

                if (empty($nom) || empty($heure_service) || empty($prix)) {
                    $erreur = "Veuillez remplir tous les champs obligatoires.";
                } else {
                    $data = [
                        'nom' => $nom,
                        'heure_service' => $heure_service,
                        'statut' => $statut,
                        'prix' => $prix
                    ];

                    $result = $this->serviceModel->update($id, $data);
                    if ($result) {
                        $succes = "Service modifié avec succès.";
                        $service = $this->serviceModel->getById($id);
                    } else {
                        $erreur = "Erreur lors de la modification.";
                    }
                }
            }

            require_once __DIR__ . '/../View/Service/modifier.php';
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

            $service = $this->serviceModel->getById($id);
            if (!$service) {
                echo json_encode(['success' => false, 'message' => 'Service non trouvé']);
                return;
            }

            $result = $this->serviceModel->delete($id);
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Service supprimé']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
            }
        }

        public function getLastId()
        {
            return $this->serviceModel->getLastId();
        }
    }
?>