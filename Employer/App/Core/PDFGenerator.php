<?php
// App/Core/PDFGenerator.php

use Dompdf\Dompdf;
use Dompdf\Options;

class PDFGenerator
{
    private $dompdf;

    public function __construct()
    {
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        
        $this->dompdf = new Dompdf($options);
    }

    public function genererFacture($details, $reference)
    {
        $root = dirname(dirname(__DIR__));
        $upload_dir = $root . '/Public/uploads/factures/';
        
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        $html = $this->genererHTMLFacture($details, $reference);
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        $filename = 'facture_' . $reference . '.pdf';
        $filepath = $upload_dir . $filename;
        
        file_put_contents($filepath, $this->dompdf->output());
        return $filepath;
    }

    private function genererHTMLFacture($details, $reference)
    {
        $nom_client = $details['Prenom'] . ' ' . $details['Nom'];
        $date_facture = date('d/m/Y');
        $montant = number_format($details['Montant'], 0, ',', ' ');
        
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Facture {$reference}</title>
    <style>
        body { font-family: 'DejaVu Sans', Arial, sans-serif; }
        .invoice-box { max-width: 800px; margin: 0 auto; padding: 30px; }
        .header { border-bottom: 2px solid #c9a84c; padding-bottom: 20px; }
        .header h1 { color: #c9a84c; font-size: 28px; }
        .row { display: flex; justify-content: space-between; margin: 10px 0; }
        .label { color: #666; font-size: 12px; text-transform: uppercase; }
        .value { color: #333; font-size: 14px; font-weight: 500; }
        .table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .table th { background: #f5f0e8; padding: 10px; text-align: left; }
        .table td { padding: 10px; border-bottom: 1px solid #eee; }
        .total { text-align: right; font-size: 20px; font-weight: bold; color: #c9a84c; }
        .footer { text-align: center; font-size: 12px; color: #999; margin-top: 40px; }
        .stamp { color: #c9a84c; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h1>The Avotra Residence</h1>
            <p>Facture officielle</p>
            <p><strong>N° {$reference}</strong></p>
        </div>

        <div class="row">
            <div>
                <div class="label">Client</div>
                <div class="value">{$nom_client}</div>
                <div class="value">{$details['Email']}</div>
            </div>
            <div>
                <div class="label">Date</div>
                <div class="value">{$date_facture}</div>
                <div class="label">Mode de paiement</div>
                <div class="value">{$details['Mode_paiement']}</div>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Description</th>
                    <th style="text-align:right;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sejour - Reservation #{$details['Id_reservation']}</td>
                    <td style="text-align:right;">{$montant} Ar</td>
                </tr>
            </tbody>
        </table>

        <div class="total">Total : {$montant} Ar</div>

        <div class="footer">
            <div class="stamp">The Avotra Residence</div>
            <p>Cette facture fait office de preuve de paiement.</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
}