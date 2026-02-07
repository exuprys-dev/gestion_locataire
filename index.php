<?php
require_once "db.php";

if (isset($_SESSION['landlord'])) {
    header("Location: menu.php");
    exit();
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de location</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container md-4 text-center p-5 bg-light rounded shadow mb-4">
    <main>
        <div class="container mt-4 text-center p-5 bg-light rounded shadow mb-4">
            <h1>Bienvenue sur la plateforme de gestion de location</h1>
            <p>Veuillez vous connecter pour accéder à votre espace de gestion.</p>
            <a href="login.php" class="btn btn-primary btn-lg">Se connecter</a>
        </div>
    </main>
    <footer class="bg-dark text-white text-center text-lg-start mt-4">
        <div class="text-center p-3">
            &copy; 2026 Gestion de location. Tous droits réservés.
            <p>Réalisé par le groupe 1 de la cohorte #Code Crafters</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>