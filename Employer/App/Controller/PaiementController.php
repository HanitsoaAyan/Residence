<?php

    require_once __DIR__ . '/../Model/Paiement.php';
    require_once __DIR__ . '/../Model/Reservation.php';

    class PaiementController
    {
        private $paiementModel;
        private $reservationModel;

        public function __construct()
        {
            $this->paiementModel = new Paiement();
            $this->reservationModel = new Reservation();
        }

        public function index()
        {
            session_require_login();
            if (!session_has_access(['employer', 'admin']))
            {
                header('Location: /login');
                exit;
            }

            $paiements = $this->paiementModel->getAll();
            if ($paiements === null) {
                $paiements = [];
            }
            
            $user = session_get_user();

            require_once __DIR__ . '/../View/Paiement/Paiement.php';
        }

        public function ajouter()
        {
            session_require_login();
            if (!session_has_access(['employer', 'admin'])) 
            {
                header('Location: /login');
                exit;
            }

            $reservations = $this->reservationModel->getAllForPaiement();
            if ($reservations === null) 
            {
                $reservations = [];
            }
            
            $user = session_get_user();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
            {
                $data = [
                    'id_reservation' => $_POST['id_reservation'] ?? null,
                    'date' => $_POST['date'] ?? date('Y-m-d'),
                    'mode_paiement' => $_POST['mode_paiement'] ?? 'carte',
                    'montant' => $_POST['montant'] ?? 0,
                    'statut' => $_POST['statut'] ?? 'Payé',
                    'commentaire' => $_POST['commentaire'] ?? null
                ];

                if (empty($data['id_reservation']) || empty($data['montant'])) 
                {
                    $_SESSION['error'] = 'Veuillez remplir tous les champs obligatoires';
                } 
                else 
                {
                    $result = $this->paiementModel->create($data);
                    if ($result['success']) 
                    {
                        $_SESSION['success'] = 'Paiement créé avec succès. Référence: ' . $result['reference'];

                        // ── Génération automatique de la facture si le paiement est confirmé ──
                        if (strtolower($data['statut']) === 'payé') 
                        {
                            require_once __DIR__ . '/../Model/Facture.php';
                            $factureModel = new Facture();
                            $id_facture = $factureModel->genererDepuisPaiement($result['id_paiement']);

                            if ($id_facture) 
                            {
                                $facture = $factureModel->getById($id_facture);
                                $_SESSION['success'] .= ' Facture ' . $facture['Reference'] . ' générée.';
                            }
                        }

                        header('Location: /paiement');
                        exit;
                    } 
                    else 
                    {
                        $_SESSION['error'] = $result['message'];
                    }
                }
            }

            require_once __DIR__ . '/../View/Paiement/Ajouter.php';
        }
        public function details()
        {
            session_require_login();
            if (!session_has_access(['employer', 'admin'])) 
            {
                header('Location: /login');
                exit;
            }

            $id_paiement = $_GET['id'] ?? null;
            if (!$id_paiement) 
            {
                header('Location: /paiement');
                exit;
            }

            $paiement = $this->paiementModel->getById($id_paiement);
            if (!$paiement) 
            {
                $_SESSION['error'] = 'Paiement non trouvé';
                header('Location: /paiement');
                exit;
            }

            require_once __DIR__ . '/../View/Paiement/Detail.php';
        }

        public function genererFacture()
        {
            header('Content-Type: application/json');
            session_require_login();

            if (!session_has_access(['employer', 'admin'])) 
            {
                echo json_encode(['success' => false, 'message' => 'Accès refusé']);
                exit;
            }

            $id_paiement = $_POST['id_paiement'] ?? null;

            if (!$id_paiement) 
            {
                echo json_encode(['success' => false, 'message' => 'Paiement introuvable']);
                exit;
            }

            require_once __DIR__ . '/../Model/Facture.php';
            $factureModel = new Facture();

            $id_facture = $factureModel->genererDepuisPaiement($id_paiement);

            if (!$id_facture) 
            {
                echo json_encode(['success' => false, 'message' => 'Impossible de générer la facture (déjà existante ou paiement non confirmé)']);
                exit;
            }

            $facture = $factureModel->getById($id_facture);

            echo json_encode(['success' => true, 'reference' => $facture['Reference']]);
            exit;
        }
        public function confirmer()
        {
            header('Content-Type: application/json');
            session_require_login();

            if (!session_has_access(['employer', 'admin'])) {
                echo json_encode(['success' => false, 'message' => 'Accès refusé']);
                exit;
            }

            $id_paiement = $_POST['id_paiement'] ?? null;
            if (!$id_paiement) {
                echo json_encode(['success' => false, 'message' => 'Paiement introuvable']);
                exit;
            }

            $ok = $this->paiementModel->confirmer($id_paiement);
            if (!$ok) {
                echo json_encode(['success' => false, 'message' => 'Impossible de confirmer (déjà payé ou introuvable)']);
                exit;
            }

            echo json_encode(['success' => true, 'message' => 'Paiement confirmé']);
            exit;
        }
    }
?>