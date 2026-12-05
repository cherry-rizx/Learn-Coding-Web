<?php
$meta      = chapter_meta($chapter['slug']);
// setVar: variabel lokal view tidak sampai ke layout
$this->setVar('focusMode', true);
$this->setVar('bodyClass', 'page-quiz ch-' . $meta['color']);
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Kuis Level <?= (int) $level['global_no'] ?><?= $this->endSection() ?>

<?= $this->section('focusbar') ?>
<header class="focusbar">
    <div class="container focusbar-inner">
        <a class="quiz-close" href="<?= site_url('level/' . $level['id']) ?>" title="Keluar (progres tersimpan)" aria-label="Keluar dari kuis"><?= icon('x') ?></a>
        <a class="brand" href="<?= site_url('peta') ?>">
            <span class="brand-logo"><img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt=""></span>
            <span class="brand-copy"><strong><?= esc(config('Game')->appName) ?></strong><small>Belajar Coding Interaktif</small></span>
        </a>
        <div class="focus-progress" data-progress-box>
            <div class="focus-progress-label"><span class="is-dot" data-progress-label>Progres Level</span><b data-progress-text>0% Selesai</b></div>
            <div class="progress" aria-hidden="true"><span data-progress style="width:0"></span></div>
        </div>
        <div class="topbar-actions">
            <span class="hearts-pill"><span class="hearts" data-hearts-live></span><span class="hearts-count" data-hearts-count></span></span>
            <span class="star-chip" title="Total bintang"><?= icon('star') ?> <?= (int) $currentUser->total_stars ?></span>
            <span class="avatar is-ok" title="<?= esc(display_name($currentUser), 'attr') ?>"><?= esc(mb_strtoupper(mb_substr(display_name($currentUser), 0, 1))) ?></span>
        </div>
    </div>
</header>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="quiz-shell" id="quiz">
        <div class="crumbs" data-crumbs>
            <span class="crumb crumb-ch">Modul <?= (int) $chapter['order_no'] ?> &middot; Bab <?= (int) $chapter['order_no'] ?>: <?= esc($chapter['name']) ?></span>
            <span class="crumb">Level <?= (int) $level['global_no'] ?>: <?= esc($level['title']) ?></span>
        </div>
        <div data-stage>
            <div class="center muted"><span class="spinner"></span> Memuat soal...</div>
        </div>
    </div>
</div>

<div class="action-footer" data-footer>
    <div class="action-footer-inner">
        <span class="counter" data-counter></span>
        <button class="btn btn-primary btn-lg" type="button" data-check disabled>Periksa <?= icon('arrow-right') ?></button>
    </div>
</div>

<div class="feedback" data-feedback aria-live="polite">
    <div class="container">
        <div class="fb-icon"><img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt=""><span class="fb-badge" data-fb-badge></span></div>
        <div class="fb-text">
            <div class="fb-title"><span data-fb-title></span><span data-fb-chip></span></div>
            <div data-fb-body></div>
        </div>
        <button class="btn btn-lg" type="button" data-fb-next>Lanjut</button>
    </div>
</div>

<?= json_script('quiz-boot', $boot + [
    'kodiUrl'     => asset_url('assets/img/kodi-sm.png'),
    'libraryUrl'  => site_url('perpustakaan?level=' . $level['id']),
    'levelNo'     => (int) $level['global_no'],
    'levelTitle'  => $level['title'],
    'chapterName' => $chapter['name'],
]) ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= asset_url('assets/js/quiz.js') ?>"></script>
<?= $this->endSection() ?>
