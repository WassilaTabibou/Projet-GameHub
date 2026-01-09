<?php
// Si le titre de la page n'est pas défini avant l'inclusion, on met un titre par défaut.
if (!isset($page_title)) {
    $page_title = "GameHub";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            background-color: white;
            border-bottom: 1px solid #e7e7e7;
        }
        .game-card {
            border: none;
            transition: transform .2s ease-in-out, box-shadow .2s ease-in-out;
            background-color: white;
            border-radius: 12px;
        }
        .game-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        }
        .game-card img {
            border-radius: 10px 10px 0 0;
            aspect-ratio: 4 / 3;
            object-fit: cover;
        }
        .card-title {
            font-weight: bold;
            font-size: 1rem;
        }
        .rating-stars {
            color: #ffc107;
        }
        .score-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(0,0,0,0.6);
            color: white;
            font-weight: bold;
        }
        .sidebar .card {
            background-color: #ffffff;
            border: none;
            border-radius: 12px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="accueil.php" style="background: linear-gradient(to right, #8e2de2, #4a00e0); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">GameHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link <?= ($page_title == 'GameHub - Accueil') ? 'active' : '' ?>" href="accueil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Explorer</a></li>
                    <li class="nav-item"><a class="nav-link <?= ($page_title == 'GameHub - Ma Liste') ? 'active' : '' ?>" href="maListe.php">Ma Liste</a></li>
                </ul>
                <ul class="navbar-nav ms-auto d-flex align-items-center">
                     <li class="nav-item">
                        <form class="d-flex" method="POST" action="accueil.php">
                            <input class="form-control me-2" type="search" name="search" placeholder="Rechercher un jeu..." aria-label="Search">
                            <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle fa-lg me-1"></i> <?= isset($username) ? htmlspecialchars($username) : 'Invité' ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profil</a></li>
                            <li><a class="dropdown-item" href="#">Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="deconnexion.php">Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>