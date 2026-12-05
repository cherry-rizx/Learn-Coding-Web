<?php $upgrade ??= false ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Daftar<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container auth-screen">
    <div class="auth-wrap">
        <?php if (session('email_taken')): ?>
            <div class="alert alert-warn">
                <?= icon('alert') ?>
                <div>
                    <strong>Email sudah terdaftar.</strong> Progres tamu tidak bisa digabung ke akun yang sudah ada.
                    Kalau itu akunmu, keluar dari mode tamu lalu masuk.
                    <form method="post" action="<?= site_url('tamu/keluar') ?>" style="margin-top:8px">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm" type="submit"><?= icon('login') ?> Keluar dari mode tamu &amp; masuk</button>
                    </form>
                </div>
            </div>
        <?php endif ?>

        <div class="card auth-card">
            <div class="auth-head">
                <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                <h1><?= $upgrade ? 'Simpan Progres Tamu' : 'Mulai Petualangan Koding!' ?></h1>
                <p>
                    <?= $upgrade
                        ? 'Akun tamumu di-upgrade jadi akun biasa. Semua bintang dan progres ikut pindah.'
                        : 'Buat akun untuk simpan progres belajar dan raih sertifikat resmimu.' ?>
                </p>
            </div>

            <form action="<?= url_to('register') ?>" method="post">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="username">Nama pengguna</label>
                    <input class="input" type="text" id="username" name="username" autocomplete="username" placeholder="misal: kodinger_hebat" value="<?= esc(old('username'), 'attr') ?>" required minlength="3" maxlength="30">
                    <span class="field-hint">Tampil di leaderboard dan sertifikat.</span>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" inputmode="email" autocomplete="email" placeholder="nama@email.com" value="<?= esc(old('email'), 'attr') ?>" required>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap">
                        <input class="input" type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required minlength="8">
                        <button class="input-eye" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"><?= icon('eye') ?></button>
                    </div>
                    <span class="field-hint">Minimal 8 karakter, jangan memakai nama atau email.</span>
                </div>

                <div class="field">
                    <label for="password_confirm">Ulangi kata sandi</label>
                    <div class="input-wrap">
                        <input class="input" type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" placeholder="Masukkan ulang kata sandi" required>
                        <button class="input-eye" type="button" data-toggle-password="password_confirm" aria-label="Tampilkan kata sandi"><?= icon('eye') ?></button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg"><?= $upgrade ? 'Upgrade Akun' : 'Daftar' ?></button>
            </form>

            <?php if (! $upgrade): ?>
                <div class="divider">atau</div>
                <form method="post" action="<?= site_url('tamu') ?>">
                    <?= csrf_field() ?>
                    <button class="btn btn-block" type="submit"><?= icon('user') ?> Coba dulu sebagai Tamu</button>
                </form>
            <?php endif ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
