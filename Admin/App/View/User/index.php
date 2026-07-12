<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Utilisateurs - Administration</title>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link rel="stylesheet" href="/Css/Admin.css">
    </head>
    <body>
        <?php require_once __DIR__ . '/../Partials/Navbar.php'; ?>

        <main class="main-content">
            <div class="page-header">
                <div class="header-left">
                    <h1> Gestion des utilisateurs</h1>
                    <p class="subtitle">Gerer tous les utilisateurs de la plateforme</p>
                </div>
                <br>
                <div class="header-right">
                    <a href="/admin/users/ajouter" class="btn-add">
                        <i class="fas fa-plus"></i> Ajouter un utilisateur
                    </a>
                </div>
            </div>

            <!-- Filtres -->
            <div class="filters">
                <a href="/admin/users?filter=all" class="filter-btn <?= ($_GET['filter'] ?? 'all') === 'all' ? 'active' : '' ?>">Tous</a>
                <a href="/admin/users?filter=client" class="filter-btn <?= ($_GET['filter'] ?? '') === 'client' ? 'active' : '' ?>">Clients</a>
                <a href="/admin/users?filter=employer" class="filter-btn <?= ($_GET['filter'] ?? '') === 'employer' ? 'active' : '' ?>">Employés</a>
                <a href="/admin/users?filter=admin" class="filter-btn <?= ($_GET['filter'] ?? '') === 'admin' ? 'active' : '' ?>">Admins</a>
                <a href="/admin/users?filter=directeur" class="filter-btn <?= ($_GET['filter'] ?? '') === 'directeur' ? 'active' : '' ?>">Directeurs</a>
            </div>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-list-ul"></i> Liste des utilisateurs</h3>
                    <span class="badge-count"><?= count($users) ?> utilisateur(s)</span>
                </div>

                <div id="messageContainer"></div>

                <?php if (!empty($users)): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>#ID</th>
                                    <th>Nom</th>
                                    <th>Prenom</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u): ?>
                                    <tr>
                                        <td><strong>#<?= $u['Id_user'] ?></strong></td>
                                        <td><?= htmlspecialchars($u['Nom']) ?></td>
                                        <td><?= htmlspecialchars($u['Prenom']) ?></td>
                                        <td><?= htmlspecialchars($u['Email']) ?></td>
                                        <td>
                                            <span class="role-badge role-<?= strtolower($u['Section']) ?>">
                                                <?= ucfirst($u['Section']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="actions">
                                                <a href="/admin/users/modifier?id=<?= $u['Id_user'] ?>" class="btn-action btn-edit" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <?php if ($u['Section'] !== 'client'): ?>
                                                    <button class="btn-action btn-delete" onclick="supprimerUser(<?= $u['Id_user'] ?>)" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <span class="no-action" title="Les clients ne peuvent pas etre supprimes">—</span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>Aucun utilisateur trouve</p>
                    </div>
                <?php endif; ?>
            </div>
        </main>

        <script>
            function supprimerUser(id) {
                if (!confirm('Voulez-vous vraiment supprimer cet utilisateur ? Cette action est irreversible.')) return;

                fetch('/admin/users/supprimer', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(data.message, 'success');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showMessage(data.message, 'error');
                    }
                })
                .catch(() => showMessage('Erreur de connexion', 'error'));
            }

            function showMessage(message, type) {
                const container = document.getElementById('messageContainer');
                const div = document.createElement('div');
                div.className = 'message ' + type;
                div.textContent = message;
                container.innerHTML = '';
                container.appendChild(div);

                setTimeout(() => {
                    div.style.opacity = '0';
                    setTimeout(() => div.remove(), 500);
                }, 5000);
            }
        </script>
    </body>
</html>