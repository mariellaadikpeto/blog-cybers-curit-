<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact | CyberInfo</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

    <style>
        body {
            background-color: #f5f7fa;
        }

        /* HERO */
        .contact-hero {
            background-color: #0d1b2a;
            padding: 100px 0;
        }

        .contact-hero h1 {
            font-weight: 600;
        }

        /* SECTION */
        .contact-section h3 {
            margin-bottom: 20px;
            font-weight: 600;
        }

        .contact-info i {
            color: #1b9aaa;
            margin-right: 10px;
        }

        /* FORM */
        .form-control {
            border-radius: 8px;
        }

        .btn-contact {
            background-color: #1b9aaa;
            color: #fff;
            border-radius: 30px;
            padding: 10px;
            transition: 0.3s;
        }

        .btn-contact:hover {
            background-color: #168aad;
        }

        /* FOOTER */
        .footer {
            background-color: #0d1b2a;
            color: #cfd8e3;
            padding: 40px 0 20px;
        }

        .footer a {
            color: #cfd8e3;
            text-decoration: none;
        }

        .footer a:hover {
            color: #1b9aaa;
        }
    </style>
</head>

<body>


<nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background:#0d1b2a;">
  <div class="container">
    <a class="navbar-brand" href="index.html">
      <img src="logo-cyberinfo.png" alt="CyberInfo" height="120">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Cybersécurité</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Menaces</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.html">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>


<section class="contact-hero text-center text-light">
    <div class="container">
        <h1>Contactez-nous</h1>
        <p class="mt-3">
            Une question sur la cybersécurité ou un besoin d'information ?  
            L'équipe CyberInfo est à votre écoute.
        </p>
    </div>
</section>


<section class="contact-section py-5">
    <div class="container">
        <div class="row">

           
            <div class="col-md-5 mb-4 contact-info">
                <h3>Nos coordonnées</h3>
                <p>
                    CyberInfo est une plateforme dédiée à la sensibilisation
                    et à l’éducation en cybersécurité.
                </p>

                <p><i class="fas fa-envelope"></i> contact@cyberinfo.com</p>
                <p><i class="fas fa-globe"></i> www.cyberinfo.com</p>
                <p><i class="fas fa-shield-alt"></i> Données traitées en toute confidentialité</p>
            </div>

            
            <div class="col-md-7">
                <h3>Envoyez-nous un message</h3>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-control" placeholder="Votre nom" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adresse email</label>
                        <input type="email" class="form-control" placeholder="Votre email" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="5" placeholder="Votre message" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-contact w-100">
                        Envoyer le message
                    </button>

                    <p class="text-muted small mt-3">
                        Les informations envoyées via ce formulaire sont utilisées uniquement
                        pour répondre à votre demande.
                    </p>
                </form>
            </div>

        </div>
    </div>
</section>


<footer class="footer">
  <div class="container text-center">
    <p class="mb-2">© 2025 CyberInfo — Tous droits réservés</p>
    <div>
      <a href="#"><i class="fab fa-facebook me-3"></i></a>
      <a href="#"><i class="fab fa-linkedin me-3"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
