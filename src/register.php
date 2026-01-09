<?php
require_once('db.php');
session_start();

if (
    isset($_POST['username']) &&
    isset ($_POST['email']) &&
    isset($_POST['password']) &&
    isset($_POST['confirm_password'])
) {
    // Nettoyage des entrées utilisateur pour éviter les failles XSS
    $username = htmlspecialchars(trim($_POST['username']));
    $email = htmlspecialchars(trim($_POST['email']));
    
    // Récupération des mots de passe bruts (pas de htmlspecialchars ici pour ne pas altérer le hash)
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Vérification que les deux mots de passe saisis sont identiques
    if ($password != $confirm_password) {
        header("Location: inscription.php?error=Les mots de passe ne correspondent pas.");
        exit();
    }

    // Vérification si l'email existe déjà dans la base de données
    $check_query = "SELECT id FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1";
    $check_result = mysqli_query($conn, $check_query);
    if (mysqli_num_rows($check_result) > 0) {
        header("Location: inscription.php?error=Un compte avec cet email existe déjà.");
        exit();
    }

    // Hachage du mot de passe pour le stocker de manière sécurisée (BCRYPT)
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Insertion du nouvel utilisateur dans la base de données
    $query = "INSERT INTO users (username, email, password_hash) VALUES ('" . mysqli_real_escape_string($conn, $username) . "', '" . mysqli_real_escape_string($conn, $email) . "', '" . mysqli_real_escape_string($conn, $hashed_password) . "')";
    $result = mysqli_query($conn, $query);
    
    if ($result) {
        // Si l'insertion a réussi, on connecte directement l'utilisateur
        $id = mysqli_insert_id($conn);
        $_SESSION['id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        
        // Redirection vers l'accueil avec un message de succès
        header("Location: accueil.php?success=Inscription réussie !");
        exit();

    } else {
        header("Location: inscription.php?error=Erreur lors de l'inscription. Veuillez réessayer.");
        exit();
    }
} else {
    echo "Tous les champs sont requis.";
}
?>
