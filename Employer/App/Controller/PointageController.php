<?php
require_once __DIR__ . '/../Model/Pointage.php';

class PointageController {
    
    private $pointageModel;
    
    public function __construct() {
        $this->pointageModel = new Pointage();
    }
    
    // Afficher la page de pointage
    public function index() {
        require_once __DIR__ . '/../View/Pointage/Pointage.php';
    }
    
    // Récupérer les infos de l'employé par CIN
    public function getEmployer() {
        header('Content-Type: application/json');
        
        $cin = $_GET['cin'] ?? '';
        $cin = strtoupper(trim($cin));
        
        if (empty($cin)) {
            echo json_encode(['success' => false, 'message' => 'CIN requis']);
            return;
        }
        
        // Vérifier que le CIN est valide (EMP001 ou EMP002)
        if (!preg_match('/^EMP[0-9]{3}$/', $cin)) {
            echo json_encode(['success' => false, 'message' => 'Format CIN invalide. Ex: EMP001']);
            return;
        }
        
        $employer = $this->pointageModel->getEmployerByCIN($cin);
        
        if (!$employer) {
            echo json_encode(['success' => false, 'message' => 'CIN non trouvé: ' . $cin . '. Vérifiez EMP001 ou EMP002']);
            return;
        }
        
        // Vérifier si un pointage existe aujourd'hui
        $pointage = $this->pointageModel->getTodayPointage($cin);
        
        $status = 'non_pointé';
        if ($pointage) {
            if ($pointage['Heure_arrivee'] && !$pointage['Heure_depart']) {
                $status = 'arrivé';
            } elseif ($pointage['Heure_arrivee'] && $pointage['Heure_depart']) {
                $status = 'terminé';
            }
        }
        
        echo json_encode([
            'success' => true,
            'employer' => $employer,
            'pointage' => $pointage,
            'status' => $status
        ]);
    }
    
    // Enregistrer un pointage (arrivée ou départ)
    public function enregistrer() {
        header('Content-Type: application/json');
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
            return;
        }
        
        $cin = $_POST['cin'] ?? '';
        $cin = strtoupper(trim($cin));
        
        if (empty($cin)) {
            echo json_encode(['success' => false, 'message' => 'Veuillez entrer un CIN']);
            return;
        }
        
        try {
            // Vérifier si le CIN existe
            $employer = $this->pointageModel->getEmployerByCIN($cin);
            
            if (!$employer) {
                echo json_encode(['success' => false, 'message' => 'CIN non trouvé dans la base']);
                return;
            }
            
            $date = date('Y-m-d');
            $heure = date('H:i:s');
            
            // Vérifier si un pointage existe déjà aujourd'hui
            $pointage = $this->pointageModel->getTodayPointage($cin);
            
            if ($pointage) {
                // Pointage existe déjà
                if ($pointage['Heure_arrivee'] && $pointage['Heure_depart']) {
                    // Déjà parti
                    echo json_encode([
                        'success' => false, 
                        'message' => 'Vous avez déjà terminé votre journée',
                        'employer' => $employer
                    ]);
                    return;
                } elseif ($pointage['Heure_arrivee'] && !$pointage['Heure_depart']) {
                    // Enregistrer le départ
                    $this->pointageModel->updateDepart($pointage['Id_pointage'], $heure);
                    
                    echo json_encode([
                        'success' => true, 
                        'message' => 'Départ enregistré à ' . $heure,
                        'type' => 'depart',
                        'heure' => $heure,
                        'employer' => $employer
                    ]);
                    return;
                }
            } else {
                // Nouveau pointage - arrivée
                $this->pointageModel->createArrivee($cin, $date, $heure);
                
                echo json_encode([
                    'success' => true, 
                    'message' => 'Arrivée enregistrée à ' . $heure,
                    'type' => 'arrivee',
                    'heure' => $heure,
                    'employer' => $employer
                ]);
                return;
            }
            
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'enregistrement']);
            
        } catch (\PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur: ' . $e->getMessage()]);
        }
    }
    
    public function getHistorique() {
        header('Content-Type: application/json');
        
        try {
            $resultats = $this->pointageModel->getAll();
            echo json_encode($resultats);
        } catch (\PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
    
    // Récupérer les statistiques
    public function getStats() {
        header('Content-Type: application/json');
        
        try {
            $stats = $this->pointageModel->getStats();
            echo json_encode($stats);
        } catch (\PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}