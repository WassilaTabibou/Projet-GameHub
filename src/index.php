<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Connexion</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Inter:wght@400;500&display=swap" rel="stylesheet">

    <style>
        /* Style général */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5; /* Fond gris clair moderne */
            height: 100vh;
            margin: 0;
        }

        .container-fluid, .row {
            height: 100%;
        }

        /* Colonne de gauche avec l'illustration */
        .left-column {
            background: url("imgInscription.png") no-repeat center center;
            background-size: cover;
        }

        /* Colonne de droite avec le formulaire */
        .right-column {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Conteneur du formulaire */
        .form-container {
            width: 100%;
            max-width: 400px;
            padding: 2.5rem;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.05); /* Ombre douce */
        }

        .form-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 2rem;
            color: #7B2FF7; /* Violet néon */
            margin-bottom: 1.5rem;
        }

        .form-control {
            border-radius: 8px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e2e2;
        }

        .form-control:focus {
            border-color: #7B2FF7;
            box-shadow: 0 0 0 3px rgba(123, 47, 247, 0.1);
        }

        /* Bouton principal (plein) */
        .btn-gradient-fill {
            background: linear-gradient(90deg, #7B2FF7 0%, #00D4FF 100%);
            color: white;
            border: none;
            font-weight: 500;
            padding: 0.75rem;
            border-radius: 8px;
            transition: opacity 0.3s ease;
        }
        
        .btn-gradient-fill:hover {
            opacity: 0.9;
            color: white;
        }

        /* Bouton secondaire (contour) */
        .btn-gradient-outline {
            background: transparent;
            color: #7B2FF7;
            border: 2px solid #7B2FF7;
            font-weight: 500;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-gradient-outline:hover {
            background: linear-gradient(90deg, #7B2FF7 0%, #00D4FF 100%);
            color: white;
            border-color: transparent;
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-7 d-none d-lg-block left-column"></div>

            <div class="col-lg-5 col-md-12 right-column">
                <div class="form-container">
                    <h1 class="form-title text-center">Bienvenue</h1>
                    <form action="login.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Entrez votre mot de passe" required>
                        </div>
                        <div class="d-grid gap-3 mt-4">
                            <button type="submit" class="btn btn-gradient-fill">Se connecter</button>
                            <button type="button" onclick="location.href = 'inscription.php'" class="btn btn-gradient-outline">Créer un compte</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>