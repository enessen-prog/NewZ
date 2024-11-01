<?php
session_start();

// Vérifier si l'utilisateur est administrateur
if (!isset($_SESSION['admin']) || $_SESSION['admin'] != 1) {
    $_SESSION['errorMessage'] = "Accès refusé. Connectez-vous en tant qu'administrateur.";
    header("Location: login.php");
    exit;
}

// Connexion à la base de données
try {
    $conn = new PDO("mysql:host=localhost;dbname=newz;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    $_SESSION['errorMessage'] = "Erreur de connexion à la base de données.";
    header("Location: categorie.php");
    exit;
}

// Ajouter une catégorie
if (isset($_POST['addCategory']) && !empty($_POST['nom'])) {
    $nom = trim($_POST['nom']);
    $insertQuery = $conn->prepare("INSERT INTO categorie (nom) VALUES (:nom)");
    $insertQuery->bindParam(':nom', $nom);
    $insertQuery->execute();
    $_SESSION['successMessage'] = "Catégorie ajoutée avec succès.";
}

// Modifier une catégorie
if (isset($_POST['editCategory']) && !empty($_POST['nom']) && !empty($_POST['id'])) {
    $nom = trim($_POST['nom']);
    $id = $_POST['id'];
    $updateQuery = $conn->prepare("UPDATE categorie SET nom = :nom WHERE categorie_id = :id");
    $updateQuery->bindParam(':nom', $nom);
    $updateQuery->bindParam(':id', $id);
    $updateQuery->execute();
    $_SESSION['successMessage'] = "Catégorie modifiée avec succès.";
}

// Supprimer une catégorie uniquement si elle n'est pas liée à des articles
if (isset($_POST['deleteCategory']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    // Vérifier si la catégorie est liée à des articles
    $checkLinkedQuery = $conn->prepare("SELECT COUNT(*) FROM article_categorie WHERE categorie_id = :id");
    $checkLinkedQuery->bindParam(':id', $id);
    $checkLinkedQuery->execute();
    $isLinked = $checkLinkedQuery->fetchColumn();

    if ($isLinked > 0) {
        $_SESSION['errorMessage'] = "Impossible de supprimer cette catégorie car elle est associée à des articles.";
    } else {
        // Supprimer la catégorie si elle n'est pas liée
        $deleteQuery = $conn->prepare("DELETE FROM categorie WHERE categorie_id = :id");
        $deleteQuery->bindParam(':id', $id);
        $deleteQuery->execute();
        $_SESSION['successMessage'] = "Catégorie supprimée avec succès.";
    }
}

// Redirection vers la page des catégories
header("Location: categorie.php");
exit;
?>
