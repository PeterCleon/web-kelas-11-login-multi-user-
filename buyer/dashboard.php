<?php
require '../function.php';

if(!isset($_SESSION['login'])){
	header( 'location: ../auth/loginUser.php');
	exit;
}

if(isset($_POST['mystore'])){
	$user_id = $_SESSION['user_id'];

	$query = "SELECT * FROM tb_penjual WHERE user_id = '$user_id'";
	$result = mysqli_query($conn, $query);

	if (mysqli_num_rows($result) > 0) {
    	$_SESSION['role'] = 'seller';
		header( 'location: ../seller/dashboard.php');
	} else {
	    echo "User belum jadi penjual.";
	    header( 'location: ../seller/registerSeller.php');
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
  	<body class="d-flex align-items-center flex-column">
   		<div class="col-12 shadow d-flex flex-row align-items-center position-fixed">
			<div class="d-flex align-items-center col-4 ps-5">
				<img src="../assets/img/logo.png" width="85px" height="60px" alt="">
				<span class="h2 fw-bold">Triangle</span>
			</div>
			<div class="col-8 d-flex flex-row align-items-center pe-5">
				<div class="col-6 d-flex justify-content-end pe-1">
					<form class="d-flex w-100" role="search">
						<input class="form-control me-2 w-75" type="search" placeholder="Search" aria-label="Search">
						<button class="btn btn-outline-success fs-6 w-25" type="submit">Search</button>
					</form>
				</div>
				<div class="col-2 d-flex justify-content-end pe-1">
					<button class="btn border-0">Home</button>
				</div>
				<div class="col-2 d-flex justify-content-end pe-1">
					<button class="btn border-0">Featured</button>
				</div>
				<div class="col-2 d-flex justify-content-end pe-1 dropdown">
					<button class="btn border-0 dropdown-toggle" type="button" data-bs-toggle="dropdown">Account</button>
					<ul class="dropdown-menu">
						<li><a class="dropdown-item" href="#">Info</a></li>
						<li>
							<form action="" method="POST">
							<button type="submit" class="dropdown-item" name="mystore" id="mystore">
								My Store
							</button>
							</form>
						</li>
						<li><a class="dropdown-item" href="#">Settings</a></li>
						<li><a class="dropdown-item" href="../auth/logout.php">Log Out</a></li>
					</ul>
				</div>
			</div>
		</div>
		<div class="pt-8">
			<img src="../assets/img/banner.png" width="1100px" height="400px" class="shadow rounded" alt="">
		</div>
		<div class="pt-8 col-10 h3">
			Products
		</div>
		<div class="pt-8 d-flex flex-wrap px-5 col-12">
			<?php foreach($mahasiswa as $row): ?>
				<div class="card">
					<div class="card-body">
						<div class="card-img">
							<img src="img/<?= $row['gambar']; ?>" width="50">
						</div>
						<div class="card-title">
							<?= $row['nama'];?>
						</div>
						<div class="card-subtitle mb-2 text-body-secondary">
							<?= $row['price'];?>
						</div>
						<div class="card-text">
							<?= $row['desc'];?>
						</div>
						<a href="#" class="card-link">Buy</a>
						<a href="#" class="card-link">Add to cart</a>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
  	</body>
</html>
