<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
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


        /* ================= FORM CARD ================= */
        .form-container {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            max-width: 700px;
            margin: auto;
        }

        .header-form {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .header-form h2 {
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

        /* ================= INPUT ================= */
        .input-group {
            margin-bottom: 15px;
        }

        .input-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
        }

        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
        }

        .input-group input:focus {
            border-color: #1abc9c;
            outline: none;
            box-shadow: 0 0 0 2px rgba(26, 188, 156, 0.2);
        }

        /* ================= CAMERA ================= */
        .camera-box {
            text-align: center;
            margin-top: 15px;
        }

        #camera {
            width: 100%;
            max-width: 300px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        #canvas {
            display: none;
        }

        #preview {
            margin-top: 10px;
            width: 150px;
            border-radius: 10px;
            border: 2px solid #ddd;
        }

        /* ================= BUTTON ================= */
        .btn {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            color: #fff;
            font-size: 14px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.3s;
        }

        .btn-simpan {
            background: #2ecc71;
        }

        .btn-simpan:hover {
            background: #27ae60;
        }

        .btn-kembali {
            background: #7f8c8d;
            margin-left: 10px;
        }

        .btn-kembali:hover {
            background: #636e72;
        }

        .btn-foto {
            background: #3498db;
            margin-top: 10px;
        }

        .btn-foto:hover {
            background: #2980b9;
        }

        .form-actions {
            margin-top: 20px;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <div class="title">Sistem Presensi Siswa</div>
    </div>
    <div class="logo">
        <img src="<?= base_url('assets/logo sekolah.png') ?>" alt="Logo">
    </div>
</div>

<div class="main">

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('guru/data') ?>">Data Guru</a></li>
            <li><a href="<?= base_url('siswa/data') ?>" class="active">Data Siswa</a></li>
            <li><a href="<?= base_url('siswa/tambah') ?>">Tambah Siswa</a></li>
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
        <div class="form-container">

            <!-- Header -->
            <div class="header-form">
                <h2><i class="fa-solid fa-user-plus"></i> Tambah Data Siswa</h2>
            </div>

            <!-- Flash Messages -->
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert-error">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- FORM -->
            <form action="<?= base_url('siswa/simpan') ?>" method="post">
                <?= csrf_field(); ?>

                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="input-group">
                    <label>No Induk</label>
                    <input type="text" name="no_induk" required>
                </div>

                <div class="input-group">
                    <label>Kelas</label>
                    <input type="text" name="kelas">
                </div>

                <div class="input-group">
                    <label>ID RFID</label>
                    <input type="text" name="id_rfid">
                </div>

                <!-- CAMERA -->
                <div class="camera-box">
                    <video id="camera" autoplay></video>
                    <br>
                    <button type="button" class="btn btn-foto" onclick="ambilFoto()">
                        <i class="fa-solid fa-camera"></i> Ambil Foto
                    </button>
                    <canvas id="canvas"></canvas>
                    <br>
                    <img id="preview" alt="Preview Foto">
                </div>

                <input type="hidden" name="foto" id="foto">

                <div class="form-actions">
                    <button type="submit" class="btn btn-simpan">
                        <i class="fa-solid fa-save"></i> Simpan Data
                    </button>
                    <a href="<?= base_url('siswa/data') ?>" class="btn btn-kembali">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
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

/* CAMERA */
const video = document.getElementById("camera");

navigator.mediaDevices.getUserMedia({ video: true })
.then(stream => {
    video.srcObject = stream;
})
.catch(err => {
    alert("Kamera tidak bisa diakses: " + err.message);
});

function ambilFoto() {
    const canvas = document.getElementById("canvas");
    const context = canvas.getContext("2d");

    canvas.width = 300;
    canvas.height = 220;

    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = canvas.toDataURL("image/png");
    document.getElementById("foto").value = imageData;
    document.getElementById("preview").src = imageData;
}
</script>

</body>
</html>