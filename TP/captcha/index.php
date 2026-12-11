<?php
session_start();

$status = "";
$isOk = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $input = strtoupper(trim($_POST["code"] ?? ""));
    if (!empty($_SESSION["captcha_v2"]) && $input === $_SESSION["captcha_v2"]) {
        $status = "CAPTCHA valide ! Formulaire accepté.";
        $isOk = true;
    } else {
        $status = "Code CAPTCHA incorrect. Veuillez réessayer.";
    }
    unset($_SESSION["captcha_v2"]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP CAPTCHA</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 420px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; margin-top: 8px; }
        button { margin-top: 12px; padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .row { display: flex; align-items: center; gap: 10px; margin-top: 10px; }
        .ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>TP CAPTCHA</h2>

    <?php if ($status): ?>
        <div class="<?= $isOk ? 'ok' : 'err' ?>"><?= htmlspecialchars($status) ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="row">
            <img src="captcha.php?t=<?= time() ?>" id="cap" alt="CAPTCHA" style="border:1px solid #cbd5e1; border-radius:6px;">
            <button type="button" style="margin:0; background:#64748b;" onclick="document.getElementById('cap').src='captcha.php?t='+Date.now()">↻</button>
        </div>
        <input type="text" name="code" placeholder="Recopier le code" required>
        <button type="submit">Vérifier</button>
    </form>
</div>
</body>
</html>
