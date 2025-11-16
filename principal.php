<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librairie</title>
    <link rel="stylesheet" href="principal.css">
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
                        <li><a href="principal.php" class="active">Accueil</a></li>
                        <li><a href="ajouter_livre.php">+livre</a></li>
                        <li><a href="lecteur.php">Lecteurs</a></li>
                   
                    </ul>
                </nav>

                <div class="search-section">
                    <form class="search-form" role="search" action="recherche.php" method="get">
                        <input type="search" name="q" id="Rech" placeholder="Recherche ?" aria-label="Recherche de livres" required>
                        <div class="filters">
                            <label><input type="radio" name="type" value="titre" checked> Titre</label>
                            <label><input type="radio" name="type" value="auteur"> Auteur</label>
                        </div>
                        <button type="submit" aria-label="Lancer la recherche">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>

                    <button class="theme-toggle" id="themeToggle" aria-label="Changer le thème">
                        <i class="fas fa-moon"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>
   
    <div class="box-general">
        <h2>Nos Livres</h2>
        <div class='livres-grid'>
            <?php
            $serveur = "localhost";
            $login = "root";
            $password = "root";
            try {
                $connexion = new PDO("mysql:host=$serveur; dbname=librairie", $login, $password);
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                $requeteLibrairie = $connexion->prepare("SELECT * FROM livres");
                $requeteLibrairie->execute();
                $resultats = $requeteLibrairie->fetchAll(PDO::FETCH_ASSOC);

                if (empty($resultats)) {
                    echo "<p style='grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--text-color); opacity: 0.7;'>Aucun livre disponible pour le moment.</p>";
                } else {
                    foreach ($resultats as $ligne) {
                        echo "<div class='livre-item'>";
                        echo "<img class='livre-image' 
                                 src='" . htmlspecialchars($ligne['image']) . "' 
                                 alt='Couverture du livre " . htmlspecialchars($ligne['titre']) . "'
                                 data-titre='" . htmlspecialchars($ligne['titre']) . "'
                                 data-auteur='" . htmlspecialchars($ligne['auteur']) . "'
                                 data-description='" . htmlspecialchars($ligne['description']) . "'
                                 data-maison_edition='" . htmlspecialchars($ligne['maison_edition']) . "'
                                 data-nombre_exemplaire='" . htmlspecialchars($ligne['nombre_exemplaire']) . "'
                                 onclick='openModal(this)' />";
                        echo "<h3>" . htmlspecialchars($ligne['titre']) . "</h3>";
                        echo "<p><strong>Auteur:</strong> " . htmlspecialchars($ligne['auteur']) . "</p>";
                        echo "</div>";
                    }
                }
            } catch (PDOException $e) {
                echo "<p style='grid-column: 1 / -1; text-align: center; padding: 3rem; color: var(--accent-color);'>Erreur de connexion à la base de données.</p>";
            }
            ?>
        </div>
        
        <a href="ajouter_livre.php" class="btn-ajouter">
            <i class="fas fa-plus-circle"></i> Ajouter un livre
        </a>
    </div>

    <!-- Modal de détail amélioré -->
    <div id="bookModal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="modalTitle">
        <div class="modal-content">
            <button class="close" onclick="closeModal()" aria-label="Fermer la fenêtre">&times;</button>
            <img id="modalImage" class="modal-image" src="" alt="">
            <h2 id="modalTitle" class="modal-title"></h2>
            <div class="modal-info">
                <p><strong>Auteur:</strong> <span id="modalAuteur"></span></p>
                <p><strong>Description:</strong> <span id="modalDescription"></span></p>
                <p><strong>Maison d'édition:</strong> <span id="modalEdition"></span></p>
                <p><strong>Exemplaires disponibles:</strong> <span id="modalExemplaires"></span></p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Librairie. Tous droits réservés.</p>
    </footer>

   <script src="index.js"></script>
</body>
</html> 