<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth.php';
require_once 'header.php';

// get tenants for select
$tenants = [];
try {
    $tenants = $db->query('SELECT id, firstnameTenant, nameTenant FROM tenants')->fetchAll();
} catch (Exception $e) {
    $tenants = [];
}

if (isset($_POST['submit'])) {
    try {
        $roomId = intval($_POST['room_id']);
        $isPayed = isset($_POST['isPayed']) ? 1 : 0;
        $payDate = $_POST['payDate'] ?: date('Y-m-d');
        $label = $_POST['label'] ?: 'Loyer du ' . date('F Y');

        $stmt = $db->prepare('INSERT INTO rents (room_id, isPayed, payDate, label) VALUES (?, ?, ?, ?)');
        $stmt->execute([$roomId, $isPayed, $payDate, $label]);
        header('Location: loyer.php?success=1');
        exit();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$rooms = [];
if (isset($_GET['tenant_id'])) {
    $tenantId = intval($_GET['tenant_id']);
    try {
        $stmt = $db->prepare('SELECT id, roomType FROM rooms WHERE isRented = 1 AND tenant_id = ?');
        $stmt->execute([$tenantId]);
        $rooms = $stmt->fetchAll();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$message = '';
if (isset($error_message)) {
    $message = 'Erreur lors de l\'ajout du paiement : ' . $error_message;
} elseif (isset($_GET['success'])) {
    $message = 'Paiement ajouté avec succès.';
}

?>
<main class="container mt-4">
    <h1>Ajouter un paiement</h1>
    <form method="post">
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <div class="mb-3">
            <label>Locataire</label>
            <select name="tenantId" id="tenantSelect" class="form-select" required onchange="window.location.href='loyer_add.php?tenant_id=' + this.value">
                <option value="">-- Sélectionner un locataire --</option>
                <?php foreach ($tenants as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= (isset($_GET['tenant_id']) && $_GET['tenant_id'] == $t['id']) ? 'selected' : '' ?>><?= htmlspecialchars($t['firstnameTenant'] . ' ' . $t['nameTenant']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Libellé</label>
            <input type="text" name="label" class="form-control" value="Loyer du <?= date('F Y') ?>" required>
        </div>
        <div class="mb-3">
            <label>Chambre</label>
            <select name="room_id" id="roomSelect" class="form-select" required>
                <option value="">-- Sélectionner une chambre --</option>
                <?php foreach ($rooms as $r): ?>
                    <option value="<?= $r['id'] ?>"><?= htmlspecialchars($r['roomType']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3 form-check mt-3">
            <input type="checkbox" name="isPayed" class="form-check-input" id="isPayed" style="border-color: blue;">
            <label class="form-check-label" for="isPayed">Loyer payé</label>
        </div>
        <div class="mb-3">
            <label>Date de paiement</label>
            <input type="date" name="payDate" class="form-control" value="<?= date('Y-m-d') ?>">
        </div>
        <div class="text-end">
            <a href="loyer.php" class="btn btn-secondary">Annuler</a>
            <input type="submit" name="submit" class="btn btn-success" value="Enregistrer">
        </div>
    </form>
</main>


<?php require_once 'footer.php'; ?>