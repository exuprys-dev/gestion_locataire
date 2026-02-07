<?php
require_once 'auth.php';
require_once 'header.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $db->prepare('SELECT * FROM tenants WHERE id = ?');
$stmt->execute([$id]);
$tenant = $stmt->fetch();
if (!$tenant) {
    echo '<main class="container mt-4"><div class="alert alert-danger">Locataire introuvable.</div></main>';
    require_once 'footer.php';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $lastName = htmlspecialchars($_POST['nameTenant']);
        $firstName = htmlspecialchars($_POST['firstnameTenant']);
        $phone = htmlspecialchars($_POST['numberTenant']);
        $sex = htmlspecialchars($_POST['sexTenant']);
        $profession = htmlspecialchars($_POST['occupationTenant']);
        $isMarried = isset($_POST['isMarried']) ? 1 : 0;
        $hasChildren = isset($_POST['hasChildren']) ? 1 : 0;
        $numberOfChildren = intval($_POST['numberOfChildren'] ?? 0);

        $stmt = $db->prepare('UPDATE tenants SET nameTenant = ?, firstnameTenant = ?, numberTenant = ?, sexTenant = ?, occupationTenant = ?, isMarried = ?, hasChildren = ?, numberOfChildren = ? WHERE id = ?');
        $stmt->execute([$lastName, $firstName, $phone, $sex, $profession, $isMarried, $hasChildren, $numberOfChildren, $id]);
        header('Location: locataire.php?success=update');
        exit();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$message = '';
if (isset($error_message)) {
    $message = 'Erreur lors de la mise à jour du locataire : ' . $error_message;
} elseif (isset($_GET['success'])) {
    $message = 'Locataire mis à jour avec succès.';
}

?>

<main class="container mt-4">
    <h1>Modifier le locataire</h1>
    <form method="post">
        <?php if ($message): ?>
            <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nameTenant" class="form-control" required value="<?= htmlspecialchars($tenant['nameTenant'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="firstnameTenant" class="form-control" required value="<?= htmlspecialchars($tenant['firstnameTenant'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label>Sexe</label>
            <select name="sexTenant" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <option value="Masculin" <?= ($tenant['sexTenant'] ?? '') === 'Masculin' ? 'selected' : '' ?>>Masculin</option>
                <option value="Féminin" <?= ($tenant['sexTenant'] ?? '') === 'Féminin' ? 'selected' : '' ?>>Féminin</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Profession</label>
            <input type="text" name="occupationTenant" class="form-control" value="<?= htmlspecialchars($tenant['occupationTenant'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="numberTenant" class="form-control" value="<?= htmlspecialchars($tenant['numberTenant'] ?? '') ?>">
        </div>
        <div class="mb-3 form-check">
            <input style="border-color: blue;" type="checkbox" name="isMarried" class="form-check-input" id="isMarried" <?= ($tenant['isMarried'] ?? 0) ? 'checked' : '' ?>>
            <label class="form-check-label" for="isMarried">Marié(e)</label>
        </div>
        <div class="mb-3 form-check">
            <input style="border-color: blue;" type="checkbox" name="hasChildren" class="form-check-input" id="hasChildren" <?= ($tenant['hasChildren'] ?? 0) ? 'checked' : '' ?> onchange="document.getElementById('childrenGroup').style.display = this.checked ? 'block' : 'none'">
            <label class="form-check-label" for="hasChildren">Avoir des enfants</label>
        </div>
        <div class="mb-3" id="childrenGroup" style="display: <?= ($tenant['hasChildren'] ?? 0) ? 'block' : 'none' ?>;">
            <label>Nombre d'enfants</label>
            <input type="number" name="numberOfChildren" class="form-control" min="0" value="<?= htmlspecialchars($tenant['numberOfChildren'] ?? 0) ?>">
        </div>
        <div class="mb-3 text-end">
            <a href="locataire.php" class="btn btn-secondary">Annuler</a>
            <input type="submit" name="submit" class="btn btn-primary" value="Mettre à jour">
        </div>
    </form>
</main>

<?php require_once 'footer.php'; ?>