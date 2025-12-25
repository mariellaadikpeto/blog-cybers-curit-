<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription</title>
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
    <div class="card shadow p-4" style="width: 420px;">
        <h3 class="text-center mb-4">Inscription</h3>

        <form action="traitement_inscription.php" method="POST">

            <div class="mb-3">
                <input type="text" name="prenom" class="form-control" placeholder="Prénom" required>
            </div>

            <div class="mb-3">
                <input type="text" name="nom" class="form-control" placeholder="Nom" required>
            </div>

            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Adresse e-mail" required>
            </div>

            <div class="mb-3">
                <input type="date" name="date_naissance" class="form-control" required>
            </div>

            <div class="mb-3">
                <input type="tel" name="telephone" class="form-control" placeholder="Numéro de téléphone">
            </div>

            <div class="mb-3">
                <input type="password"name="mot_de_passe"  class="form-control" placeholder="Mot de passe" required>
            </div>

            <div class="mb-3">
                <input type="password" name="confirm_mot_de_passe" class="form-control" placeholder="Confirmer le mot de passe" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 mb-3">
                S’inscrire
            </button>

            <p class="text-center mb-2">
                Vous avez déjà un compte ?
                <a href="connexion.php">Se connecter</a>
            </p>

            <div class="text-center">
                <a href="connexion_google.php" class="btn btn-outline-dark w-100">
    <img src="https://www.svgrepo.com/show/355037/google.svg" width="18" class="me-2">
    Se connecter avec Google
</a>

            </div>
        </form>
    </div>
</div>



</body>
</html>
