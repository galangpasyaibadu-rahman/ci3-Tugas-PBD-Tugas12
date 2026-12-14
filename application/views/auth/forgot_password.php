
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4 mx-auto"
         style="max-width:430px">

        <h3 class="text-center mb-3">
            Forgot Password
        </h3>

        <p class="text-muted text-center">
            Masukkan email yang terdaftar untuk
            membuat tautan reset password.
        </p>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= html_escape($this->session->flashdata('error')); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= html_escape($this->session->flashdata('success')); ?>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open('forgot-password'); ?>

            <div class="mb-3">

                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    required
                >

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">

                Kirim Link Reset

            </button>

        <?= form_close(); ?>

        <?php $link = $this->session->flashdata('reset_link'); ?>

        <?php if ($link): ?>

            <div class="alert alert-info mt-3">

                <strong>Link Reset Password:</strong>

                <br>

                <a href="<?= html_escape($link); ?>">
                    Buka halaman reset password
                </a>

                <p class="small mt-2 mb-0">
                    Link berlaku selama 60 menit.
                </p>

            </div>

        <?php endif; ?>

        <div class="text-center mt-3">

            <a href="<?= site_url('login'); ?>">
                Kembali ke Login
            </a>

        </div>

    </div>

</div>

</body>
</html>
