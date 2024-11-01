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
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Vérification si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['titre']) && !empty($_POST['contenue']) && !empty($_POST['categories'])) {
        $titre = trim($_POST['titre']);
        $contenue = trim($_POST['contenue']);
        $description = trim($_POST['description']);
        $user_id = $_SESSION['user_id'];
        $categories = $_POST['categories']; // Tableau des catégories sélectionnées

        try {
            // Insertion de l'article dans la table 'article'
            $insertArticleQuery = $conn->prepare("INSERT INTO article (titre, contenue, user_id, description) VALUES (:titre, :contenue, :user_id, :description)");
            $insertArticleQuery->bindParam(':titre', $titre);
            $insertArticleQuery->bindParam(':contenue', $contenue);
            $insertArticleQuery->bindParam(':user_id', $user_id);
            $insertArticleQuery->bindParam(':description', $description);
            $insertArticleQuery->execute();

            // Récupérer l'ID de l'article nouvellement créé
            $article_id = $conn->lastInsertId();

            // Préparation pour insérer des liens dans 'article_categorie'
            $insertCategorieQuery = $conn->prepare("INSERT INTO article_categorie (article_id, categorie_id) VALUES (:article_id, :categorie_id)");

            // Insérer chaque catégorie sélectionnée dans 'article_categorie'
            foreach ($categories as $categorie_id) {
                $insertCategorieQuery->bindValue(':article_id', $article_id);
                $insertCategorieQuery->bindValue(':categorie_id', $categorie_id);
                $insertCategorieQuery->execute();
            }

            // Redirection vers la page d'accueil avec succès
            header('Location: accueil.php?success=article_created');
            exit;

        } catch (PDOException $e) {
            $errorMessage = "Erreur lors de la création de l'article : " . $e->getMessage();
        }

    } else {
        $errorMessage = "Veuillez remplir tous les champs et sélectionner au moins une catégorie.";
    }
} else {
    header('Location: creer_article.php');
    exit;
}
?>
