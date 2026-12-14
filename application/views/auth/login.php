
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login | Sistem Autentikasi</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="card shadow border-0 p-4"
         style="width:100%; max-width:420px; border-radius:15px;">

        <div class="text-center mb-4">

            <h3 class="fw-bold">Login</h3>

            <p class="text-muted">
                Silakan masuk ke akun Anda
            </p>

        </div>

        <!-- Pesan berhasil -->
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= html_escape($this->session->flashdata('success')); ?>
            </div>
        <?php endif; ?>

        <!-- Pesan kesalahan -->
        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <!-- Validasi -->
        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open('login'); ?>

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
                    placeholder="Masukkan password"
                    required
                >

            </div>

            <div class="d-grid">

                <button type="submit"
                        class="btn btn-primary">
                    Masuk
                </button>

            </div>

        <?= form_close(); ?>

        <div class="text-center mt-3">

            <a href="<?= site_url('forgot-password'); ?>"
               class="text-decoration-none">
                Lupa password?
            </a>

        </div>

        <hr>

        <div class="text-center">

            <span class="text-muted">
                Belum punya akun?
            </span>

            <a href="<?= site_url('register'); ?>"
               class="text-decoration-none fw-semibold">
                Registrasi
            </a>

        </div>

    </div>

</div>

</body>
</html>
