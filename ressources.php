<?php
define('PAGE_TITLE', 'Ressources');
define('BASE_PATH', '');
require_once 'includes/config.php';
$db = getDB();

$ressources = $db->query("SELECT * FROM ressources ORDER BY type, titre")->fetchAll();
$types = ['juridique' => '⚖️ Juridique', 'association' => '🤝 Associations', 'lecture' => '📚 Lectures', 'outil' => '🛠️ Outils'];

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Ressources</h1>
        <p>Textes, associations et outils pour comprendre et agir</p>
    </div>
</section>

<section class="section bg-warm">
    <div class="container">
        <?php foreach ($types as $type => $label): ?>
        <?php $items = array_filter($ressources, fn($r) => $r['type'] === $type); ?>
        <?php if (empty($items)) continue; ?>
        <div style="margin-bottom:36px">
            <div class="section-label"><?= $label ?></div>
            <div class="resources-grid" style="margin-top:14px">
                <?php foreach ($items as $r): ?>
                <div class="resource-card">
                    <div class="resource-type"><?= $label ?></div>
                    <h3><?= htmlspecialchars($r['titre']) ?></h3>
                    <p><?= htmlspecialchars($r['description'] ?? '') ?></p>
                    <?php if ($r['lien'] && $r['lien'] !== '#'): ?>
                    <a href="<?= htmlspecialchars($r['lien']) ?>" target="_blank" rel="noopener" class="resource-link">
                        Accéder →
                    </a>
                    <?php else: ?>
                    <span style="font-size:16px;color:var(--text-light)">Disponible en bibliothèque</span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>

        <!-- Citation inspirante -->
        <div style="margin-top:20px;padding:32px;background:linear-gradient(135deg,var(--rose-pale),var(--lav-pale));border-radius:var(--radius-lg);text-align:center">
            <div style="font-family:'Playfair Display',serif;font-size:26px;color:var(--rose);font-style:italic;margin-bottom:12px">
                "On ne naît pas femme, on le devient."
            </div>
            <div style="font-size:16px;color:var(--text-mid)">— Simone de Beauvoir, <em>Le Deuxième Sexe</em></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
