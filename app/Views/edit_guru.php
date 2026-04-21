<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Guru</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Poppins', sans-serif; }
        body { background:#f4f6f9; }

        .navbar {
            height:60px; background:#2c3e50; color:#fff;
            display:flex; justify-content:space-between; align-items:center;
            padding:0 20px;
        }

        .main { display:flex; }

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
        .input-group label { display:block; margin-bottom:6px; }
        .input-group input {
            width:100%; padding:10px;
            border:1px solid #ccc;
            border-radius:6px;
        }

        .btn {
            padding:10px 16px;
            border:none;
            border-radius:6px;
            color:#fff;
            cursor:pointer;
        }

        .btn-update { background:#3498db; }
        .btn-back { background:#7f8c8d; }

        .form-actions { margin-top:20px; }
    </style>
</head>
<body>

<div class="navbar">
    <h3>Edit Guru</h3>
</div>

<div class="main">

    <div class="sidebar">
        <a href="<?= base_url('dashboard') ?>">Dashboard</a>
        <a href="<?= base_url('guru/data') ?>">Data Guru</a>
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
                    text: '<?= session()->getFlashdata('success') ?>'
                });
            </script>
            <?php endif; ?>

            <h2>Edit Data Guru</h2>

            <form action="<?= base_url('guru/update/' . $guru['npm']) ?>" method="post">

                <!-- NPM -->
                <div class="input-group">
                    <label>NPM</label>
                    <input type="text" value="<?= $guru['npm'] ?>" readonly>
                </div>

                <!-- Nama -->
                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" name="nama" value="<?= $guru['nama'] ?>" required>
                </div>

                <!-- Wali Kelas -->
                <div class="input-group">
                    <label>Wali Kelas</label>
                    <input type="text" name="wali_kelas" value="<?= $guru['wali_kelas'] ?>">
                </div>

                <!-- Email -->
                <div class="input-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= $guru['email'] ?>">
                </div>

                <!-- Password -->
                <div class="input-group">
                    <label>Password (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-update">Update</button>
                    <a href="<?= base_url('guru/data') ?>" class="btn btn-back">Kembali</a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>