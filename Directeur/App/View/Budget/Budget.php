<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="/Css/Dashboard.css">
        <title>Budget — Directeur</title>
    </head>
    <body>

        <?php require_once dirname(dirname(__FILE__)) . '/Partials/Navbar.php'; ?>

        <main class="dir-main">

            <h1 class="dir-title">Budget</h1>

            <?php if ($erreur): ?>
                <div class="dir-alert dir-alert-error"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
            <?php if ($succes): ?>
                <div class="dir-alert dir-alert-success"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <!-- Totaux -->
            <div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
                <div class="stat-card">
                    <span class="stat-label">Total prévu</span>
                    <span class="stat-value"><?= number_format($totaux['Prévu'], 0, ',', ' ') ?> Ar</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Total réalisé</span>
                    <span class="stat-value"><?= number_format($totaux['Réalisé'], 0, ',', ' ') ?> Ar</span>
                </div>
                <div class="stat-card">
                    <span class="stat-label">Écart</span>
                    <span class="stat-value"><?= number_format($totaux['Prévu'] - $totaux['Réalisé'], 0, ',', ' ') ?> Ar</span>
                </div>
            </div>

            <!-- Formulaire ajout -->
            <div class="dir-section">
                <h2>Ajouter une ligne de budget</h2>
                <form method="POST" class="budget-form">
                    <input type="hidden" name="action" value="creer">
                    <div class="budget-form-row">
                        <div class="form-group">
                            <label>Catégorie</label>
                            <input type="text" name="type" placeholder="Ex: Nourriture, Salaires..." required>
                        </div>
                        <div class="form-group">
                            <label>Montant (Ar)</label>
                            <input type="number" name="montant" min="0" step="1000" required>
                        </div>
                        <div class="form-group">
                            <label>Période</label>
                            <input type="month" name="periode" required>
                        </div>
                        <button type="submit" class="btn-add">Ajouter</button>
                    </div>
                </form>
            </div>

            <!-- Comparaison par catégorie -->
            <div class="dir-section">
                <h2>Comparaison par catégorie</h2>
                <table class="dir-table">
                    <thead>
                        <tr>
                            <th>Catégorie</th>
                            <th>Prévu</th>
                            <th>Réalisé</th>
                            <th>Écart</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($parType as $t): ?>
                            <tr>
                                <td><?= htmlspecialchars($t['Type']) ?></td>
                                <td><?= number_format($t['Prevu'], 0, ',', ' ') ?> Ar</td>
                                <td><?= number_format($t['Realise'], 0, ',', ' ') ?> Ar</td>
                                <td><?= number_format($t['Prevu'] - $t['Realise'], 0, ',', ' ') ?> Ar</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Liste détaillée -->
            <div class="dir-section">
                <h2>Toutes les lignes de budget</h2>
                <table class="dir-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Catégorie</th>
                            <th>Montant</th>
                            <th>Période</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($budgets as $b): ?>
                            <tr>
                                <td><?= htmlspecialchars($b['Id_budget']) ?></td>
                                <td><?= htmlspecialchars($b['Type']) ?></td>
                                <td><?= number_format($b['Montant'], 0, ',', ' ') ?> Ar</td>
                                <td><?= date('m/Y', strtotime($b['Periode'])) ?></td>
                                <td>
                                    <span class="dir-badge <?= $b['Statut'] === 'Prévu' ? 'dir-badge-en-attente' : 'dir-badge-confirmée' ?>">
                                        <?= htmlspecialchars($b['Statut']) ?>
                                    </span>
                                </td>
                                <td class="budget-actions">
                                    <?php if ($b['Statut'] === 'Prévu'): ?>
                                        <form method="POST" style="display:inline">
                                            <input type="hidden" name="action" value="realiser">
                                            <input type="hidden" name="id_budget" value="<?= $b['Id_budget'] ?>">
                                            <button type="submit" class="btn-mini">Marquer réalisé</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" style="display:inline"
                                          onsubmit="return confirm('Supprimer cette ligne ?');">
                                        <input type="hidden" name="action" value="supprimer">
                                        <input type="hidden" name="id_budget" value="<?= $b['Id_budget'] ?>">
                                        <button type="submit" class="btn-mini btn-mini-danger">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </main>
    </body>
</html>