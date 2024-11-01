<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Connexion à la base de données
$host = 'localhost';
$db = 'newz'; // Nom de votre base de données
$user = 'root'; // Nom d'utilisateur de la base de données
$pass = ''; // Mot de passe de la base de données

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Ajout d'un commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['description'])) {
    if (!empty($_POST['description']) && isset($_POST['article_id'])) {
        $description = trim($_POST['description']);
        $article_id = intval($_POST['article_id']);
        $pseudo = $_SESSION['pseudo']; // Pseudo de l'utilisateur connecté

        // Insérer le commentaire dans la base de données
        $insertCommentQuery = $conn->prepare("INSERT INTO commentaire (description, article_id, pseudo) VALUES (:description, :article_id, :pseudo)");
        $insertCommentQuery->bindParam(':description', $description);
        $insertCommentQuery->bindParam(':article_id', $article_id);
        $insertCommentQuery->bindParam(':pseudo', $pseudo);
        $insertCommentQuery->execute();

        // Redirection vers l'article après ajout
        header("Location: articles.php?id=$article_id");
        exit;
    }
}

// Suppression d'un commentaire
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_comment') {
    if (isset($_POST['commentaire_id']) && isset($_POST['article_id'])) {
        $commentaire_id = intval($_POST['commentaire_id']);
        $article_id = intval($_POST['article_id']);

        // Supprimer uniquement si le pseudo de la session correspond
        $deleteCommentQuery = $conn->prepare("DELETE FROM commentaire WHERE commentaire_id = :commentaire_id AND pseudo = :pseudo");
        $deleteCommentQuery->bindParam(':commentaire_id', $commentaire_id, PDO::PARAM_INT);
        $deleteCommentQuery->bindParam(':pseudo', $_SESSION['pseudo'], PDO::PARAM_STR);

        if ($deleteCommentQuery->execute()) {
            header("Location: articles.php?id=$article_id");
            exit;
        } else {
            echo "Erreur lors de la suppression du commentaire.";
        }
    }
}

// Suppression d'un article
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_article') {
    if (isset($_POST['article_id'])) {
        $article_id = intval($_POST['article_id']);

        // Supprimer les commentaires associés à l'article dans la table commentaire
        $deleteCommentsQuery = $conn->prepare("DELETE FROM commentaire WHERE article_id = :article_id");
        $deleteCommentsQuery->bindParam(':article_id', $article_id, PDO::PARAM_INT);
        $deleteCommentsQuery->execute();

        // Supprimer les liens dans article_categorie
        $deleteLinkQuery = $conn->prepare("DELETE FROM article_categorie WHERE article_id = :article_id");
        $deleteLinkQuery->bindParam(':article_id', $article_id, PDO::PARAM_INT);
        $deleteLinkQuery->execute();

        // Supprimer ensuite l'article de la table article
        $deleteArticleQuery = $conn->prepare("DELETE FROM article WHERE article_id = :article_id AND user_id = :user_id");
        $deleteArticleQuery->bindParam(':article_id', $article_id, PDO::PARAM_INT);
        $deleteArticleQuery->bindParam(':user_id', $_SESSION['user_id'], PDO::PARAM_INT);

        if ($deleteArticleQuery->execute()) {
            header("Location: accueil.php");
            exit;
        } else {
            echo "Erreur lors de la suppression de l'article.";
        }
    }
}
?>
