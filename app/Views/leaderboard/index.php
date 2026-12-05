<?php
$maxStars = 150;
$top      = array_slice($rows, 0, 3);
$rest     = array_slice($rows, 3, null, true);
$initial  = static fn (string $name) => mb_strtoupper(mb_substr($name, 0, 1));
$gap      = null;
if ($myRank !== null && $myRank > 1 && isset($rows[$myRank - 2])) {
    $gap = max(0, (int) $rows[$myRank - 2]['total_stars'] - $myStars);
}
$avg = $rows === [] ? 0 : (int) round(array_sum(array_column($rows, 'total_stars')) / count($rows));
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Papan Peringkat<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="page-head">
        <div class="page-head-main">
            <span class="icon-tile is-warn"><?= icon('trophy') ?></span>
            <div>
                <span class="eyebrow">Kompetisi Belajar</span>
                <h1>Papan Peringkat</h1>
                <p>Sepanjang masa, berdasarkan total bintang dari level yang lulus (maksimal <?= $maxStars ?>). Kalau seri, yang lebih dulu mencapai angka itu berada di atas.</p>
            </div>
        </div>
    </div>

    <?php if ($isGuest): ?>
        <div class="notice-bar">
            <?= icon('alert') ?>
            <span><strong>Akun tamu tidak masuk leaderboard.</strong> Daftar supaya namamu muncul di sini dan progresmu tersimpan aman.</span>
            <a href="<?= url_to('register') ?>">Daftar sekarang <?= icon('arrow-right') ?></a>
        </div>
    <?php elseif ($myRank === null): ?>
        <div class="notice-bar">
            <?= icon('target') ?>
            <span><strong>Belum masuk peringkat.</strong> Luluskan level pertamamu untuk masuk papan peringkat.</span>
            <a href="<?= site_url('peta') ?>">Ke peta belajar <?= icon('arrow-right') ?></a>
        </div>
    <?php endif ?>

    <div class="board-layout">
        <div>
            <?php if ($rows === []): ?>
                <div class="card empty-state">
                    <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                    <h3>Belum ada yang masuk peringkat</h3>
                    <p>Jadilah yang pertama!</p>
                </div>
            <?php else: ?>
                <div class="podium">
                    <?php foreach ([1, 0, 2] as $pos): ?>
                        <?php if (! isset($top[$pos])) {
                            echo '<div></div>';
                            continue;
                        } ?>
                        <?php $row = $top[$pos] ?>
                        <div class="podium-card <?= $pos === 0 ? 'is-first' : ($pos === 2 ? 'is-third' : '') ?>">
                            <?php if ($pos === 0): ?><div class="podium-crown"><?= icon('crown') ?> JUARA 1</div><?php endif ?>
                            <div class="podium-avatar"><?= esc($initial($row['username'])) ?><b><?= $pos + 1 ?></b></div>
                            <strong><?= esc($row['username']) ?></strong>
                            <span class="muted">Dicapai <?= esc(tanggal_id($row['stars_updated_at'])) ?></span>
                            <div class="podium-stats">
                                <div><small>Bintang</small><b><?= icon('star') ?> <?= (int) $row['total_stars'] ?></b></div>
                                <div><small>Progres</small><b><?= (int) round($row['total_stars'] / $maxStars * 100) ?>%</b></div>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>

                <div class="card board-card">
                    <div class="board-card-head">
                        <div>
                            <h2>Daftar Peringkat Lengkap</h2>
                            <p><?= $rest === [] ? 'Baru ada ' . count($rows) . ' pelajar di papan peringkat.' : 'Menampilkan peringkat #4 hingga #' . count($rows) . ' sepanjang masa' ?></p>
                        </div>
                    </div>
                    <?php if ($rest !== []): ?>
                        <div class="table-wrap">
                            <table class="table">
                                <thead><tr><th>Peringkat</th><th>Pengguna</th><th>Total Bintang</th><th>Dicapai</th></tr></thead>
                                <tbody>
                                    <?php foreach ($rest as $i => $row): ?>
                                        <tr class="<?= (int) $row['id'] === (int) auth()->id() ? 'is-me' : '' ?>">
                                            <td><span class="rank-no">#<?= $i + 1 ?></span></td>
                                            <td><span class="user-cell"><span class="avatar"><?= esc($initial($row['username'])) ?></span><strong><?= esc($row['username']) ?></strong></span></td>
                                            <td><span class="stars-cell"><?= icon('star') ?> <?= (int) $row['total_stars'] ?> <small>/ <?= $maxStars ?></small></span></td>
                                            <td class="muted small"><?= esc(tanggal_id($row['stars_updated_at'])) ?></td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="height:14px"></div>
                    <?php endif ?>
                </div>
            <?php endif ?>
        </div>

        <aside class="board-side">
            <div class="card position-card">
                <div class="position-card-head"><span>Posisimu saat ini</span><span><?= $isGuest ? 'Mode Tamu' : esc(display_name($currentUser)) ?></span></div>
                <?php if ($myRank !== null): ?>
                    <div class="position-big"><strong>#<?= (int) $myRank ?></strong><span>dari semua pelajar terdaftar</span></div>
                    <div class="position-rows">
                        <div><small>Bintang Kamu</small><b><?= icon('star') ?> <?= (int) $myStars ?> / <?= $maxStars ?></b></div>
                        <div><small>Ke peringkat atas</small><b><?= $gap === null ? ($myRank === 1 ? 'Teratas!' : '-') : '+' . $gap . ' bintang' ?></b></div>
                    </div>
                    <a class="btn btn-soft btn-block" href="<?= site_url('peta') ?>">Kumpulkan Bintang Lagi <?= icon('arrow-right') ?></a>
                <?php else: ?>
                    <div class="position-empty">
                        <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                        <strong>Belum Masuk Peringkat</strong>
                        <p>Kamu sudah mengumpulkan <strong><?= (int) $myStars ?> bintang</strong>!<?= $isGuest ? ' Daftar akun gratis untuk menyimpan progres dan bersaing di papan peringkat.' : ' Luluskan level untuk mulai bersaing.' ?></p>
                    </div>
                    <div class="position-rows">
                        <div><small>Bintang Kamu</small><b><?= icon('star') ?> <?= (int) $myStars ?> / <?= $maxStars ?></b></div>
                        <div><small>Status</small><b><?= $isGuest ? 'Belum Terdaftar' : 'Belum Peringkat' ?></b></div>
                    </div>
                    <?php if ($isGuest): ?>
                        <a class="btn btn-primary btn-block" href="<?= url_to('register') ?>"><?= icon('user') ?> Daftar &amp; Masuk Peringkat</a>
                    <?php endif ?>
                <?php endif ?>
            </div>

            <div class="card season-card">
                <h3>Ringkasan Peringkat <?= icon('chart') ?></h3>
                <div class="season-row">
                    <span class="ring" style="--p: <?= (int) round($avg / $maxStars * 100) ?>"><span><?= (int) round($avg / $maxStars * 100) ?>%</span></span>
                    <div><strong><?= count($rows) ?> Pelajar Berperingkat</strong>Rata-rata mengumpulkan <?= $avg ?> dari <?= $maxStars ?> bintang.</div>
                </div>
            </div>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>
