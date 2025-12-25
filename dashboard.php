<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - CyberInfo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
}
.sidebar {
    height: 100vh;
    background-color: #0d1b2a;
    color: #fff;
    padding-top: 20px;
    position: fixed;
    width: 250px;
}
.sidebar a {
    display: block;
    color: #e0e6ed;
    padding: 15px 20px;
    text-decoration: none;
    transition: 0.3s;
}
.sidebar a:hover {
    background-color: #1b9aaa;
    color: #fff;
}
.main-content {
    margin-left: 250px;
    padding: 20px;
}
.topbar {
    background-color: #ffffff;
    height: 60px;
    display: flex;
    align-items: center;
    padding: 0 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    justify-content: space-between;
}
.card-stat {
    border-radius: 10px;
    padding: 20px;
    background-color: #ffffff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}
.table-responsive {
    background-color: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2 class="text-center mb-4">Admin CyberInfo</h2>
    <a href="#"><i class="fa fa-tachometer-alt"></i> Dashboard</a>
    <a href="#"><i class="fa fa-file-alt"></i> Pages</a>
    <a href="#"><i class="fa fa-users"></i> Utilisateurs</a>
    <a href="#"><i class="fa fa-bug"></i> Menaces</a>
    <a href="#"><i class="fa fa-lock"></i> Protection</a>
    <a href="#"><i class="fa fa-user-shield"></i> Métiers</a>
    <a href="#"><i class="fa fa-envelope"></i> Messages</a>
    <a href="#"><i class="fa fa-sign-out-alt"></i> Déconnexion</a>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div>
            <h4>Tableau de bord</h4>
        </div>
        <div>
            <i class="fa fa-bell fa-lg me-3"></i>
            <i class="fa fa-user-circle fa-lg"></i>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row">
        <div class="col-md-3">
            <div class="card-stat text-center">
                <h5>Pages</h5>
                <h2>12</h2>
                <p>Pages publiées</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat text-center">
                <h5>Utilisateurs</h5>
                <h2>48</h2>
                <p>Membres inscrits</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat text-center">
                <h5>Menaces</h5>
                <h2>25</h2>
                <p>Menaces ajoutées</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat text-center">
                <h5>Messages</h5>
                <h2>10</h2>
                <p>Messages reçus</p>
            </div>
        </div>
    </div>

    <!-- Table Utilisateurs -->
    <div class="table-responsive mt-4">
        <h5>Liste des utilisateurs</h5>
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Mariella ADIKPETO</td>
                    <td>mariella@example.com</td>
                    <td>Admin</td>
                    <td>Actif</td>
                    <td>
                        <button class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>John Doe</td>
                    <td>john@example.com</td>
                    <td>Utilisateur</td>
                    <td>Actif</td>
                    <td>
                        <button class="btn btn-sm btn-primary"><i class="fa fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
