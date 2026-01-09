<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameHub - Inscription</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        /* Style général */
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5; /* Fond gris clair moderne */
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        /* Conteneur du formulaire */
        .form-container {
            width: 100%;
            max-width: 450px;
            padding: 2.5rem;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px M/B,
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

        /* Style pour l'icône oeil dans le champ mot de passe */
        .input-group-text {
            cursor: pointer;
            background-color: white;
            border-left: 0;
            border-radius: 0 8px 8px 0;
        }
        
        .input-group .form-control {
            border-right: 0;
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

    </style>
</head>

<body>
    
    <div class="form-container">
        <h2 class="form-title text-center">Inscription</h2>
        <form action="register.php" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Nom d'utilisateur</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password" name="password" required>
                    <span class="input-group-text" onclick="togglePasswordVisibility('password', 'eyeIcon1')">
                        <i class="fa-solid fa-eye" id="eyeIcon1"></i>
                    </span>
                </div>
            </div>
            <div class="mb-4">
                <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>
                 <div class="input-group">
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                     <span class="input-group-text" onclick="togglePasswordVisibility('confirm_password', 'eyeIcon2')">
                        <i class="fa-solid fa-eye" id="eyeIcon2"></i>
                    </span>
                </div>
            </div>
            <button type="submit" class="btn btn-gradient-fill w-100">S'inscrire</button>
        </form>

        <?php
        if (isset($_GET['error'])) {
            echo '<p style="color: red; text-align: center; margin-top: 15px;">' . htmlspecialchars($_GET['error']) . '</p>';
        }
        if (isset($_GET['success'])) {
            echo '<p style="color: green; text-align: center; margin-top: 15px;">' . htmlspecialchars($_GET['success']) . '</p>';
        }
        ?>
    </div>

    <script>
        // Fonction pour afficher/masquer le mot de passe
        function togglePasswordVisibility(inputId, eyeId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(eyeId);
            
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>