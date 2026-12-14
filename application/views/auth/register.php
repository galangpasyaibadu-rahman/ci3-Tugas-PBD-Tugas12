
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Registrasi | Sistem Autentikasi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 p-4"
         style="width:100%; max-width:450px; border-radius:15px;">

        <div class="text-center mb-4">

            <h3 class="fw-bold">Registrasi Akun</h3>

            <p class="text-muted">
                Silakan buat akun baru Anda
            </p>

        </div>

        <?php if ($this->session->flashdata('error')): ?>

            <div class="alert alert-danger">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>

        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open('register'); ?>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Masukkan nama lengkap"
                    value="<?= set_value('name'); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="<?= set_value('email'); ?>"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 6 karakter"
                    minlength="6"
                    required
                >

            </div>

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    name="passconf"
                    class="form-control"
                    placeholder="Ulangi password"
                    minlength="6"
                    required
                >

            </div>

            <div class="d-grid">

                <button type="submit"
                        class="btn btn-primary">
                    Daftar Sekarang
                </button>

            </div>

        <?= form_close(); ?>

        <hr>

        <div class="text-center">

            <span class="text-muted">
                Sudah punya akun?
            </span>

            <a href="<?= site_url('login'); ?>"
               class="text-decoration-none fw-semibold">
                Login
            </a>

        </div>

    </div>

</div>

</body>
</html>
