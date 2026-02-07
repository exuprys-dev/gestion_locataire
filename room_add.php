<?php
require_once 'auth.php';
require_once 'header.php';

// Get tenants for select
$tenants = [];
try {
    $tenants = $db->query('SELECT id, firstnameTenant, nameTenant FROM tenants')->fetchAll();
} catch (Exception $e) {
    $tenants = [];
}

if (isset($_POST['submit'])) {
    $roomType = trim(htmlspecialchars($_POST['roomType']));
    $rentAmount = floatval($_POST['rentAmount']);
    $piecesNumber = intval($_POST['piecesNumber']);
    $tenant_id = !empty($_POST['tenant_id']) ? intval($_POST['tenant_id']) : null;
    $isRented = isset($_POST['isRented']) ? 1 : 0;

    $stmt = $db->prepare('INSERT INTO rooms (roomType, rentAmount, piecesNumber, tenant_id, isRented) VALUES (?, ?, ?, ?, ?)');
    $stmt->execute([$roomType, $rentAmount, $piecesNumber, $tenant_id, $isRented]);
    header('Location: room.php');
    exit();
}

$message = '';
if (isset($_GET['error'])) {
    $message = 'Erreur lors de l\'ajout de la chambre.';
} elseif (isset($_GET['success'])) {
    $message = 'Chambre ajoutée avec succès.';
}

?>

<main class="container mt-4">
    <h1>Ajouter une chambre</h1>
    <form method="post">
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <div class="mb-3">
            <label>Type de chambre</label>
            <select name="roomType" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <option value="Ordinary">Ordinaire</option>
                <option value="Sanitary">Sanitaire</option>
                <option value="Semi-sanitary">Semi-sanitaire</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Montant du loyer</label>
            <input type="number" step="0.01" name="rentAmount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nombre de pièces</label>
            <input type="number" name="piecesNumber" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Locataire</label>
            <select name="tenant_id" id="tenant_id" class="form-select" onchange="document.getElementById('isRented').checked = this.value !== '';">
                <option value="">-- Sélectionner un locataire --</option>
                <?php foreach ($tenants as $t): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['firstnameTenant'] . ' ' . $t['nameTenant']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 form-check">
            <input style="border-color: blue;" type="checkbox" name="isRented" class="form-check-input" id="isRented">
            <label class="form-check-label" for="isRented">Chambre louée</label>
        </div>
        <div class="text-end">
            <a href="room.php" class="btn btn-secondary">Annuler</a>
            <input type="submit" name="submit" class="btn btn-success" value="Ajouter">
        </div>
    </form>
</main>
<?php require_once 'footer.php'; ?>