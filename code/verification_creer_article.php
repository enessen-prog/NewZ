<?php
session_start();
$errorMessage = "";

// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "newz";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['errorMessage'] = "Erreur de connexion : " . $e->getMessage();
    header('Location: creer_article.php');
    exit;
}

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Vérification si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Vérifier que tous les champs sont remplis
    if (!empty($_POST['titre']) && !empty($_POST['contenue']) && !empty($_POST['categories'])) {
        $titre = trim($_POST['titre']);
        $contenue = trim($_POST['contenue']);
        $description = trim($_POST['description']);
        $user_id = $_SESSION['user_id'];
        $pseudo = $_SESSION['pseudo']; // Récupérer le pseudo de l'utilisateur
        $categories = $_POST['categories']; // Tableau des catégories sélectionnées

        try {
            // Insertion de l'article dans la table 'article'
            $insertArticleQuery = $conn->prepare("INSERT INTO article (titre, contenue, user_id, pseudo, description, categorie) VALUES (:titre, :contenue, :user_id, :pseudo, :description, :categorie)");
            $insertArticleQuery->bindParam(':titre', $titre);
            $insertArticleQuery->bindParam(':contenue', $contenue);
            $insertArticleQuery->bindParam(':user_id', $user_id);
            $insertArticleQuery->bindParam(':pseudo', $pseudo); // Lier le pseudo
            $insertArticleQuery->bindParam(':description', $description);
            $insertArticleQuery->bindParam(':categorie', $categorie);


            $insertArticleQuery->execute();

            // Récupérer l'ID de l'article nouvellement créé
            $article_id = $conn->lastInsertId();

            // Préparation pour insérer des liens dans 'article_categorie'
            $insertCategorieQuery = $conn->prepare("INSERT INTO article_categorie (article_id, categorie_id) VALUES (:article_id, :categorie_id)");

            foreach ($categories as $categorie_nom) {
                // Vérifier si la catégorie existe déjà
                $checkCategorieQuery = $conn->prepare("SELECT categorie_id FROM categorie WHERE nom = :nom");
                $checkCategorieQuery->bindParam(':nom', $categorie_nom);
                $checkCategorieQuery->execute();
                $existingCategorie = $checkCategorieQuery->fetch(PDO::FETCH_ASSOC);

                if ($existingCategorie) {
                    // Si la catégorie existe, obtenir son ID
                    $categorie_id = $existingCategorie['categorie_id'];
                } else {
                    // Si la catégorie n'existe pas, l'ajouter à la table 'categorie'
                    $insertNewCategorieQuery = $conn->prepare("INSERT INTO categorie (nom) VALUES (:nom)");
                    $insertNewCategorieQuery->bindParam(':nom', $categorie_nom);
                    $insertNewCategorieQuery->execute();

                    // Récupérer l'ID de la nouvelle catégorie
                    $categorie_id = $conn->lastInsertId();
                }

                // Ajouter l'association dans la table 'article_categorie'
                $insertCategorieQuery->bindParam(':article_id', $article_id);
                $insertCategorieQuery->bindParam(':categorie_id', $categorie_id);
                $insertCategorieQuery->execute();
            }

            // Définir un message de succès en session
            $_SESSION['successMessage'] = "L'article a été créé avec succès.";

            // Rediriger vers accueil.php
            header('Location: accueil.php');
            exit;

        } catch (PDOException $e) {
            $_SESSION['errorMessage'] = "Erreur lors de la création de l'article : " . $e->getMessage();
            header('Location: creer_article.php');
            exit;
        }

    } else {
        $_SESSION['errorMessage'] = "Veuillez remplir tous les champs et sélectionner au moins une catégorie.";
        header('Location: creer_article.php');
        exit;
    }
} else {
    header('Location: creer_article.php');
    exit;
}
?>
