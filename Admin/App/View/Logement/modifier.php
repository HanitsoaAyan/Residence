<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un logement - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-edit"></i> Modifier le logement #<?= $logement['Id_logement'] ?></h2>
                <a href="/admin/logements" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (isset($erreur)): ?>
                <div class="alert alert-error"><?= $erreur ?></div>
            <?php endif; ?>

            <?php if (isset($succes)): ?>
                <div class="alert alert-success"><?= $succes ?></div>
            <?php endif; ?>

            <form method="POST" class="form">
                <div class="form-row">
                    <div class="form-group">
                        <label>Type <span class="required">*</span></label>
                        <select name="type_logement" required>
                            <option value="Pensionnat" <?= $logement['Type_logement'] === 'Pensionnat' ? 'selected' : '' ?>>Pensionnat</option>
                            <option value="Maison" <?= $logement['Type_logement'] === 'Maison' ? 'selected' : '' ?>>Maison</option>
                            <option value="Maison de vacances" <?= $logement['Type_logement'] === 'Maison de vacances' ? 'selected' : '' ?>>Maison de vacances</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Numero <span class="required">*</span></label>
                        <input type="text" name="numero" value="<?= htmlspecialchars($logement['Numero']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Superficie (m²) <span class="required">*</span></label>
                        <input type="number" name="superficie" value="<?= $logement['Superficie'] ?>" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label>Capacite max <span class="required">*</span></label>
                        <input type="number" name="capacite_max" value="<?= $logement['Capacite_max'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Capacite filles</label>
                        <input type="number" name="capacite_fille" value="<?= $logement['Capacite_fille'] ?? 0 ?>">
                    </div>
                    <div class="form-group">
                        <label>Capacite garcons</label>
                        <input type="number" name="capacite_garcon" value="<?= $logement['Capacite_garcon'] ?? 0 ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Statut <span class="required">*</span></label>
                    <select name="statut" required>
                        <option value="Disponible" <?= $logement['Statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="Occupé" <?= $logement['Statut'] === 'Occupé' ? 'selected' : '' ?>>Occupé</option>
                    </select>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Prix / jour (Ar)</label>
                        <input type="number" name="prix_jour" value="<?= $logement['Prix_jour'] ?? '' ?>" step="100">
                    </div>
                    <div class="form-group">
                        <label>Prix / semaine (Ar)</label>
                        <input type="number" name="prix_semaine" value="<?= $logement['Prix_semaine'] ?? '' ?>" step="100">
                    </div>
                </div>

                <div class="form-group">
                    <label>Prix / mois (Ar)</label>
                    <input type="number" name="prix_mois" value="<?= $logement['Prix_mois'] ?? '' ?>" step="100">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Modifier
                </button>
            </form>
        </div>
    </main>
</body>
</html>