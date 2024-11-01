<?php
session_start();
$errorMessage = $successMessage = "";

// Récupérer les messages de session
if (isset($_SESSION['errorMessage'])) {
    $errorMessage = $_SESSION['errorMessage'];
    unset($_SESSION['errorMessage']);
}

if (isset($_SESSION['successMessage'])) {
    $successMessage = $_SESSION['successMessage'];
    unset($_SESSION['successMessage']);
}

// Connexion à la base de données
try {
    $conn = new PDO("mysql:host=localhost;dbname=newz;charset=utf8", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>

<head>
    <meta charset="UTF-8">
    <title>Gestion des catégories</title>
    <link rel="stylesheet" type="text/css" href="categorie.css">

</head>
<body>
<a href="../code/accueil.php"><img src="/tp_php/image/logo.png" alt="Logo du site" width="200" height="200"></a>

<h1>Gestion des catégories</h1>

<!-- Affichage des messages d'erreur et de succès -->
<?php if (!empty($errorMessage)) : ?>
    <div style="color: red;"><?php echo $errorMessage; ?></div>
<?php endif; ?>

<?php if (!empty($successMessage)) : ?>
    <div style="color: green;"><?php echo $successMessage; ?></div>
<?php endif; ?>

<!-- Formulaire d'ajout de catégorie -->
<form method="POST" action="verification_categorie.php">
    <input type="text" name="nom" placeholder="Nom de la catégorie" required>
    <button type="submit" name="addCategory">Ajouter</button>
</form>

<h2>Liste des catégories</h2>
<ul>
    <?php
    $categories = $conn->query("SELECT * FROM categorie")->fetchAll(PDO::FETCH_ASSOC);
    foreach ($categories as $categorie) : ?>
        <li>
            <?php echo htmlspecialchars($categorie['nom']); ?>
            <form method="POST" style="display:inline;" action="verification_categorie.php">
                <input type="hidden" name="id" value="<?php echo $categorie['categorie_id']; ?>">
                <input type="text" name="nom" value="<?php echo htmlspecialchars($categorie['nom']); ?>" required>
                <button type="submit" name="editCategory">Modifier</button>
            </form>

            <form method="POST" style="display:inline;" action="verification_categorie.php">
                <input type="hidden" name="id" value="<?php echo $categorie['categorie_id']; ?>">
                <button type="submit" name="deleteCategory" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">Supprimer</button>
            </form>
        </li>
    <?php endforeach; ?>
</ul>
</body>
</html>
