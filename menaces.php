<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menaces Cyber | CyberInfo</title>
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

        .threat-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .threat-card:hover {
            transform: translateY(-5px);
        }

        .threat-card h4 {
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
        <li class="nav-item"><a class="nav-link" href="menaces.php">Menaces</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
      </ul>
      <div class="d-flex">
        <a href="inscription.php" class="btn btn-login"><i class="fa fa-user"></i> Se connecter</a>
      </div>
    </div>
  </div>
</nav>


<section class="content-section py-5">
    <div class="container">
        <h2>Les Menaces en Cybersécurité</h2>
        <p>Les cybermenaces sont diverses et évoluent rapidement. Voici les principales catégories de menaces :</p>

        <div class="row">
            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Malwares</h4>
                    <p>Les logiciels malveillants incluent virus, chevaux de Troie, ransomwares et spyware. Ils sont conçus pour endommager, infiltrer ou voler des informations sensibles.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Phishing</h4>
                    <p>Le phishing consiste à tromper les utilisateurs pour obtenir leurs informations personnelles ou financières, souvent via des emails ou sites web frauduleux.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Ransomwares</h4>
                    <p>Les ransomwares bloquent l’accès aux systèmes ou aux données et demandent une rançon pour les libérer. Ils ciblent entreprises et particuliers.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Attaques DDoS</h4>
                    <p>Les attaques par déni de service distribué (DDoS) visent à saturer les serveurs ou sites web pour les rendre indisponibles, perturbant les services et les activités.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Violations de données</h4>
                    <p>Ces attaques visent à voler ou exposer des données sensibles d’entreprises ou d’individus, entraînant perte de confiance et conséquences légales.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Menaces IoT</h4>
                    <p>Les objets connectés peuvent être piratés, compromettant la sécurité des données et des communications. La protection IoT est essentielle pour les maisons et entreprises connectées.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Menaces internes</h4>
                    <p>Les employés ou partenaires peuvent représenter un risque en accédant à des informations sensibles ou en effectuant des actions malveillantes, intentionnelles ou accidentelles.</p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="threat-card">
                    <h4>Menaces avancées persistantes (APT)</h4>
                    <p>Les APT sont des attaques sophistiquées et prolongées visant à infiltrer un système pour espionner, voler des informations stratégiques ou saboter les opérations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<img src="menaces.png" alt="menaces" class="centered-img">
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
