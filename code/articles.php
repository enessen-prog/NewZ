<?php
include 'header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// Vérification si l'ID de l'article est passé dans l'URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Article non trouvé");
}

// Récupérer l'ID de l'article
$article_id = intval($_GET['id']);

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

// Préparer la requête pour récupérer l'article avec le pseudo de l'auteur
$sql = "
    SELECT article.*, user.pseudo AS auteur_pseudo, article.user_id AS article_user_id
    FROM article
    JOIN user ON article.user_id = user.user_id
    WHERE article.article_id = :article_id
";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':article_id', $article_id, PDO::PARAM_INT);
$stmt->execute();

// Vérifier si l'article existe
if ($stmt->rowCount() == 0) {
    die("Article non trouvé");
}

// Récupérer les données de l'article
$article = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($article['titre']); ?></title>
    <link rel="stylesheet" href="article.css">
</head>
<body>

<div class="article-container">
    <h1><?php echo htmlspecialchars($article['titre']); ?></h1>
    <p><?php echo nl2br(htmlspecialchars($article['description'])); ?></p>
    <p><?php echo nl2br(htmlspecialchars($article['contenue'])); ?></p>
    <p><em>Par : <?php echo htmlspecialchars($article['auteur_pseudo']); ?></em></p>
    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $article['article_user_id']): ?>
        <form action="verification_article.php" method="POST" style="display:inline;">
            <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
            <input type="hidden" name="action" value="delete_article">
            <input type="submit" value="Supprimer l'article" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
        </form>
    <?php endif; ?>
</div>

<h2>Ajouter un commentaire</h2>
<form action="articles.php?id=<?php echo $article['article_id']; ?>" method="POST" class="comment-form">
    <input type="hidden" name="article_id" value="<?php echo $article['article_id']; ?>">
    <textarea name="description" required placeholder="Écrivez votre commentaire ici..."></textarea>
    <input type="submit" value="Ajouter le commentaire">
</form>

<h2>Commentaires</h2>
<?php
// Récupérer les commentaires associés à l'article
$commentairesQuery = $conn->prepare("SELECT * FROM commentaire WHERE article_id = :article_id");
$commentairesQuery->bindParam(':article_id', $article_id, PDO::PARAM_INT);
$commentairesQuery->execute();

if ($commentairesQuery->rowCount() > 0) {
    while ($commentaire = $commentairesQuery->fetch(PDO::FETCH_ASSOC)) {
        echo "<div class='comment'>";
        echo "<strong>" . htmlspecialchars($commentaire['pseudo']) . "</strong>: ";
        echo nl2br(htmlspecialchars($commentaire['description']));
        if (isset($_SESSION['pseudo']) && $_SESSION['pseudo'] === $commentaire['pseudo']) {
            echo "<form action='verification_article.php' method='POST' style='display:inline;'>
            <input type='hidden' name='commentaire_id' value='" . $commentaire['commentaire_id'] . "'>
            <input type='hidden' name='article_id' value='" . $article_id . "'>
            <input type='hidden' name='action' value='delete_comment'>
            <input type='submit' value='Supprimer'  onclick=\"return confirm('Êtes-vous sûr de vouloir supprimer ce commentaire ?');\">
          </form>";
        }

        echo "</div>";
    }
} else {
    echo "<p class='no-comment'>Aucun commentaire pour cet article.</p>";
}
?>

</body>
</html>
