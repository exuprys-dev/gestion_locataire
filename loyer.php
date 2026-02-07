<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth.php';
require_once 'header.php';

// Fetch rents with tenant and room info
$rents = [];
$error_msg = '';
try {
    $rents = $db->query('SELECT r.*, rm.roomType, rm.rentAmount, t.firstnameTenant, t.nameTenant FROM rents r LEFT JOIN rooms rm ON r.room_id = rm.id LEFT JOIN tenants t ON rm.tenant_id = t.id ORDER BY r.payDate DESC')->fetchAll();
} catch (Exception $e) {
    $error_msg = 'Erreur lors de la récupération des loyers : ' . $e->getMessage();
}
?>

<?php if ($error_msg): ?>
    <div class="alert alert-danger m-4"><?= htmlspecialchars($error_msg) ?></div>
<?php endif; ?>


<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Liste des loyers / paiements</h1>
        <div>
            <a href="loyer_add.php" class="btn btn-success">Ajouter un paiement</a>
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Locataire</th>
                <th>Libellé</th>
                <th>Chambre</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Payé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rents as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['idRent'] ?? $row['id'] ?? 0) ?></td>
                    <td><?= htmlspecialchars(($row['firstnameTenant'] ?? '') . ' ' . ($row['nameTenant'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($row['label'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['roomType'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['payDate'] ?? '') ?></td>
                    <td><?= htmlspecialchars($row['rentAmount'] ?? 0) ?> FCFA</td>
                    <td><?= !empty($row['isPayed']) ? '<span class="badge bg-success">Loyer payé</span>' : '<span class="badge bg-secondary">Loyer payé partiellement</span>' ?></td>
                    <td>
                        <a href="receipt.php?id=<?= htmlspecialchars($row['idRent'] ?? $row['id'] ?? 0) ?>" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i> Imprimer reçu</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rents)): ?>
                <tr>
                    <td colspan="7">Aucune donnée ou table manquante.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'footer.php'; ?>