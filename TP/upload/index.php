<?php
$uploadDir = "uploads/";
$msg = "";
$err = "";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Delete file
if (isset($_GET["del"])) {
    $target = $uploadDir . basename($_GET["del"]);
    if (file_exists($target) && is_file($target)) {
        unlink($target);
        $msg = "Fichier supprimé.";
    }
}

// Handle upload
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["fichier"])) {
    $file = $_FILES["fichier"];
    $allowed = ["jpg", "jpeg", "png", "gif", "pdf", "txt", "docx"];
    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));

    if ($file["error"] !== UPLOAD_ERR_OK) {
        $err = "Erreur lors de l'upload (code " . $file["error"] . ").";
    } elseif ($file["size"] > 5 * 1024 * 1024) {
        $err = "Le fichier dépasse la taille maximale de 5 Mo.";
    } elseif (!in_array($ext, $allowed)) {
        $err = "Extension non autorisée. Autorisées : " . implode(", ", $allowed);
    } else {
        $newName = uniqid("file_") . "." . $ext;
        if (move_uploaded_file($file["tmp_name"], $uploadDir . $newName)) {
            $msg = "Fichier uploadé avec succès : " . htmlspecialchars($newName);
        } else {
            $err = "Impossible de déplacer le fichier.";
        }
    }
}

$files = array_values(array_diff(scandir($uploadDir), [".", ".."]));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Upload</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 600px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        button { margin-top: 12px; padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .err { background: #fee2e2; color: #991b1b; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        .ok { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-bottom: 12px; }
        ul { padding-left: 18px; }
        li { margin-bottom: 8px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>TP Upload de fichiers</h2>

    <?php if ($err): ?><div class="err"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($msg): ?><div class="ok"><?= $msg ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="fichier" required><br>
        <button type="submit">Uploader</button>
    </form>

    <h3>Fichiers uploadés (<?= count($files) ?>)</h3>
    <?php if (empty($files)): ?>
        <p>Aucun fichier uploadé.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($files as $f): ?>
                <li>
                    <a href="<?= htmlspecialchars($uploadDir . $f) ?>" target="_blank"><?= htmlspecialchars($f) ?></a>
                    — <a href="?del=<?= urlencode($f) ?>" style="color:#dc2626;" onclick="return confirm('Supprimer ?')">Supprimer</a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
</body>
</html>
