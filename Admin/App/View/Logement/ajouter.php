<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un logement - Administration</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Admin.css">
</head>
<body>
    <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

    <main class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-home"></i> Ajouter un logement</h2>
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
                        <label>ID Logement <span class="required">*</span></label>
                        <input type="number" name="id_logement" value="<?= $this->logementModel->getLastId() ?>" readonly>
                    </div>
                    <div class="form-group">
                        <label>Type <span class="required">*</span></label>
                        <select name="type_logement" required>
                            <option value="">Selectionner</option>
                            <option value="Pensionnat">Pensionnat</option>
                            <option value="Maison">Maison</option>
                            <option value="Maison de vacances">Maison de vacances</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Numero <span class="required">*</span></label>
                        <input type="text" name="numero" placeholder="M-201" required>
                    </div>
                    <div class="form-group">
                        <label>Superficie (m²) <span class="required">*</span></label>
                        <input type="number" name="superficie" placeholder="70" step="0.01" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Capacite max <span class="required">*</span></label>
                        <input type="number" name="capacite_max" placeholder="4" required>
                    </div>
                    <div class="form-group">
                        <label>Statut <span class="required">*</span></label>
                        <select name="statut" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Occupé">Occupé</option>
                        </select>
                    </div>
                </div>

                <div class="form-row" id="pensionnat-fields">
                    <div class="form-group">
                        <label>Capacite filles</label>
                        <input type="number" name="capacite_fille" placeholder="0">
                    </div>
                    <div class="form-group">
                        <label>Capacite garcons</label>
                        <input type="number" name="capacite_garcon" placeholder="0">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Prix / jour (Ar)</label>
                        <input type="number" name="prix_jour" placeholder="20000" step="100">
                    </div>
                    <div class="form-group">
                        <label>Prix / semaine (Ar)</label>
                        <input type="number" name="prix_semaine" placeholder="100000" step="100">
                    </div>
                </div>

                <div class="form-group">
                    <label>Prix / mois (Ar)</label>
                    <input type="number" name="prix_mois" placeholder="250000" step="100">
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Ajouter
                </button>
            </form>
        </div>
    </main>

    <script>
        document.querySelector('select[name="type_logement"]').addEventListener('change', function() {
            const pensionnat = document.getElementById('pensionnat-fields');
            if (this.value === 'Pensionnat') {
                pensionnat.style.display = 'grid';
            } else {
                pensionnat.style.display = 'none';
            }
        });
    </script>
</body>
</html>