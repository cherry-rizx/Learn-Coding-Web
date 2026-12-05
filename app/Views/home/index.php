<?php $this->setVar('bodyClass', 'page-home') // variabel lokal view tidak sampai ke layout ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Belajar coding dari nol<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="home-hero-wrap">
    <div class="container">
        <section class="home-hero">
            <div class="home-copy">
                <span class="home-kicker"><span></span> 50 MISI, 5 BAB &bull; BELAJAR DARI NOL</span>
                <h1>Belajar coding dari nol, satu misi kecil <em>setiap hari.</em></h1>
                <p class="lead">Baca kartu materi ringkas &amp; interaktif, selesaikan tantangan kode, lalu taklukkan boss langsung di browser dengan bimbingan <strong>AI Tutor Robot Cerdas</strong> tanpa membocorkan jawaban langsung.</p>
                <div class="home-actions">
                    <a class="btn btn-blue-gradient btn-lg" href="<?= url_to('register') ?>">Mulai Belajar Sekarang <?= icon('arrow-right') ?></a>
                    <form method="post" action="<?= site_url('tamu') ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-outline btn-lg" type="submit"><?= icon('user') ?> Coba sebagai Tamu</button>
                    </form>
                </div>
                <p class="home-signin">
                    Sudah punya akun? <a href="<?= url_to('login') ?>">Masuk di sini</a>
                    <span class="sep">&bull;</span>
                    <span class="note"><?= icon('star') ?> Belajar dengan ritmemu sendiri</span>
                </p>
                <div class="home-highlights" id="fitur">
                    <div><span class="highlight-icon"><?= icon('bolt') ?></span><span><strong>5 Mnt / Hari</strong><small>Mikro-learning</small></span></div>
                    <div><span class="highlight-icon is-cyan"><?= icon('bulb') ?></span><span><strong>AI Mentor</strong><small>Feedback Instan</small></span></div>
                    <div><span class="highlight-icon is-green"><?= icon('trophy') ?></span><span><strong>Boss Battle</strong><small>Uji Portofolio</small></span></div>
                </div>
            </div>
            <div class="home-art" aria-label="Kodi, maskot Misi Koding">
                <div class="art-glow"></div>
                <div class="home-art-figure">
                    <img src="<?= asset_url('assets/img/kodi.png') ?>" alt="Kodi, robot tutor Misi Koding">
                    <div class="art-note art-note-ai"><span></span><div><small>AI Tutor On</small><strong>Siap Membantu 24/7</strong></div></div>
                    <div class="art-note art-note-code"><span>&lt;/&gt;</span><div><small>Tantangan Hari Ini:</small><strong>const solve = () =&gt; boss();</strong></div></div>
                </div>
            </div>
        </section>
    </div>
</div>

<section class="curriculum" id="kurikulum">
    <div class="container">
        <div class="curriculum-heading">
            <div>
                <span class="section-kicker">Kurikulum Misi Terstruktur</span>
                <h2>Jalur Belajar Bertahap</h2>
                <p>Mulai dari fondasi HTML hingga logika backend. Buka modul selanjutnya dengan menaklukkan boss di tiap akhir level.</p>
            </div>
            <span class="curriculum-status">Status Pembelajaran: <b><i></i> 5 Jalur Terbuka</b></span>
        </div>
        <div class="curriculum-grid">
            <?php foreach ([
                ['html', 'HTML', 'Level 1 - 10', 'Dasar Web', 'Tag, struktur DOM, form interaktif, semantik modern, dan SEO web.'],
                ['css', 'CSS', 'Level 11 - 20', 'Styling UI', 'Box model, Flexbox, CSS Grid, animasi, hingga responsive web design.'],
                ['javascript', 'JavaScript', 'Level 21 - 30', 'Logika Kode', 'Variabel, kondisi, perulangan, fungsi, dan manipulasi data.'],
                ['sql', 'SQL', 'Level 31 - 40', 'Basis Data', 'Query SELECT, filtering, agregat, dan mengubah data tabel.'],
                ['php', 'PHP', 'Level 41 - 50', 'Backend', 'Server-side scripting: variabel, array, kondisi, dan fungsi PHP.'],
            ] as [$slug, $name, $range, $label, $description]): ?>
                <?php $meta = chapter_meta($slug) ?>
                <article class="curriculum-card ch-<?= $meta['color'] ?>">
                    <div class="curriculum-card-top"><span class="curriculum-mark"><?= icon($meta['icon']) ?></span><span class="curriculum-tag"><?= esc($label) ?></span></div>
                    <h3><?= esc($name) ?></h3>
                    <span class="curriculum-range"><?= esc($range) ?></span>
                    <p><?= esc($description) ?></p>
                    <div class="curriculum-card-bottom"><span><i></i> 10 Misi</span><a href="<?= url_to('register') ?>" aria-label="Mulai jalur <?= esc($name, 'attr') ?>">&rarr;</a></div>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
