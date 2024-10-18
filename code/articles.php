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
    <!-- Exemple de CSS animation -->
    <div class="cssanimation effect3d"></div>

    <!-- Background avec des éléments stylisés -->
    <div class="background">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Titre principal de la page -->
    <h1>Articles par arc de Dragon Ball Z</h1>

    <!-- Tu ajouteras ici ton code PHP pour afficher les articles -->
</main>

<?php include "footer.php"; ?>

</body>
</html>
