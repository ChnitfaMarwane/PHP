<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP PHP</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f9; padding: 32px; }
        .box { max-width: 640px; margin: auto; background: #fff; padding: 28px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,.06); }
        h1 { margin-top: 0; color: #0f172a; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-top: 20px; }
        a.card { display: block; padding: 18px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; text-decoration: none; color: #1e293b; font-weight: 600; text-align: center; }
        a.card:hover { border-color: #2563eb; background: #eff6ff; color: #1d4ed8; }
    </style>
</head>
<body>
<div class="box">
    <h1>TP PHP</h1>
    <p>Choisissez un TP à ouvrir :</p>
    <div class="grid">
        <a class="card" href="formulaire/index.php">1. Formulaire</a>
        <a class="card" href="session/login.php">2. Session</a>
        <a class="card" href="upload/index.php">3. Upload</a>
        <a class="card" href="captcha/index.php">4. CAPTCHA</a>
        <a class="card" href="crud/index.php">5. CRUD</a>
        <a class="card" href="chat/index.php">6. Chat</a>
    </div>
</div>
</body>
</html>
