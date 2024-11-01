<?php
    $pageName = 'Articles';
    include "header.php";
    ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>
        <?php if (!empty($pageName)) { ?>
            <?= $pageName; ?>
        <?php }?>
    </title>
</head>

<body>

<main>

    <!-- Background avec des éléments stylisés -->
    <div class="background">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <h3>Articles par arc de Dragon Ball Z</h3>

    <form method="GET" action="articles.php">
        <label for="categorie">Choisir un arc :</label>
        <select name="categorie_id" id="categorie">
            <option value="1">Arc Saiyan</option>
            <option value="2">Arc Namek</option>
            <option value="3">Arc Android</option>
            <option value="4">Arc Majin</option>
        </select>
        <button class="filtre" type="submit">
            <div class="text">
                Filtrer
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"></path>
            </svg>
        </button>
    </form>

    <div class="articles">
        <?php
        // Connexion à la base de données
        $host = 'localhost';
        $db = 'newz';
        $user = 'root';
        $pass = '';

        $conn = new mysqli($host, $user, $pass, $db);

        // Vérification de la connexion
        if ($conn->connect_error) {
            die("La connexion a échoué: " . $conn->connect_error);
        }

        // Requête pour récupérer tous les articles
        $sql = "SELECT titre, description, pseudo FROM article ORDER BY titre DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='article'>";
                echo "<h2>" . htmlspecialchars($row['titre']) . "</h2>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<p><em>" . htmlspecialchars($row['pseudo']) . "</em></p>";
                echo "</div>";
            }
        } else {
            // Message si aucun article ne correspond au filtre
            echo "<div class='no-article'>";
            echo "<p>Aucun article disponible pour ce filtre. Revenez plus tard pour découvrir de nouveaux articles !</p>";
            echo "</div>";
        }

        $conn->close();
        ?>
    </div>
</main>

<?php include "footer.php"; ?>

</body>
</html>
