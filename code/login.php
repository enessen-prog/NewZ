<?php
session_start();
$errorMessage = "";

// Récupération du message d'erreur stocké dans la session
if (isset($_SESSION['errorMessage'])) {
    $errorMessage = $_SESSION['errorMessage'];
    unset($_SESSION['errorMessage']); // On supprime le message pour qu'il ne soit pas réaffiché
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="login.css">
    <title>Connexion</title>
</head>
<body>
<form action="verification_login.php" method="POST">
    <img src="/tp_php/image/logo.png" alt="Logo du site" width="200" height="200">
    <h2>Connexion</h2>

    <?php if (!empty($errorMessage)) : ?>
    <div style="color: red;">
        <?php echo $errorMessage; ?>
    </div>
    <?php endif; ?>


    <label>Email :</label>
    <input type="email" name="email" placeholder="Entrez l'email" required> <!-- Assurez-vous que le name est "email" -->

    <label>Mot de passe :</label>
    <input type="password" name="mdp" placeholder="Entrez votre mot de passe" required>

    <input class="connexion" type="submit" value="Connexion">
</form>
</body>
</html>
