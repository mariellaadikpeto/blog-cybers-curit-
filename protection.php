<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protection Cyber | CyberInfo</title>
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
        .threat-protection-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            padding: 25px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }
        .threat-protection-card:hover {
            transform: translateY(-5px);
        }
        .threat-protection-card h4 {
            color: #1b9aaa;
            margin-bottom: 15px;
        }
        .threat-protection-card ul {
            margin-left: 20px;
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
    <a class="navbar-brand" href="#"><img src="logo-cyberinfo.png" alt="CyberInfo Logo" height="120"></a>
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
        <a href="#" class="btn btn-login"><i class="fa fa-user"></i> Se connecter</a>
      </div>
    </div>
  </div>
</nav>


<section class="content-section py-5">
    <div class="container">
        <h2>Protéger votre environnement numérique</h2>
        <p>Cette page présente les principales menaces en cybersécurité et les solutions pour s'en protéger efficacement.</p>

        <div class="row">

        
            <div class="col-12">
                <div class="threat-protection-card">
                    <h4>Malwares</h4>
                    <p>Les malwares incluent virus, chevaux de Troie, ransomwares et spyware. Ils peuvent endommager vos systèmes et voler des informations sensibles.</p>
                    <p><strong>Solutions de protection :</strong></p>
                    <ul>
                        <li>Installer et maintenir à jour un antivirus performant.</li>
                        <li>Mettre régulièrement à jour le système d'exploitation et les applications.</li>
                        <li>Éviter de télécharger des fichiers ou logiciels depuis des sources non fiables.</li>
                        <li>Effectuer des sauvegardes régulières de vos données importantes.</li>
                        <li>Surveiller les comportements inhabituels des systèmes et effectuer des scans réguliers.</li>
                    </ul>
                </div>
            </div>

            
            <div class="col-12">
                <div class="threat-protection-card">
                    <h4>Phishing</h4>
                    <p>Le phishing consiste à tromper les utilisateurs pour obtenir des informations personnelles ou financières.</p>
                    <p><strong>Solutions de protection :</strong></p>
                    <ul>
                        <li>Ne jamais cliquer sur des liens suspects ou ouvrir des pièces jointes d'emails inconnus.</li>
                        <li>Vérifier l'adresse email de l'expéditeur et l'URL des sites web.</li>
                        <li>Activer l’authentification à deux facteurs sur vos comptes importants.</li>
                        <li>Utiliser des filtres anti-phishing et des extensions de navigateur sécurisées.</li>
                        <li>Former et sensibiliser les utilisateurs aux techniques de phishing.</li>
                    </ul>
                </div>
            </div>

        
            <div class="col-12">
                <div class="threat-protection-card">
                    <h4>Ransomwares</h4>
                    <p>Les ransomwares bloquent l'accès aux données et demandent une rançon pour les débloquer.</p>
                    <p><strong>Solutions de protection :</strong></p>
                    <ul>
                        <li>Maintenir toutes les mises à jour de sécurité à jour.</li>
                        <li>Effectuer des sauvegardes régulières et hors ligne de vos données.</li>
                        <li>Limiter les droits d'accès aux fichiers et systèmes sensibles.</li>
                        <li>Installer des solutions de détection et prévention des ransomwares.</li>
                        <li>Former les utilisateurs à identifier les liens et fichiers suspects.</li>
                    </ul>
                </div>
            </div>

            
            <div class="col-12">
                <div class="threat-protection-card">
                    <h4>Attaques DDoS</h4>
                    <p>Les attaques DDoS saturent les serveurs et rendent les services indisponibles.</p>
                    <p><strong>Solutions de protection :</strong></p>
                    <ul>
                        <li>Mettre en place des pare-feu et systèmes de prévention d'intrusion.</li>
                        <li>Utiliser des services de mitigation DDoS spécialisés.</li>
                        <li>Surveiller le trafic réseau pour détecter les anomalies.</li>
                        <li>Établir un plan de continuité des services en cas d'attaque.</li>
                        <li>Limiter les points d'entrée exposés et sécuriser les interfaces publiques.</li>
                    </ul>
                </div>
            </div>

            
            <div class="col-12">
                <div class="threat-protection-card">
                    <h4>Violations de données</h4>
                    <p>Ces attaques visent à voler ou exposer des informations sensibles.</p>
                    <p><strong>Solutions de protection :</strong></p>
                    <ul>
                        <li>Chiffrer les données sensibles, qu'elles soient stockées ou en transit.</li>
                        <li>Mettre en place des politiques de contrôle d'accès strictes.</li>
                        <li>Surveiller les systèmes et journaux pour détecter toute activité suspecte.</li>
                        <li>Former le personnel à la sécurité des informations et bonnes pratiques.</li>
                        <li>Mettre en œuvre un plan de réponse aux incidents pour limiter les impacts.</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>

<img src="solutions.png" alt="menaces" class="centered-img">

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
                    <li><a href="menaces.php">Menaces</a></li>
                    <li><a href="protection.php">Protection</a></li>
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
