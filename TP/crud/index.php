<?php
require_once "db.php";

$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP CRUD</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 760px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { padding: 10px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        a.btn { padding: 7px 12px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }
        a.del { background: #dc2626; }
        a.edit { background: #64748b; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <div class="top-bar">
        <a href="../index.php" class="back-link">← Retour au menu</a>
        <a href="create.php" class="btn">+ Ajouter</a>
    </div>
    <h2>TP CRUD (Étudiants)</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= (int)$row["id"] ?></td>
                    <td><?= htmlspecialchars($row["firstname"]) ?></td>
                    <td><?= htmlspecialchars($row["lastname"]) ?></td>
                    <td><?= htmlspecialchars($row["email"]) ?></td>
                    <td>
                        <a href="edit.php?id=<?= (int)$row["id"] ?>" class="btn edit">Modifier</a>
                        <a href="delete.php?id=<?= (int)$row["id"] ?>" class="btn del" onclick="return confirm('Supprimer ?')">Supprimer</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5">Aucun étudiant enregistré.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
