<?php
require_once('db.php');
session_start();

$id = $_SESSION['id'] ?? null;
if (!$id) {
    header("Location: index.php?error=Veuillez vous connecter pour accéder à votre profil.");
    exit();
}

$sql = "SELECT * FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

echo "<h1>Profil de " . htmlspecialchars($user['username']) . "</h1>";
echo "<p>Email: " . htmlspecialchars($user['email']) . "</p>";  
?>
