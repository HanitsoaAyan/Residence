<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un service - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-edit"></i> Modifier le service #<?= $service['Id_service'] ?></h2>
                <a href="/admin/services" class="btn-back">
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
                <div class="form-group">
                    <label>Nom du service <span class="required">*</span></label>
                    <input type="text" name="nom" value="<?= htmlspecialchars($service['Nom']) ?>" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Heure <span class="required">*</span></label>
                        <input type="time" name="heure_service" value="<?= date('H:i', strtotime($service['Heure_service'])) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Prix (Ar) <span class="required">*</span></label>
                        <input type="number" name="prix" value="<?= $service['Prix'] ?>" step="100" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Statut <span class="required">*</span></label>
                    <select name="statut" required>
                        <option value="Disponible" <?= $service['Statut'] === 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                        <option value="Indisponible" <?= $service['Statut'] === 'Indisponible' ? 'selected' : '' ?>>Indisponible</option>
                    </select>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Modifier
                </button>
            </form>
        </div>
    </main>
</body>
</html>