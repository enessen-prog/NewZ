<?php
session_start();
ob_start(); // Démarrer le tampon de sortie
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
        <?= !empty($pageName) ? htmlspecialchars($pageName) : "Articles" ?>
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
                while ($row = $categories->fetch_assoc()) {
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
        // Récupérer les articles et leurs informations
        $categorie_id = isset($_GET['categorie_id']) ? intval($_GET['categorie_id']) : 0;
        $sql = "SELECT a.article_id, a.titre, a.description, a.contenue, a.pseudo, c.nom AS categorie 
                FROM article a 
                LEFT JOIN article_categorie ac ON a.article_id = ac.article_id 
                LEFT JOIN categorie c ON ac.categorie_id = c.categorie_id";
        if ($categorie_id > 0) {
            $sql .= " WHERE ac.categorie_id = " . $categorie_id;
        }
        $sql .= " ORDER BY a.titre DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='article'>";
                echo "<h2>Titre: " . htmlspecialchars($row['titre']) . "</h2>";
                echo "<p>Description: " . htmlspecialchars($row['description']) . "</p>";
                echo "<p><em>Par: " . htmlspecialchars($row['pseudo'] ?? 'Inconnu') . "</em></p>";
                echo "<p>Catégorie: " . htmlspecialchars($row['categorie']) . "</p>";
                echo "<div class='contenu'>Contenu: " . nl2br(htmlspecialchars($row['contenue'])) . "</div>";

                // Formulaire de suppression de l'article
                echo "<form method='POST' action='articles.php' onsubmit='return confirm(\"Êtes-vous sûr de vouloir supprimer cet article ?\");'>";
                echo "<input type='hidden' name='article_id' value='" . $row['article_id'] . "'>";
                echo "<button type='submit' name='delete_article'>Supprimer l'article</button>";
                echo "</form>";

                // Formulaire de commentaire (sans champ de pseudo)
                echo "<h3>Ajouter un commentaire</h3>";
                echo "<form method='POST' action='articles.php'>";
                echo "<input type='hidden' name='article_id' value='" . $row['article_id'] . "'>";
                echo "<textarea name='description' placeholder='Votre commentaire' required></textarea>";
                echo "<button type='submit'>Ajouter Commentaire</button>";
                echo "</form>";

                // Affichage des commentaires de l'article
                $article_id = $row['article_id'];
                $commentSql = "SELECT description, pseudo FROM commentaire WHERE article_id = $article_id";
                $comments = $conn->query($commentSql);

                if ($comments->num_rows > 0) {
                    echo "<h4>Commentaires:</h4>";
                    while ($commentRow = $comments->fetch_assoc()) {
                        echo "<p><strong>" . htmlspecialchars($commentRow['pseudo']) . ":</strong> " . htmlspecialchars($commentRow['description']) . "</p>";
                    }
                } else {
                    echo "<p>Aucun commentaire pour cet article.</p>";
                }

                echo "</div>";
            }
        } else {
            echo "<p>Aucun article disponible pour cette saga pour le moment.</p>";
        }

        // Gestion de l'ajout de commentaire
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['article_id']) && isset($_POST['description'])) {
            if (isset($_SESSION['pseudo'])) {
                $article_id = intval($_POST['article_id']);
                $pseudo = $_SESSION['pseudo'];
                $description = $conn->real_escape_string(trim($_POST['description']));

                $insertCommentSql = "INSERT INTO commentaire (article_id, description, pseudo) VALUES ('$article_id', '$description', '$pseudo')";
                if ($conn->query($insertCommentSql) === TRUE) {
                    header("Location: articles.php?categorie_id=" . $categorie_id);
                    exit();
                } else {
                    echo "<p>Erreur: " . $conn->error . "</p>";
                }
            } else {
                echo "<p>Veuillez vous connecter pour commenter.</p>";
            }
        }

        // Gestion de la suppression de l'article
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_article'])) {
            $article_id = intval($_POST['article_id']);

            // Supprimer d'abord les commentaires associés à l'article
            $deleteCommentSql = "DELETE FROM commentaire WHERE article_id = ?";
            $stmtComment = $conn->prepare($deleteCommentSql);
            $stmtComment->bind_param("i", $article_id);
            $stmtComment->execute();

            // Supprimer d'abord les enregistrements associés dans article_categorie
            $deleteCategorySql = "DELETE FROM article_categorie WHERE article_id = ?";
            $stmtCat = $conn->prepare($deleteCategorySql);
            $stmtCat->bind_param("i", $article_id);
            $stmtCat->execute();

            // Ensuite, supprimer l'article de la base de données
            $deleteArticleSql = "DELETE FROM article WHERE article_id = ?";
            $stmt = $conn->prepare($deleteArticleSql);
            $stmt->bind_param("i", $article_id);

            if ($stmt->execute()) {
                header("Location: articles.php?categorie_id=" . $categorie_id);
                exit();
            } else {
                echo "<p>Erreur lors de la suppression de l'article : " . $stmt->error . "</p>";
            }
        }

        $conn->close();
        ?>
    </div>
</main>

<?php
ob_end_flush(); // Envoyer le tampon de sortie
include "footer.php";
?>

</body>
</html>
