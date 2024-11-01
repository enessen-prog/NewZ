<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <nav>
        <ul>
            <li><a href="accueil.php"><img src="/tp_php/image/logo.png" alt="Logo du site" width="100" height="100"></a></li>
            <li><a href="accueil.php" class="link">Accueil</a></li>
            <li><a href="articles.php" class="link">Articles</a></li>
            <li><a href="creer_article.php" class="link">Créer votre article</a></li>
            <!-- Lien spécial pour l'administrateur -->
            <?php if (isset($_SESSION['admin']) && $_SESSION['admin'] == 1): ?>
                <li><a href="../admin/categorie.php" class="link">Gérer les catégories</a></li>
            <?php endif; ?>
            <?php if (isset($_SESSION['pseudo'])): ?>
                <li><a href="logout.php" class="link">Déconnexion</a></li>
                <li><h4><?php echo htmlspecialchars($_SESSION['pseudo']); ?></h4></li>


            <?php else: ?>
                <li><a href="login.php" class="link">Connexion</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>
</body>
</html>
