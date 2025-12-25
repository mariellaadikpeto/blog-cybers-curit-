<?php
session_start();
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $date_naissance = $_POST['date_naissance'];
    $telephone = trim($_POST['telephone']);
    $mot_de_passe = $_POST['mot_de_passe'];
    $confirm_mot_de_passe = $_POST['confirm_mot_de_passe'];

    if (empty($prenom) || empty($nom) || empty($email) || empty($mot_de_passe)) {
        $_SESSION['error'] = "Tous les champs obligatoires doivent être remplis.";
        header("Location: inscription.php");
        exit;
    }

    if ($mot_de_passe !== $confirm_mot_de_passe) {
        $_SESSION['error'] = "Les mots de passe ne correspondent pas.";
        header("Location: inscription.php");
        exit;
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);

    if ($check->rowCount() > 0) {
        $_SESSION['error'] = "Cet email est déjà utilisé.";
        header("Location: inscription.php");
        exit;
    }

    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users 
            (prenom, nom, email, date_naissance, telephone, mot_de_passe)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $prenom,
        $nom,
        $email,
        $date_naissance,
        $telephone,
        $mot_de_passe_hash
    ]);

    // 🔔 Notification de succès
    $_SESSION['success'] = "✅ Inscription réussie ! Vous pouvez maintenant vous connecter.";

    header("Location: connexion.php");
    exit;
}
?>
