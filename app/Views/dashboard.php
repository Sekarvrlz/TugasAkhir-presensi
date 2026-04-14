<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SmartPresence</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .user {
            font-weight: 500;
        }

        /* ================= LAYOUT ================= */
        .main {
            display: flex;
            margin-top: 60px;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 230px;
            background: #34495e;
            min-height: calc(100vh - 60px);
            transition: all 0.3s ease;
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

        /* ================= CONTENT ================= */
        .content {
            flex: 1;
            padding: 30px;
        }

        /* ================= STAT CARDS ================= */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-card i {
            font-size: 28px;
            color: #1abc9c;
        }

        .stat-card h3 {
            margin-bottom: 5px;
            font-size: 20px;
        }

        .stat-card p {
            color: #666;
            font-size: 14px;
        }

        /* ================= MENU CARDS ================= */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }

        .card .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .card h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }

        .card p {
            color: #666;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .card button {
            background: #1abc9c;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .card button:hover {
            background: #16a085;
        }

        /* ================= CHART ================= */
        .chart-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .chart-box {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .chart-box h3 {
            margin-bottom: 15px;
            color: #2c3e50;
            text-align: center;
        }

        /* ================= MODAL ================= */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            width: 320px;
            animation: popup 0.3s ease;
        }

        @keyframes popup {
            from { transform: scale(0.7); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .modal-actions {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            width: 100%;
            text-align: center;
            font-weight: 500;
        }

        .btn.yes {
            background: #e74c3c;
            color: white;
        }

        .btn.no {
            background: #bdc3c7;
            color: #2c3e50;
        }

        .btn.yes:hover { background: #c0392b; }
        .btn.no:hover { background: #95a5a6; }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                z-index: 999;
            }

            .content {
                padding: 20px;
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
    <div class="user">
        <i class="fa-solid fa-user"></i> Admin
    </div>
</div>

<div class="main">

    <!-- ================= SIDEBAR ================= -->
    <div class="sidebar" id="sidebar">
        <ul>
            <li><a href="<?= base_url('dashboard') ?>" class="active">Dashboard</a></li>
            <li><a href="<?= base_url('guru/data') ?>">Data Guru</a></li>
            <li><a href="<?= base_url('siswa/data') ?>">Data Siswa</a></li>
            <li><a href="<?= base_url('presensi') ?>">Data Presensi</a></li>
            <li><a href="<?= base_url('presensi/riwayat') ?>">Laporan Presensi</a></li>
            <li>
                <a href="#" onclick="openLogoutModal()" style="color:#e74c3c; font-weight:bold;">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- ================= CONTENT ================= -->
    <div class="content">

        <!-- Statistik Ringkasan -->
        <div class="stats">
            <div class="stat-card">
                <i class="fa-solid fa-chalkboard-teacher"></i>
                <div>
                    <h3><?= $total_guru ?? 0 ?></h3>
                    <p>Total Guru</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-user-graduate"></i>
                <div>
                    <h3><?= $total_siswa ?? 0 ?></h3>
                    <p>Total Siswa</p>
                </div>
            </div>
            <div class="stat-card">
                <i class="fa-solid fa-clipboard-check"></i>
                <div>
                    <h3><?= $total_presensi ?? 0 ?></h3>
                    <p>Total Presensi</p>
                </div>
            </div>
        </div>

        <!-- Menu Cards -->
        <div class="cards">
            <div class="card">
                <div class="icon">👨‍🏫</div>
                <h3>Data Guru</h3>
                <p>Lihat dan kelola data guru</p>
                <a href="<?= base_url('guru/data') ?>"><button>Lihat</button></a>
            </div>

            <div class="card">
                <div class="icon">🎓</div>
                <h3>Data Siswa</h3>
                <p>Lihat dan kelola data siswa</p>
                <a href="<?= base_url('siswa/data') ?>"><button>Lihat</button></a>
            </div>

            <div class="card">
                <div class="icon">📋</div>
                <h3>Presensi</h3>
                <p>Lihat laporan presensi</p>
                <a href="<?= base_url('presensi') ?>"><button>Lihat</button></a>
            </div>
        </div>

        <!-- Chart -->
        <div class="chart-container">
            <div class="chart-box">
                <h3>Grafik Presensi Masuk</h3>
                <canvas id="chartMasuk"></canvas>
            </div>

            <div class="chart-box">
                <h3>Grafik Presensi Tidak Masuk</h3>
                <canvas id="chartTidak"></canvas>
            </div>
        </div>

    </div>
</div>

<!-- ================= MODAL LOGOUT ================= -->
<div id="logoutModal" class="modal">
    <div class="modal-content">
        <h3>Konfirmasi Logout</h3>
        <p>Yakin mau keluar dari sistem?</p>
        <div class="modal-actions">
            <a href="<?= base_url('logout') ?>" class="btn yes">Ya, Logout</a>
            <button onclick="closeLogoutModal()" class="btn no">Batal</button>
        </div>
    </div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}

function openLogoutModal() {
    document.getElementById("logoutModal").style.display = "flex";
}

function closeLogoutModal() {
    document.getElementById("logoutModal").style.display = "none";
}

window.onclick = function(event) {
    const modal = document.getElementById("logoutModal");
    if (event.target === modal) {
        modal.style.display = "none";
    }
};

// Data dari controller
const dataMasuk = <?= json_encode($masuk ?? []) ?>;
const dataTidak = <?= json_encode($tidak ?? []) ?>;
const hari = ['Senin','Selasa','Rabu','Kamis','Jumat'];

// Chart Presensi Masuk
new Chart(document.getElementById('chartMasuk'), {
    type: 'bar',
    data: {
        labels: hari,
        datasets: [{
            label: 'Masuk',
            data: dataMasuk,
            backgroundColor: '#1abc9c'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});

// Chart Presensi Tidak Masuk
new Chart(document.getElementById('chartTidak'), {
    type: 'bar',
    data: {
        labels: hari,
        datasets: [{
            label: 'Tidak Masuk',
            data: dataTidak,
            backgroundColor: '#e74c3c'
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } }
    }
});
</script>

</body>
</html>