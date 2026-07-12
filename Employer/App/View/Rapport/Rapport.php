<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports</title>
    <link rel="stylesheet" href="/Css/Index.css">
</head>
<body>
    <main class="rapports-page">
        <section class="rapports-container">
            <h1>📊 Rapports</h1>
            <p class="sous-titre">
                <span>👤 Utilisateur : Jean Dupont</span> | 
                <span class="user-role">Rôle : Directeur</span>
            </p>

            <div style="display: flex; gap: 12px; flex-wrap: wrap; justify-content: space-between; align-items: center;">
                <a href="#" class="btn-creer">✏️ Créer un rapport</a>
                
                <div style="display: flex; gap: 8px;">
                    <a href="#" style="color: var(--gold-light); text-decoration: none; font-size: 0.85rem; border: 1px solid var(--border); padding: 6px 14px; border-radius: 4px;">📥 Exporter</a>
                </div>
            </div>

            <div class="filtres">
                <select>
                    <option value="">Tous les types</option>
                    <option value="activite">Rapport d'activité</option>
                    <option value="financier">Rapport financier</option>
                    <option value="occupation">Rapport d'occupation</option>
                    <option value="pointage">Rapport de pointage</option>
                </select>
                <select>
                    <option value="">Tous les statuts</option>
                    <option value="attente">En attente</option>
                    <option value="valide">Validé</option>
                    <option value="refuse">Refusé</option>
                </select>
                <input type="date" placeholder="Date début">
                <input type="date" placeholder="Date fin">
                <button class="btn-filtrer">Filtrer</button>
            </div>

            <table class="table-rapports">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Type</th>
                        <th class="mobile-hide">Auteur</th>
                        <th class="mobile-hide">Date</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>001</td>
                        <td>Rapport d'activité - Semaine 25</td>
                        <td>Activité</td>
                        <td class="mobile-hide">Jean Dupont</td>
                        <td class="mobile-hide">2026-07-01</td>
                        <td><span class="statut valide">Validé</span></td>
                        <td>
                            <a href="#" class="btn-voir">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td>002</td>
                        <td>Rapport financier - Juin 2026</td>
                        <td>Financier</td>
                        <td class="mobile-hide">Marie Rasoa</td>
                        <td class="mobile-hide">2026-06-30</td>
                        <td><span class="statut attente">En attente</span></td>
                        <td>
                            <a href="#" class="btn-voir">Voir</a>
                            <button class="btn-valider">✓ Valider</button>
                            <button class="btn-refuser">✗ Refuser</button>
                        </td>
                    </tr>
                    <tr>
                        <td>003</td>
                        <td>Rapport d'occupation - Juin 2026</td>
                        <td>Occupation</td>
                        <td class="mobile-hide">Sophie Andrianina</td>
                        <td class="mobile-hide">2026-06-28</td>
                        <td><span class="statut refuse">Refusé</span></td>
                        <td>
                            <a href="#" class="btn-voir">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td>004</td>
                        <td>Rapport de pointage - Juin 2026</td>
                        <td>Pointage</td>
                        <td class="mobile-hide">Jean Dupont</td>
                        <td class="mobile-hide">2026-06-25</td>
                        <td><span class="statut valide">Validé</span></td>
                        <td>
                            <a href="#" class="btn-voir">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td>005</td>
                        <td>Rapport mensuel - Juin 2026</td>
                        <td>Activité</td>
                        <td class="mobile-hide">Directeur</td>
                        <td class="mobile-hide">2026-06-20</td>
                        <td><span class="statut valide">Validé</span></td>
                        <td>
                            <a href="#" class="btn-voir">Voir</a>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="legende">
                <span><span class="dot-legende attente"></span> En attente</span>
                <span><span class="dot-legende valide"></span> Validé</span>
                <span><span class="dot-legende refuse"></span> Refusé</span>
                <span style="margin-left: auto;">Total : 5 rapports</span>
            </div>

            <a href="/" class="back-link">← Retour à l'accueil</a>
        </section>
    </main>
</body>
</html>