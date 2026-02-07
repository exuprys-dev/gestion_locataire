<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'header.php';

// Counts
$countTenants = $db->query('SELECT COUNT(*) as c FROM tenants')->fetch()['c'] ?? 0;
$countRooms = 0;
try {
    $countRooms = $db->query('SELECT COUNT(*) as c FROM rooms')->fetch()['c'] ?? 0;
} catch (Exception $e) {
}
$countRents = 0;
try {
    $countRents = $db->query('SELECT COUNT(*) as c FROM rents')->fetch()['c'] ?? 0;
} catch (Exception $e) {
}

?>

<main class="container">
    <h1>Tableau de bord</h1>
    <div class="row mt-3">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Locataires</h5>
                    <p class="card-text"><?= intval($countTenants) ?> Locataire(s)</p>
                    <a href="locataire.php" class="btn btn-primary">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Chambres</h5>
                    <p class="card-text"><?= intval($countRooms) ?> Chambre(s)</p>
                    <a href="room.php" class="btn btn-primary">Gérer</a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Loyers</h5>
                    <p class="card-text"><?= intval($countRents) ?> Paiement(s)</p>
                    <a href="loyer.php" class="btn btn-primary">Gérer</a>
                </div>
            </div>
        </div>
    </div>
</main>

<?php require_once 'footer.php'; ?>