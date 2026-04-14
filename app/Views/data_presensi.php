<!DOCTYPE html>
<html>
<head>
<title>Data Presensi</title>
<link rel="stylesheet" href="<?= base_url('form-siswa.css') ?>">
</head>
<body>

<div class="navbar">
  <div class="nav-left">
    <button class="menu-btn" onclick="toggleSidebar()">☰</button>
    <div class="title">Sistem Presensi Siswa</div>
  </div>
  <div class="logo">
    <img src="<?= base_url('logo.png') ?>" alt="Logo">
  </div>
</div>

<div class="main">
  <div class="sidebar" id="sidebar">
    <ul>
      <li><a href="<?= base_url('dashboard') ?>">Dashboard</a></li>
      <li><a href="<?= base_url('guru/data') ?>">Data Guru</a></li>
      <li><a href="<?= base_url('guru/tambah') ?>">Tambah Guru</a></li>
      <li><a href="<?= base_url('siswa/data') ?>">Data Siswa</a></li>
      <li><a href="<?= base_url('presensi') ?>"><b>Data Presensi</b></a></li>
    </ul>
  </div>

  <div class="content">
    <div class="table-container">
      <div class="header-table">
        <h2>Data Presensi</h2>
        <a href="<?= base_url('presensi/tambah') ?>" class="btn-tambah">Tambah Presensi</a>
      </div>

      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>Wali Kelas</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($presensi)){ $no=1; foreach($presensi as $p){ ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $p->nama_siswa ?></td>
              <td><?= $p->nama_guru ?></td>
              <td><?= $p->tanggal ?></td>
              <td><?= $p->waktu ?></td>
              <td>
                <?php 
                  $color = match($p->status) {
                    'Hadir' => 'green',
                    'Izin' => 'orange',
                    'Sakit' => 'blue',
                    default => 'red'
                  };
                ?>
                <span style="color:<?= $color ?>;font-weight:bold;"><?= $p->status ?></span>
              </td>
              <td>
                <a href="<?= base_url('presensi/edit/'.$p->id_absensi) ?>" class="btn-edit">Edit</a>
                <a href="<?= base_url('presensi/hapus/'.$p->id_absensi) ?>" 
                   class="btn-hapus" onclick="return confirm('Yakin hapus data?')">Hapus</a>
              </td>
            </tr>
          <?php }} else { ?>
            <tr>
              <td colspan="7">Data presensi belum ada</td>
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