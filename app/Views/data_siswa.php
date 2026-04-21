<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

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

        /* ================= NAVBAR ================= */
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
            font-size: 22px;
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

        /* ================= LAYOUT ================= */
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

       .content {
            flex: 1;
            padding: 30px;
            margin-left: 230px;
        }


        .table-container {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .header-table {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-table h2 {
            color: #2c3e50;
        }

        /* ================= ALERT ================= */
        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 5px solid #2e7d32;
        }

        .alert-error {
            background-color: #fdecea;
            color: #c62828;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 5px solid #c62828;
        }

        /* ================= BUTTON ================= */
        .btn {
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .btn-tambah { background: #2ecc71; }
        .btn-edit   { background: #3498db; }
        .btn-hapus  { background: #e74c3c; }

        .btn-tambah:hover { background: #27ae60; }
        .btn-edit:hover   { background: #2980b9; }
        .btn-hapus:hover  { background: #c0392b; }

        /* ================= TABLE ================= */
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
            font-size: 14px;
        }

        table tbody tr:nth-child(even) {
            background: #f9f9f9;
        }

        table tbody tr:hover {
            background: #f1f1f1;
        }

        /* ================= FOTO SISWA ================= */
        .foto-siswa {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ddd;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .header-table {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .sidebar {
                position: fixed;
                z-index: 999;
            }

            .content {
                padding: 20px;
            }

            table th, table td {
                font-size: 12px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>

<!-- ================= NAVBAR ================= -->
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

    <!-- ================= SIDEBAR ================= -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('guru/data') ?>">Data Guru</a></li>
            <li><a href="<?= base_url('siswa/data') ?>" class="active">Data Siswa</a></li>
            <li><a href="<?= base_url('presensi') ?>">Data Presensi</a></li>
            <li><a href="<?= base_url('presensi/riwayat') ?>">Laporan Presensi</a></li>
        </ul>
        <ul class="menu-bawah">
            <li>
                <a href="#" onclick="openLogoutModal()" style="color:#e74c3c; font-weight:bold;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- ================= CONTENT ================= -->
    <div class="content">
        <div class="table-container">

            <!-- Flash Message -->
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= session()->getFlashdata('success'); ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert-error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <?= session()->getFlashdata('error'); ?>
                </div>
            <?php endif; ?>

            <!-- Header -->
            <div class="header-table">
                <h2><i class="fa-solid fa-user-graduate"></i> Data Siswa</h2>
                <a href="<?= base_url('siswa/tambah') ?>" class="btn btn-tambah">
                    <i class="fa-solid fa-plus"></i> Tambah Siswa
                </a>
            </div>

            <!-- Table -->
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>No Induk</th>
                            <th>Kelas</th>
                            <th>RFID</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($siswa)) : ?>
                            <?php $no = 1; ?>
                            <?php foreach ($siswa as $s) : ?>
                                <?php
                                    $foto = !empty($s['foto'])
                                        ? base_url('uploads/' . $s['foto'])
                                        : base_url('uploads/default.png');
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <img src="<?= $foto ?>" alt="Foto Siswa" class="foto-siswa">
                                    </td>
                                    <td><?= esc($s['nama']) ?></td>
                                    <td><?= esc($s['no_induk']) ?></td>
                                    <td><?= esc($s['kelas']) ?></td>
                                    <td><?= esc($s['id_rfid']) ?></td>
                                    <td>
                                        <a href="<?= base_url('siswa/edit/' . $s['id_siswa']) ?>"
                                           class="btn btn-edit">
                                           <i class="fa-solid fa-pen"></i> Edit
                                        </a>
                                        <a href="<?= base_url('siswa/hapus/' . $s['id_siswa']) ?>"
                                           class="btn btn-hapus"
                                           onclick="return confirm('Yakin hapus data?')">
                                           <i class="fa-solid fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" style="text-align:center;">
                                    Data siswa belum tersedia
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>