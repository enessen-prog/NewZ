<?php include 'header.php'; ?>

<head>
    <meta charset="UTF-8">
    <title>Créer un article</title>
</head>
<body>
<form action="verification_creer_article.php" method="POST">
    <h3>Créer un article</h3>

    <?php if (!empty($errorMessage)) : ?>
        <div style="color: red;">
            <?php echo $errorMessage; ?>
        </div>
    <?php endif; ?>

    <label for="titre"><h4>Titre de l'article :</h4></label>
    <input type="text" id="titre" name="titre" required> <br>

    <label for="description"><h4>Description de l'article :</h4></label>
    <textarea id="description" name="description" required></textarea> <br>

    <label for="contenue"><h4>Contenu:</h4></label>
    <textarea id="contenue" name="contenue" required></textarea> <br>

    <label for="categories"><h4>Catégories :</h4></label>
    <select id="categories" name="categories[]" multiple required>
        <?php
        // Connexion à la base de données pour récupérer les catégories
        $conn = new PDO("mysql:host=localhost;dbname=newz;charset=utf8", "root", "");
        $categories = $conn->query("SELECT * FROM categorie")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($categories as $categorie) {
            echo '<option value="' . $categorie['categorie_id'] . '">' . htmlspecialchars($categorie['nom']) . '</option>';
        }
        ?>
    </select><br>

    <input type="submit" value="Créer l'article">
</form>
</body>
</html>


