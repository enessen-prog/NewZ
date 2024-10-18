<?php
    $pageName = "Accueil";
    include "header.php"; ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>
        <?php if (!empty($pageName)) { ?>
            <?= $pageName; ?>
        <?php }?>
    </title>
</head>

<main>
    <div class="cssanimation effect3d"> Example </div>
    <div class="background">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>


</main>


<?php include 'footer.php'; ?>
