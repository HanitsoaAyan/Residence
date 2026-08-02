<?php
require_once dirname(__DIR__) . '/Model/Facture.php';

class FactureController
{
    private $factureModel;

    public function __construct()
    {
        $this->factureModel = new Facture();
    }

    public function index()
    {
        $factures = $this->factureModel->getAll();
        $total = $this->factureModel->countAll();
        $totalMontant = $this->factureModel->totalMontant();
        require_once dirname(__DIR__) . '/View/Facture/Facture.php';
    }
}
?>