<?php

$host = "localhost";
$user = "root";
$password = "";
$dbname = "newz";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];

    if (!empty($title) && !empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO articles (title, content) VALUES (:title, :content)");
        $stmt->execute(['title' => $title, 'content' => $content]);

        header("Location: index.php");
        exit;
    } else {
        $error = "Veuillez remplir tous les champs.";
    }
}
?>

<?php include 'header.php'; ?>

<main>
    <div class="article-form">
        <h2>Créer un nouvel article</h2>
        <?php if (isset($error)): ?>
            <p style="color: red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="creer_article.php" method="post">
            <input type="text" name="title" placeholder="Titre de l'article" required><br>
            <textarea name="content" placeholder="Contenu de l'article" rows="5" required></textarea><br>
            <button type="submit">Publier</button>
        </form>
    </div>
</main>

<?php include 'footer.php'; ?>
