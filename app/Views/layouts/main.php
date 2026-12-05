<?php
/**
 * Layout utama. Section: title, content, scripts, head (opsional).
 * $currentUser dikirim BaseController::render().
 * Variabel opsional dari view: $bodyClass, $focusMode (header ringkas tanpa menu & footer, dipakai kuis).
 */
$currentUser ??= auth()->user();
$appName     = config('Game')->appName;
$isGuest     = $currentUser !== null && (int) $currentUser->is_guest === 1;
$focusMode ??= false;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-header" content="<?= esc(csrf_header(), 'attr') ?>">
    <meta name="csrf-token" content="<?= esc(csrf_hash(), 'attr') ?>">
    <title><?= $this->renderSection('title') ?> · <?= esc($appName) ?></title>
    <link rel="icon" href="<?= base_url('favicon.svg') ?>" type="image/svg+xml">
    <link rel="preload" href="<?= base_url('assets/fonts/plus-jakarta-sans-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= asset_url('assets/css/app.css') ?>">
    <?= $this->renderSection('head') ?>
    <?php // Muat halaman lebih dulu saat kursor diam di atas tautan (Chrome/Edge). Halaman yang mengubah data tidak ikut. ?>
    <script type="speculationrules">
    {"prefetch": [{"where": {"and": [
        {"href_matches": "/*"},
        {"not": {"href_matches": ["/logout", "/level/*/main", "/sertifikat", "/sertifikat/*", "/api/*"]}}
    ]}, "eagerness": "moderate"}]}
    </script>
</head>
<body class="<?= esc(trim(($bodyClass ?? '') . ($focusMode ? ' is-focus' : '')), 'attr') ?>">
<?= icon_sprite() ?>

<?php if ($isGuest && ! $focusMode): ?>
    <div class="guest-banner" role="note">
        <div class="container">
            <?= icon('alert') ?>
            <span><strong>Mode tamu:</strong> <span class="gb-long">progres belajar tidak dijamin tersimpan, belum masuk leaderboard, dan tidak bisa klaim sertifikat kelulusan.</span><span class="gb-short">progres belum tersimpan permanen.</span></span>
            <a href="<?= url_to('register') ?>">Daftar &amp; simpan progres &rarr;</a>
        </div>
    </div>
<?php endif ?>

<?= $focusMode ? $this->renderSection('focusbar') : $this->include('partials/topbar') ?>

<main>
    <div class="container">
        <?= $this->include('partials/flash') ?>
    </div>
    <?= $this->renderSection('content') ?>
</main>

<?php if (! $focusMode): ?>
<footer class="footer">
    <div class="container">
        <span class="footer-brand">
            <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="" width="22" height="22">
            <strong><?= esc($appName) ?></strong>
            <span>&copy; <?= date('Y') ?> &middot; Platform Belajar Web Dasar Interaktif.</span>
        </span>
        <nav class="footer-links" aria-label="Tautan bantuan">
            <a href="<?= site_url('bantuan') ?>">Panduan Belajar</a>
            <a href="<?= site_url('bantuan') ?>#faq">Pusat Bantuan</a>
            <?php if ($currentUser !== null): ?>
                <a href="<?= site_url('sertifikat') ?>">Sertifikat</a>
            <?php endif ?>
        </nav>
    </div>
</footer>
<?php endif ?>

<script src="<?= asset_url('assets/js/app.js') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
