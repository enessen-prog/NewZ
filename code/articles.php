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
        <?php } ?>
    </title>
</head>

<body>

<main>
    <div class="cssanimation effect3d"></div>
    <div class="background">
        <span></span>
    </div>

    <h3>Articles par arc de Dragon Ball Z</h3>

    <form method="GET" action="articles.php">
        <label for="categorie">Choisir un arc :</label>
        <select name="categorie_id" id="categorie">
            <option value="">Tous les arcs</option>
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

            // Récupérer toutes les catégories pour le filtre
            $sql = "SELECT categorie_id, nom FROM categorie";
            $categories = $conn->query($sql);

            if ($categories->num_rows > 0) {
                while($row = $categories->fetch_assoc()) {
                    echo "<option value='" . htmlspecialchars($row['categorie_id']) . "'>" . htmlspecialchars($row['nom']) . "</option>";
                }
            }
            ?>
        </select>
        <button class="filtre" type="submit">
            <div class="text">Filtrer</div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12h15m0 0l-6.75-6.75M19.5 12l-6.75 6.75"></path>
            </svg>
        </button>
    </form>

    <div class="articles">
        <?php
        // Récupérer la catégorie sélectionnée pour le filtre
        $categorie_id = isset($_GET['categorie_id']) ? intval($_GET['categorie_id']) : 0;

        // Construire la requête SQL pour récupérer les articles filtrés
        $sql = "SELECT a.titre, a.description, a.contenue, a.pseudo, c.nom AS categorie 
                FROM article a 
                LEFT JOIN article_categorie ac ON a.article_id = ac.article_id 
                LEFT JOIN categorie c ON ac.categorie_id = c.categorie_id";

        // Appliquer le filtre de catégorie si une catégorie est sélectionnée
        if ($categorie_id > 0) {
            $sql .= " WHERE ac.categorie_id = " . $categorie_id;
        }
        $sql .= " ORDER BY a.titre DESC";

        $result = $conn->query($sql);

        // Vérifier et afficher les articles
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='article'>";
                echo "<h2>Titre: " . htmlspecialchars($row['titre']) . "</h2>";
                echo "<p>Description: " . htmlspecialchars($row['description']) . "</p>";
                echo "<p><em>Par: " . htmlspecialchars(isset($row['pseudo']) ? $row['pseudo'] : '') . "</em></p>";
                echo "<p>Catégorie: " . htmlspecialchars($row['categorie']) . "</p>";
                echo "<div class='contenu'>Contenu: " . nl2br(htmlspecialchars($row['contenue'])) . "</div>"; // Ajout du contenu de l'article
                echo "</div>";
            }
        } else {
            echo "<p>Aucun article disponible pour cette saga pour le moment.</p>";
        }

        $conn->close();
        ?>
    </div>
</main>

<?php include "footer.php"; ?>

</body>
</html>
