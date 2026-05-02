<?php
define('PAGE_TITLE', 'Témoignages');
define('BASE_PATH', '');
require_once 'includes/config.php';
$db = getDB();

// Paramètres
$cat_id = filter_input(INPUT_GET, 'cat', FILTER_VALIDATE_INT) ?: 0;
$page   = max(1, filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1);
$limit  = 6;
$offset = ($page - 1) * $limit;

// Requête avec filtre optionnel
if ($cat_id > 0) {
    $stmt = $db->prepare("SELECT t.*, c.nom as categorie FROM temoignages t JOIN categories c ON t.categorie_id = c.id
                          WHERE t.statut='approuve' AND t.categorie_id = ? ORDER BY t.created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$cat_id, $limit, $offset]);
    $count_stmt = $db->prepare("SELECT COUNT(*) FROM temoignages WHERE statut='approuve' AND categorie_id = ?");
    $count_stmt->execute([$cat_id]);
} else {
    $stmt = $db->prepare("SELECT t.*, c.nom as categorie FROM temoignages t JOIN categories c ON t.categorie_id = c.id
                          WHERE t.statut='approuve' ORDER BY t.created_at DESC LIMIT ? OFFSET ?");
    $stmt->execute([$limit, $offset]);
    $count_stmt = $db->query("SELECT COUNT(*) FROM temoignages WHERE statut='approuve'");
}
$temoignages = $stmt->fetchAll();
$total       = $count_stmt->fetchColumn();
$total_pages = ceil($total / $limit);

// Catégories pour filtres
$categories = $db->query("SELECT c.*, COUNT(t.id) as nb FROM categories c LEFT JOIN temoignages t ON c.id = t.categorie_id AND t.statut='approuve' GROUP BY c.id ORDER BY nb DESC")->fetchAll();

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Témoignages</h1>
        <p><?= $total ?> voix partagées anonymement</p>
    </div>
</section>

<section class="section bg-warm">
    <div class="container">

        <!-- Filtres -->
        <div class="filters">
            <button class="filter-btn <?= $cat_id === 0 ? 'active' : '' ?>" data-cat="all">Tous</button>
            <?php foreach ($categories as $c): ?>
            <?php if ($c['nb'] > 0): ?>
            <button class="filter-btn <?= $cat_id == $c['id'] ? 'active' : '' ?>" data-cat="<?= $c['id'] ?>">
                <?= htmlspecialchars($c['nom']) ?> <small>(<?= $c['nb'] ?>)</small>
            </button>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>

        <!-- Grille -->
        <?php if (empty($temoignages)): ?>
        <div style="text-align:center;padding:50px;color:var(--text-light)">
            <div style="font-size:48px;margin-bottom:12px">🌸</div>
            <p>Aucun témoignage dans cette catégorie pour le moment.</p>
            <a href="soumettre.php" class="btn-primary" style="display:inline-block;margin-top:16px">Être la première à témoigner</a>
        </div>
        <?php else: ?>
        <div class="testi-grid">
            <?php foreach ($temoignages as $t): ?>
            <div class="testi-card">
                <div class="testi-quote">"</div>
                <span class="tag tag-<?= $t['categorie_id'] ?>"><?= htmlspecialchars($t['categorie']) ?></span>
                <p><?= htmlspecialchars(mb_substr($t['contenu'], 0, 220)) ?><?= mb_strlen($t['contenu']) > 220 ? '...' : '' ?></p>
                <div class="testi-meta">
                    Anonyme — <?= htmlspecialchars($t['ville'] ? $t['ville'] . ', ' : '') ?><?= htmlspecialchars($t['pays']) ?>, <?= date('Y', strtotime($t['created_at'])) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?<?= $cat_id ? "cat=$cat_id&" : '' ?>page=<?= $page-1 ?>" class="page-btn">← Précédent</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?<?= $cat_id ? "cat=$cat_id&" : '' ?>page=<?= $i ?>" class="page-btn <?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $total_pages): ?>
            <a href="?<?= $cat_id ? "cat=$cat_id&" : '' ?>page=<?= $page+1 ?>" class="page-btn">Suivant →</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <div style="text-align:center;margin-top:36px;padding-top:28px;border-top:1px solid rgba(194,24,91,0.1)">
            <p style="color:var(--text-mid);font-size:17px;margin-bottom:14px">Tu as un témoignage à partager ?</p>
            <a href="soumettre.php" class="btn-primary">Partager anonymement ✦</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
