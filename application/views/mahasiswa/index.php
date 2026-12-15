<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pencarian dan Update Mahasiswa</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px 16px;
            color: #172033;
            background: #f3f6fb;
            font-family: Arial, sans-serif;
        }
        main {
            width: 100%;
            max-width: 620px;
            margin: 0 auto;
            padding: 28px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(23, 32, 51, .08);
        }
        h1 { margin-top: 0; font-size: 24px; }
        p { color: #596579; line-height: 1.5; }
        label { display: block; margin: 16px 0 6px; font-weight: 600; }
        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd3df;
            border-radius: 6px;
            font: inherit;
        }
        .search-row { display: flex; gap: 10px; }
        .search-row input { flex: 1; }
        button {
            padding: 11px 16px;
            color: #fff;
            background: #2459c4;
            border: 0;
            border-radius: 6px;
            font: inherit;
            cursor: pointer;
        }
        button:disabled { opacity: .6; cursor: wait; }
        #info_mahasiswa { min-height: 24px; margin: 16px 0 0; }
        @media (max-width: 480px) {
            main { padding: 20px; }
            .search-row { align-items: stretch; flex-direction: column; }
        }
    </style>
</head>
<body>
<main>
    <h1>Pencarian dan Update Mahasiswa</h1>
    <p>Masukkan ID mahasiswa untuk mengambil dan memperbarui datanya tanpa memuat ulang halaman.</p>

    <label for="cari_id">ID Mahasiswa</label>
    <div class="search-row">
        <input type="number" id="cari_id" min="1" step="1"
               placeholder="Masukkan ID mahasiswa">
        <button type="button" id="btn_cari">Cari</button>
    </div>

    <p id="info_mahasiswa" role="status" aria-live="polite"></p>

    <form id="form_mahasiswa">
        <input type="hidden" id="csrf_token"
               name="<?php echo html_escape($this->security->get_csrf_token_name()); ?>"
               value="<?php echo html_escape($this->security->get_csrf_hash()); ?>">

        <label for="nim">NIM</label>
        <input type="text" id="nim" maxlength="20" required disabled>

        <label for="nama">Nama</label>
        <input type="text" id="nama" maxlength="100" required disabled>

        <label for="email">Email</label>
        <input type="email" id="email" maxlength="100" required disabled>

        <p>
            <button type="button" id="btn_simpan" disabled>
                Simpan Perubahan
            </button>
        </p>
    </form>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function() {
    var csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    var csrfHash = $('#csrf_token').val();
    var searchUrl = <?php echo json_encode(site_url('mahasiswa/get_mahasiswa')); ?>;
    var updateUrl = <?php echo json_encode(site_url('mahasiswa/update')); ?>;

    function clearForm() {
        $('#nim, #nama, #email').val('').prop('disabled', true);
        $('#btn_simpan').prop('disabled', true);
    }

    $('#btn_cari').on('click', function() {
        var id = $.trim($('#cari_id').val());
        if (!/^[0-9]+$/.test(id) || Number(id) < 1) {
            clearForm();
            $('#info_mahasiswa').text('ID harus berupa angka yang lebih besar dari 0.');
            return;
        }

        clearForm();
        $('#btn_cari').prop('disabled', true);
        $('#info_mahasiswa').text('Mengambil data...');

        $.ajax({
            url: searchUrl + '/' + encodeURIComponent(id),
            method: 'GET',
            dataType: 'json'
        }).done(function(data) {
            if (!data || data.error) {
                $('#info_mahasiswa').text(
                    data && data.error ? data.error : 'Data tidak ditemukan'
                );
                return;
            }

            $('#nim').val(data.nim).prop('disabled', false);
            $('#nama').val(data.nama).prop('disabled', false);
            $('#email').val(data.email).prop('disabled', false);
            $('#btn_simpan').prop('disabled', false);
            $('#info_mahasiswa').text('Data mahasiswa ditemukan.');
        }).fail(function() {
            $('#info_mahasiswa').text('Terjadi kesalahan saat mengambil data.');
        }).always(function() {
            $('#btn_cari').prop('disabled', false);
        });
    });

    $('#btn_simpan').on('click', function() {
        var form = $('#form_mahasiswa')[0];
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        var payload = {
            id: $('#cari_id').val(),
            nim: $('#nim').val(),
            nama: $('#nama').val(),
            email: $('#email').val()
        };
        payload[csrfName] = csrfHash;

        $('#btn_simpan').prop('disabled', true);
        $('#info_mahasiswa').text('Menyimpan perubahan...');

        $.ajax({
            url: updateUrl,
            method: 'POST',
            dataType: 'json',
            data: payload
        }).done(function(response) {
            if (response.csrfHash) {
                csrfHash = response.csrfHash;
                $('#csrf_token').val(csrfHash);
            }
            $('#info_mahasiswa').text(response.pesan);
        }).fail(function() {
            $('#info_mahasiswa').text('Terjadi kesalahan saat menyimpan data.');
        }).always(function() {
            $('#btn_simpan').prop('disabled', false);
        });
    });
});
</script>
</body>
</html>
