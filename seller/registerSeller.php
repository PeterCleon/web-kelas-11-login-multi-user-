<?php
require '../function.php';

if(!isset($_SESSION['login'])){
	header( 'location: ../auth/loginUser.php');
	exit;
}

$user_id = $_SESSION['user_id'];
$check_seller = query( "SELECT * FROM tb_penjual WHERE user_id = '$user_id'");
if(count($check_seller) > 0) {
    header('location: ../buyer/dashboard.php');
    exit;
}

if(isset($_POST['submit'])){
	if(registrasiSeller($_POST) > 0){
		echo "<script>
				alert('Berhasil membuat akun seller!')
				window.location.href = '../buyer/dashboard.php'
			</script>";
	}else{
		echo mysqli_error($conn);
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
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous" defer></script>
  	</head>
  	<body class="mx-5 mt-3 min-vh-100">
   		<div class="d-flex flex-row justify-content-center align-items-center min-vh-100">
			<div class="col-4 shadow rounded d-flex justify-content-center align-items-center flex-column py-5">
				<div class="w-75 fw-bold h2">
					Register as a Seller!
				</div>
				<div class="d-flex justify-content-center w-75">
					Create your seller account
				</div>
				<form action="" class="w-100 d-flex justify-content-center align-items-center flex-column mb-4" method="post" enctype="multipart/form-data">		
					<div class="mt-5 mb-3 w-75">
						<label for="name" class="form-label">Seller Name</label>
						<input type="text" class="form-control" id="name" placeholder="Input your seller name" name="name">
					</div>
					<div class="mb-3 w-75">
						<label for="image" class="form-label">Logo</label>
						<input type="file" class="form-control" id="image" name="image">
					</div>
					<div class="mb-3 w-75" style="height: 150px;">
						<label for="desc" class="form-label">Seller Description</label>
						<textarea id="desc" name="desc" class="form-control" rows="5" placeholder="Input your seller description"></textarea>
					</div>
					<div class="mt-5 w-75">
						<button type="submit" class="btn shadow-sm w-100 btn-primary" name="submit" id="submit">Register</button>
					</div>
				</form>
				<div class="w-75 d-flex justify-content-center">
					Have an account?<a href="loginUser.php" class="ps-1">Sign In!</a>
				</div>
			</div>
    	</div>
  	</body>
</html>