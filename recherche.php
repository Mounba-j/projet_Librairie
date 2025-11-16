<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de recherche - Librairie</title>
    <link rel="stylesheet" href="modal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="site-header">
        <div class="navbar">
            <div class="brand">
                <h1><a href="principal.php" style="color: white; text-decoration: none;">La lecture nourrit l'esprit</a></h1>
            </div>
            <nav class="main-nav" aria-label="Navigation principale">
                <ul>
                    <li><a href="principal.php">Accueil</a></li>
                    <li><a href="ajouter_livre.php">Ajouter un livre</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="box-general">
        <div class="search-header">
            <a href="principal.php" class="btn-retour">
                <i class="fas fa-arrow-left"></i> Nouvelle recherche
            </a>
            <h2>Résultats de recherche</h2>
        </div>

        <?php
        if (isset($_GET['q']) && !empty($_GET['q'])) {
            $searchTerm = $_GET['q'];
            $searchType = isset($_GET['type']) ? $_GET['type'] : 'titre';
            
            $serveur = "localhost";
            $login = "root";
            $password = "root";
            
            try {
                $connexion = new PDO("mysql:host=$serveur; dbname=librairie", $login, $password);
                $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                if ($searchType === 'titre') {
                    $requete = $connexion->prepare("SELECT * FROM livres WHERE titre LIKE ?");
                } else {
                    $requete = $connexion->prepare("SELECT * FROM livres WHERE auteur LIKE ?");
                }
                
                $searchTerm = '%' . $searchTerm . '%';
                $requete->execute([$searchTerm]);
                $resultats = $requete->fetchAll(PDO::FETCH_ASSOC);

                if (count($resultats) > 0) {
                    echo '<p class="search-info">' . count($resultats) . ' résultat(s) trouvé(s) pour "' . htmlspecialchars($_GET['q']) . '"</p>';
                    echo '<div class="livres-grid">';
                    
                    foreach ($resultats as $ligne) {
                        echo "<div class='livre-item'>";
                        echo "<img class='livre-image' 
                                 src='" . htmlspecialchars($ligne['image']) . "' 
                                 alt='" . htmlspecialchars($ligne['titre']) . "'
                                 data-titre='" . htmlspecialchars($ligne['titre']) . "'
                                 data-auteur='" . htmlspecialchars($ligne['auteur']) . "'
                                 data-description='" . htmlspecialchars($ligne['description']) . "'
                                 data-maison_edition='" . htmlspecialchars($ligne['maison_edition']) . "'
                                 data-nombre_exemplaire='" . htmlspecialchars($ligne['nombre_exemplaire']) . "'
                                 onclick='openModal(this)' />";
                        echo "<h3>" . htmlspecialchars($ligne['titre']) . "</h3>";
                        echo "<p><strong>Auteur:</strong> " . htmlspecialchars($ligne['auteur']) . "</p>";
                        echo "<p><strong>Édition:</strong> " . htmlspecialchars($ligne['maison_edition']) . "</p>";
                        echo "</div>";
                    }
                    
                    echo '</div>';
                } else {
                    echo '<div class="no-results">';
                    echo '<i class="fas fa-search" style="font-size: 3rem; color: #bdc3c7; margin-bottom: 1rem;"></i>';
                    echo '<h3>Aucun résultat trouvé</h3>';
                    echo '<p>Aucun livre ne correspond à votre recherche pour "' . htmlspecialchars($_GET['q']) . '"</p>';
                    echo '</div>';
                }
                
            } catch (PDOException $e) {
                echo '<div class="error-message">Erreur de connexion: ' . htmlspecialchars($e->getMessage()) . '</div>';
            }
        } else {
            echo '<div class="error-message">Veuillez entrer un terme de recherche.</div>';
        }
        ?>
    </div>

    <!-- Modal de détail -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <button class="close" onclick="closeModal()">&times;</button>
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

    <script src="index.js"></script>
</body>
</html>