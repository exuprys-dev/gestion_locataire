<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db.php';
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de location</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- icones Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="container mt-4">
    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow rounded mb-4 ">
        <div class="container-fluid">
            <a class="navbar-brand" href="menu.php" style="color:brown; ">Gestion Location</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="locataire.php" style="color: burlywood;">Locataires</a></li>
                    <li class="nav-item"><a class="nav-link" href="room.php" style="color: blue;">Chambres</a></li>
                    <li class="nav-item"><a class="nav-link" href="loyer.php" style="color: violet;">Loyers</a></li>
                </ul>
                <ul class="navbar-nav">
                    <?php if (isset($_SESSION['landlord'])): ?>
                        <li class="nav-item"><span class="nav-link" style="color: green;">Connecté: <?= htmlspecialchars($_SESSION['landlord']['nameLandlord']) ?></span></li>
                        <li class="nav-item"><a class="nav-link" href="deconnexion.php" style="color: red;">Se déconnecter</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>