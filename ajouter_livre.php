<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un livre - Librairie</title>
   
    <link rel="stylesheet" href="modal.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .delete-section {
            margin-top: 30px;
            padding: 20px;
            border-top: 2px solid #e0e0e0;
        }
        
        .books-list {
            max-height: 300px;
            overflow-y: auto;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
            margin: 10px 0;
        }
        
        .book-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        
        .book-item:last-child {
            border-bottom: none;
        }
        
        .book-checkbox {
            margin-right: 15px;
        }
        
        .book-info {
            flex: 1;
        }
        
        .book-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .book-author {
            color: #666;
            font-size: 0.9em;
        }
        
        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .delete-btn:hover {
            background-color: #c82333;
        }
        
        .delete-btn:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
        }
        
        .message {
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .no-books {
            text-align: center;
            color: #666;
            padding: 20px;
        }
    </style>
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
                    <li><a href="ajouter_livre.php" class="active">Ajouter un livre</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="form-container">
        <div class="form-header">
            <h2><i class="fas fa-book-medical"></i> Ajouter un nouveau livre</h2>
            <a href="principal.php" class="btn-retour">
                <i class="fas fa-arrow-left"></i> Retour à l'accueil
            </a>
        </div>

        <?php
        // Configuration de la base de données
        $serveur = "localhost";
        $login = "root";
        $password = "root";
        $dbname = "librairie";
        
        try {
            $connexion = new PDO("mysql:host=$serveur; dbname=$dbname", $login, $password);
            $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Traitement de l'ajout de livre
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['valider'])) {
                $titre = htmlspecialchars($_POST['titre']);
                $auteur = htmlspecialchars($_POST['auteur']);
                $description = htmlspecialchars($_POST['description']);
                $maison_edition = htmlspecialchars($_POST['maison_edition']);
                $nombre_exemplaire = intval($_POST['nombre_exemplaire']);
                
                // Gestion de l'upload de l'image
                $uploadDir = 'uploads/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                
                $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
                $imagePath = $uploadDir . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
                    $requeteInsert = $connexion->prepare("
                        INSERT INTO livres (titre, auteur, description, maison_edition, nombre_exemplaire, image) 
                        VALUES (?, ?, ?, ?, ?, ?)
                    ");
                    
                    $requeteInsert->execute([
                        $titre, 
                        $auteur, 
                        $description, 
                        $maison_edition, 
                        $nombre_exemplaire, 
                        $imagePath
                    ]);
                    
                    echo '<div class="success-message" id="addSuccessMessage">
                        <i class="fas fa-check-circle"></i> Livre ajouté avec succès !
                    </div>';
                } else {
                    echo '<div class="error-message" id="addErrorMessage">
                        <i class="fas fa-exclamation-circle"></i> Erreur lors de l\'upload de l\'image.
                    </div>';
                }
            }
            
            // Traitement de la suppression de livre
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
                if (isset($_POST['livres_a_supprimer']) && !empty($_POST['livres_a_supprimer'])) {
                    $livresSupprimes = 0;
                    $erreurs = [];
                    
                    foreach ($_POST['livres_a_supprimer'] as $idLivre) {
                        $idLivre = intval($idLivre);
                        
                        try {
                            // Récupérer le chemin de l'image pour la supprimer du serveur
                            $requeteImage = $connexion->prepare("SELECT image FROM livres WHERE id = ?");
                            $requeteImage->execute([$idLivre]);
                            $livre = $requeteImage->fetch();
                            
                            if ($livre) {
                                // Supprimer l'image du serveur si elle existe
                                if ($livre['image'] && file_exists($livre['image'])) {
                                    unlink($livre['image']);
                                }
                                
                                // Supprimer le livre de la base de données
                                $requeteDelete = $connexion->prepare("DELETE FROM livres WHERE id = ?");
                                $requeteDelete->execute([$idLivre]);
                                
                                if ($requeteDelete->rowCount() > 0) {
                                    $livresSupprimes++;
                                }
                            }
                        } catch (PDOException $e) {
                            $erreurs[] = "Erreur lors de la suppression du livre ID $idLivre: " . $e->getMessage();
                        }
                    }
                    
                    if ($livresSupprimes > 0) {
                        echo '<div class="success-message" id="deleteSuccessMessage">
                            <i class="fas fa-check-circle"></i> ' . $livresSupprimes . ' livre(s) supprimé(s) avec succès !
                        </div>';
                    }
                    
                    if (!empty($erreurs)) {
                        echo '<div class="error-message" id="deleteErrorMessage">
                            <i class="fas fa-exclamation-circle"></i> ' . implode('<br>', $erreurs) . '
                        </div>';
                    }
                } else {
                    echo '<div class="error-message" id="deleteErrorMessage">
                        <i class="fas fa-exclamation-circle"></i> Veuillez sélectionner au moins un livre à supprimer.
                    </div>';
                }
            }
            
            // Récupérer la liste des livres
            $requeteLivres = $connexion->query("SELECT id, titre, auteur FROM livres ORDER BY titre");
            $livres = $requeteLivres->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            echo '<div class="error-message">
                <i class="fas fa-exclamation-circle"></i> Erreur de connexion: ' . htmlspecialchars($e->getMessage()) . '
            </div>';
            $livres = [];
        }
        ?>

        <form class="livre-form" action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="titre">Titre du livre *</label>
                <input type="text" id="titre" name="titre" placeholder="Entrez le titre du livre" required>
            </div>

            <div class="form-group">
                <label for="auteur">Auteur *</label>
                <input type="text" id="auteur" name="auteur" placeholder="Entrez le nom de l'auteur" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Entrez la description du livre" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label for="maison_edition">Maison d'édition *</label>
                <input type="text" id="maison_edition" name="maison_edition" placeholder="Entrez la maison d'édition" required>
            </div>

            <div class="form-group">
                <label for="nombre_exemplaire">Nombre d'exemplaires *</label>
                <input type="number" id="nombre_exemplaire" name="nombre_exemplaire" min="1" max="1000" placeholder="Nombre d'exemplaires" required>
            </div>

            <div class="form-group">
                <label for="image">Image du livre *</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>

            <button type="submit" class="submit-btn" name="valider">
                <i class="fas fa-check"></i> Ajouter le livre
            </button>
        </form>

        <!-- Section de suppression des livres -->
        <div class="delete-section">
            <h2><i class="fas fa-trash-alt"></i> Supprimer un livre</h2>
            
            <form method="POST" action="" onsubmit="return confirmSuppression()">
                <div class="books-list">
                    <?php if (empty($livres)): ?>
                        <div class="no-books">
                            <i class="fas fa-book-open"></i><br>
                            Aucun livre disponible
                        </div>
                    <?php else: ?>
                        <?php foreach ($livres as $livre): ?>
                            <div class="book-item">
                                <input type="checkbox" class="book-checkbox" name="livres_a_supprimer[]" value="<?php echo $livre['id']; ?>" id="livre_<?php echo $livre['id']; ?>">
                                <div class="book-info">
                                    <div class="book-title"><?php echo htmlspecialchars($livre['titre']); ?></div>
                                    <div class="book-author"><?php echo htmlspecialchars($livre['auteur']); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="delete-btn" name="supprimer" id="deleteButton" <?php echo empty($livres) ? 'disabled' : ''; ?>>
                    <i class="fas fa-trash"></i> Supprimer les livres sélectionnés
                </button>
            </form>
        </div>
    </div>

    <script>
        // Confirmation avant suppression
        function confirmSuppression() {
            const checkboxes = document.querySelectorAll('.book-checkbox:checked');
            if (checkboxes.length === 0) {
                alert('Veuillez sélectionner au moins un livre à supprimer.');
                return false;
            }
            
            return confirm(`Êtes-vous sûr de vouloir supprimer ${checkboxes.length} livre(s) ?`);
        }
        
        // Activer/désactiver le bouton de suppression selon la sélection
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.book-checkbox');
            const deleteButton = document.getElementById('deleteButton');
            
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const checkedCount = document.querySelectorAll('.book-checkbox:checked').length;
                    deleteButton.disabled = checkedCount === 0;
                });
            });
            
            // Masquer les messages après 5 secondes
            setTimeout(() => {
                const messages = document.querySelectorAll('.success-message, .error-message');
                messages.forEach(message => {
                    message.style.display = 'none';
                });
            }, 5000);
        });
    </script>
    
    <script src="index.js"></script>
</body>
</html>