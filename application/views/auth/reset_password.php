
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Reset Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow p-4 mx-auto"
         style="max-width:430px">

        <h3 class="text-center mb-3">
            Reset Password
        </h3>

        <p class="text-muted text-center">
            Silakan buat password baru untuk akun Anda.
        </p>

        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

        <?= form_open('reset-password/' . $token); ?>

            <div class="mb-3">

                <label>Password Baru</label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password baru"
                    required
                >

            </div>

            <div class="mb-3">

                <label>Konfirmasi Password</label>

                <input
                    type="password"
                    name="passconf"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                >

            </div>

            <button type="submit"
                    class="btn btn-primary w-100">

                Simpan Password Baru

            </button>

        <?= form_close(); ?>

    </div>

</div>

</body>
</html>
