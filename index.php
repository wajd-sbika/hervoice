<?php
define('BASE_PATH', '../');
require_once '../includes/config.php';
$db = getDB();

// Vérif connexion
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Actions modération
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
    $id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $action = $_POST['action'];
    if ($id && in_array($action, ['approuve', 'rejete', 'supprimer'])) {
        if ($action === 'supprimer') {
            $db->prepare("DELETE FROM temoignages WHERE id = ?")->execute([$id]);
        } else {
            $db->prepare("UPDATE temoignages SET statut = ? WHERE id = ?")->execute([$action, $id]);
        }
    }
    header('Location: index.php?msg=' . urlencode("Action effectuée."));
    exit;
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$msg = htmlspecialchars($_GET['msg'] ?? '');

// Récupérer témoignages en attente
$en_attente = $db->query("SELECT t.*, c.nom as categorie FROM temoignages t JOIN categories c ON t.categorie_id = c.id WHERE t.statut='en_attente' ORDER BY t.created_at DESC")->fetchAll();
$approuves  = $db->query("SELECT t.*, c.nom as categorie FROM temoignages t JOIN categories c ON t.categorie_id = c.id WHERE t.statut='approuve' ORDER BY t.created_at DESC LIMIT 10")->fetchAll();

$total_attente = count($en_attente);
$total_approv  = $db->query("SELECT COUNT(*) FROM temoignages WHERE statut='approuve'")->fetchColumn();
$total_rejete  = $db->query("SELECT COUNT(*) FROM temoignages WHERE statut='rejete'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — HerVoice</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'DM Sans',sans-serif;background:#FFF8F2;color:#2D1B2E}
        .topbar{background:linear-gradient(135deg,#C2185B,#FF8A65);padding:14px 28px;display:flex;align-items:center;justify-content:space-between}
        .topbar-logo{font-family:'Playfair Display',serif;font-size:20px;color:#fff}
        .topbar-links{display:flex;gap:16px;align-items:center}
        .topbar-links a{color:rgba(255,255,255,0.8);text-decoration:none;font-size:13px}
        .topbar-links a:hover{color:#fff}
        .container{max-width:960px;margin:0 auto;padding:28px 24px}
        .stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:28px}
        .stat-card{background:#fff;border-radius:14px;padding:18px;text-align:center;border:1px solid rgba(194,24,91,0.08)}
        .stat-card .n{font-family:'Playfair Display',serif;font-size:28px;font-weight:600}
        .stat-card .l{font-size:12px;color:#B07A9E;margin-top:3px}
        .section-head{display:flex;align-items:center;gap:10px;margin-bottom:16px}
        .section-head h2{font-family:'Playfair Display',serif;font-size:20px}
        .badge{padding:3px 12px;border-radius:50px;font-size:12px;font-weight:500}
        .badge-warn{background:#FFF3E0;color:#E65100}
        .badge-ok{background:#E8F5E9;color:#2E7D32}
        table{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 2px 10px rgba(194,24,91,0.06)}
        th{background:#FFF0F5;padding:12px 16px;font-size:12px;text-align:left;color:#6B3F5E;font-weight:500;letter-spacing:.5px;text-transform:uppercase}
        td{padding:14px 16px;border-bottom:1px solid rgba(194,24,91,0.06);font-size:13px;vertical-align:top}
        tr:last-child td{border-bottom:none}
        .contenu-cell{max-width:300px;color:#6B3F5E;line-height:1.6}
        .actions{display:flex;gap:6px;flex-wrap:wrap}
        .btn-approve{padding:6px 14px;background:#E8F5E9;color:#2E7D32;border:1px solid rgba(76,175,80,0.3);border-radius:50px;font-size:12px;cursor:pointer;font-family:'DM Sans',sans-serif}
        .btn-approve:hover{background:#4CAF50;color:#fff}
        .btn-reject{padding:6px 14px;background:#FFF3E0;color:#E65100;border:1px solid rgba(230,81,0,0.3);border-radius:50px;font-size:12px;cursor:pointer;font-family:'DM Sans',sans-serif}
        .btn-reject:hover{background:#FF6F00;color:#fff}
        .btn-delete{padding:6px 14px;background:#FCE4EC;color:#880E4F;border:1px solid rgba(194,24,91,0.3);border-radius:50px;font-size:12px;cursor:pointer;font-family:'DM Sans',sans-serif}
        .btn-delete:hover{background:#C2185B;color:#fff}
        .alert{padding:12px 16px;border-radius:10px;margin-bottom:18px;background:#E8F5E9;color:#2E7D32;font-size:14px}
        .empty{text-align:center;padding:36px;color:#B07A9E}
        @media(max-width:600px){.stats-row{grid-template-columns:1fr}}
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-logo">HerVoice — Admin</div>
    <div class="topbar-links">
        <span style="color:rgba(255,255,255,0.7);font-size:13px">👤 <?= htmlspecialchars($_SESSION['admin_user']) ?></span>
        <a href="../index.php" target="_blank">Voir le site</a>
        <a href="?logout=1">Déconnexion</a>
    </div>
</div>

<div class="container">
    <?php if ($msg): ?>
    <div class="alert">✅ <?= $msg ?></div>
    <?php endif; ?>

    <!-- Stats rapides -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="n" style="color:#E65100"><?= $total_attente ?></div>
            <div class="l">En attente de modération</div>
        </div>
        <div class="stat-card">
            <div class="n" style="color:#2E7D32"><?= $total_approv ?></div>
            <div class="l">Approuvés &amp; publiés</div>
        </div>
        <div class="stat-card">
            <div class="n" style="color:#C2185B"><?= $total_rejete ?></div>
            <div class="l">Rejetés</div>
        </div>
    </div>

    <!-- EN ATTENTE -->
    <div class="section-head">
        <h2>En attente de modération</h2>
        <?php if ($total_attente > 0): ?>
        <span class="badge badge-warn"><?= $total_attente ?> à traiter</span>
        <?php endif; ?>
    </div>

    <?php if (empty($en_attente)): ?>
    <div class="empty">🎉 Aucun témoignage en attente. Tout est à jour !</div>
    <?php else: ?>
    <table style="margin-bottom:36px">
        <thead>
            <tr><th>Date</th><th>Catégorie</th><th>Lieu</th><th>Témoignage</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($en_attente as $t): ?>
            <tr>
                <td style="white-space:nowrap;color:#B07A9E"><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                <td><span style="font-size:12px;background:#FFF0F5;color:#C2185B;padding:3px 10px;border-radius:50px"><?= htmlspecialchars($t['categorie']) ?></span></td>
                <td style="white-space:nowrap"><?= htmlspecialchars($t['ville'] ? $t['ville'] . ', ' : '') ?><?= htmlspecialchars($t['pays']) ?></td>
                <td class="contenu-cell"><?= htmlspecialchars(mb_substr($t['contenu'], 0, 180)) ?><?= mb_strlen($t['contenu']) > 180 ? '...' : '' ?></td>
                <td>
                    <div class="actions">
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <input type="hidden" name="action" value="approuve">
                            <button class="btn-approve">✓ Approuver</button>
                        </form>
                        <form method="POST" style="display:inline">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <input type="hidden" name="action" value="rejete">
                            <button class="btn-reject">✗ Rejeter</button>
                        </form>
                        <form method="POST" style="display:inline" onsubmit="return confirm('Supprimer définitivement ?')">
                            <input type="hidden" name="id" value="<?= $t['id'] ?>">
                            <input type="hidden" name="action" value="supprimer">
                            <button class="btn-delete">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>

    <!-- APPROUVÉS RÉCENTS -->
    <div class="section-head">
        <h2>Témoignages approuvés</h2>
        <span class="badge badge-ok">10 derniers</span>
    </div>
    <table>
        <thead>
            <tr><th>Date</th><th>Catégorie</th><th>Lieu</th><th>Témoignage</th><th>Action</th></tr>
        </thead>
        <tbody>
            <?php foreach ($approuves as $t): ?>
            <tr>
                <td style="white-space:nowrap;color:#B07A9E"><?= date('d/m/Y', strtotime($t['created_at'])) ?></td>
                <td><span style="font-size:12px;background:#E8F5E9;color:#2E7D32;padding:3px 10px;border-radius:50px"><?= htmlspecialchars($t['categorie']) ?></span></td>
                <td><?= htmlspecialchars($t['ville'] ? $t['ville'] . ', ' : '') ?><?= htmlspecialchars($t['pays']) ?></td>
                <td class="contenu-cell"><?= htmlspecialchars(mb_substr($t['contenu'], 0, 140)) ?>...</td>
                <td>
                    <form method="POST" onsubmit="return confirm('Supprimer ce témoignage ?')">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <input type="hidden" name="action" value="supprimer">
                        <button class="btn-delete">🗑 Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
