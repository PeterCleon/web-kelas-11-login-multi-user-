<?php
require '../function.php';

if(!isset($_SESSION['login'])){
	header( 'location: loginAdmin.php');
	exit;
}

if(isset($_POST['quit'])){
	header( 'location: logOut.php');
	exit;
}

if(isset($_SESSION['role'])){ 
	if($_SESSION['role'] == 'admin'){

	}else{
		header('location: ../buyer/dashboard.php');
		exit;
	}
}
?>

<!DOCTYPE html>
<html lang="en">
  	<head>
    	<meta charset="UTF-8">
    	<meta name="viewport" content="width=device-width, initial-scale=1.0">
    	<title>Document</title>
    	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
		<link rel="stylesheet" href="../assets/css/bootstrap.css">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous" defer></script>
  	</head>
  	<body class="min-vh-100">
   		<div class="col-12 d-flex flex-row min-vh-100">
			<div class="col-3 shadow d-flex flex-column align-items-center min-vh-100">
				<div class="d-flex align-items-center pt-5">
					<img src="../assets/img/logo.png" width="85px" height="60px" alt="">
					<span class="h2 fw-bold">Triangle</span>
				</div>
				<div class="d-flex flex-column align-items-start ps-5">
					<div class="d-flex justify-content-end mt-2">
						<button class="btn border-0" onclick="window.location.href='dashboard.php'">Dashboard</button>
					</div>
					<div class="d-flex justify-content-end mt-2">
						<button class="btn border-0" onclick="window.location.href='products.php'">Products</button>
					</div>
					<div class="d-flex justify-content-end mt-2">
						<button class="btn border-0" onclick="window.location.href='sellerRequest.php'">Seller Request</button>
					</div>
					<div class="d-flex justify-content-end mt-2">
						<button class="btn border-0" onclick="window.location.href='users.php'">Users</button>
					</div>
					<form class="d-flex justify-content-end mt-2" method="POST">
						<button class="btn border-0" name="quit" id="quit">Quit</button>
					</form>
				</div>
			</div>
			<div class="col-9 m-5">
				<table border="1" cellpadding="10" cellspacing="0">
					<tr>
						<th>No</th>
						<th>Aksi</th>
						<th>Gambar</th>
						<th>NRP</th>
						<th>Nama</th>
						<th>Email</th>
						<th>Jurusan</th>
					</tr>
					<?php $i = 1; ?>
					<?php foreach($mahasiswa as $row): ?>
					<tr>
						<td><?= $i; ?></td>
						<td>
							<a href="ubah.php?id=<?= $row['id']; ?>">Ubah</a>
							<a href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('yakin?')">Hapus</a>
						</td>
						<td><img src="img/<?= $row['gambar']; ?>" width="50"></td>
						<td><?= $row['nrp'];?></td>
						<td><?= $row['nama'];?></td>
						<td><?= $row['email'];?></td>
						<td><?= $row['jurusan'];?></td>
					</tr>
					<?php $i++ ?>
					<?php endforeach; ?>
				</table>
			</div>
		</div>
  	</body>
</html>
