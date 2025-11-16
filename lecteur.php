<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Lecteurs - Librairie</title>
    <link rel="stylesheet" href="Lecteur.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
</head>
<body>
    <header class="site-header">
        <div class="navbar">
            <div class="brand">
                <h1><a href="principal.php">La lecture nourrit l'esprit</a></h1>
            </div>
            
            <div class="nav-container">
                <nav class="main-nav" aria-label="Navigation principale">
                    <ul>
                        <li><a href="principal.php">Accueil</a></li>
                        <li><a href="lecteur.php" class="active">Lecteurs</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Section des statistiques -->
        <div class="stats-container">
            <?php
            $serveur = "localhost";
            $login = "root";
            $password = "root";
            
            try {
                $connexion = new PDO("mysql:host=$serveur; dbname=librairie", $login, $password);
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Compter le nombre total de lecteurs
                $reqLecteurs = $connexion->query("SELECT COUNT(*) as total FROM lecteurs");
                $totalLecteurs = $reqLecteurs->fetch()['total'];

                // Compter le nombre total d'emprunts
                $reqEmprunts = $connexion->query("SELECT COUNT(*) as total FROM liste_lecteur");
                $totalEmprunts = $reqEmprunts->fetch()['total'];

                // Compter les emprunts en cours
                $reqEmpruntsEnCours = $connexion->query("SELECT COUNT(*) as total FROM liste_lecteur WHERE date_retour IS NULL OR date_retour > NOW()");
                $empruntsEnCours = $reqEmpruntsEnCours->fetch()['total'];

                echo '<div class="stat-card">';
                echo '<span class="stat-number">' . $totalLecteurs . '</span>';
                echo '<span class="stat-label">Lecteurs inscrits</span>';
                echo '</div>';

                echo '<div class="stat-card">';
                echo '<span class="stat-number">' . $totalEmprunts . '</span>';
                echo '<span class="stat-label">Emprunts total</span>';
                echo '</div>';

                echo '<div class="stat-card">';
                echo '<span class="stat-number">' . $empruntsEnCours . '</span>';
                echo '<span class="stat-label">Emprunts en cours</span>';
                echo '</div>';

            } catch (PDOException $e) {
                // Les statistiques échouent silencieusement
            }
            ?>
        </div>

        <!-- Section des lecteurs -->
        <div class="section">
            <h2>Liste des Lecteurs</h2>
            <div class="lecteurs-list">
                <?php
                try {
                    $connexion = new PDO("mysql:host=$serveur; dbname=librairie", $login, $password);
                    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    $requeteLibrairie = $connexion->prepare("SELECT * FROM lecteurs ORDER BY nom, prenom");
                    $requeteLibrairie->execute();
                    $resultats = $requeteLibrairie->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($resultats) > 0) {
                        foreach ($resultats as $lecteur) {
                            echo '<div class="lecteur-card">';
                            echo '<h3><i class="fas fa-user"></i> ' . htmlspecialchars($lecteur['nom']) . ' ' . htmlspecialchars($lecteur['prenom']) . '</h3>';
                            echo '<p><strong><i class="fas fa-envelope"></i> Email:</strong> ' . htmlspecialchars($lecteur['email']) . '</p>';
                            echo '<p><strong><i class="fas fa-phone"></i> Téléphone:</strong> ' . htmlspecialchars($lecteur['telephone']) . '</p>';
                            
                            // Compter les emprunts du lecteur
                            $reqEmpruntsLecteur = $connexion->prepare("SELECT COUNT(*) as nb_emprunts FROM liste_lecteur WHERE id_lecteur= ?");
                            $reqEmpruntsLecteur->execute([$lecteur['id']]);
                            $nbEmprunts = $reqEmpruntsLecteur->fetch()['nb_emprunts'];
                            
                            echo '<p><strong><i class="fas fa-book"></i> Emprunts:</strong> ' . $nbEmprunts . ' livre(s)</p>';
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="info-message">';
                        echo '<i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>';
                        echo '<p>Aucun lecteur inscrit pour le moment.</p>';
                        echo '</div>';
                    }   
                } catch (PDOException $e) {
                    echo '<div class="error-message">';
                    echo '<i class="fas fa-exclamation-triangle"></i> Erreur de connexion à la base de données.';
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <!-- Section des emprunts -->
        <div class="section">
            <h2>Livres Empruntés</h2>
            <div class="emprunt-list">
                <?php
                try {
                    $connexion = new PDO("mysql:host=$serveur; dbname=librairie", $login, $password);
                    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Requête améliorée avec jointure pour avoir les noms des livres et lecteurs
                    $requeteEmprunts = $connexion->prepare("
                        SELECT ll.*, l.titre as livre_titre, lect.nom as lecteur_nom, lect.prenom as lecteur_prenom 
                        FROM liste_lecteur ll 
                        LEFT JOIN livres l ON ll.id_livre = l.id 
                        LEFT JOIN lecteurs lect ON ll.id_lecteur = lect.id 
                        ORDER BY ll.date_emprunt DESC
                    ");
                    $requeteEmprunts->execute();
                    $emprunts = $requeteEmprunts->fetchAll(PDO::FETCH_ASSOC);

                    if (count($emprunts) > 0) {
                        foreach ($emprunts as $emprunt) {
                            echo '<div class="emprunt-card">';
                            
                            // Informations du lecteur
                            if ($emprunt['lecteur_nom']) {
                                echo '<p><strong><i class="fas fa-user"></i> Lecteur:</strong> ' . htmlspecialchars($emprunt['lecteurs_nom']) . ' ' . htmlspecialchars($emprunt['lecteurs_prenom']) . '</p>';
                            } else {
                                echo '<p><strong><i class="fas fa-user"></i> Lecteur ID:</strong> ' . htmlspecialchars($emprunt['id_lecteur']) . '</p>';
                            }
                            
                            // Informations du livre
                            if ($emprunt['livre_titre']) {
                                echo '<p><strong><i class="fas fa-book"></i> Livre:</strong> ' . htmlspecialchars($emprunt['livre_titre']) . '</p>';
                            } else {
                                echo '<p><strong><i class="fas fa-book"></i> Livre ID:</strong> ' . htmlspecialchars($emprunt['id_livre']) . '</p>';
                            }
                            
                            echo '<p><strong><i class="fas fa-calendar-alt"></i> Date d\'emprunt:</strong> ' . htmlspecialchars($emprunt['date_emprunt']) . '</p>';
                            
                            // Gestion de la date de retour avec style conditionnel
                            if ($emprunt['date_retour']) {
                                $dateRetour = new DateTime($emprunt['date_retour']);
                                $aujourdhui = new DateTime();
                                
                                if ($dateRetour < $aujourdhui) {
                                    echo '<p><strong><i class="fas fa-exclamation-triangle"></i> Date de retour:</strong> <span class="date-retour retard">' . htmlspecialchars($emprunt['date_retour']) . ' (En retard)</span></p>';
                                } else if ($dateRetour->diff($aujourdhui)->days <= 3) {
                                    echo '<p><strong><i class="fas fa-clock"></i> Date de retour:</strong> <span class="date-retour bientot">' . htmlspecialchars($emprunt['date_retour']) . ' (Bientôt)</span></p>';
                                } else {
                                    echo '<p><strong><i class="fas fa-check"></i> Date de retour:</strong> <span class="date-retour ok">' . htmlspecialchars($emprunt['date_retour']) . '</span></p>';
                                }
                            } else {
                                echo '<p><strong><i class="fas fa-sync-alt"></i> Date de retour:</strong> <span class="badge badge-warning">Non retourné</span></p>';
                            }
                            
                            echo '</div>';
                        }
                    } else {
                        echo '<div class="info-message">';
                        echo '<i class="fas fa-book-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>';
                        echo '<p>Aucun emprunt enregistré pour le moment.</p>';
                        echo '</div>';
                    }
                } catch (PDOException $e) {
                    echo '<div class="error-message">';
                    echo '<i class="fas fa-exclamation-triangle"></i> Erreur de connexion à la base de données.';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        // Animation de chargement
        document.addEventListener('DOMContentLoaded', function() {
            // Ajouter une animation de fade in aux cartes
            const cards = document.querySelectorAll('.lecteur-card, .emprunt-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });

            // Mise à jour automatique des dates
            function updateDates() {
                const aujourdhui = new Date();
                const datesRetour = document.querySelectorAll('.date-retour');
                
                datesRetour.forEach(dateElement => {
                    // Cette fonction pourrait être étendue pour mettre à jour les statuts en temps réel
                });
            }
            
            setInterval(updateDates, 60000); // Mise à jour toutes les minutes
        });
    </script>
</body>
</html>