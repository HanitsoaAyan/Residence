<?php
class BudgetController
{
    private $model;

    public function __construct()
    {
        require_once __DIR__ . '/../Model/Budget.php';
        require_once __DIR__ . '/../Core/Session.php';
        $this->model = new Budget();
    }

    public function index()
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

        $id_directeur = $user['Id_user'];
        $erreur = null;
        $succes = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'creer') {
                $type    = trim($_POST['type'] ?? '');
                $montant = $_POST['montant'] ?? '';
                $periode = $_POST['periode'] ?? '';

                if (empty($type) || empty($montant) || empty($periode)) {
                    $erreur = "Veuillez remplir tous les champs.";
                } else {
                    $this->model->creer($type, $montant, $periode . '-01', 'Prévu', $id_directeur);
                    $succes = "Ligne de budget ajoutée.";
                }
            } elseif ($action === 'realiser') {
                $id_budget = $_POST['id_budget'] ?? '';
                if ($id_budget) {
                    $this->model->marquerRealise($id_budget, $id_directeur);
                    $succes = "Marqué comme réalisé.";
                }
            } elseif ($action === 'supprimer') {
                $id_budget = $_POST['id_budget'] ?? '';
                if ($id_budget) {
                    $this->model->supprimer($id_budget, $id_directeur);
                    $succes = "Ligne supprimée.";
                }
            }
        }

        $budgets     = $this->model->getAll($id_directeur);
        $totaux      = $this->model->getTotaux($id_directeur);
        $parType     = $this->model->getTotauxParType($id_directeur);

        require_once __DIR__ . '/../View/Budget/Budget.php';
    }
}