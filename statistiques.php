<?php
define('PAGE_TITLE', 'Statistiques');
define('BASE_PATH', '');
require_once 'includes/config.php';
$db = getDB();

// Stats par catégorie
$stats_cat = $db->query("SELECT c.nom, c.couleur, COUNT(t.id) as nb
    FROM categories c LEFT JOIN temoignages t ON c.id = t.categorie_id AND t.statut='approuve'
    GROUP BY c.id ORDER BY nb DESC")->fetchAll();

$total = array_sum(array_column($stats_cat, 'nb')) ?: 1;

// Stats par pays
$stats_pays = $db->query("SELECT pays, COUNT(*) as nb FROM temoignages WHERE statut='approuve'
    GROUP BY pays ORDER BY nb DESC LIMIT 6")->fetchAll();
$total_pays = array_sum(array_column($stats_pays, 'nb')) ?: 1;

// Évolution mensuelle (6 derniers mois)
$evolution = $db->query("SELECT DATE_FORMAT(created_at,'%b %Y') as mois, COUNT(*) as nb
    FROM temoignages WHERE statut='approuve' AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at) ORDER BY created_at ASC")->fetchAll();

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Statistiques</h1>
        <p>Comprendre les inégalités à travers les données</p>
    </div>
</section>

<section class="section bg-warm bars-section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:40px;flex-wrap:wrap" class="stats-grid">

            <!-- Par catégorie -->
            <div>
                <div class="section-label">Répartition</div>
                <div class="section-title" style="font-size:24px">Par contexte</div>
                <div style="margin-top:20px">
                    <?php foreach ($stats_cat as $s): ?>
                    <?php if ($s['nb'] == 0) continue; ?>
                    <?php $pct = round(($s['nb'] / $total) * 100); ?>
                    <div class="bar-row">
                        <div class="bar-label"><?= htmlspecialchars($s['nom']) ?></div>
                        <div class="bar-bg">
                            <div class="bar-fill" data-width="<?= $pct ?>%"
                                 style="background:linear-gradient(90deg,<?= htmlspecialchars($s['couleur']) ?>,<?= htmlspecialchars($s['couleur']) ?>aa)">
                            </div>
                        </div>
                        <div class="bar-val"><?= $pct ?>%</div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Par pays -->
            <div>
                <div class="section-label">Géographie</div>
                <div class="section-title" style="font-size:24px">Par pays</div>
                <div style="margin-top:20px">
                    <?php foreach ($stats_pays as $s): ?>
                    <?php $pct = round(($s['nb'] / $total_pays) * 100); ?>
                    <div class="bar-row">
                        <div class="bar-label"><?= htmlspecialchars($s['pays']) ?></div>
                        <div class="bar-bg">
                            <div class="bar-fill" data-width="<?= $pct ?>%"
                                 style="background:linear-gradient(90deg,#9C27B0,#CE93D8)">
                            </div>
                        </div>
                        <div class="bar-val"><?= $pct ?>%</div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Évolution mensuelle -->
        <?php if (!empty($evolution)): ?>
        <div style="margin-top:40px">
            <div class="section-label">Tendance</div>
            <div class="section-title" style="font-size:24px;margin-bottom:20px">Évolution des 6 derniers mois</div>
            <div style="display:flex;align-items:flex-end;gap:12px;height:120px;padding:0 8px">
                <?php
                $max = max(array_column($evolution, 'nb')) ?: 1;
                foreach ($evolution as $e):
                    $h = round(($e['nb'] / $max) * 100);
                ?>
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:6px">
                    <div style="font-size:13px;color:var(--rose);font-weight:500"><?= $e['nb'] ?></div>
                    <div style="width:100%;height:<?= $h ?>px;background:linear-gradient(180deg,var(--rose),var(--peach));border-radius:6px 6px 0 0;transition:height 1s ease;min-height:8px"></div>
                    <div style="font-size:12px;color:var(--text-light);text-align:center"><?= $e['mois'] ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Chiffres clés -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-top:40px">
            <?php
            $total_approv = $db->query("SELECT COUNT(*) FROM temoignages WHERE statut='approuve'")->fetchColumn();
            $ce_mois      = $db->query("SELECT COUNT(*) FROM temoignages WHERE statut='approuve' AND MONTH(created_at)=MONTH(NOW()) AND YEAR(created_at)=YEAR(NOW())")->fetchColumn();
            $nb_pays      = $db->query("SELECT COUNT(DISTINCT pays) FROM temoignages WHERE statut='approuve'")->fetchColumn();
            ?>
            <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid rgba(194,24,91,0.08);text-align:center">
                <div style="font-family:'Playfair Display',serif;font-size:36px;color:var(--rose)"><?= $total_approv ?></div>
                <div style="font-size:14px;color:var(--text-mid);margin-top:4px">Témoignages publiés</div>
            </div>
            <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid rgba(194,24,91,0.08);text-align:center">
                <div style="font-family:'Playfair Display',serif;font-size:36px;color:#9C27B0"><?= $ce_mois ?></div>
                <div style="font-size:14px;color:var(--text-mid);margin-top:4px">Ce mois-ci</div>
            </div>
            <div style="background:#fff;border-radius:var(--radius-lg);padding:20px;border:1px solid rgba(194,24,91,0.08);text-align:center">
                <div style="font-family:'Playfair Display',serif;font-size:36px;color:var(--peach)"><?= $nb_pays ?></div>
                <div style="font-size:14px;color:var(--text-mid);margin-top:4px">Pays représentés</div>
            </div>
        </div>
    </div>
</section>

<style>
@media(max-width:640px){.stats-grid{grid-template-columns:1fr!important}}
</style>

<?php include 'includes/footer.php'; ?>
