<?php
session_start();

// Vérification de l'authentification
// Si l'utilisateur n'est pas connecté (pas d'ID en session), on le redirige vers la page de connexion.
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit();
}

include_once('db.php');
$username = $_SESSION['username'];
$message = "";

// Gestion de la recherche de jeux
if (isset($_POST['search'])) {
    // Nettoyage de la chaîne de recherche
    $search = htmlspecialchars(trim($_POST['search']));
    // Requête avec filtre sur le titre (protection contre injection SQL)
    $sql = "SELECT * FROM games WHERE title LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) > 0) {
        $games = mysqli_fetch_all($result, MYSQLI_ASSOC);
    } else {
        $message = "Aucun jeu trouvé.";
        $games = [];
    }
} else {
    // Si pas de recherche, on affiche tous les jeux
    $sql = "SELECT * FROM games Order BY title ASC  ";
    $result = mysqli_query($conn, $sql);
    $games = mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Récupération des favoris de l'utilisateur
$favorites = [];
if (isset($_SESSION['id'])) {
    $fav_sql = "SELECT game_id FROM favorites WHERE user_id = " . (int)$_SESSION['id'];
    $fav_result = mysqli_query($conn, $fav_sql);
    while ($row = mysqli_fetch_assoc($fav_result)) {
        $favorites[] = $row['game_id'];
    }
}

//on affiche le nombre de jeux totale dans le catalogue
$sql_total = "SELECT COUNT(*) as total_count FROM games";
$stmt_count = $pdo->prepare($sql_total);
$stmt_count->execute();
$total_result = $stmt_count->fetch();
$total_count = $total_result['total_count'];


// Définition du titre de la page pour le header
$page_title = "GameHub - Accueil";
include_once('header.php');
?>

    <main class="container mt-4">
        <h1 class="mb-4">Bienvenue sur <span class="fw-bold">GameHub</span>, ton espace gaming personnalisé</h1>

        <div class="row">
            <div class="col-lg-9">
                
                <section id="game-catalog">
                    <h2 class="mb-3">Catalogue de jeux (<?= $total_count ?> jeux disponibles)</h2>

                    <?php if (!empty($message)): ?>
                        <div class="alert alert-info"><?= $message ?></div>
                    <?php endif; ?>

                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                        
                        <?php foreach ($games as $game): ?>
                            <div class="col">
                                <div class="card h-100 game-card">
                                    <img src="<?= htmlspecialchars($game['cover_url']) ?>" class="card-img-top" alt="Jaquette de <?= htmlspecialchars($game['title']) ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= htmlspecialchars($game['title']) ?></h5>
                                        <p class="mb-2 text-muted"><?= htmlspecialchars($game['platform']) ?></p>
                                        <div class="d-flex gap-2">
                                            <a href="#" class="btn btn-primary flex-grow-1">Voir</a>
                                            <?php 
                                            $is_fav = in_array($game['id'], $favorites);
                                            $heart_icon = $is_fav ? 'fas fa-heart' : 'far fa-heart';
                                            $btn_class = $is_fav ? 'btn-danger' : 'btn-outline-danger';
                                            ?> 
                                           <button class="btn <?= $btn_class ?> fav-btn" data-game-id="<?= $game['id'] ?>">
                                                <i class="<?= $heart_icon ?>"></i>
                                            </button>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                </section>
                
                
            </div>

           
            
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const favButtons = document.querySelectorAll('.fav-btn');
        
        favButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const gameId = this.dataset.gameId;
                const icon = this.querySelector('i');
                const isFav = icon.classList.contains('fas'); // Actuellement favori ?
                
                // On détermine l'action inverse
                const action = isFav ? 'delete_game' : 'add_game';
                
                const formData = new FormData();
                formData.append('action', action);
                formData.append('game_id', gameId);
                
                fetch('maListe.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Toggle UI
                        if (isFav) {
                            // Devenu non-favori
                            icon.classList.remove('fas');
                            icon.classList.add('far');
                            this.classList.remove('btn-danger');
                            this.classList.add('btn-outline-danger');
                        } else {
                            // Devenu favori
                            icon.classList.remove('far');
                            icon.classList.add('fas');
                            this.classList.remove('btn-outline-danger');
                            this.classList.add('btn-danger');
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
    </script>
</body>
</html>