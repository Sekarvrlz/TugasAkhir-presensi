<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="<?= base_url('form-siswa.css') ?>">
</head>
<body>

<!-- NAVBAR -->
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

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('guru/data') ?>">Data Guru</a></li>
            <li><a href="<?= base_url('siswa/data') ?>"><b>Data Siswa</b></a></li>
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

    <!-- CONTENT -->
    <div class="content">
        <div class="table-container">

            <!-- Header -->
            <div class="header-table" style="margin-bottom: 20px;">
                <h2>Edit Data Siswa</h2>
            </div>

            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert-error">
                    <?= session()->getFlashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert-success">
                    <?= session()->getFlashdata('success'); ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="<?= site_url('siswa/update/' . $siswa['id_siswa']) ?>" 
                  method="post" enctype="multipart/form-data">
                
                <?= csrf_field(); ?>

                <!-- Nama -->
                <div class="input-group">
                    <label>Nama Siswa</label>
                    <input type="text" name="nama" 
                           value="<?= esc($siswa['nama']) ?>" required>
                </div>

                <!-- No Induk -->
                <div class="input-group">
                    <label>No Induk</label>
                    <input type="text" name="no_induk" 
                           value="<?= esc($siswa['no_induk']) ?>" required>
                </div>

                <!-- Kelas -->
                <div class="input-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas" 
                           value="<?= esc($siswa['kelas']) ?>">
                </div>

                <!-- RFID -->
                <div class="input-group">
                    <label>ID RFID</label>
                    <input type="text" name="id_rfid" 
                           value="<?= esc($siswa['id_rfid']) ?>">
                </div>

                <!-- Foto Preview -->
                <div class="input-group">
                    <label>Foto Siswa</label>
                    <?php
                        $foto = !empty($siswa['foto'])
                            ? base_url('uploads/' . $siswa['foto'])
                            : base_url('uploads/default.png');
                    ?>
                    <div style="margin-bottom:10px;">
                        <img src="<?= $foto ?>" width="80" height="80"
                             style="object-fit: cover; border-radius: 5px;">
                    </div>
                    <input type="file" name="foto" accept="image/*">
                    <small>*Kosongkan jika tidak ingin mengganti foto</small>
                </div>

                <!-- Tombol Aksi -->
                <div style="margin-top: 20px;">
                    <button type="submit" class="btn-edit">Update</button>
                    <a href="<?= site_url('siswa/data') ?>" 
                       class="btn-hapus" 
                       style="background-color:#6c757d;">
                       Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<!-- SCRIPT -->
<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>