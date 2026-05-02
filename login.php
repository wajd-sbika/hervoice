<?php
define('BASE_PATH', '../');
require_once '../includes/config.php';
$db = getDB();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_user'] = $admin['username'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Identifiants incorrects.";
    }
}

// Si déjà connecté
if (!empty($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — HerVoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:linear-gradient(135deg,#FFF0F5,#F3E5F5);min-height:100vh;display:flex;align-items:center;justify-content:center}
        .login-card{background:#fff;border-radius:20px;padding:36px 32px;width:100%;max-width:380px;box-shadow:0 10px 40px rgba(194,24,91,0.15)}
        .login-logo{font-family:'Playfair Display',serif;font-size:24px;color:#C2185B;text-align:center;margin-bottom:6px}
        .login-sub{text-align:center;font-size:13px;color:#B07A9E;margin-bottom:28px}
        .field{margin-bottom:16px}
        .field label{display:block;font-size:12px;color:#6B3F5E;margin-bottom:6px;font-weight:500}
        .field input{width:100%;border:1px solid rgba(194,24,91,0.2);border-radius:10px;padding:11px 14px;font-size:14px;font-family:'DM Sans',sans-serif;outline:none;transition:border-color .2s}
        .field input:focus{border-color:rgba(194,24,91,0.5);box-shadow:0 0 0 3px rgba(194,24,91,0.08)}
        .btn{width:100%;padding:13px;background:linear-gradient(135deg,#C2185B,#FF8A65);color:#fff;border:none;border-radius:50px;font-size:14px;cursor:pointer;font-family:'DM Sans',sans-serif;font-weight:500;box-shadow:0 4px 16px rgba(194,24,91,0.3)}
        .error{background:#FCE4EC;color:#880E4F;border:1px solid rgba(194,24,91,0.2);padding:10px 14px;border-radius:10px;font-size:13px;margin-bottom:16px}
        .back{display:block;text-align:center;font-size:12px;color:#B07A9E;margin-top:14px;text-decoration:none}
        .back:hover{color:#C2185B}
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-logo">HerVoice</div>
    <div class="login-sub">Espace d'administration</div>
    <?php if ($error): ?>
    <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="field">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" required autofocus value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
        </div>
        <div class="field">
            <label>Mot de passe</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Se connecter</button>
    </form>
    <a href="../index.php" class="back">← Retour au site</a>
</div>
</body>
</html>
