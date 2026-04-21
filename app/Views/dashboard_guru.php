<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Guru - SmartPresence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { background-color: #f4f6f9; }

        .navbar {
            width: 100%; height: 60px;
            background: #2c3e50; color: #fff;
            display: flex; justify-content: space-between;
            align-items: center; padding: 0 20px;
            position: fixed; top: 0; left: 0; z-index: 1000;
        }

        .nav-left { display: flex; align-items: center; gap: 15px; }
        .menu-btn { font-size: 22px; cursor: pointer; background: none; border: none; color: #fff; }
        .title { font-size: 18px; font-weight: 600; }

        .main { display: flex; margin-top: 60px; }

        .sidebar {
            width: 230px; background: #34495e;
            min-height: calc(100vh - 60px);
            transition: 0.3s;
        }

        .sidebar.hide { margin-left: -230px; }

        .sidebar ul { list-style: none; padding: 20px 0; }

        .sidebar ul li a {
            display: block; padding: 12px 20px;
            color: #ecf0f1; text-decoration: none;
            font-size: 14px;
        }

        .sidebar ul li a:hover,
        .sidebar ul li a.active { background: #1abc9c; }

        .content { flex: 1; padding: 30px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff; padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            display: flex; gap: 15px; align-items: center;
        }

        .stat-card i { font-size: 28px; color: #1abc9c; }
        .stat-card h3 { font-size: 20px; margin-bottom: 5px; }

        .chart-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-box {
            background: #fff; padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .chart-box h3 { text-align: center; margin-bottom: 15px; }

        .card {
            background: #fff; padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        table { width: 100%; border-collapse: collapse; }

        table th {
            background: #2c3e50;
            color: white;
            padding: 10px;
        }

        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .hadir { background: #d4edda; color: #155724; }
        .izin { background: #fff3cd; color: #856404; }
        .sakit { background: #cce5ff; color: #004085; }
        .alpha { background: #f8d7da; color: #721c24; }

        .modal {
            display: none;
            position: fixed;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            width: 320px;
            text-align: center;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            width: 100%;
        }

        .btn.yes { background: #e74c3c; color: white; }
        .btn.no { background: #bdc3c7; }

        @media (max-width:768px){
            .sidebar { position: fixed; }
            .content { padding: 15px; }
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
    <div>
        <i class="fa fa-user"></i> <?= session()->get('nama') ?>
    </div>
</div>

<div class="main">

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard-guru') ?>" class="active">Dashboard</a></li>
            <li><a href="<?= base_url('presensi/cetak') ?>" target="_blank"><i class="fa fa-print"></i> Cetak Presensi </a></li>
            <li><a href="#" onclick="openLogoutModal()" style="color:red;">Logout</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- STATS -->
        <div class="stats">
            <div class="stat-card">
                <i class="fa fa-user-graduate"></i>
                <div>
                    <h3><?= $total_siswa ?? 0 ?></h3>
                    <p>Total Siswa</p>
                </div>
            </div>

            <div class="stat-card">
                <i class="fa fa-check"></i>
                <div>
                    <h3><?= $hadir_hari_ini ?? 0 ?></h3>
                    <p>Hadir Hari Ini</p>
                </div>
            </div>

            <div class="stat-card">
                <i class="fa fa-xmark"></i>
                <div>
                    <h3><?= $absen_hari_ini ?? 0 ?></h3>
                    <p>Tidak Hadir</p>
                </div>
            </div>
        </div>

        <!-- CHART -->
        <div class="chart-container">
            <div class="chart-box">
                <h3>Presensi Masuk</h3>
                <canvas id="chartMasuk"></canvas>
            </div>

            <div class="chart-box">
                <h3>Presensi Tidak Masuk</h3>
                <canvas id="chartTidak"></canvas>
            </div>
        </div>

        <!-- TABLE -->
        <div class="card">
            <h4>Data Presensi Siswa</h4>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($presensi)) : ?>
                        <?php $no = 1; foreach ($presensi as $p): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $p['tanggal'] ?? '-' ?></td>
                                <td><?= $p['no_induk'] ?? '-' ?></td>
                                <td>
                                    <?php $status = strtolower($p['status'] ?? ''); ?>
                                    <span class="badge <?= $status ?>">
                                        <?= ucfirst($status ?: '-') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="4" style="text-align:center;">Data belum tersedia</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- MODAL -->
<div id="logoutModal" class="modal">
    <div class="modal-content">
        <h3>Logout?</h3>
        <p>Yakin mau keluar?</p>
        <a href="<?= base_url('logout') ?>" class="btn yes">Ya</a>
        <button class="btn no" onclick="closeLogoutModal()">Batal</button>
    </div>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('hide');
}

function openLogoutModal(){
    document.getElementById('logoutModal').style.display='flex';
}

function closeLogoutModal(){
    document.getElementById('logoutModal').style.display='none';
}

const dataMasuk = <?= json_encode($masuk ?? []) ?>;
const dataTidak = <?= json_encode($tidak ?? []) ?>;
const hari = ['Senin','Selasa','Rabu','Kamis','Jumat'];

new Chart(document.getElementById('chartMasuk'),{
    type:'bar',
    data:{labels:hari,datasets:[{data:dataMasuk,backgroundColor:'#1abc9c'}]}
});

new Chart(document.getElementById('chartTidak'),{
    type:'bar',
    data:{labels:hari,datasets:[{data:dataTidak,backgroundColor:'#e74c3c'}]}
});
</script>

</body>
</html>