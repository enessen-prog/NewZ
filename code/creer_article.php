<?php include 'header.php'; ?>

<head>
    <meta charset="UTF-8">
    <title>Créer un article</title>
</head>
<body>
<form action="verification_creer_article.php" method="POST">
    <h2>Créer un article</h2>

    <?php if (!empty($errorMessage)) : ?>
        <div style="color: red;">
            <?php echo $errorMessage; ?>
        </div>
    <?php endif; ?>

    <label for="titre">Titre de l'article :</label>
    <input type="text" id="titre" name="titre" required> <br>

    <label for="description">Description de l'article :</label>
    <textarea id="description" name="description" required></textarea> <br>

    <label for="contenue">Contenu:</label>
    <textarea id="contenue" name="contenue" required></textarea> <br>

    <label for="categories">Catégories :</label>
    <select id="categories" name="categories[]" multiple required>
        <?php
        // Connexion à la base de données pour récupérer les catégories
        $conn = new PDO("mysql:host=localhost;dbname=newz;charset=utf8", "root", "");
        $categories = $conn->query("SELECT * FROM categorie")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($categories as $categorie) {
            echo '<option value="' . $categorie['categorie_id'] . '">' . htmlspecialchars($categorie['nom']) . '</option>';
        }
        ?>
    </select>

    <input type="submit" value="Créer l'article">
</form>
</body>
</html>


