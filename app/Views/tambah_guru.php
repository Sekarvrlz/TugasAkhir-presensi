<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- SWEET ALERT -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        body { background-color:#f4f6f9; }

        .navbar {
            width:100%; height:60px; background:#2c3e50; color:#fff;
            display:flex; justify-content:space-between; align-items:center;
            padding:0 20px; position:fixed; top:0; z-index:1000;
        }

        .menu-btn { font-size:22px; cursor:pointer; background:none; border:none; color:#fff; }
        .title { font-size:18px; font-weight:600; }
        .logo img { height:40px; }

        .main { display:flex; margin-top:60px; }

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


        .form-container {
            background:#fff; padding:25px;
            border-radius:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
            max-width:700px; margin:auto;
        }

        .input-group { margin-bottom:15px; }
        .input-group label { display:block; margin-bottom:6px; font-weight:500; }
        .input-group input {
            width:100%; padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        .btn {
            padding:10px 16px;
            border-radius:6px;
            color:#fff; border:none; cursor:pointer;
        }

        .btn-simpan { background:#2ecc71; }
        .btn-kembali { background:#7f8c8d; margin-left:10px; }

        .form-actions { margin-top:20px; }
    </style>
</head>
<body>

<div class="navbar">
    <div>
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <span class="title">Sistem Presensi</span>
    </div>
    <div class="logo">
        <img src="<?= base_url('assets/logo sekolah.png') ?>" alt="Logo">
    </div>
</div>

<div class="main">

    <div class="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
            <li><a href="<?= base_url('guru/data') ?>" class="active">Data Guru</a></li>
        </ul>
        <ul class="menu-bawah">
            <li>
                <a href="#" onclick="openLogoutModal()" style="color:#e74c3c; font-weight:bold;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <div class="content">
        <div class="form-container">

            <!-- POPUP -->
            <?php if (session()->getFlashdata('success')) : ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '<?= session()->getFlashdata('success') ?>',
                    confirmButtonColor: '#2ecc71'
                });
            </script>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '<?= session()->getFlashdata('error') ?>',
                    confirmButtonColor: '#e74c3c'
                });
            </script>
            <?php endif; ?>

            <h2>Tambah Guru</h2>

            <form action="<?= base_url('guru/simpan') ?>" method="post">

                <div class="input-group">
                    <label>NPM</label>
                    <input type="text" name="npm" required>
                </div>

                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" name="nama" required>
                </div>

                <div class="input-group">
                    <label>Wali Kelas</label>
                    <input type="text" name="wali_kelas">
                </div>

                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email">
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-simpan">Simpan</button>
                    <a href="<?= base_url('guru/data') ?>" class="btn btn-kembali">Kembali</a>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
function toggleSidebar() {
    document.querySelector(".sidebar").classList.toggle("hide");
}
</script>

</body>
</html>