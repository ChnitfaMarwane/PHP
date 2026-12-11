<?php
$errors = [];
$submitted = false;

$nom = "";
$email = "";
$genre = "";
$filiere = "GI";
$langages = [];
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST["nom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $genre = $_POST["genre"] ?? "";
    $filiere = $_POST["filiere"] ?? "GI";
    $langages = $_POST["langages"] ?? [];
    $message = trim($_POST["message"] ?? "");

    if (strlen($nom) < 2) {
        $errors[] = "Le nom doit contenir au moins 2 caractères.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Veuillez saisir une adresse email valide.";
    }
    if ($genre === "") {
        $errors[] = "Veuillez sélectionner un genre.";
    }
    if ($message === "") {
        $errors[] = "Veuillez écrire un message.";
    }

    if (empty($errors)) {
        $submitted = true;
        $nom = "";
        $email = "";
        $genre = "";
        $filiere = "GI";
        $langages = [];
        $message = "";
    }
}

function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Formulaire</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; margin: 0; padding: 24px; }
        .box { max-width: 560px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        label { display: block; margin: 12px 0 4px; font-weight: 600; }
        input[type=text], input[type=email], select, textarea { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        .inline label { display: inline; font-weight: 400; margin-right: 12px; }
        button { margin-top: 16px; padding: 10px 18px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .ok { background: #dcfce7; color: #166534; padding: 14px; border-radius: 6px; margin-bottom: 12px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>TP Formulaire</h2>

    <?php if (!empty($errors)): ?>
        <div class="err">
            <?php foreach ($errors as $err): ?>
                <div><?= e($err) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if ($submitted): ?>
        <div class="ok">
            Formulaire envoyé avec succès !
        </div>
    <?php endif; ?>

    <form method="POST">
        <label>Nom complet</label>
        <input type="text" name="nom" value="<?= e($nom) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= e($email) ?>" required>

        <label>Genre</label>
        <div class="inline">
            <label><input type="radio" name="genre" value="Homme" <?= $genre === "Homme" ? "checked" : "" ?>> Homme</label>
            <label><input type="radio" name="genre" value="Femme" <?= $genre === "Femme" ? "checked" : "" ?>> Femme</label>
        </div>

        <label>Filière</label>
        <select name="filiere">
            <?php foreach (["GI", "IID", "IRIC", "GE"] as $f): ?>
                <option value="<?= $f ?>" <?= $filiere === $f ? "selected" : "" ?>><?= $f ?></option>
            <?php endforeach; ?>
        </select>

        <label>Langages maîtrisés</label>
        <div class="inline">
            <?php foreach (["PHP", "HTML/CSS", "JavaScript", "SQL"] as $l): ?>
                <label><input type="checkbox" name="langages[]" value="<?= $l ?>" <?= in_array($l, $langages) ? "checked" : "" ?>> <?= $l ?></label>
            <?php endforeach; ?>
        </div>

        <label>Message</label>
        <textarea name="message" rows="4" required><?= e($message) ?></textarea>

        <button type="submit">Envoyer</button>
    </form>
</div>
</body>
</html>
