<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="login.css">  -->
    <title>Connexion</title>
</head>
<body>
<h2> Créer un nouvel article </h2>
<form action="verification_creer_article.php" method="POST">

    <label for="titre"> Titre : </label>
    <input type="text" name="titre" id="titre" placeholder="Veuiller entrez votre titre" >

    <label for="contenue"> Catégorie : </label>
    <textarea name="contenue" id="contenue" placeholder="Veuiller entrez le contenue de l'article"></textarea>

    <label for="categorie">Catégorie :</label>
    <select id="categorie" name="categorie_id[]" multiple required>
    </select>

        <input type="submit" value="creer article">
</form>
</body>
</html>