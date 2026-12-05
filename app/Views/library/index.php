<?php
$fileLabel = ['html' => 'index.html', 'css' => 'style.css', 'javascript' => 'script.js', 'sql' => 'query.sql', 'php' => 'index.php'];
$active    = null;
foreach ($map as $chapter) {
    if ($chapter['slug'] === $activeChapter) {
        $active = $chapter;
    }
}
$openCards = 0;
if ($active !== null) {
    foreach ($active['levels'] as $level) {
        $openCards += count($cardsByLevel[(int) $level['id']] ?? []);
    }
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Perpustakaan Materi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="page-head page-head-centered">
        <div class="page-head-main">
            <span class="icon-tile is-ok"><?= icon('book') ?></span>
            <div>
                <h1>Perpustakaan Materi</h1>
                <p>Kumpulan rangkuman kartu konsep dan catatan kilat dari semua level yang telah kamu buka. Buka kembali kapan saja untuk mengingat sintaks koding!</p>
            </div>
        </div>
    </div>

    <div class="lib-search">
        <?= icon('search') ?>
        <input class="input" type="search" placeholder="Cari materi, sintaks: tag p, heading, tabel, flexbox, SELECT..." data-lib-search aria-label="Cari materi">
    </div>

    <div class="lib-filters" role="group" aria-label="Saring per bab">
        <button class="lib-filter is-active" type="button" data-lib-filter="all">Semua Bab (<?= (int) $totalCards ?>)</button>
        <?php foreach ($map as $chapter): ?>
            <?php $meta = chapter_meta($chapter['slug']) ?>
            <button class="lib-filter ch-<?= $meta['color'] ?>" type="button" data-lib-filter="<?= esc($chapter['slug'], 'attr') ?>" <?= $chapter['unlocked'] ? '' : 'disabled title="Bab ini masih terkunci"' ?>>
                <i></i> Bab <?= (int) $chapter['order_no'] ?>: <?= esc($chapter['name']) ?><?= $chapter['slug'] === $activeChapter ? ' (Aktif)' : '' ?>
            </button>
        <?php endforeach ?>
    </div>

    <div class="lib-layout">
        <div>
            <?php if ($totalCards === 0): ?>
                <div class="card empty-state">
                    <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                    <h3>Belum ada materi</h3>
                    <p>Buka level pertama di peta belajar untuk mulai mengumpulkan materi.</p>
                </div>
            <?php endif ?>

            <?php foreach ($map as $chapter): ?>
                <?php if (! $chapter['unlocked']) {
                    continue;
                } ?>
                <?php
                $meta       = chapter_meta($chapter['slug']);
                $openLevels = count(array_filter($chapter['levels'], static fn ($l) => $l['unlocked']));
                $finished   = $chapter['passed_count'] === count($chapter['levels']);
                ?>
                <section class="lib-chapter ch-<?= $meta['color'] ?>" data-lib-chapter="<?= esc($chapter['slug'], 'attr') ?>">
                    <div class="lib-chapter-head">
                        <span class="icon-tile is-ch"><?= icon($meta['icon']) ?></span>
                        <div>
                            <h2>Bab <?= (int) $chapter['order_no'] ?>: <?= esc($chapter['name']) ?>
                                <span class="badge <?= $finished ? 'badge-ok' : 'badge-warn' ?>"><?= $finished ? 'Selesai' : 'Sedang Dipelajari' ?></span>
                            </h2>
                            <p><?= esc($meta['tagline']) ?></p>
                        </div>
                        <span class="lib-chapter-meta"><?= $openLevels ?>/<?= count($chapter['levels']) ?> Level Terbuka <span class="sep">&bull;</span> <span class="gold">&#9733; <?= (int) $chapter['stars'] ?> Bintang Didapat</span></span>
                    </div>

                    <?php foreach ($chapter['levels'] as $level): ?>
                        <?php
                        $levelId = (int) $level['id'];
                        $cards   = $cardsByLevel[$levelId] ?? [];
                        $isBoss  = $level['type'] !== 'quiz';
                        ?>
                        <?php if (! $level['unlocked'] || $cards === []): ?>
                            <div class="lib-locked" data-lib-row>
                                <span class="badge">Level <?= (int) $level['global_no'] ?></span>
                                <strong><?= esc($level['title']) ?></strong>
                                <span class="pill"><?= icon($level['unlocked'] ? 'clock' : 'lock') ?> <?= $level['unlocked'] ? 'Konten segera hadir' : 'Terkunci' ?></span>
                            </div>
                            <?php continue ?>
                        <?php endif ?>
                        <?php
                        $sample = null;
                        foreach ($cards as $card) {
                            if (! empty($card['code_example'])) {
                                $sample = $card;
                                break;
                            }
                        }
                        $isNew = ! $isBoss && $level['state'] !== 'passed';
                        ?>
                        <article class="lib-level <?= $isBoss ? 'is-boss' : '' ?> <?= $isNew ? 'is-new' : '' ?> <?= $focus === $levelId ? 'is-expanded' : '' ?>" id="level-<?= $levelId ?>" data-lib-item>
                            <div class="lib-level-top">
                                <?php if ($isBoss): ?>
                                    <span class="badge badge-warn"><?= esc(level_type_label($level['type'])) ?></span>
                                    <span class="muted">Level <?= (int) $level['global_no'] ?> &middot; Tantangan Praktek Koding</span>
                                <?php else: ?>
                                    <span class="badge badge-ok">Level <?= (int) $level['global_no'] ?></span>
                                    <span class="muted"><?= count($cards) ?> kartu materi</span>
                                <?php endif ?>
                                <?php if ($level['state'] === 'passed'): ?>
                                    <span class="pill pill-ok"><?= icon('check') ?> Sudah Dipelajari</span>
                                <?php elseif ($isBoss): ?>
                                    <span class="pill pill-warn"><?= icon('sword') ?> Ujian Praktek</span>
                                <?php else: ?>
                                    <span class="pill pill-ok"><span class="dot"></span> Baru Terbuka</span>
                                <?php endif ?>
                            </div>
                            <h3><?= esc($level['title']) ?></h3>
                            <div class="lib-level-desc"><?= format_text($cards[0]['body']) ?></div>

                            <?php if ($sample !== null): ?>
                                <div class="code-sample">
                                    <div class="code-sample-head"><span>Contoh Sintaks Level <?= (int) $level['global_no'] ?></span><span><?= esc($fileLabel[$chapter['slug']] ?? 'kode') ?></span></div>
                                    <pre><code><?= esc($sample['code_example']) ?></code></pre>
                                </div>
                            <?php endif ?>

                            <div class="lib-more">
                                <?php foreach ($cards as $card): ?>
                                    <div class="lib-card">
                                        <h4><?= esc($card['title']) ?></h4>
                                        <?= format_text($card['body']) ?>
                                        <?php if (! empty($card['code_example']) && $card !== $sample): ?>
                                            <pre><code><?= esc($card['code_example']) ?></code></pre>
                                        <?php endif ?>
                                    </div>
                                <?php endforeach ?>
                            </div>

                            <div class="lib-level-foot">
                                <span>
                                    <?php if ($level['best_stars'] > 0): ?>
                                        Bintang terbaik: <?= stars_html((int) $level['best_stars']) ?>
                                    <?php else: ?>
                                        Siap dipelajari kapan saja
                                    <?php endif ?>
                                </span>
                                <span class="row" style="gap:8px">
                                    <a class="btn btn-ghost btn-sm" href="<?= site_url('level/' . $levelId) ?>">Buka Level</a>
                                    <button class="btn <?= $isNew ? 'btn-primary' : 'btn-soft' ?> btn-sm" type="button" data-lib-toggle aria-expanded="<?= $focus === $levelId ? 'true' : 'false' ?>">
                                        <?= icon('book') ?> <span><?= $focus === $levelId ? 'Tutup Kartu' : 'Baca Kartu Lengkap' ?></span>
                                    </button>
                                </span>
                            </div>
                        </article>
                    <?php endforeach ?>
                </section>
            <?php endforeach ?>
        </div>

        <aside class="lib-side">
            <div class="card tip-card">
                <div class="tip-card-head">
                    <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                    <div><span class="badge badge-blue">AI Tutor Teman Belajar</span><h3>Tips Belajar dari Kodi</h3></div>
                </div>
                <div class="tip-quote">
                    <?php if ($active !== null): ?>
                        "Keren! Kamu sudah membuka <strong><?= (int) $openCards ?> kartu materi</strong> di Bab <?= (int) $active['order_no'] ?>: <?= esc($active['name']) ?>. Baca ulang kartu sebelum mengerjakan kuis supaya jawaban pertamamu tepat."
                    <?php else: ?>
                        "Ayo buka level pertamamu di peta belajar. Setiap level yang terbuka menambah kartu materi di sini."
                    <?php endif ?>
                    <div class="tip-note"><?= icon('bulb') ?> <span><strong>Tips:</strong> cek kartu materi secara berkala saat menyelesaikan boss agar tidak lupa sintaks penting!</span></div>
                </div>
                <a class="btn btn-primary btn-block" href="<?= $current !== null ? site_url('level/' . $current['id']) : site_url('peta') ?>">
                    <?= $current !== null ? 'Lanjut ke Level ' . (int) $current['global_no'] : 'Lanjut ke Peta Belajar' ?> <?= icon('arrow-right') ?>
                </a>
                <button class="btn btn-muted btn-block" type="button" onclick="window.print()"><?= icon('download') ?> Cetak Rangkuman Materi</button>
            </div>

            <?php if ($active !== null): ?>
                <?php $pct = (int) round($active['passed_count'] / max(1, count($active['levels'])) * 100) ?>
                <div class="card mastery-card">
                    <div class="mastery-head"><span>Statistik Penguasaan <?= esc($active['name']) ?></span><b><?= $pct ?>%</b></div>
                    <div class="progress"><span style="width: <?= $pct ?>%"></span></div>
                    <ul class="mastery-list">
                        <?php foreach ($active['levels'] as $level): ?>
                            <?php $status = $level['state'] === 'passed' ? 'is-done' : ($level['unlocked'] ? 'is-open' : '') ?>
                            <li class="<?= $status ?>">
                                <span class="dot"></span>
                                <span><?= esc($level['title']) ?></span>
                                <span><?= $level['state'] === 'passed' ? 'Selesai ✓' : ($level['unlocked'] ? 'Berlanjut' : 'Terkunci') ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>
        </aside>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Pencarian, saring per bab, dan buka-tutup kartu lengkap (semua di sisi browser)
(function () {
  var input = document.querySelector('[data-lib-search]');
  var items = document.querySelectorAll('[data-lib-item]');
  var rows = document.querySelectorAll('[data-lib-row]');
  var chapters = document.querySelectorAll('[data-lib-chapter]');
  var filters = document.querySelectorAll('[data-lib-filter]');
  var chapterFilter = 'all';

  var focused = document.querySelector('[data-lib-item].is-expanded');
  if (focused) focused.scrollIntoView({ block: 'start' });

  function setExpanded(item, open) {
    var btn = item.querySelector('[data-lib-toggle]');
    item.classList.toggle('is-expanded', open);
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    btn.querySelector('span').textContent = open ? 'Tutup Kartu' : 'Baca Kartu Lengkap';
  }

  function apply() {
    var q = input.value.trim().toLowerCase();
    chapters.forEach(function (ch) {
      ch.classList.toggle('hidden', chapterFilter !== 'all' && ch.dataset.libChapter !== chapterFilter);
    });
    items.forEach(function (item) {
      var hit = q === '' || item.textContent.toLowerCase().indexOf(q) !== -1;
      item.classList.toggle('hidden', !hit);
      if (q !== '' && hit) setExpanded(item, true);
    });
    rows.forEach(function (row) { row.classList.toggle('hidden', q !== ''); });
  }

  input.addEventListener('input', apply);
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      chapterFilter = btn.dataset.libFilter;
      filters.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
      apply();
    });
  });
  document.querySelectorAll('[data-lib-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var item = btn.closest('[data-lib-item]');
      setExpanded(item, !item.classList.contains('is-expanded'));
    });
  });
})();
</script>
<?= $this->endSection() ?>
