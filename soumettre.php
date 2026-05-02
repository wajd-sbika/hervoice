<?php
define('PAGE_TITLE', 'Partager');
define('BASE_PATH', '');
require_once 'includes/config.php';
$db = getDB();

$success = false;
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    $cat_id  = filter_input(INPUT_POST, 'categorie_id', FILTER_VALIDATE_INT);
    $pays    = trim(htmlspecialchars($_POST['pays'] ?? ''));
    $ville   = trim(htmlspecialchars($_POST['ville'] ?? ''));
    $contenu = trim(htmlspecialchars($_POST['contenu'] ?? ''));

    if (!$cat_id || $cat_id < 1) $errors[] = "Merci de choisir une catégorie.";
    if (empty($contenu))          $errors[] = "Le témoignage ne peut pas être vide.";
    if (mb_strlen($contenu) < 30) $errors[] = "Le témoignage doit contenir au moins 30 caractères.";
    if (mb_strlen($contenu) > 2000) $errors[] = "Le témoignage ne doit pas dépasser 2000 caractères.";

    // Anti-spam simple (token de session)
    if (!isset($_SESSION['form_token']) || ($_POST['token'] ?? '') !== $_SESSION['form_token']) {
        $errors[] = "Token invalide. Veuillez recharger la page.";
    }

    if (empty($errors)) {
        $stmt = $db->prepare("INSERT INTO temoignages (categorie_id, pays, ville, contenu, statut) VALUES (?, ?, ?, ?, 'en_attente')");
        $stmt->execute([$cat_id, $pays ?: 'Non précisé', $ville ?: null, $contenu]);
        $success = true;
        unset($_SESSION['form_token']);
    }
}

// Générer token CSRF
$_SESSION['form_token'] = bin2hex(random_bytes(16));

// Récupérer les catégories
$categories = $db->query("SELECT * FROM categories ORDER BY nom")->fetchAll();

include 'includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <h1>Partage ton témoignage</h1>
        <p>Anonyme · Gratuit · Sécurisé — aucune donnée personnelle collectée</p>
    </div>
</section>

<section class="section bg-lav">
    <div class="container" style="max-width:580px">

        <?php if ($success): ?>
        <div class="alert alert-success">
            ✅ Merci pour ton témoignage ! Il sera publié après modération (sous 24–48h).
        </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                ⚠️ <?= $e ?><br>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!$success): ?>
        <div class="form-card">
            <div class="anon-badge">
                <div class="anon-dot"></div>
                <div class="anon-text">Aucune donnée personnelle collectée. Témoignage modéré avant publication.</div>
            </div>

            <form method="POST" action="soumettre.php" novalidate>
                <input type="hidden" name="token" value="<?= $_SESSION['form_token'] ?>">

                <div class="field">
                    <label for="categorie_id">Contexte de la discrimination *</label>
                    <select name="categorie_id" id="categorie_id" required>
                        <option value="">— Choisir une catégorie —</option>
                        <?php foreach ($categories as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (($_POST['categorie_id'] ?? '') == $c['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nom']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="pays">Pays</label>
                    <select name="pays" id="pays">
                        <?php foreach (['Tunisie','Algérie','Maroc','France','Belgique','Canada','Autre'] as $p): ?>
                        <option <?= (($_POST['pays'] ?? 'Tunisie') === $p) ? 'selected' : '' ?>><?= $p ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="field">
                    <label for="ville">Ville (optionnel)</label>
                    <input type="text" name="ville" id="ville" placeholder="Ex: Tunis, Sfax, Gabès..."
                           value="<?= htmlspecialchars($_POST['ville'] ?? '') ?>" maxlength="100">
                </div>

                <div class="field">
                    <label for="contenu">Ton témoignage * <small style="font-weight:300;color:var(--text-light)">(30–2000 caractères)</small></label>
                    <textarea name="contenu" id="contenu" required placeholder="Décris ton expérience en quelques lignes..."><?= htmlspecialchars($_POST['contenu'] ?? '') ?></textarea>
                    <small id="char-count" style="color:var(--text-light);font-size:13px">0 / 2000 caractères</small>
                </div>

                <div class="field" style="display:flex;align-items:flex-start;gap:10px">
                    <input type="checkbox" name="accord" id="accord" required style="width:auto;margin-top:3px">
                    <label for="accord" style="font-size:14px;font-weight:300;color:var(--text-mid)">
                        Je certifie que ce témoignage est véridique et j'accepte qu'il soit publié anonymement sur HerVoice.
                    </label>
                </div>

                <button type="submit" class="submit-btn">Soumettre anonymement ✦</button>
            </form>
        </div>

        <p style="text-align:center;font-size:14px;color:var(--text-light);margin-top:16px">
            Les témoignages sont modérés avant publication. Contenu haineux ou faux sera refusé.
        </p>
        <?php else: ?>
        <div style="text-align:center;padding:30px 0">
            <div style="font-size:58px;margin-bottom:16px">💜</div>
            <p style="color:var(--text-mid);margin-bottom:24px">Merci de contribuer à briser le silence.</p>
            <a href="index.php" class="btn-primary">Retour à l'accueil</a>
            &nbsp;
            <a href="soumettre.php" class="btn-outline">Soumettre un autre</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
const textarea = document.getElementById('contenu');
const counter  = document.getElementById('char-count');
if (textarea) {
    textarea.addEventListener('input', () => {
        const len = textarea.value.length;
        counter.textContent = len + ' / 2000 caractères';
        counter.style.color = len > 1800 ? '#C2185B' : 'var(--text-light)';
    });
}
</script>

<?php include 'includes/footer.php'; ?>
