<?php
require_once "db.php";

$id = (int)($_GET["id"] ?? 0);
$stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $email = trim($_POST["email"] ?? "");

    $upd = $conn->prepare("UPDATE students SET firstname = ?, lastname = ?, email = ? WHERE id = ?");
    $upd->bind_param("sssi", $firstname, $lastname, $email, $id);
    $upd->execute();
    $upd->close();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP CRUD - Modifier</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 440px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        label { display: block; margin: 12px 0 4px; font-weight: 600; }
        input { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 14px; padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
<div class="box">
    <h2>Modifier l'étudiant #<?= (int)$row["id"] ?></h2>
    <form method="POST">
        <label>Prénom</label>
        <input type="text" name="firstname" value="<?= htmlspecialchars($row["firstname"]) ?>" required>
        <label>Nom</label>
        <input type="text" name="lastname" value="<?= htmlspecialchars($row["lastname"]) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($row["email"]) ?>" required>
        <button type="submit">Mettre à jour</button>
        <a href="index.php" style="margin-left:10px;">Annuler</a>
    </form>
</div>
</body>
</html>
