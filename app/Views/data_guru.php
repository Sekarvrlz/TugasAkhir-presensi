<!DOCTYPE html>
<html>
<head>

<title>Data Guru</title>

<link rel="stylesheet" href="<?= base_url('form-siswa.css') ?>">

</head>

<body>

<div class="navbar">
<div class="nav-left">
<button class="menu-btn" onclick="toggleSidebar()">☰</button>
<div class="title">Sistem Presensi Siswa</div>
</div>
<div class="logo">
<img src="<?= base_url('logo.png') ?>">
</div>
</div>

<div class="main">

<div class="sidebar" id="sidebar">
<ul>
<li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
<li><a href="<?= base_url('guru/data') ?>"><b>Data Guru</b></a></li>
<li><a href="<?= base_url('guru/tambah') ?>">Tambah Guru</a></li>
<li><a href="<?= base_url('siswa/data') ?>">Data Siswa</a></li>
</ul>
</div>

<div class="content">

<div class="table-container">

<div class="header-table">
<h2>Data Guru</h2>

<a href="<?= base_url('guru/tambah') ?>" class="btn-tambah">
Tambah Guru
</a>

</div>

<table>

<thead>
<tr>
<th>No</th>
<th>ID Guru</th>
<th>Nama</th>
<th>Email</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if(!empty($guru)){ $no=1; foreach($guru as $g){ ?>

<tr>
<td><?= $no++ ?></td>
<td><?= $g->id_guru ?></td>
<td><?= $g->nama ?></td>
<td><?= $g->email ?></td>
<td>

<a href="<?= base_url('guru/edit/'.$g->id_guru) ?>" class="btn-edit">
Edit
</a>

<a href="<?= base_url('guru/hapus/'.$g->id_guru) ?>" class="btn-hapus"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>
</tr>

<?php }} else { ?>

<tr>
<td colspan="5">Data guru belum ada</td>
</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

<script>
function toggleSidebar(){
document.getElementById("sidebar").classList.toggle("hide");
}
</script>

</body>
</html>