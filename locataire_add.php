<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'auth.php';
require_once 'header.php';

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

        $stmt = $db->prepare("INSERT INTO tenants (nameTenant, firstnameTenant, numberTenant, sexTenant, occupationTenant, isMarried, hasChildren, numberOfChildren) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$lastName, $firstName, $phone, $sex, $profession, $isMarried, $hasChildren, $numberOfChildren]);
        header('Location: locataire.php?success=1');
        exit();
    } catch (Exception $e) {
        $error_message = $e->getMessage();
    }
}

$message = '';
if (isset($error_message)) {
    $message = 'Erreur lors de l\'ajout du locataire : ' . $error_message;
} elseif (isset($_GET['success'])) {
    $message = 'Locataire ajouté avec succès.';
}

?>

<main class="container mt-4">
    <h1>Ajouter un locataire</h1>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>
    <form method="post">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nameTenant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="firstnameTenant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Sexe</label>
            <select name="sexTenant" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <option value="Masculin">Masculin</option>
                <option value="Féminin">Féminin</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Profession</label>
            <input type="text" name="occupationTenant" class="form-control">
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="numberTenant" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="isMarried" class="form-check-input" id="isMarried" style="border-color: blue;">
            <label class="form-check-label" for="isMarried">Marié(e)</label>
        </div>
        <div class="mb-3 form-check">
            <input style="border-color: blue;" type="checkbox" name="hasChildren" class="form-check-input" id="hasChildren" onchange="document.getElementById('childrenGroup').style.display = this.checked ? 'block' : 'none'">
            <label class="form-check-label" for="hasChildren">Avoir des enfants</label>
        </div>
        <div class="mb-3" id="childrenGroup" style="display: none;">
            <label>Nombre d'enfants</label>
            <input type="number" name="numberOfChildren" class="form-control" min="0">
        </div>
        <div class="mb-3 text-end">
            <a href="locataire.php" class="btn btn-secondary">Annuler</a>
            <input type="submit" name="submit" class="btn btn-success" value="Enregistrer">
        </div>
    </form>
</main>

<?php require_once 'footer.php'; ?>