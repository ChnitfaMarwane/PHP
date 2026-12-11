<?php
require_once "db.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

$_SESSION["visits"] = ($_SESSION["visits"] ?? 0) + 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Session - Espace membre</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 480px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        a.btn { display: inline-block; margin-top: 12px; padding: 9px 16px; background: #dc2626; color: #fff; text-decoration: none; border-radius: 6px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>Bienvenue, <?= htmlspecialchars($_SESSION["user"]) ?> !</h2>
    <p>ID de session : <code><?= htmlspecialchars(session_id()) ?></code></p>
    <p>Nombre de visites sur cette session : <strong><?= (int)$_SESSION["visits"] ?></strong></p>
    <a href="logout.php" class="btn">Déconnexion</a>
</div>
</body>
</html>
