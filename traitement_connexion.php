<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $mot_de_passe = $_POST['mot_de_passe'];

    // Vérifier si les champs sont vides
    if (empty($email) || empty($mot_de_passe)) {
        $_SESSION['error'] = "Veuillez remplir tous les champs.";
        header("Location: connexion.php");
        exit;
    }

    // Rechercher l'utilisateur
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Vérifier le mot de passe
    if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {

        // Connexion réussie
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['prenom'] = $user['prenom'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['email'] = $user['email'];

        $_SESSION['success'] = "✅ Connexion réussie. Bienvenue " . $user['prenom'] . " !";

        // ✅ REDIRECTION VERS LA PAGE D’ACCUEIL
        header("Location: index.php");
        exit;

    } else {
        $_SESSION['error'] = "Adresse e-mail ou mot de passe incorrect.";
        header("Location: connexion.php");
        exit;
    }
}
?>
