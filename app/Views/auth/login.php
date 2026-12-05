<?= $this->extend('layouts/main') ?>

<?= $this->section('title') ?>Masuk<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container auth-screen">
    <div class="auth-wrap">
        <div class="card auth-card">
            <div class="auth-head">
                <img src="<?= asset_url('assets/img/kodi-sm.png') ?>" alt="">
                <h1>Selamat datang lagi!</h1>
                <p>Masuk untuk melanjutkan misimu.</p>
            </div>
            <form action="<?= url_to('login') ?>" method="post">
                <?= csrf_field() ?>

                <div class="field">
                    <label for="email">Email</label>
                    <input class="input" type="email" id="email" name="email" inputmode="email" autocomplete="email" placeholder="nama@email.com" value="<?= esc(old('email'), 'attr') ?>" required>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap">
                        <input class="input" type="password" id="password" name="password" autocomplete="current-password" placeholder="••••••••" required>
                        <button class="input-eye" type="button" data-toggle-password="password" aria-label="Tampilkan kata sandi"><?= icon('eye') ?></button>
                    </div>
                </div>

                <?php if (setting('Auth.sessionConfig')['allowRemembering']): ?>
                    <div class="field">
                        <label class="check"><input type="checkbox" name="remember" <?= old('remember') ? 'checked' : '' ?>> Ingat saya</label>
                    </div>
                <?php endif ?>

                <button type="submit" class="btn btn-primary btn-block btn-lg">Masuk</button>
            </form>

            <div class="divider">atau</div>

            <form method="post" action="<?= site_url('tamu') ?>">
                <?= csrf_field() ?>
                <button class="btn btn-block" type="submit"><?= icon('user') ?> Lanjut sebagai Tamu</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
