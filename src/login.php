<?php
require_once 'db.php';
session_start();

// Connexion via email + mot de passe uniquement
if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = htmlspecialchars(trim($_POST['email']));
    // Ne pas appliquer htmlspecialchars au mot de passe avant password_verify
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // La colonne stockant le mot de passe hashé s'appelle 'password_hash' dans la base
        if (password_verify($password, $row['password_hash'])) {
            // Sécurité : regénère l'ID de session après authentification réussie
            // pour éviter les attaques de fixation de session.
            session_regenerate_id(true);

            // On enregistre les informations essentielles de l'utilisateur en session.
            // Utilise la clé 'id' partout dans le projet pour rester cohérent.
            $_SESSION['id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['email'] = $row['email'];

            // Redirection vers la page d'accueil après connexion réussie.
            header('Location: accueil.php');
            exit();
        } else {
            // Mot de passe incorrect : redirection vers la page de connexion
            header('Location: index.php?error=Mot de passe incorrect.');
            exit();
        }
    } else {
        // Email non trouvé en base
        header('Location: index.php?error=Email non trouvé.');
        exit();
    }

} else {
    header('Location: index.php?error=Veuillez remplir tous les champs.');
    exit();
}

?>