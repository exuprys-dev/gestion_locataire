<?php
require_once 'auth.php';
require_once 'header.php';

// handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare('DELETE FROM rooms WHERE id = ?');
    $stmt->execute([$id]);
    header('Location: room.php');
    exit();
}

$rooms = [];
try {
    $rooms = $db->query("SELECT r.id AS idRoom, r.roomType, r.rentAmount, r.piecesNumber, r.tenant_id, r.isRented, t.firstnameTenant AS firstName, t.nameTenant AS lastName FROM rooms r LEFT JOIN tenants t ON r.tenant_id = t.id")->fetchAll();
} catch (Exception $e) {
    $rooms = [];
}

?>

<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Chambres</h1>
        <a href="room_add.php" class="btn btn-success">Ajouter une chambre</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Type</th>
                <th>Loyer</th>
                <th>Pièces</th>
                <th>Locataire</th>
                <th>État</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rooms as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['idRoom']) ?></td>
                    <td><?= htmlspecialchars($r['roomType'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['rentAmount'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['piecesNumber'] ?? '') ?></td>
                    <td><?= htmlspecialchars(($r['firstName'] ?? '') . ' ' . ($r['lastName'] ?? '')) ?></td>
                    <td><?= $r['isRented'] ? 'Louée' : 'Disponible' ?></td>
                    <td>
                        <a href="room_edit.php?id=<?= $r['idRoom'] ?>" class="btn btn-sm btn-primary me-1">Modifier</a>
                        <a href="room.php?delete=<?= $r['idRoom'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($rooms)): ?>
                <tr>
                    <td colspan="7">Aucune chambre trouvée.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'footer.php'; ?>