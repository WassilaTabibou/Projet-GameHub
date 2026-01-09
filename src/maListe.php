<?php
// On inclut le fichier de connexion à la base de données.
require_once('db.php');
// Démarre la session pour accéder aux informations de l'utilisateur stockées en session.
session_start();

// Vérification de l'authentification : on utilise la clé de session 'id'
// (utilisée par `register.php` et `login.php`). Si l'utilisateur n'est pas connecté,
// on le redirige vers la page d'accueil / connexion.
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit();
}

// On stocke l'ID et le nom de l'utilisateur dans des variables pour un accès plus facile.
// NOTE : on utilise $_SESSION['id'] (clé standardisée dans ce projet) pour éviter
// toute incohérence entre fichiers.
$user_id = $_SESSION['id'];
$username = $_SESSION['username'];

// =========================================================================
// PARTIE 1 : GESTION DE L'ACTION DE SUPPRESSION
// Ce bloc PHP est déclenché UNIQUEMENT par la requête du JavaScript.
// =========================================================================
// On vérifie si la requête est de type POST et si une action 'delete_game' est demandée.
// =========================================================================
// PARTIE 1 : GESTION DES ACTIONS (AJOUT / SUPPRESSION)
// Ce bloc PHP est déclenché UNIQUEMENT par la requête du JavaScript.
// =========================================================================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    // Action : SUPPRIMER un jeu des favoris
    if ($_POST['action'] === 'delete_game' && isset($_POST['game_id'])) {
        $game_id_to_delete = $_POST['game_id'];
        $sql = "DELETE FROM favorites WHERE user_id = ? AND game_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $game_id_to_delete]);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }

    // Action : AJOUTER un jeu aux favoris
    if ($_POST['action'] === 'add_game' && isset($_POST['game_id'])) {
        $game_id_to_add = $_POST['game_id'];
        
        
            $sql = "INSERT INTO favorites (user_id, game_id) VALUES (?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user_id, $game_id_to_add]);
        
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true]);
        exit();
    }
}

//on affiche le nombre de jeux dans la liste de l'utilisateur
$sql_count = "SELECT COUNT(*) as game_count FROM favorites WHERE user_id = ?";
$stmt_count = $pdo->prepare($sql_count);
$stmt_count->execute([$user_id]);
$count_result = $stmt_count->fetch();
$game_count = $count_result['game_count'];


// =========================================================================
// PARTIE 2 : RÉCUPÉRATION DES JEUX DE L'UTILISATEUR POUR L'AFFICHAGE
// Si le script arrive ici, c'est qu'on veut simplement afficher la page normalement.
// =========================================================================
// On prépare la requête SQL pour récupérer les infos des jeux de la liste de l'utilisateur.
// - SELECT : les colonnes qu'on veut récupérer (id, titre, etc. de la table 'games').
// - FROM games g : on part de la table des jeux (alias 'g').
// - JOIN favorites f ON g.id = f.game_id : on fait la jointure avec la table des favoris (alias 'f').
//   La condition 'ON' lie un jeu de 'games' à une entrée de 'favorites' via leur ID commun.
// - WHERE f.user_id = ? : on ne sélectionne QUE les lignes qui appartiennent à l'utilisateur connecté.
$sql = "SELECT g.id, g.title, g.platform, g.cover_url 
        FROM games g
        JOIN favorites f ON g.id = f.game_id
        WHERE f.user_id = ?
        ORDER BY g.title ASC"; // On trie les jeux par ordre alphabétique.

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user_games = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);
} else {
    // Si la préparation échoue, on met un tableau vide et on peut logger l'erreur si besoin.
    $user_games = [];
}

// On inclut le header (qui contient le début du HTML, le <head>, la navbar, etc.).
$page_title = "GameHub - Ma Liste";
require_once('header.php');
?>

<div class="container mt-4">
    <h1 class="mb-4">Ma Liste de Jeux</h1>
    <p class="mb-4">Vous avez <strong><?= $game_count ?></strong> jeu<?= $game_count > 1 ? 'x' : '' ?> dans votre liste.</p>



    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4" id="game-list-container">
        <?php // On vérifie si le tableau de jeux est vide.
        if (empty($user_games)): ?>
            <div class="col-12">
                <div class="alert alert-info">
                    Votre liste est encore vide. Explorez le site pour y ajouter des jeux !
                 
                </div>
                
            </div>
        <?php else: ?>
            <?php foreach ($user_games as $game): ?>
                <div class="col game-card-container" data-game-id="<?= $game['id'] ?>">
                    <div class="card h-100 game-card position-relative">
                        <img src="<?= htmlspecialchars($game['cover_url']) ?>" class="card-img-top" alt="Jaquette de <?= htmlspecialchars($game['title']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($game['title']) ?></h5>
                            <p class="mb-2 text-muted"><?= htmlspecialchars($game['platform']) ?></p>
                            <button class="btn btn-danger w-100 delete-btn">
                                <i class="fas fa-trash-alt me-2"></i>Retirer
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; // Fin de la boucle ?>
        <?php endif; // Fin de la condition if/else ?>
    </div>
</div>

</div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// On attend que tout le HTML de la page soit chargé avant d'exécuter le script.
document.addEventListener('DOMContentLoaded', function () {
    
    // On sélectionne le conteneur principal de notre liste de jeux.
    const gameListContainer = document.getElementById('game-list-container');

    // On ajoute un seul écouteur d'événement sur le conteneur entier.
    // C'est plus efficace que d'en mettre un sur chaque bouton.
    gameListContainer.addEventListener('click', function(event) {
        
        // On vérifie si l'élément cliqué (ou un de ses parents) est un bouton de suppression.
        const deleteButton = event.target.closest('.delete-btn');
        if (deleteButton) {
            
            // On trouve la carte parente du bouton pour récupérer son 'data-game-id'.
            // On trouve la carte parente du bouton pour récupérer son 'data-game-id'.
            const cardContainer = deleteButton.closest('.game-card-container');
            const gameId = cardContainer.dataset.gameId;

            // On demande une confirmation à l'utilisateur avant de supprimer.
            if (confirm('Êtes-vous sûr de vouloir retirer ce jeu de votre liste ?')) {
                
                // On prépare les données à envoyer au serveur.
                const formData = new FormData();
                formData.append('action', 'delete_game');
                formData.append('game_id', gameId);

                // On utilise l'API Fetch pour envoyer une requête POST au serveur (à cette même page).
                fetch('maListe.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json()) // On attend une réponse JSON.
                .then(data => {
                    // Si la réponse du serveur contient 'success: true'...
                    if (data.success) {
                        // ... on supprime la carte du jeu de la page avec une petite animation.
                        // ... on supprime la carte du jeu de la page avec une petite animation.
                        cardContainer.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                        cardContainer.style.opacity = '0';
                        cardContainer.style.transform = 'scale(0.9)';
                        setTimeout(() => { cardContainer.remove(); }, 300); // On attend la fin de l'animation pour supprimer l'élément.
                    }
                })
                .catch(error => console.error('Erreur lors de la suppression:', error));
            }
        }
    });
});
</script>

</body>
</html>
