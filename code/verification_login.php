<?php
session_start();

// Connexion à la base de données
$host = "localhost";
$user = "root";
$password = "";
$dbname = "newz";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Vérification si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!empty($_POST['email']) && !empty($_POST['mdp'])) {
        $email = trim($_POST['email']);
        $mdp = $_POST['mdp'];

        // Vérification si l'utilisateur existe déjà
        $query = $conn->prepare("SELECT * FROM user WHERE email = :email");
        $query->bindParam(':email', $email);
        $query->execute();
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Si l'utilisateur existe, on vérifie le mot de passe
            if (password_verify($mdp, $user['mdp'])) {
                // Connexion réussie, on sauvegarde les informations de session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['pseudo'] = $user['pseudo'];
                $_SESSION['admin'] = $user['admin'];

                // Redirection vers la page d'accueil
                header('Location: accueil.php');
                exit;
            } else {
                $_SESSION['errorMessage'] = "Mot de passe incorrect.";
                header('Location: login.php');
                exit;
            }
        } else {
            // Si l'utilisateur n'existe pas, on le crée
            // Extraction de la partie avant le '@' de l'email comme pseudo
            $pseudo = explode('@', $email)[0];
            $hashedMdp = password_hash($mdp, PASSWORD_BCRYPT); // Hachage du mot de passe

            // Insertion du nouvel utilisateur
            $insertQuery = $conn->prepare("INSERT INTO user (email, mdp, pseudo) VALUES (:email, :mdp, :pseudo)");
            $insertQuery->bindParam(':email', $email);
            $insertQuery->bindParam(':mdp', $hashedMdp);
            $insertQuery->bindParam(':pseudo', $pseudo);

            if ($insertQuery->execute()) {
                // Création réussie, on récupère l'ID de l'utilisateur
                $userId = $conn->lastInsertId();
                $_SESSION['user_id'] = $userId;
                $_SESSION['email'] = $email;
                $_SESSION['pseudo'] = $pseudo;
                $_SESSION['admin'] = 0; // Par défaut, non-admin

                // Redirection vers la page d'accueil
                header('Location: accueil.php');
                exit;
            } else {
                $_SESSION['errorMessage'] = "Erreur lors de la création de l'utilisateur.";
                header('Location: login.php');
                exit;
            }
        }
    } else {
        $_SESSION['errorMessage'] = "Veuillez remplir tous les champs.";
        header('Location: login.php');
        exit;
    }
}
?>
