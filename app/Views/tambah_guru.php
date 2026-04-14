<!DOCTYPE html>
<html>
<head>

<title>Tambah Guru</title>

<link rel="stylesheet" href="<?= base_url('form-siswa.css') ?>">

</head>

<body>

<!-- NAVBAR -->
<div class="navbar">

<div class="nav-left">

<button class="menu-btn" onclick="toggleSidebar()">☰</button>

<div class="title">
Sistem Presensi Siswa
</div>

</div>

<div class="logo">
<img src="<?= base_url('logo.png') ?>">
</div>

</div>


<div class="main">

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">

<ul>

<li>
<a href="<?= base_url('dashboard') ?>">Dashboard</a>
</li>

<li>
<a href="<?= base_url('siswa/data') ?>">Data Siswa</a>
</li>

<li>
<a href="<?= base_url('guru/data') ?>"><b>Data Guru</b></a>
</li>

<li>
<a href="<?= base_url('guru/tambah') ?>">Tambah Guru</a>
</li>

<li>
<a href="<?= base_url('presensi') ?>">Presensi</a>
</li>

<li> 
<a href="<?= base_url('presensi/riwayat') ?>">Laporan Presensi</a>
</li>

</ul>

</div>


<!-- CONTENT -->
<div class="content">

<div class="container">

<h2>Tambah Data Guru</h2>

<form action="<?= base_url('guru/simpan') ?>" method="post">

<div class="input-group">
<label>ID Guru</label>
<input type="text" name="id_guru" placeholder="Contoh: GR001" required>
</div>

<div class="input-group">
<label>Nama</label>
<input type="text" name="nama" placeholder="Masukkan nama guru" required>
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" placeholder="contoh@email.com" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Minimal 6 karakter" required minlength="6">
</div>

<button type="submit">Simpan Data</button>

</form>

</div>

</div>

</div>


<script>

/* SIDEBAR */
function toggleSidebar(){
const sidebar = document.getElementById("sidebar");
sidebar.classList.toggle("hide");
}

</script>

</body>
</html>