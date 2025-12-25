<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métiers de la Cybersécurité | CyberInfo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <style>
        body {
            background-color: rgba(173, 216, 230, 0.1); /* bleu clair transparent */
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #0d1b2a;
            padding: 1rem 2rem;
        }

        .navbar-brand img {
            height: 100px;
        }

        .navbar-nav .nav-link {
            color: #e0e6ed;
            font-weight: 500;
            margin: 0 10px;
            transition: color 0.3s;
        }

        .navbar-nav .nav-link:hover {
            color: #1b9aaa;
        }

        .btn-login {
            font-size: 16px;
            padding: 8px 20px;
            border-radius: 25px;
            background-color: #1b9aaa;
            color: #fff;
            border: none;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #168aad;
        }

        .content-section {
            padding: 60px 0;
        }

        .content-section h2 {
            color: #0d1b2a;
            margin-bottom: 25px;
        }

        .content-section p {
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .job-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .job-card:hover {
            transform: translateY(-5px);
        }

        .job-card h4 {
            color: #1b9aaa;
            margin-bottom: 15px;
        }

        footer {
            background-color: #0d1b2a;
            color: #cfd8e3;
            padding: 40px 0 20px;
            font-size: 14px;
        }

        footer a {
            color: #cfd8e3;
            text-decoration: none;
        }

        footer a:hover {
            color: #1b9aaa;
        }

        .footer-logo {
            height: 70px;
            margin-bottom: 15px;
        }

        .social-icons a {
            display: inline-block;
            margin-right: 12px;
            color: #ffffff;
            font-size: 18px;
        }

        .social-icons a:hover {
            color: #1b9aaa;
        }

        .centered-img {
    display: block;           /* pour centrer l'image */
    margin: 40px auto;        /* centre horizontalement et ajoute un espacement vertical */
    max-width: 90%;           /* la largeur maximale de l'image (90% du conteneur) */
    height: auto;             /* ajuste la hauteur proportionnellement */
    border-radius: 10px;      /* optionnel, arrondir les coins */
    box-shadow: 0 4px 12px rgba(0,0,0,0.1); /* optionnel, léger ombrage */
}

    </style>
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><img src="logo-cyberinfo.png" alt="CyberInfo Logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="cyber.php">Cybersécurité</a></li>
        <li class="nav-item"><a class="nav-link" href="metier.php">Métiers</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
      <div class="d-flex">
        <a href="inscription.php" class="btn btn-login"><i class="fa fa-user"></i> Se connecter</a>
      </div>
    </div>
  </div>
</nav>

<!-- Contenu de la page -->
<section class="content-section py-5">
    <div class="container">
        <h2>Les Métiers de la Cybersécurité</h2>
        <p>Le secteur de la cybersécurité offre une variété de métiers essentiels pour protéger les systèmes, données et utilisateurs contre les menaces numériques. Chaque rôle a des responsabilités précises et contribue à un écosystème sécurisé.</p>

        <div class="row">

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Analyste en cybersécurité</h4>
                    <p>Surveille les systèmes pour détecter et analyser les vulnérabilités et incidents, et propose des mesures correctives afin de renforcer la sécurité globale de l’entreprise.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Ingénieur sécurité réseau</h4>
                    <p>Conçoit et sécurise les infrastructures réseaux, installe des pare-feu, des systèmes de détection d’intrusions et assure la protection des flux d’informations.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Consultant en cybersécurité</h4>
                    <p>Évalue les risques, accompagne les entreprises dans la mise en place de politiques de sécurité et sensibilise les équipes aux meilleures pratiques.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Expert en cryptographie</h4>
                    <p>Conçoit et analyse des systèmes de chiffrement pour protéger les informations sensibles et sécuriser les communications dans divers environnements numériques.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Responsable sécurité informatique (CISO)</h4>
                    <p>Dirige la stratégie globale de sécurité, gère les risques et supervise les équipes pour garantir la conformité aux normes et la protection des actifs numériques.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Pentesteur / Testeur d’intrusion</h4>
                    <p>Effectue des tests d’intrusion pour identifier les failles, proposer des correctifs et améliorer la résilience des systèmes contre les cyberattaques.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Responsable de la conformité (Compliance Officer)</h4>
                    <p>S’assure que l’entreprise respecte les réglementations et standards de cybersécurité, tels que RGPD, ISO 27001, et autres normes de protection des données.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Ingénieur sécurité applicative</h4>
                    <p>Analyse et sécurise les applications et logiciels développés par l’entreprise, en identifiant les vulnérabilités et en proposant des correctifs.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Analyste SOC (Security Operations Center)</h4>
                    <p>Surveille en temps réel les alertes de sécurité, analyse les incidents, répond aux menaces et coordonne les actions correctives pour protéger les systèmes.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Expert forensic / Analyste en criminalité numérique</h4>
                    <p>Analyse les attaques et incidents après coup, récupère les preuves numériques et contribue aux enquêtes pour identifier les responsables et les vulnérabilités exploitées.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Architecte sécurité cloud</h4>
                    <p>Conçoit et implémente des stratégies de sécurité pour les infrastructures cloud, garantissant la protection des données et la conformité aux normes de sécurité.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="job-card">
                    <h4>Ingénieur sécurité IoT</h4>
                    <p>Assure la protection des dispositifs connectés, analyse les vulnérabilités des objets connectés et implémente des mesures de sécurité adaptées.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<img src="branches.png" alt="menaces" class="centered-img">
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <img src="logo-cyberinfo.png" class="footer-logo" alt="CyberInfo">
                <p>CyberInfo est une plateforme éducative dédiée à la cybersécurité, à la sensibilisation et aux bonnes pratiques pour un monde numérique plus sûr.</p>
            </div>
            <div class="col-md-4">
                <h5>Liens utiles</h5>
                <ul>
                    <li><a href="index.php">Accueil</a></li>
                    <li><a href="cyber.php">Cybersécurité</a></li>
                    <li><a href="metier.php">Métiers</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Suivez-nous</h5>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-center">&copy; 2025 CyberInfo — Tous droits réservés</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
