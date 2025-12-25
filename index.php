<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
    .btn-login {
    font-size: 18px;            
    padding: 10px 22px;
    border-radius: 30px;

    background-color: #1b9aaa;    
    color: #ffffff;               
    border: none;

    transition: all 0.3s ease;
}

.btn-login i {
    margin-right: 8px;
}

.btn-login:hover {
    background-color: #168aad;
    color: #ffffff;
}


.navbar {
    background-color: #0d1b2a; 
    padding: 1rem 2rem;
}

.logo {
    height: 120px;      
        
}

.navbar-nav .nav-link {
    font-size: 16px;
    font-weight: 500;
    color: #e0e6ed;
    position: relative;
    transition: color 0.3s ease;
}

.navbar-nav .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -5px;
    width: 0;
    height: 2px;
    background-color: #1b9aaa;
    transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover::after {
    width: 100%;
}

.navbar-nav .nav-link:hover {
    color: #1b9aaa;
}

.footer {
    background-color: #0d1b2a;
    color: #cfd8e3;
    padding: 50px 0 20px;
    font-size: 14px;
}

.footer-logo {
    height: 70px;
}

.footer h5 {
    color: #ffffff;
    margin-bottom: 15px;
    font-size: 16px;
}

.footer-links {
    list-style: none;
    padding: 0;
}

.footer-links li {
    margin-bottom: 8px;
}

.footer-links a {
    color: #cfd8e3;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links a:hover {
    color: #1b9aaa;
}

.social-icons a {
    display: inline-block;
    margin-right: 12px;
    color: #ffffff;
    font-size: 18px;
    transition: color 0.3s ease;
}

.social-icons a:hover {
    color: #1b9aaa;
}

.footer hr {
    border-color: rgba(255, 255, 255, 0.1);
}

.copyright {
    margin-top: 15px;
    color: #9fb3c8;
}


    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"> <img src="logo-cyberinfo.png" alt="CyberInfo Logo" class="logo"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="index.php">Accueil</a>
        </li>

        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="cyber.php">Cybersécurité</a>
        </li>

        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="menaces.php"> Menaces</a>
        </li>

        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="protection.php">Se protéger</a>
        </li>

        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="metier.php">Métiers</a>
        </li>


        <li class="nav-item mx-3">
          <a class="nav-link active" aria-current="page" href="contact.php">Contact</a>
        </li>
  
      </ul>
    <div class="d-flex ms-4">
  <a href="inscription.php" class="btn btn-login"><i class="fa fa-user"></i> Se connecter | S'inscrire</a>
</div>

    </div>
  </div>
</nav>


<main>

  
  <section class="hero text-center text-white" style="background: linear-gradient(to right, rgba(27,154,170,0.85), rgba(13,27,42,0.85)), url('cyber-bg.jpg') center/cover no-repeat; padding: 100px 0;">
    <div class="container">
      <h1 class="display-4 fw-bold">Protégez votre monde numérique</h1>
      <p class="lead mt-3 mb-4">Découvrez les menaces, les métiers et les bonnes pratiques pour rester en sécurité sur Internet.</p>
      <a href="cyber.php" class="btn btn-login btn-lg"><i class="fa fa-shield-alt"></i> Commencer maintenant</a>
    </div>
  </section>


<footer class="footer">
  <div class="container">
    <div class="row">

     
      <div class="col-md-4 mb-4">
        <img src="logo-cyberinfo.png" alt="CyberInfo" class="footer-logo mb-3">
        <p>
          CyberInfo est une plateforme éducative dédiée à la
          cybersécurité, à la sensibilisation et aux bonnes pratiques
          pour un monde numérique plus sûr.
        </p>
      </div>

     
      <div class="col-md-4 mb-4">
        <h5>Liens utiles</h5>
        <ul class="footer-links">
          <li><a href="#">À propos</a></li>
          <li><a href="#">Menaces</a></li>
          <li><a href="#">Bonnes pratiques</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      
      <div class="col-md-4 mb-4">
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

    <div class="text-center copyright">
      © 2025 CyberInfo — Tous droits réservés
    </div>
  </div>
</footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>