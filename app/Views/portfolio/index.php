<?php $pct = (int) round(count($items) / max(1, $bosses) * 100) ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Portofolio<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="page-head">
        <div class="page-head-main">
            <span class="icon-tile"><?= icon('folder') ?></span>
            <div>
                <span class="eyebrow">Galeri Karya &bull; Level Boss</span>
                <h1>Portofolio</h1>
                <p>Kode terakhir yang lulus di setiap level boss. Bukti bahwa kamu sudah bisa ngoding!</p>
            </div>
        </div>
        <div class="stat-box">
            <span class="ring" style="--p: <?= $pct ?>"><span><?= $pct ?>%</span></span>
            <div><small>Karya Terkumpul</small><strong><?= count($items) ?> dari <?= (int) $bosses ?> Boss</strong></div>
        </div>
    </div>

    <?php if ($items === []): ?>
        <div class="card empty-state">
            <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
            <h3>Portofolio masih kosong</h3>
            <p>Kalahkan mini boss pertama (level 5) untuk menambahkan karya pertamamu.</p>
            <a class="btn" href="<?= site_url('peta') ?>">Ke Peta Belajar <?= icon('arrow-right') ?></a>
        </div>
    <?php else: ?>
        <div class="port-grid">
            <?php foreach ($items as $item): ?>
                <?php $meta = chapter_meta($item['slug']) ?>
                <article class="card port-item ch-<?= $meta['color'] ?>">
                    <div class="row" style="gap:8px">
                        <span class="badge badge-boss"><?= icon($item['type'] === 'final_boss' ? 'crown' : 'sword') ?> <?= esc(level_type_label($item['type'])) ?></span>
                        <span class="badge badge-ch"><?= esc($item['chapter_name']) ?></span>
                    </div>
                    <h3>Level <?= (int) (($item['order_no'] - 1) * 10 + $item['level_no']) ?>: <?= esc($item['title']) ?></h3>
                    <p class="small muted">Lulus <?= esc(tanggal_id($item['created_at'])) ?></p>
                    <pre><code><?= esc($item['code']) ?></code></pre>
                    <?php if ($item['runner'] === 'iframe'): ?>
                        <button class="btn btn-sm" type="button" data-preview><?= icon('eye') ?> Lihat hasil</button>
                        <!-- Kode user hanya dijalankan di iframe sandbox tanpa allow-same-origin -->
                        <template data-code data-lang="<?= esc($item['slug'], 'attr') ?>"><?= esc($item['code']) ?></template>
                    <?php endif ?>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>

    <?php if ($targets !== []): ?>
        <div class="section-title">
            <div><span class="eyebrow">Target Berikutnya</span><h2>Target Karya Boss Berikutnya</h2></div>
        </div>
        <div class="target-grid">
            <?php foreach ($targets as $t): ?>
                <?php $meta = chapter_meta($t['chapter']['slug']) ?>
                <article class="card target-card ch-<?= $meta['color'] ?>">
                    <div class="target-card-top">
                        <span><?= icon($meta['icon']) ?> Bab <?= (int) $t['chapter']['order_no'] ?> &bull; <?= esc($t['chapter']['name']) ?></span>
                        <?= icon($t['level']['unlocked'] ? 'target' : 'lock') ?>
                    </div>
                    <span class="eyebrow"><?= esc(level_type_label($t['level']['type'])) ?> &bull; Level <?= (int) $t['level']['global_no'] ?></span>
                    <h3><?= esc($t['level']['title']) ?></h3>
                    <p><?= esc($meta['tagline']) ?></p>
                    <div class="target-progress"><span>Progres Menuju Boss</span><b><?= (int) $t['done'] ?> / <?= (int) $t['need'] ?> Level</b></div>
                    <div class="progress"><span style="width: <?= round($t['done'] / max(1, $t['need']) * 100, 1) ?>%"></span></div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('[data-preview]').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var tpl = btn.parentElement.querySelector('template[data-code]');
    var code = tpl.content.textContent;
    var doc = tpl.dataset.lang === 'javascript'
      ? '<!doctype html><meta charset="utf-8"><body><script>' + code.replace(/<\/script/gi, '<\\/script') + '<\/script>'
      : code;
    var frame = document.createElement('iframe');
    frame.setAttribute('sandbox', 'allow-scripts');
    frame.setAttribute('title', 'Hasil kode');
    frame.srcdoc = doc;
    btn.replaceWith(frame);
  });
});
</script>
<?= $this->endSection() ?>
