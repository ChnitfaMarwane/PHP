<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $pseudo = trim($_POST["pseudo"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($pseudo !== "" && $content !== "") {
        $stmt = $conn->prepare("INSERT INTO messages (pseudo, content) VALUES (?, ?)");
        $stmt->bind_param("ss", $pseudo, $content);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: index.php?pseudo=" . urlencode($pseudo));
    exit;
}

$savedPseudo = $_GET["pseudo"] ?? "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Chat</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 24px; }
        .box { max-width: 640px; margin: auto; background: #fff; padding: 24px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        #chat { height: 320px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px; background: #f8fafc; margin-bottom: 12px; }
        .msg { background: #fff; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 10px; margin-bottom: 8px; }
        .meta { font-size: 12px; color: #64748b; }
        form { display: flex; gap: 8px; flex-wrap: wrap; }
        input { padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; }
        button { padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .back-link { display: inline-flex; align-items: center; gap: 6px; padding: 6px 12px; margin-bottom: 16px; background: #f1f5f9; color: #334155; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 13px; font-weight: 500; transition: all .15s ease; }
        .back-link:hover { background: #e2e8f0; color: #0f172a; border-color: #94a3b8; }
    </style>
</head>
<body>
<div class="box">
    <a href="../index.php" class="back-link">← Retour au menu</a>
    <h2>TP Chat</h2>

    <div id="chat">Chargement...</div>

    <form method="POST">
        <input type="text" name="pseudo" value="<?= htmlspecialchars($savedPseudo) ?>" placeholder="Votre pseudo" style="width:150px;" required>
        <input type="text" name="content" placeholder="Votre message..." style="flex:1;" required autocomplete="off">
        <button type="submit">Envoyer</button>
    </form>
</div>

<script>
const chat = document.getElementById('chat');
function esc(t) {
    const d = document.createElement('div');
    d.textContent = t;
    return d.innerHTML;
}
async function load() {
    try {
        const res = await fetch('api.php');
        const rows = await res.json();
        chat.innerHTML = rows.length
            ? rows.map(m => `<div class="msg"><div class="meta"><strong>${esc(m.pseudo)}</strong> · ${esc(m.created_at)}</div><div>${esc(m.content)}</div></div>`).join('')
            : '<p style="color:#64748b;">Aucun message.</p>';
        chat.scrollTop = chat.scrollHeight;
    } catch (e) {}
}
load();
setInterval(load, 2500);
</script>
</body>
</html>
