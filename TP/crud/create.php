<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstname = trim($_POST["firstname"] ?? "");
    $lastname = trim($_POST["lastname"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if ($firstname !== "" && $lastname !== "" && $email !== "") {
        $stmt = $conn->prepare("INSERT INTO students (firstname, lastname, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $firstname, $lastname, $email);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP CRUD - Ajouter</title>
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
    <h2>Ajouter un étudiant</h2>
    <form method="POST">
        <label>Prénom</label>
        <input type="text" name="firstname" required>
        <label>Nom</label>
        <input type="text" name="lastname" required>
        <label>Email</label>
        <input type="email" name="email" required>
        <button type="submit">Enregistrer</button>
        <a href="index.php" style="margin-left:10px;">Annuler</a>
    </form>
</div>
</body>
</html>
