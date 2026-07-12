<!-- App/View/Paiement/ajouter.php -->
<?php 
session_require_login();
$user = session_get_user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau paiement - The Avotra Residence</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Paiement.css">
    <style>
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            border-radius: 14px;
            padding: 30px 35px;
        }
        .form-container h2 {
            font-family: 'Playfair Display', serif;
            color: #ffffff;
            margin-bottom: 25px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            color: #ffffff;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: rgba(201, 168, 76, 0.3);
            box-shadow: 0 0 0 3px rgba(201, 168, 76, 0.05);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
            font-family: inherit;
        }
        .form-group select option {
            background: #1c1f2a;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #c9a84c, #b8973a);
            border: none;
            border-radius: 8px;
            color: #0d0f14;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(201, 168, 76, 0.3);
        }
        .btn-cancel {
            display: inline-block;
            margin-top: 10px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            transition: color 0.2s;
        }
        .btn-cancel:hover {
            color: #ffffff;
        }
        .required {
            color: #e74c3c;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .form-container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>
    
    <main class="main-content">
        <div class="form-container">
            <h2><i class="fas fa-plus-circle" style="color: #c9a84c;"></i> Nouveau paiement</h2>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error" style="margin-bottom: 20px;">
                    <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Réservation <span class="required">*</span></label>
                    <select name="id_reservation" required>
                        <option value="">Sélectionner une réservation</option>
                        <?php foreach ($reservations as $r): ?>
                            <option value="<?= $r['Id_reservation'] ?>">
                                #<?= $r['Id_reservation'] ?> - <?= htmlspecialchars($r['Prenom'] . ' ' . $r['Nom']) ?>
                                (<?= htmlspecialchars($r['Type_logement'] ?? 'Service') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Date <span class="required">*</span></label>
                        <input type="date" name="date" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Montant (Ar) <span class="required">*</span></label>
                        <input type="number" name="montant" step="100" min="0" placeholder="0" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Mode de paiement <span class="required">*</span></label>
                        <select name="mode_paiement" required>
                            <option value="carte">Carte bancaire</option>
                            <option value="mobile">Mobile Money</option>
                            <option value="especes">Espèces</option>
                            <option value="virement">Virement bancaire</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Statut <span class="required">*</span></label>
                        <select name="statut" required>
                            <option value="Payé">Payé</option>
                            <option value="En attente">En attente</option>
                            <option value="Annulé">Annulé</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Commentaire</label>
                    <textarea name="commentaire" placeholder="Informations complémentaires..."></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Enregistrer le paiement
                </button>
                <br>
                <a href="/paiement" class="btn-cancel">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </form>
        </div>
    </main>
</body>
</html>