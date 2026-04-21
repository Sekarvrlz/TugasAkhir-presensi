<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Presensi</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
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

.nav-title {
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


/* ================= TOOLBAR (hilang saat print) ================= */
.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.toolbar h2 {
    color: #2c3e50;
    font-size: 18px;
}

.btn {
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 6px;
    color: #fff;
    font-size: 13px;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: 0.3s;
    border: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
}

.btn-print { background: #2ecc71; }
.btn-back  { background: #7f8c8d; }
.btn-print:hover { background: #27ae60; }
.btn-back:hover  { background: #636e72; }

/* ================= CARD SURAT ================= */
.surat-card {
    background: #fff;
    padding: 40px 50px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    max-width: 860px;
}

/* ================= KOP SURAT ================= */
.kop {
    display: flex;
    align-items: center;
    gap: 18px;
    padding-bottom: 8px;
}

.logo-kop {
    width: 90px;
    height: 90px;
    object-fit: contain;
    flex-shrink: 0;
}

.kop-text {
    flex: 1;
    text-align: center;
    color: #000;
    line-height: 1.5;
}

.kop-majelis {
    font-size: 12px;
    font-weight: 400;
    letter-spacing: 0.3px;
    margin-bottom: 1px;
}

.kop-sekolah {
    font-size: 26px;
    font-weight: 800;
    letter-spacing: 1px;
    margin-bottom: 3px;
    line-height: 1.2;
}

.kop-akred  { font-size: 11.5px; margin-bottom: 2px; }
.kop-alamat { font-size: 11px; font-style: italic; margin-bottom: 1px; }
.kop-web    { font-size: 11px; }

/* ================= GARIS KOP ================= */
.line-thick {
    border: none;
    border-top: 3.5px solid #000;
    margin: 8px 0 2px;
}

.line-thin {
    border: none;
    border-top: 1px solid #000;
    margin: 0 0 22px;
}

/* ================= JUDUL ================= */
.judul-surat {
    text-align: center;
    font-size: 15px;
    font-weight: 700;
    text-decoration: underline;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #000;
    margin-bottom: 18px;
}

/* ================= INFO KELAS (pakai table biar print rapi) ================= */
.info-kelas {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 16px;
    font-size: 13px;
    color: #000;
}

.info-kelas td {
    border: none !important;
    padding: 3px 0;
    background: transparent !important;
}

.info-kelas td:last-child {
    text-align: right;
}

/* ================= TABEL DATA ================= */
.tabel-data {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    color: #000;
}

.tabel-data thead tr {
    background: #2c3e50;
    color: #fff;
}

.tabel-data th {
    border: 1px solid #000;
    padding: 9px 12px;
    text-align: center;
    font-weight: 600;
    font-size: 13px;
}

.tabel-data td {
    border: 1px solid #000;
    padding: 8px 12px;
    text-align: center;
    font-size: 13px;
}

.tabel-data td.td-nama {
    text-align: left;
    padding-left: 16px;
}

/* baris alpa = merah */
.tabel-data tr.row-alpa td {
    background-color: #ffb3b3;
}

/* ================= TTD ================= */
.ttd-wrapper {
    display: flex;
    justify-content: flex-end;
    margin-top: 40px;
}

.ttd {
    width: 240px;
    text-align: center;
    font-size: 13px;
    color: #000;
}

.ttd p       { margin: 2px 0; }
.ttd-space   { height: 75px; }
.ttd-name    { font-weight: 700; font-size: 13px; border-top: 1.5px solid #000; padding-top: 5px; }

/* ================= RESPONSIVE ================= */
@media (max-width: 768px) {
    .sidebar     { position: fixed; z-index: 999; }
    .content     { padding: 15px; }
    .surat-card  { padding: 20px; }
    .toolbar     { flex-direction: column; align-items: flex-start; gap: 10px; }
    .kop         { flex-direction: column; text-align: center; }
    .logo-kop    { width: 65px; height: 65px; }
    .kop-sekolah { font-size: 18px; }
    .info-kelas td:last-child { text-align: left; }
}

/* ================= PRINT ================= */
@media print {
    .navbar,
    .sidebar,
    .toolbar {
        display: none !important;
    }

    body        { background: #fff; }
    .main       { margin-top: 0; }

    .content {
        margin-left: 0 !important;
        padding: 0;
    }

    .surat-card {
        box-shadow: none;
        border-radius: 0;
        padding: 25px 35px;
        max-width: 100%;
    }

    /* kop tetap flex saat print */
    .kop {
        display: flex !important;
        flex-direction: row !important;
        align-items: center !important;
    }

    /* info kelas tetap 2 kolom saat print */
    .info-kelas          { width: 100%; }
    .info-kelas td       { border: none !important; background: transparent !important; }
    .info-kelas td:last-child { text-align: right; }

    /* warna header tabel tetap gelap */
    .tabel-data thead tr {
        background: #2c3e50 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* warna baris alpa tetap merah */
    .tabel-data tr.row-alpa td {
        background-color: #ffb3b3 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .tabel-data { page-break-inside: auto; }
    tr          { page-break-inside: avoid; }
}
</style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="nav-left">
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <div class="nav-title">Sistem Presensi Siswa</div>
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

    <!-- CONTENT -->
    <div class="content">

        <!-- TOOLBAR — hilang saat print -->
        <div class="toolbar">
            <h2><i class="fa-solid fa-file-lines"></i> Preview Laporan Presensi</h2>
            <div style="display:flex; gap:10px;">
                <a href="<?= base_url('presensi/riwayat') ?>" class="btn btn-back">
                    <i class="fa-solid fa-arrow-left"></i> Kembali
                </a>
                <button onclick="window.print()" class="btn btn-print">
                    <i class="fa-solid fa-print"></i> Print Laporan
                </button>
            </div>
        </div>

        <!-- ============ AREA SURAT ============ -->
        <div class="surat-card">

            <!-- KOP SURAT -->
            <div class="kop">
                <img src="<?= base_url('assets/logo.png') ?>" class="logo-kop" alt="Logo Sekolah">
                <div class="kop-text">
                    <p class="kop-majelis">MAJELIS PENDIDIKAN DASAR DAN MENENGAH</p>
                    <p class="kop-sekolah">SMP MUHAMMADIYAH 1 PRINGSEWU</p>
                    <p class="kop-akred">
                        TERAKREDITASI &nbsp;<strong>A</strong>
                        &nbsp;&nbsp;&nbsp;&nbsp; NSS: 202120600950
                        &nbsp;&nbsp;&nbsp;&nbsp; NPSN: 10804837
                    </p>
                    <p class="kop-alamat">
                        Alamat: Jl. Pirngadi No. 56 Tlp. (0729) 21409 Pringsewu Kabupaten Pringsewu 35373
                    </p>
                    <p class="kop-web">
                        website: www.spemsa-psw-sch.id &nbsp;&nbsp; e_mail: smpm1@yahoo.co.id
                    </p>
                </div>
            </div>

            <hr class="line-thick">
            <hr class="line-thin">

            <!-- JUDUL -->
            <h3 class="judul-surat">Laporan Presensi</h3>

            <!-- INFO KELAS — pakai <table> supaya print tetap 2 kolom -->
            <table class="info-kelas">
                <tr>
                    <td>KELAS &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong><?= esc($kelas ?? '-') ?></strong></td>
                    <td>KETUA KELAS : <strong><?= esc($ketua_kelas ?? '-') ?></strong></td>
                </tr>
                <tr>
                    <td>WALI KELAS : <strong><?= esc($wali_kelas ?? '-') ?></strong></td>
                    <td>TAHUN &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <strong><?= esc($tahun ?? date('Y')) ?></strong></td>
                </tr>
            </table>

            <!-- TABEL DATA -->
            <div style="overflow-x:auto;">
                <table class="tabel-data">
                    <thead>
                        <tr>
                            <th style="width:50px;">No</th>
                            <th>Nama</th>
                            <th style="width:130px;">Tanggal</th>
                            <th style="width:110px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($presensi)) : $no = 1; ?>
                            <?php foreach ($presensi as $p) :
                                $isAlpa = strtolower($p['status']) === 'alpa';
                            ?>
                            <tr class="<?= $isAlpa ? 'row-alpa' : '' ?>">
                                <td><?= $no++ ?></td>
                                <td class="td-nama"><?= esc($p['nama_siswa']) ?></td>
                                <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                                <td><?= esc($p['status']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="4" style="text-align:center; padding:20px; color:#999;">
                                    Tidak ada data pada periode ini
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- TTD -->
            <div class="ttd-wrapper">
                <div class="ttd">
                    <p>Pringsewu, <?= date('d F Y') ?></p>
                    <p>Kepala Sekolah</p>
                    <div class="ttd-space"></div>
                    <p class="ttd-name">ANTHONY HENDRO WIJOYO, S.Kom.</p>
                </div>
            </div>

        </div><!-- end surat-card -->

    </div><!-- end content -->
</div><!-- end main -->

<script>
function toggleSidebar() {
    document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>