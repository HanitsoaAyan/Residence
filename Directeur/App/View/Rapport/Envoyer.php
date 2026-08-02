<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Envoyer un rapport</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/Css/Rapport.css">
</head>
<body>
    <?php require_once APP_ROOT . '/App/View/Partials/Navbar.php'; ?>

    <?php
        $cin_prefill = $_GET['cin'] ?? ($_POST['cin_employer'] ?? '');

        $objet_prefill = '';
        if (!empty($_POST['objet'])) 
        {
            $objet_prefill = $_POST['objet'];
        } 
        elseif (!empty($_GET['re'])) 
        {
            $objet = trim($_GET['re']);
            if (stripos($objet, 'Re:') === 0) 
            {
                $objet_prefill = $objet;
            } 
            else 
            {
                $objet_prefill = 'Re: ' . $objet;
            }
        }
    ?>

    <main class="main-content">
        <div class="form-container">
            <div class="form-header">
                <h2><i class="fas fa-pen"></i> Envoyer un rapport</h2>
                <a href="/directeur/rapport" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>

            <?php if (!empty($erreur)): ?>
                <div class="toast toast-error"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <?php if (!empty($succes)): ?>
                <div class="toast toast-success"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <form method="POST" action="/directeur/rapport/envoyer">
                <div class="form-group">
                    <label>Destinataire (employé) <span class="required">*</span></label>
                    <select name="cin_employer" required>
                        <option value="">Sélectionner un employé</option>
                        <?php foreach ($employers as $e): ?>
                            <option value="<?= htmlspecialchars($e['CIN']) ?>"
                                <?= ($cin_prefill === $e['CIN']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($e['Prenom'] . ' ' . $e['Nom']) ?>
                                — <?= htmlspecialchars($e['Poste']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Objet <span class="required">*</span></label>
                    <input type="text" name="objet"
                           value="<?= htmlspecialchars($objet_prefill) ?>"
                           placeholder="Objet du rapport" required>
                </div>

                <div class="form-group">
                    <label>Message <span class="required">*</span></label>
                    <textarea name="contenu" rows="6"
                              placeholder="Votre message..." required><?= htmlspecialchars($_POST['contenu'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </form>
        </div>
    </main>
</body>
</html>