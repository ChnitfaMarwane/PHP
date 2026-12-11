<?php
require_once "db.php";

if (isset($_SESSION["user"])) {
    header("Location: dashboard.php");
    exit;
}

$err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user["password"])) {
        session_regenerate_id(true);
        $_SESSION["user"] = $user["username"];
        $_SESSION["visits"] = 0;
        header("Location: dashboard.php");
        exit;
    } else {
        $err = "Identifiants invalides.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Session - Connexion</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 420px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        label { display: block; margin: 12px 0 4px; font-weight: 600; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>TP Session — Connexion</h2>

    <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>

    <form method="POST">
        <label>Nom d'utilisateur</label>
        <input type="text" name="username" required>
        <label>Mot de passe</label>
        <input type="password" name="password" required>
        <button type="submit">Se connecter</button>
    </form>
    <p>Pas de compte ? <a href="register.php">Inscription</a></p>
</div>
</body>
</html>
