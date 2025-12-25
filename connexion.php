<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .card {
            border-radius: 12px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px;">
        <h3 class="text-center mb-4">Connexion</h3>

        <form action="traitement_connexion.php" method="POST">
            <div class="mb-3"> 
                <input type="email" name="email"  class="form-control" placeholder="Adresse e-mail" required>
            </div>

            <div class="mb-3">
                <input type="password"  name="mot_de_passe"  class="form-control" placeholder="Mot de passe" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">
                Se connecter
            </button>

            <p class="text-center mb-2">
                Vous n’avez pas de compte ?
                <a href="inscription.php">S’inscrire</a>
            </p>

            <div class="text-center">
                <button type="button" class="btn btn-outline-dark w-100">
                    <img src="https://www.svgrepo.com/show/355037/google.svg" width="18" class="me-2">
                    Se connecter avec Google
                </button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
