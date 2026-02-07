<?php
require_once 'auth.php';
require_once 'db.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    echo 'Reçu introuvable.';
    exit();
}

try {
    $stmt = $db->prepare('SELECT r.*,rm.piecesNumber, rm.roomType, rm.rentAmount, t.firstnameTenant, t.nameTenant FROM rents r LEFT JOIN rooms rm ON r.room_id = rm.id LEFT JOIN tenants t ON rm.tenant_id = t.id WHERE r.id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
} catch (Exception $e) {
    $row = false;
}

if (!$row) {
    echo 'Reçu introuvable.';
    exit();
}

$tenantName = trim(($row['firstnameTenant'] ?? '') . ' ' . ($row['nameTenant'] ?? '')) ?: '—';
$amount = htmlspecialchars($row['rentAmount'] ?? '0');
$label = htmlspecialchars($row['label'] ?? 'Paiement loyer');
$payDate = htmlspecialchars($row['payDate'] ?? $row['date'] ?? date('Y-m-d'));
$room = htmlspecialchars($row['roomType'] ?? '') . ' ' . htmlspecialchars($row['piecesNumber']  ?? '');

?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reçu de paiement - <?= $tenantName ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }

        .receipt {
            max-width: 800px;
            margin: 20px auto;
        }

        .receipt .header {
            margin-bottom: 20px;
        }

        .receipt .details dt {
            width: 160px;
            float: left;
            clear: left;
            font-weight: 600;
        }

        .receipt .details dd {
            margin-left: 170px;
            margin-bottom: 8px;
        }
    </style>
    <script>
        function doPrint() {
            window.print();
        }
    </script>
</head>

<body onload="doPrint()">
    <div class="receipt border p-4 bg-white">
        <div class="header text-center">
            <h2>Reçu de paiement</h2>
            <p class="text-muted">Gestion de location</p>
        </div>

        <dl class="details">
            <dt>Locataire</dt>
            <dd><?= htmlspecialchars($tenantName) ?></dd>
            <dt>Chambre</dt>
            <dd><?= $room ?> pieces</dd>
            <dt>Montant</dt>
            <dd><?= $amount ?> FCFA</dd>
            <dt>Libellé</dt>
            <dd><?= $label ?></dd>
            <dt>Date</dt>
            <dd><?= $payDate ?></dd>
            <dt>Référence</dt>
            <dd><?= htmlspecialchars($row['idRent'] ?? $row['id'] ?? $row['payDate'] ?? '') ?></dd>
        </dl>

        <div class="mt-4">
            <p>Signature responsable: ________________________</p>
        </div>

        <div class="text-end no-print mt-3">
            <a href="#" onclick="window.print();return false;" class="btn btn-primary">Imprimer</a>
            <a href="javascript:window.close();" class="btn btn-secondary">Fermer</a>
        </div>
    </div>
</body>

</html>