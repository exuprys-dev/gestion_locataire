<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db.php';

if (isset($_SESSION['landlord'])) {
    header("Location: menu.php");
    exit();
}

if (isset($_POST['submit'])) {
    $nameLandlord = htmlspecialchars($_POST['nameLandlord']);
    $password = htmlspecialchars($_POST['password']);

    $query = $db->prepare("SELECT * FROM landlords WHERE nameLandlord = ? ");
    $query->execute([$nameLandlord]);
    $admin = $query->fetch();

    if ($admin) {
        // Vérifier avec SHA1 ou MySQL PASSWORD()
        $hashedPassword = strtoupper('*' . sha1(sha1($password, true)));
        if ($hashedPassword === $admin['password'] || password_verify($password, $admin['password'])) {
            $_SESSION['landlord'] = $admin;
            header("Location: menu.php");
            exit();
        }
    }
    $message = "Nom de propriétaire ou mot de passe incorrect.";
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de location</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <main class="container mt-4 text-left p-6 bg-light rounded shadow mb-4 col-md-6 offset-md-3">
        <div class="row mt-4">
            <div class="col-md-6 offset-md-3 mt-4">
                <h1>Connexion proprietaire</h1>
                <form action="" method="post">
                    <?php if (isset($message)): ?>
                        <div class="alert alert-danger">
                            <?= $message ?>
                        </div>
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="nameLandlord">Votre nom <strong style="color:red">*</strong> </label>
                        <input type="text" name="nameLandlord" required class="form-control" placeholder="Ex: DUPONT">
                    </div>
                    <div class="mb-3">
                        <label for="password">Votre mot de passe <strong style="color:red">*</strong> </label>
                        <input type="password" name="password" required class="form-control" placeholder="Ex: 1truk2ouf">
                    </div>
                    <div class="mb-3" style="text-align:right">
                        <input type="submit" name="submit" class="btn btn-outline-primary btn-lg" value="Connexion" />
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>