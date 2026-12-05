<?php
$isGuest    = (int) $currentUser->is_guest === 1;
$name       = display_name($currentUser);
$openCount  = count(array_filter($map, static fn ($c) => $c['unlocked']));
$badgesOpen = count(array_filter($badges, static fn ($b) => $b[4]));
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Profil Saya<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="card profile-hero">
        <div class="profile-avatar"><?= esc(mb_strtoupper(mb_substr($name, 0, 1))) ?><b><?= icon('bolt') ?></b></div>
        <div class="profile-id">
            <span class="eyebrow"><?= $isGuest ? 'Mode Tamu' : 'Akun Terdaftar' ?> &middot; <?= $summary['passed_levels'] >= 25 ? 'Pelajar Mahir' : ($summary['passed_levels'] >= 10 ? 'Pelajar Aktif' : 'Pelajar Pemula') ?></span>
            <h1><?= esc($name) ?></h1>
            <p><?= $isGuest ? 'Akun tamu' : '@' . esc($currentUser->username ?? $name) ?> &bull; Bergabung <?= esc(tanggal_id((string) $currentUser->created_at)) ?></p>
        </div>
        <div class="kodi-bubble">
            <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
            <div><strong>KODI SIAP BANTU!</strong><span>Ayo lanjutkan misimu hari ini.</span></div>
        </div>
        <div class="profile-actions">
            <?php if ($isGuest): ?>
                <a class="btn btn-primary" href="<?= url_to('register') ?>"><?= icon('cloud-up') ?> Daftar &amp; Simpan Progres</a>
            <?php endif ?>
            <a class="btn" href="<?= site_url('sertifikat') ?>"><?= icon('award') ?> Sertifikat</a>
        </div>
    </div>

    <div class="profile-stats">
        <div class="card profile-stat"><span class="icon-tile is-warn"><?= icon('star') ?></span><div><strong><?= (int) $summary['stars'] ?> / <?= (int) $summary['max_stars'] ?></strong><span>Total Bintang Diraih</span></div></div>
        <div class="card profile-stat"><span class="icon-tile is-ok"><?= icon('trophy') ?></span><div><strong><?= (int) $summary['passed_levels'] ?> / 50</strong><span>Level Ditaklukkan</span></div></div>
        <div class="card profile-stat"><span class="icon-tile is-blue"><?= icon('chart') ?></span><div><strong><?= $rank === null ? '-' : '#' . (int) $rank ?></strong><span>Peringkat<?= $isGuest ? ' (khusus akun terdaftar)' : '' ?></span></div></div>
        <div class="card profile-stat"><span class="icon-tile is-boss"><?= icon('folder') ?></span><div><strong><?= (int) $works ?> / <?= (int) $bosses ?></strong><span>Karya Boss di Portofolio</span></div></div>
    </div>

    <div class="profile-layout">
        <div class="card">
            <div class="card-head">
                <div><span class="eyebrow">Kurikulum Web Dasar</span><h2>Progres Kurikulum</h2></div>
                <span><?= $openCount ?> / <?= count($map) ?> Bab Terbuka</span>
            </div>
            <?php foreach ($map as $chapter): ?>
                <?php
                $meta  = chapter_meta($chapter['slug']);
                $total = count($chapter['levels']);
                $pct   = (int) round($chapter['passed_count'] / max(1, $total) * 100);
                $done  = $chapter['passed_count'] === $total;
                ?>
                <div class="course-row ch-<?= $meta['color'] ?> <?= $chapter['unlocked'] ? ($done ? '' : 'is-active') : 'is-locked' ?>">
                    <span class="icon-tile is-ch"><?= icon($meta['icon']) ?></span>
                    <div class="course-info">
                        <strong>Bab <?= (int) $chapter['order_no'] ?>: <?= esc($chapter['name']) ?>
                            <?php if ($chapter['unlocked']): ?><span class="badge <?= $done ? 'badge-ok' : 'badge-warn' ?>"><?= $done ? 'Selesai' : 'Aktif' ?></span><?php endif ?>
                        </strong>
                        <small><?= $chapter['unlocked'] ? esc($meta['tagline']) : 'Terkunci &bull; selesaikan bab sebelumnya' ?></small>
                        <?php if ($chapter['unlocked']): ?><div class="progress"><span style="width: <?= $pct ?>%"></span></div><?php endif ?>
                    </div>
                    <span class="course-meta"><?= $chapter['unlocked'] ? $pct . '% &bull; ' . (int) $chapter['passed_count'] . '/' . $total . ' Level' : icon('lock') . ' Terkunci' ?></span>
                </div>
            <?php endforeach ?>
        </div>

        <div class="card">
            <div class="card-head">
                <div><span class="eyebrow">Koleksi</span><h2>Lencana Pencapaian</h2></div>
                <span><?= $badgesOpen ?> / <?= count($badges) ?></span>
            </div>
            <div class="badge-grid">
                <?php foreach ($badges as [$key, $ico, $title, $hint, $on]): ?>
                    <div class="achv <?= $on ? 'is-on' : 'is-off' ?>" title="<?= esc($hint, 'attr') ?>">
                        <span class="icon-tile <?= $on ? 'is-ok' : '' ?>"><?= icon($on ? $ico : 'lock') ?></span>
                        <strong><?= esc($title) ?></strong>
                        <span><?= $on ? 'Terbuka' : esc($hint) ?></span>
                    </div>
                <?php endforeach ?>
            </div>
            <a class="btn btn-soft btn-block" style="margin-top:16px" href="<?= site_url('peta') ?>">Lanjut ke Peta Belajar <?= icon('arrow-right') ?></a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
