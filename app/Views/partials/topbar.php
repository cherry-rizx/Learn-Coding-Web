<?php
$currentUser ??= auth()->user();
$appName = config('Game')->appName;
$path    = trim(uri_string(), '/');
$active  = static fn (string $prefix) => str_starts_with($path, $prefix) ? 'is-active' : '';
$links   = [
    ['peta', 'map', 'Peta Belajar'],
    ['perpustakaan', 'book', 'Perpustakaan'],
    ['peringkat', 'chart', 'Peringkat'],
    ['portofolio', 'folder', 'Portofolio'],
];
$isGuest = $currentUser !== null && (int) $currentUser->is_guest === 1;
$isHome  = $currentUser === null && $path === '';
?>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= site_url($currentUser ? 'peta' : '/') ?>">
            <span class="brand-logo"><img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt=""></span>
            <span class="brand-copy">
                <strong><?= esc($appName) ?></strong>
                <small><?= $isHome ? 'Platform Belajar Interaktif' : 'Belajar Coding Interaktif' ?></small>
            </span>
        </a>

        <?php if ($currentUser !== null): ?>
            <nav class="nav" id="main-nav" aria-label="Menu utama">
                <?php foreach ($links as [$url, $ico, $label]): ?>
                    <a class="<?= $active($url) ?>" href="<?= site_url($url) ?>" <?= $active($url) ? 'aria-current="page"' : '' ?>><?= icon($ico) ?> <?= esc($label) ?></a>
                <?php endforeach ?>
                <?php if ($currentUser->ingroup('admin')): ?>
                    <a class="<?= $active('admin') ?>" href="<?= site_url('admin') ?>"><?= icon('terminal') ?> Admin</a>
                <?php endif ?>
            </nav>
            <div class="topbar-actions">
                <span class="star-chip" title="Total bintang dari level yang lulus"><?= icon('star') ?> <?= (int) $currentUser->total_stars ?> Bintang</span>
                <details class="user-menu">
                    <summary class="avatar" aria-label="Menu akun"><?= esc(mb_strtoupper(mb_substr(display_name($currentUser), 0, 1))) ?></summary>
                    <div class="dropdown">
                        <div class="dropdown-head">
                            <strong><?= esc(display_name($currentUser)) ?></strong><br>
                            <span class="muted small"><?= $isGuest ? 'Akun tamu' : esc($currentUser->email ?? '') ?></span>
                        </div>
                        <a href="<?= site_url('profil') ?>"><?= icon('user') ?> Profil saya</a>
                        <a href="<?= site_url('sertifikat') ?>"><?= icon('award') ?> Sertifikat</a>
                        <a href="<?= site_url('bantuan') ?>"><?= icon('help') ?> Bantuan</a>
                        <?php if ($isGuest): ?>
                            <form method="post" action="<?= site_url('tamu/keluar') ?>" data-confirm="Keluar dari mode tamu? Progres tamu akan ditinggalkan dan tidak bisa digabung.">
                                <?= csrf_field() ?>
                                <button type="submit"><?= icon('login') ?> Masuk ke akun lain</button>
                            </form>
                        <?php else: ?>
                            <a href="<?= url_to('logout') ?>"><?= icon('logout') ?> Keluar</a>
                        <?php endif ?>
                    </div>
                </details>
                <?php if ($isGuest): ?>
                    <a class="btn btn-primary btn-sm topbar-cta" href="<?= url_to('register') ?>"><?= icon('cloud-up') ?> <span>Daftar &amp; Simpan Progres</span></a>
                <?php endif ?>
                <button class="btn btn-ghost btn-sm nav-toggle" type="button" data-toggle-nav aria-label="Buka menu" aria-controls="main-nav"><?= icon('menu') ?></button>
            </div>
        <?php else: ?>
            <?php if ($isHome): ?>
                <nav class="public-nav" aria-label="Navigasi utama">
                    <a href="#fitur"><?= icon('bolt') ?> Misi Harian</a>
                    <a href="#kurikulum"><?= icon('layers') ?> Jalur Belajar</a>
                    <a href="<?= url_to('login') ?>"><?= icon('trophy') ?> Leaderboard</a>
                    <a href="<?= site_url('bantuan') ?>"><?= icon('help') ?> Bantuan</a>
                </nav>
            <?php endif ?>
            <div class="topbar-actions">
                <?php if ($path === 'login'): ?>
                    <span class="auth-switch">Belum punya akun?</span>
                    <a class="btn btn-soft btn-sm" href="<?= url_to('register') ?>">Daftar Akun Baru</a>
                <?php elseif ($path === 'register'): ?>
                    <span class="auth-switch">Sudah punya akun?</span>
                    <a class="btn btn-soft btn-sm" href="<?= url_to('login') ?>">Masuk</a>
                <?php else: ?>
                    <a class="btn btn-ghost btn-sm" href="<?= url_to('login') ?>">Masuk</a>
                    <a class="btn btn-blue btn-sm" href="<?= url_to('register') ?>">Daftar Gratis <?= icon('arrow-right') ?></a>
                <?php endif ?>
            </div>
        <?php endif ?>
    </div>
</header>
