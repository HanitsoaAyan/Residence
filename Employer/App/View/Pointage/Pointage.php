<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pointeuse du Personnel</title>
    <link rel="stylesheet" href="/Css/Index.css">
</head>
<body>
    <main class="pointage-page">
        <div class="pointage-container">
            <!-- Badge -->
            <div class="badge-pointage">
                <svg viewBox="0 0 24 24" width="14" height="14">
                    <circle cx="12" cy="12" r="10" stroke="#c9a84c" stroke-width="1.5" fill="none"/>
                    <path d="M12 8v4l3 3" stroke="#c9a84c" stroke-width="1.5"/>
                </svg>
                <span>Pointeuse du Personnel</span>
            </div>

            <div class="datetime">
                <span class="date" id="currentDate"></span>
                <span class="time" id="clock"></span>
            </div>

            <h2>Suivi des Heures</h2>
            <h1>Pointage employé</h1>

            <p class="description-pointage">
                Renseignez votre numéro CIN pour marquer votre arrivée ou votre départ. 
                Un seul pointage d'arrivée et de départ est enregistré par jour.
            </p>

            <div class="cin-form">
                <div class="cin-input-group">
                    <label for="cin">CIN EMPLOYER</label>
                    <div class="cin-input-wrapper">
                        <input type="text" id="cin" placeholder="EX. EMP001" maxlength="20" autofocus>
                        <button class="btn-valider-cin" onclick="verifierCIN()">VALIDER</button>
                    </div>
                </div>
                <p class="cin-info">Le CIN identifie votre fiche dans la table Employer.</p>
            </div>

            <div id="employerInfo" class="employer-info" style="display: none;">
                <div class="employer-card">
                   
                    <div class="employer-details">
                        <span class="employer-name" id="employerName"></span>
                        <span class="employer-poste" id="employerPoste"></span>
                    </div>
                    <div class="employer-status" id="employerStatus"></div>
                </div>
            </div>

            <div id="message" class="message" style="display: none;"></div>

            <div class="historique">
                <h3>Historique des Pointages</h3>
                <div class="table-wrapper">
                    <table class="table-pointage">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>CIN</th>
                                <th>Employé</th>
                                <th>Poste</th>
                                <th>Date</th>
                                <th>Arrivée</th>
                                <th>Départ</th>
                            </tr>
                        </thead>
                        <tbody id="historiqueBody">
                            <tr>
                                <td colspan="7" style="text-align:center;color:var(--text-body);padding:20px;">
                                    Chargement...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <a href="/" class="back-link">← Retour à l'accueil</a>
        </div>
    </main>

    <script>
        function updateClock() {
            const now = new Date();
            const jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
            const mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
            
            const jour = jours[now.getDay()];
            const jourNum = now.getDate();
            const moisNom = mois[now.getMonth()];
            const annee = now.getFullYear();
            
            const heures = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const secondes = String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById('currentDate').textContent = jour + ' ' + jourNum + ' ' + moisNom + ' ' + annee;
            document.getElementById('clock').textContent = heures + ':' + minutes + ':' + secondes;
        }
        setInterval(updateClock, 1000);
        updateClock();

        // ─── VÉRIFIER LE CIN ───
        function verifierCIN() 
        {
            const cin = document.getElementById('cin').value.trim().toUpperCase();
            
            if (cin === '') 
            {
                afficherMessage('Veuillez entrer un numéro CIN', 'error');
                return;
            }

            // Désactiver le bouton
            const btn = document.querySelector('.btn-valider-cin');
            btn.disabled = true;
            btn.textContent = 'Vérification...';

            // Vérifier le CIN
            fetch('/pointage/getEmployer?cin=' + encodeURIComponent(cin))
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Afficher les infos de l'employé
                        const emp = data.employer;
                        const status = data.status;
                        
                        document.getElementById('employerName').textContent = emp.Prenom + ' ' + emp.Nom;
                        document.getElementById('employerPoste').textContent = '📋 ' + emp.Poste;
                        
                        let statusText = '';
                        let statusClass = '';
                        
                        if (status === 'non_pointé') 
                        {
                            statusText = 'Prêt à pointer (Arrivée)';
                            statusClass = 'status-arrivee';
                        } 
                        else if (status === 'arrivé') 
                        {
                            statusText = 'Déjà arrivé à ' + data.pointage.Heure_arrivee + ' (Départ)';
                            statusClass = 'status-depart';
                        } else if (status === 'terminé') 
                        {
                            statusText = 'Terminé - Départ à ' + data.pointage.Heure_depart;
                            statusClass = 'status-termine';
                        }
                        
                        document.getElementById('employerStatus').textContent = statusText;
                        document.getElementById('employerStatus').className = 'employer-status ' + statusClass;
                        document.getElementById('employerInfo').style.display = 'block';
                        
                        // Si non pointé ou arrivé, proposer de pointer
                        if (status === 'non_pointé' || status === 'arrivé') {
                            enregistrerPointage(cin);
                        } else {
                            afficherMessage('Vous avez déjà terminé votre journée', 'info');
                            btn.disabled = false;
                            btn.textContent = 'VALIDER';
                        }
                    } else {
                        afficherMessage(data.message, 'error');
                        document.getElementById('employerInfo').style.display = 'none';
                        btn.disabled = false;
                        btn.textContent = 'VALIDER';
                    }
                })
                .catch(error => {
                    afficherMessage('Erreur de connexion', 'error');
                    btn.disabled = false;
                    btn.textContent = 'VALIDER';
                });
        }

        function enregistrerPointage(cin) 
        {
            const btn = document.querySelector('.btn-valider-cin');
            btn.textContent = 'Enregistrement...';

            fetch('/pointage/enregistrer', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'cin=' + encodeURIComponent(cin)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    afficherMessage(data.message, 'success');
                    
                    // Mettre à jour le statut
                    const statusDiv = document.getElementById('employerStatus');
                    if (data.type === 'arrivee') {
                        statusDiv.textContent = '🟡 Arrivé à ' + data.heure;
                        statusDiv.className = 'employer-status status-depart';
                    } else if (data.type === 'depart') {
                        statusDiv.textContent = '🔴 Parti à ' + data.heure;
                        statusDiv.className = 'employer-status status-termine';
                    }
                    
                    document.getElementById('cin').value = '';
                    chargerHistorique(); // Recharger l'historique
                } else {
                    afficherMessage(data.message, 'error');
                }
            })
            .catch(error => {
                afficherMessage('Erreur de connexion', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'VALIDER';
                document.getElementById('cin').focus();
            });
        }

        // ─── CHARGER L'HISTORIQUE ───
        function chargerHistorique() {
            fetch('/pointage/historique')
                .then(response => response.json())
                .then(data => {
                    const tbody = document.getElementById('historiqueBody');
                    tbody.innerHTML = '';
                    
                    if (data.length === 0 || data.error) {
                        tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--text-body);padding:20px;">Aucun pointage enregistré</td></tr>';
                        return;
                    }
                    
                    data.forEach(pointage => {
                        const tr = document.createElement('tr');
                        const depart = pointage.Heure_depart || '—';
                        const nomComplet = (pointage.Prenom || '') + ' ' + (pointage.Nom || '');
                        
                        tr.innerHTML = `
                            <td>${pointage.Id_pointage}</td>
                            <td><strong>${pointage.CIN_employer}</strong></td>
                            <td>${nomComplet}</td>
                            <td>${pointage.Poste || '—'}</td>
                            <td>${pointage.Date}</td>
                            <td>${pointage.Heure_arrivee}</td>
                            <td>${depart}</td>
                        `;
                        tbody.appendChild(tr);
                    });
                })
                .catch(error => {
                    console.error('Erreur:', error);
                });
        }

        // ─── AFFICHER UN MESSAGE ───
        function afficherMessage(texte, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = texte;
            messageDiv.className = 'message ' + type;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }

        // ─── VALIDER AVEC LA TOUCHE ENTRÉE ───
        document.getElementById('cin').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                verifierCIN();
            }
        });

        // ─── CHARGER L'HISTORIQUE AU DÉMARRAGE ───
        chargerHistorique();
    </script>
</body>
</html>