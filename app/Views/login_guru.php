<!DOCTYPE html>
<html>
<head>
<title>Login Guru</title>
</head>

<body>

<h2>Login Guru</h2>

<?php if(session()->getFlashdata('error')){ ?>
<p style="color:red"><?= session()->getFlashdata('error') ?></p>
<?php } ?>

<form method="post" action="<?= base_url('guru/loginProcess') ?>">

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Password</label><br>
<input type="password" name="password" required><br><br>

<button type="submit">Login</button>

</form>

</body>
</html>