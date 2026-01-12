<?php
	session_start();
	if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
		header("Location: login.php");
		exit;
	}
?>
<!DOCTYPE html>
<html lang="en" style="height: 100%;">
<head>
	<title>Sistem Informasi Kenaikan Pangkat & Kenaikan Gaji Berkala</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="bootstrap/bootstrap.min.css">
	<script src="bootstrap/jquery-3.7.1.slim.min.js"></script>
	<script src="bootstrap/bootstrap.bundle.min.js"></script>
</head>
<body style="background-image: url('img/bg_pattern.jpg'); height: 100%;">
	<div class="container" style="background-color: white; min-height: 100%;">
		<br>
		<img src="img/logo.png" class="float-left"style="width: 65px; margin-right: 10px;">
		<h3>Sistem Informasi Kenaikan Pangkat & Kenaikan Gaji Berkala</h3>
		<p>Sekretariat Daerah Kabupaten Pekalongan</p>

		<nav class="navbar navbar-expand-sm bg-light">
			<ul class="navbar-nav">
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="index.php">Pegawai</a>
				</li>
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="kp.php">Kenaikan Pangkat</a>
				</li>
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="kgb.php">Kenaikan Gaji Berkala</a>
				</li>
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="arsip.php">Arsip Pegawai</a>
				</li>
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="admin.php">Admin</a>
				</li>
				<li class="nav-item" style="border: 1px solid #1e7e34; border-radius: 5px; margin-right: 10px;">
					<a class="nav-link" href="logout.php">Logout</a>
				</li>
			</ul>
		</nav>
		<br>

		<?php if (isset($_GET['tambah'])): ?>
			<div class="alert alert-success alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Disimpan
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['ubah'])): ?>
			<div class="alert alert-info alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Diubah
			</div>
		<?php endif; ?>
		<?php if (isset($_GET['hapus'])): ?>
			<div class="alert alert-danger alert-dismissible text-center">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Data Berhasil Dihapus
			</div>
		<?php endif; ?>