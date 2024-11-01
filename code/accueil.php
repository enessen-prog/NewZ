<?php include 'header.php'; ?>

<main>
    <div class="presentation">
        <marquee behavior="scroll" direction="left" scrollamount="8">
            Bienvenue sur NewZ ! Suivez les actualités de Dragon Ball Z !
        </marquee>
        <div class="site-description">
            <p>
                NewZ est un site d'information qui a pour but d'informer les fans de Dragon Ball Z,
                de créer et de partager leurs avis sur l'univers de Dragon Ball Z.
            </p>
        </div>
        <h3>Voici les derniers articles !</h3>
    </div>

    <!-- Formulaire de filtre par pseudo -->
    <div class="filter-form">
        <form method="GET" action="">
            <label for="pseudo">Filtrer par pseudo:</label>
            <select name="pseudo" id="pseudo">
                <option value="">Tous les auteurs</option>
                <?php
                // Connexion à la base de données pour récupérer les pseudos uniques
                $host = 'localhost';
                $db = 'newz';
                $user = 'root';
                $pass = '';

                $conn = new mysqli($host, $user, $pass, $db);

                // Vérification de la connexion
                if ($conn->connect_error) {
                    die("La connexion a échoué: " . $conn->connect_error);
                }

                // Récupérer tous les pseudos distincts de la table user
                $sql = "SELECT DISTINCT pseudo FROM user";
                $pseudos = $conn->query($sql);

                // Boucle pour afficher chaque pseudo comme option
                if ($pseudos->num_rows > 0) {
                    while($row = $pseudos->fetch_assoc()) {
                        echo "<option value='" . htmlspecialchars($row['pseudo']) . "'>" . htmlspecialchars($row['pseudo']) . "</option>";
                    }
                }
                ?>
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
    </div>

    <div class="articles">
        <?php
        // Récupération du pseudo sélectionné depuis le formulaire
        $selectedPseudo = isset($_GET['pseudo']) ? $_GET['pseudo'] : '';

        // Modification de la requête SQL pour inclure le nom de la catégorie
        $sql = "
            SELECT a.article_id, a.titre, a.description, u.pseudo, a.contenue, c.nom
            FROM article a
            JOIN user u ON a.user_id = u.user_id
            LEFT JOIN article_categorie ac ON a.article_id = ac.article_id
            LEFT JOIN categorie c ON ac.categorie_id = c.categorie_id
        ";

        // Ajouter une condition si un pseudo est sélectionné
        if ($selectedPseudo) {
            $sql .= " WHERE u.pseudo = '" . $conn->real_escape_string($selectedPseudo) . "'";
        }

        $sql .= " ORDER BY a.titre DESC";
        $result = $conn->query($sql);

        // Vérification et affichage des articles avec la catégorie associée
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<div class='article'>";
                echo "<h2><a href='articles.php?id=" . htmlspecialchars($row['article_id']) . "'>" . htmlspecialchars($row['titre']) . "</a></h2>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<p><em>Auteur : " . htmlspecialchars($row['pseudo']) . "</em></p>";
                echo "<p><em>Catégorie : " . htmlspecialchars($row['nom'] ?? 'Non spécifiée') . "</em></p>"; // Mise à jour ici
                echo "</div>";
            }
        } else {
            echo "<div class='no-article'>";
            echo "<p>Aucun article disponible pour ce filtre. Revenez plus tard pour découvrir de nouveaux articles !</p>";
            echo "</div>";
        }

        $conn->close();
        ?>
    </div>
</main>

<?php include 'footer.php'; ?>
