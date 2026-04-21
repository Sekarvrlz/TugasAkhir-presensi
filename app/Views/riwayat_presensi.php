<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Presensi Siswa</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: #f4f6f9;
        }

        /* Navbar */
        .navbar {
            width: 100%;
            height: 60px;
            background: #2c3e50;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .menu-btn {
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: #fff;
        }

        .title {
            font-size: 18px;
            font-weight: 600;
        }

        .logo img {
            height: 40px;
        }

        /* Layout */
        .main {
            display: flex;
            margin-top: 60px;
        }

         .sidebar {
            width: 230px;
            background: #34495e;
            height: calc(100vh - 60px);
            position: fixed;
            top: 60px;
            left: 0;

            display: flex;
            flex-direction: column;
            justify-content: space-between; 
        }

        .sidebar.hide {
            margin-left: -230px;
        }

        .sidebar ul {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar ul li a {
            display: block;
            padding: 12px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background: #1abc9c;
        }
        .menu-atas {
        list-style: none;
        padding: 20px 0;
        }

        .menu-bawah {
        padding-bottom: 20px;
        }

        /* Content */
        .content {
            flex: 1;
            padding: 30px;
            margin-left: 230px;
        }


        .content h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        /* Table */
        .table-container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table thead {
            background: #2c3e50;
            color: #fff;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tbody tr:hover {
            background: #f1f1f1;
        }

        /* Status Badge */
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .hadir { background: #2ecc71; }
        .izin { background: #f1c40f; }
        .sakit { background: #3498db; }
        .alpa { background: #e74c3c; }

        /* Filter Section */
        .filter-section {
            margin-top: 20px;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .filter-section h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }

        .filter-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }

        .filter-group label {
            font-weight: 500;
        }

        .filter-group input {
            padding: 8px 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            transition: 0.3s;
        }

        .btn-filter {
            background: #3498db;
            color: #fff;
        }

        .btn-print {
            background: #2ecc71;
            color: #fff;
        }

        .btn:hover {
            opacity: 0.9;
        }

        @media (max-width: 768px) {
            .filter-group {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="nav-left">
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <div class="title">Sistem Presensi Siswa</div>
    </div>
    <div class="logo">
        <img src="<?= base_url('assets/logo.png') ?>" alt="Logo">
    </div>
</div>

<div class="main">
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('siswa/data') ?>">Data Siswa</a></li>
            <li><a href="<?= base_url('presensi') ?>">Data Presensi</a></li>
            <li><a href="<?= base_url('presensi/riwayat') ?>" class="active">Laporan Presensi</a></li>
        </ul>
        <ul class="menu-bawah">
            <li>
                <a href="#" onclick="openLogoutModal()" style="color:#e74c3c; font-weight:bold;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>Riwayat Presensi Siswa</h2>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Guru</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($presensi)) : $no = 1; ?>
                        <?php foreach ($presensi as $p) : ?>
                            <?php
                                $status = strtolower($p['status']);
                                $badgeClass = 'alpa';
                                if ($status == 'hadir') $badgeClass = 'hadir';
                                elseif ($status == 'izin') $badgeClass = 'izin';
                                elseif ($status == 'sakit') $badgeClass = 'sakit';
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($p['nama_siswa']) ?></td>
                                <td><?= esc($p['nama_guru']) ?></td>
                                <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                                <td><?= esc($p['waktu']) ?></td>
                                <td>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= esc($p['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada data presensi</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Filter & Print Section -->
        <div class="filter-section">
            <h3>Filter & Cetak Laporan</h3>
            <form action="<?= base_url('laporan_preview') ?>" method="GET" target="_blank">
                <div class="filter-group">
                    <label for="tanggal_mulai">Dari Tanggal:</label>
                    <input type="date" name="tanggal_mulai" required>

                    <label for="tanggal_selesai">Sampai Tanggal:</label>
                    <input type="date" name="tanggal_selesai" required>

                    <button type="submit" class="btn btn-print">🖨️ Cetak Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>