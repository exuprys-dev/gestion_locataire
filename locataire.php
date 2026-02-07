<?php
require_once 'auth.php';
require_once 'header.php';

// Handle deletion via GET (simple flow). In production prefer POST with CSRF.
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $db->prepare("DELETE FROM tenants WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: locataire.php?success=delete');
    exit();
}

if (isset($_GET['success'])) {
    $msg = 'Opération réussie.';
    if ($_GET['success'] == '1') $msg = 'Locataire ajouté avec succès.';
    if ($_GET['success'] == 'update') $msg = 'Locataire mis à jour avec succès.';
    if ($_GET['success'] == 'delete') $msg = 'Locataire supprimé avec succès.';
    echo '<div class="alert alert-success">' . $msg . '</div>';
} elseif (isset($_GET['error'])) {
    echo '<div class="alert alert-danger">Une erreur est survenue.</div>';
}

$tenants = $db->query("SELECT * FROM tenants")->fetchAll();
?>

<main class="container mt-4 mb-4 ">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Liste des locataires</h1>
        <div>
            <a href="locataire_add.php" class="btn btn-success">Ajouter un locataire</a>
        </div>
    </div>
    <table class="table table-striped table-hover ">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Profession</th>
                <th>Sexe</th>
                <th>Marié(e)</th>
                <th>Avoir des enfants</th>
                <th>Nombre d'enfants</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tenants as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['id']) ?></td>
                    <td><?= htmlspecialchars($t['nameTenant'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['firstnameTenant'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['occupationTenant'] ?? '') ?></td>
                    <td><?= htmlspecialchars($t['sexTenant'] ?? '') ?></td>
                    <td><?= $t['isMarried'] ? 'Oui' : 'Non' ?></td>
                    <td><?= $t['hasChildren'] ? 'Oui' : 'Non' ?></td>
                    <td><?= htmlspecialchars($t['numberOfChildren'] ?? 0) ?></td>
                    <td><?= htmlspecialchars($t['numberTenant'] ?? '') ?></td>
                    <td>
                        <a href="locataire_edit.php?id=<?= $t['id'] ?>" class="btn btn-sm btn-primary me-1">Modifier</a>
                        <a href="locataire.php?delete=<?= $t['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($tenants)): ?>
                <tr>
                    <td colspan="10">Aucun locataire trouvé.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

<?php require_once 'footer.php'; ?>