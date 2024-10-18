<?php include 'header.php'; ?>

<main>
    <div class="presentation">
        <marquee behavior="scroll" direction="left" scrollamount="8">
            Bienvenue sur NewZ ! Suivez les actualités de Dragon Ball Z !
        </marquee>
        <h3>Voici les derniers articles !</h3>
    </div>

    <div class="background">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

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
        $sql = "SELECT titre, description, pseudo FROM article ORDER BY created_at DESC";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            // Boucle pour afficher chaque article
            while($row = $result->fetch_assoc()) {
                echo "<div class='article'>";
                echo "<h2>Titre: " . htmlspecialchars($row['titre']) . "</h2>";
                echo "<p>Description: " . htmlspecialchars($row['description']) . "</p>";
                echo "<p><em>Par: " . htmlspecialchars($row['pseudo']) . "</em></p>";
                echo "</div>";
            }
        } else {
            echo "<p>Aucun article disponible pour le moment.</p>";
        }

        $conn->close();
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>

