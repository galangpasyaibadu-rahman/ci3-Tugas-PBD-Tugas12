
<?php
$nama = !empty($nama) ? $nama : 'Mahasiswa';
$email = !empty($email) ? $email : '-';
$inisial = strtoupper(substr($nama, 0, 1));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Informatika</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    background: #f3f6fa;
    font-family: 'Inter', sans-serif;
    color: #263b50;
}

.sidebar {
    width: 255px;
    height: 100vh;
    position: fixed;
    background: #103d5c;
    color: white;
    overflow-y: auto;
}

.brand {
    padding: 25px 22px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-icon {
    width: 45px;
    height: 45px;
    border-radius: 10px;
    background: white;
    color: #103d5c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
}

.brand h5 {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.brand small {
    font-size: 9px;
    letter-spacing: 2px;
    color: #b9d2e2;
}

.menu-title {
    padding: 12px 22px 8px;
    font-size: 10px;
    color: #9db8cd;
    letter-spacing: 1.5px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 14px 22px;
    color: #e0ebf3;
    text-decoration: none;
    font-size: 12px;
    transition: .2s;
}

.sidebar a i {
    font-size: 18px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #245b7e;
    border-left: 4px solid #a8d7f0;
    color: white;
}

.sidebar-footer {
    padding: 20px;
    margin-top: 30px;
    border-top: 1px solid #315c76;
    font-size: 10px;
    color: #c1d2df;
    line-height: 2;
}

.main {
    margin-left: 255px;
    min-height: 100vh;
}

.topbar {
    height: 75px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    border-bottom: 1px solid #e8edf2;
}

.search {
    width: 300px;
    padding: 10px 15px;
    background: #f5f7f9;
    border: 1px solid #e5eaf0;
    border-radius: 25px;
}

.search input {
    border: none;
    outline: none;
    background: transparent;
    width: 85%;
    font-size: 12px;
}

.avatar {
    width: 42px;
    height: 42px;
    background: #e2eff8;
    color: #164c70;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
}

.profile-navbar {
    display: flex;
    align-items: center;
    gap: 12px;
}

.content {
    padding: 28px 30px;
}

.heading {
    margin-bottom: 22px;
}

.heading h4 {
    font-weight: 700;
    color: #173e5c;
    font-size: 21px;
}

.heading p {
    color: #84929f;
    font-size: 12px;
}

.profile-panel {
    background: linear-gradient(110deg, #104568, #245d89);
    border-radius: 17px;
    padding: 23px;
    color: white;
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr;
    gap: 15px;
    align-items: center;
    margin-bottom: 22px;
}

.profile-info {
    display: flex;
    align-items: center;
    gap: 15px;
}

.profile-avatar {
    width: 65px;
    height: 65px;
    min-width: 65px;
    background: white;
    color: #104568;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    font-weight: 700;
}

.profile-info h5 {
    font-size: 15px;
    font-weight: 700;
}

.profile-info p {
    font-size: 10px;
    margin: 0;
    color: #d7e7f2;
    word-break: break-word;
}

.profile-stat {
    border: 1px solid #527d9d;
    border-radius: 12px;
    padding: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.profile-stat i {
    font-size: 23px;
}

.profile-stat p {
    font-size: 10px;
    margin: 0 0 5px;
}

.profile-stat h5 {
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
    margin-bottom: 22px;
}

.stat-card {
    background: white;
    padding: 18px;
    border: 1px solid #e9eef3;
    border-radius: 14px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.stat-card p {
    font-size: 11px;
    color: #84929f;
    margin-bottom: 8px;
}

.stat-card h4 {
    font-size: 24px;
    font-weight: 700;
    color: #173e5c;
    margin: 0;
}

.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.blue { background: #e3f0fa; color: #23618d; }
.green { background: #e2f5eb; color: #23945c; }
.orange { background: #fff0df; color: #d78b30; }
.purple { background: #eee8ff; color: #7755c9; }

.dashboard-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
}

.card-box {
    background: white;
    border: 1px solid #e8edf2;
    border-radius: 15px;
    overflow: hidden;
    margin-bottom: 20px;
}

.card-header-custom {
    background: linear-gradient(100deg, #104568, #245b87);
    color: white;
    padding: 16px 19px;
    font-size: 13px;
    font-weight: 600;
    display: flex;
    justify-content: space-between;
}

.card-body-custom {
    padding: 20px;
}

.chart-area {
    height: 250px;
    position: relative;
}

.table {
    font-size: 11px;
    white-space: nowrap;
    vertical-align: middle;
}

.table thead th {
    background: #f3f7fa;
    color: #597184;
    border: none;
    padding: 13px 10px;
}

.table tbody td {
    padding: 13px 10px;
    color: #526777;
}

.status {
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    background: #e2f5eb;
    color: #23945c;
}

.announcement {
    display: flex;
    gap: 12px;
    padding: 14px 0;
    border-bottom: 1px solid #edf1f4;
}

.announcement:last-child {
    border: none;
}

.announcement-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 10px;
    background: #e5f0f8;
    color: #15527b;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 19px;
}

.announcement h6 {
    font-size: 11px;
    font-weight: 700;
    line-height: 1.5;
}

.announcement p {
    font-size: 10px;
    color: #87939e;
    margin: 0;
}

.quick-menu {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.quick-item {
    text-align: center;
    text-decoration: none;
    color: #31536d;
    border: 1px solid #e7edf2;
    padding: 17px 8px;
    border-radius: 12px;
}

.quick-item:hover {
    background: #edf5fa;
}

.quick-item i {
    display: block;
    font-size: 24px;
    margin-bottom: 8px;
}

.quick-item span {
    font-size: 10px;
    font-weight: 600;
}

.footer {
    text-align: center;
    color: #94a0aa;
    font-size: 10px;
    padding: 18px;
}

@media(max-width:1200px) {
    .profile-panel {
        grid-template-columns: repeat(2, 1fr);
    }

    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:768px) {
    .sidebar {
        width: 65px;
    }

    .brand {
        padding: 15px 10px;
        justify-content: center;
    }

    .brand div:last-child,
    .sidebar a span,
    .menu-title,
    .sidebar-footer {
        display: none;
    }

    .sidebar a {
        justify-content: center;
        padding: 16px 5px;
    }

    .main {
        margin-left: 65px;
    }

    .topbar {
        padding: 0 12px;
    }

    .search {
        width: 130px;
    }

    .content {
        padding: 18px 12px;
    }

    .profile-panel {
        grid-template-columns: 1fr;
    }

    .stats {
        gap: 9px;
    }

    .stat-card {
        padding: 12px;
    }

    .stat-card h4 {
        font-size: 19px;
    }

    .user-detail {
        display: none;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="brand">
        <div class="brand-icon">
            <i class="bi bi-code-slash"></i>
        </div>
        <div>
            <h5>INFORMATIKA</h5>
            <small>ACADEMIC SYSTEM</small>
        </div>
    </div>

    <div class="menu-title">Menu Utama</div>

    <a href="<?= site_url('dashboard'); ?>" class="active">
        <i class="bi bi-house-door"></i>
        <span>Dashboard</span>
    </a>

    <a href="#mahasiswa">
        <i class="bi bi-people"></i>
        <span>Mahasiswa Informatika</span>
    </a>

    <a href="#dosen">
        <i class="bi bi-person-badge"></i>
        <span>Dosen Informatika</span>
    </a>

    <a href="#matakuliah">
        <i class="bi bi-book"></i>
        <span>Mata Kuliah</span>
    </a>

    <a href="#jadwal">
        <i class="bi bi-calendar-week"></i>
        <span>Jadwal Perkuliahan</span>
    </a>

    <a href="#praktikum">
        <i class="bi bi-pc-display"></i>
        <span>Praktikum Laboratorium</span>
    </a>

    <div class="menu-title">Akademik</div>

    <a href="#nilai">
        <i class="bi bi-journal-check"></i>
        <span>Nilai dan IPK</span>
    </a>

    <a href="#tugas">
        <i class="bi bi-clipboard-check"></i>
        <span>Tugas Mahasiswa</span>
    </a>

    <a href="#pengumuman">
        <i class="bi bi-megaphone"></i>
        <span>Pengumuman</span>
    </a>

    <div class="menu-title">Akun</div>

    <a href="#profil">
        <i class="bi bi-person-circle"></i>
        <span>Profil Pengguna</span>
    </a>

    <a href="<?= site_url('logout'); ?>">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
    </a>

    <div class="sidebar-footer">
        Versi 1.0.0<br>
        © 2026 Program Studi Informatika
    </div>

</aside>


<!-- MAIN -->
<main class="main">

    <!-- NAVBAR -->
    <nav class="topbar">

        <div class="search">
            <i class="bi bi-search text-secondary"></i>
            <input type="text" placeholder="Cari menu...">
        </div>

        <div class="profile-navbar">

            <div class="d-none d-md-block">
                <small>Program Studi</small>
                <div style="font-size:12px;font-weight:600;">
                    Informatika
                </div>
            </div>

            <div class="avatar">
                <?= html_escape($inisial); ?>
            </div>

            <div class="user-detail">
                <strong style="font-size:12px;">
                    <?= html_escape($nama); ?>
                </strong>
                <div class="text-secondary" style="font-size:10px;">
                    Mahasiswa Informatika
                </div>
            </div>

        </div>

    </nav>


    <!-- CONTENT -->
    <section class="content">

        <div class="heading">
            <h4>Dashboard Informatika</h4>
            <p>Selamat datang di Sistem Informasi Akademik Program Studi Informatika.</p>
        </div>


        <!-- PROFIL -->
        <div class="profile-panel" id="profil">

            <div class="profile-info">

                <div class="profile-avatar">
                    <?= html_escape($inisial); ?>
                </div>

                <div>
                    <h5><?= html_escape($nama); ?></h5>
                    <p><?= html_escape($email); ?></p>
                    <p>Program Studi Informatika</p>
                </div>

            </div>

            <div class="profile-stat">
                <i class="bi bi-person-check"></i>
                <div>
                    <p>Status Akun</p>
                    <h5>Aktif</h5>
                </div>
            </div>

            <div class="profile-stat">
                <i class="bi bi-calendar3"></i>
                <div>
                    <p>Tahun Akademik</p>
                    <h5>2026/2027</h5>
                </div>
            </div>

            <div class="profile-stat">
                <i class="bi bi-mortarboard"></i>
                <div>
                    <p>Program Studi</p>
                    <h5>Informatika</h5>
                </div>
            </div>

        </div>


        <!-- STATISTIK -->
        <div class="stats">

            <div class="stat-card">
                <div>
                    <p>Mahasiswa Informatika</p>
                    <h4>450</h4>
                </div>
                <div class="stat-icon blue">
                    <i class="bi bi-people"></i>
                </div>
            </div>

            <div class="stat-card" id="dosen">
                <div>
                    <p>Dosen Informatika</p>
                    <h4>25</h4>
                </div>
                <div class="stat-icon green">
                    <i class="bi bi-person-badge"></i>
                </div>
            </div>

            <div class="stat-card" id="matakuliah">
                <div>
                    <p>Mata Kuliah</p>
                    <h4>32</h4>
                </div>
                <div class="stat-icon orange">
                    <i class="bi bi-book"></i>
                </div>
            </div>

            <div class="stat-card" id="praktikum">
                <div>
                    <p>Laboratorium</p>
                    <h4>3</h4>
                </div>
                <div class="stat-icon purple">
                    <i class="bi bi-pc-display"></i>
                </div>
            </div>

        </div>


        <!-- GRID -->
        <div class="dashboard-grid">

            <div>

                <!-- GRAFIK -->
                <div class="card-box" id="mahasiswa">

                    <div class="card-header-custom">
                        <span>Statistik Mahasiswa Informatika</span>
                        <i class="bi bi-three-dots"></i>
                    </div>

                    <div class="card-body-custom">
                        <div class="chart-area">
                            <canvas id="studentChart"></canvas>
                        </div>
                    </div>

                </div>


                <!-- JADWAL -->
                <div class="card-box" id="jadwal">

                    <div class="card-header-custom">
                        <span>Jadwal Perkuliahan Informatika</span>
                        <span>Semester Ganjil</span>
                    </div>

                    <div class="card-body-custom">

                        <div class="table-responsive">

                            <table class="table">

                                <thead>
                                    <tr>
                                        <th>Hari</th>
                                        <th>Mata Kuliah</th>
                                        <th>Dosen</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>Senin</td>
                                        <td>Pemrograman Web</td>
                                        <td>Dosen A</td>
                                        <td>08.00 - 09.40</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>

                                    <tr>
                                        <td>Selasa</td>
                                        <td>Struktur Data</td>
                                        <td>Dosen B</td>
                                        <td>10.00 - 11.40</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>

                                    <tr>
                                        <td>Rabu</td>
                                        <td>Basis Data</td>
                                        <td>Dosen C</td>
                                        <td>13.00 - 14.40</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>

                                    <tr>
                                        <td>Kamis</td>
                                        <td>Jaringan Komputer</td>
                                        <td>Dosen D</td>
                                        <td>08.00 - 09.40</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>

                                    <tr>
                                        <td>Jumat</td>
                                        <td>Data Science</td>
                                        <td>Dosen E</td>
                                        <td>09.00 - 10.40</td>
                                        <td><span class="status">Terjadwal</span></td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <small class="text-secondary">
                            * Jadwal merupakan data contoh.
                        </small>

                    </div>

                </div>


                <!-- NILAI -->
                <div class="card-box" id="nilai">

                    <div class="card-header-custom">
                        <span>Ringkasan Akademik</span>
                    </div>

                    <div class="card-body-custom">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="stat-card">
                                    <div>
                                        <p>Indeks Prestasi Kumulatif</p>
                                        <h4>3,75</h4>
                                    </div>
                                    <div class="stat-icon green">
                                        <i class="bi bi-award"></i>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="stat-card">
                                    <div>
                                        <p>Total SKS</p>
                                        <h4>84</h4>
                                    </div>
                                    <div class="stat-icon blue">
                                        <i class="bi bi-journal-bookmark"></i>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <small class="text-secondary">
                            * IPK dan SKS merupakan data contoh.
                        </small>

                    </div>

                </div>

            </div>


            <!-- KOLOM KANAN -->
            <div>

                <!-- PENGUMUMAN -->
                <div class="card-box" id="pengumuman">

                    <div class="card-header-custom">
                        <span>Pengumuman Informatika</span>
                        <i class="bi bi-three-dots"></i>
                    </div>

                    <div class="card-body-custom">

                        <div class="announcement">
                            <div class="announcement-icon">
                                <i class="bi bi-megaphone"></i>
                            </div>
                            <div>
                                <h6>Informasi Perkuliahan Semester Ganjil</h6>
                                <p>Akademik Informatika · Desember 2026</p>
                            </div>
                        </div>

                        <div class="announcement">
                            <div class="announcement-icon">
                                <i class="bi bi-pc-display"></i>
                            </div>
                            <div>
                                <h6>Jadwal Praktikum Laboratorium Komputer</h6>
                                <p>Laboratorium · Desember 2026</p>
                            </div>
                        </div>

                        <div class="announcement">
                            <div class="announcement-icon">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <div>
                                <h6>Informasi Ujian Akhir Semester</h6>
                                <p>Akademik Informatika · Desember 2026</p>
                            </div>
                        </div>

                        <div class="announcement">
                            <div class="announcement-icon">
                                <i class="bi bi-code-square"></i>
                            </div>
                            <div>
                                <h6>Pengumpulan Tugas Pemrograman Web</h6>
                                <p>Dosen Pengampu · Desember 2026</p>
                            </div>
                        </div>

                    </div>

                </div>


                <!-- AKSES CEPAT -->
                <div class="card-box" id="tugas">

                    <div class="card-header-custom">
                        <span>Akses Cepat</span>
                    </div>

                    <div class="card-body-custom">

                        <div class="quick-menu">

                            <a href="#jadwal" class="quick-item">
                                <i class="bi bi-calendar-week"></i>
                                <span>Jadwal Kuliah</span>
                            </a>

                            <a href="#nilai" class="quick-item">
                                <i class="bi bi-journal-check"></i>
                                <span>Nilai Akademik</span>
                            </a>

                            <a href="#praktikum" class="quick-item">
                                <i class="bi bi-pc-display"></i>
                                <span>Laboratorium</span>
                            </a>

                            <a href="#pengumuman" class="quick-item">
                                <i class="bi bi-megaphone"></i>
                                <span>Pengumuman</span>
                            </a>

                        </div>

                    </div>

                </div>


                <!-- PROFIL -->
                <div class="card-box">

                    <div class="card-header-custom">
                        <span>Informasi Akun</span>
                    </div>

                    <div class="card-body-custom">

                        <small class="text-secondary">Nama Pengguna</small>
                        <h6 class="mt-1" style="font-size:13px;">
                            <?= html_escape($nama); ?>
                        </h6>

                        <hr>

                        <small class="text-secondary">Email</small>
                        <p class="mt-1" style="font-size:12px;word-break:break-word;">
                            <?= html_escape($email); ?>
                        </p>

                        <hr>

                        <div class="d-flex justify-content-between">
                            <small>Status Session</small>
                            <span class="badge bg-success">Aktif</span>
                        </div>

                        <a href="<?= site_url('logout'); ?>"
                           class="btn btn-danger w-100 mt-3">
                            <i class="bi bi-box-arrow-right"></i>
                            Logout
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <div class="footer">
            © 2026 Program Studi Informatika. Sistem Informasi Akademik.
        </div>

    </section>

</main>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('studentChart'), {

    type: 'doughnut',

    data: {
        labels: [
            'Pemrograman',
            'Jaringan Komputer',
            'Sistem Informasi',
            'Data Science'
        ],

        datasets: [{
            data: [150, 100, 120, 80],

            backgroundColor: [
                '#12466a',
                '#d6293e',
                '#078c99',
                '#16895c'
            ],

            borderWidth: 0
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',

        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true,
                    padding: 18,
                    font: {
                        size: 10
                    }
                }
            }
        }
    }

});
</script>

</body>
</html>
