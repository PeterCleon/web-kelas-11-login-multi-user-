<?php
require '../function.php';

if(isset($_SESSION['login'])){
	header( 'location: loginUser.php');
	exit;
}

if(isset($_POST['submit'])){
	if(registrasi($_POST) > 0){
		echo "<script>
				alert('Berhasil membuat akun!')
				window.location.href = 'loginUser.php'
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
					Welcome Adventurer!
				</div>
				<div class="d-flex justify-content-center w-75">
					Create an account to get started
				</div>
				<form action="" class="w-100 d-flex justify-content-center align-items-center flex-column mb-4" method="post">		
					<div class="mt-5 mb-3 w-75">
						<label for="name" class="form-label">Username</label>
						<input type="text" class="form-control" id="name" placeholder="Input your username" name="name">
					</div>
					<div class="mb-3 w-75">
						<label for="email" class="form-label">E-mail</label>
						<input type="text" class="form-control" id="email" placeholder="Input your email" name="email">
					</div>
					<div class="mb-3 w-75">
						<label for="password" class="form-label">Password</label>
						<input type="password" class="form-control" id="password" placeholder="Input your password" name="password">
					</div>
					<div class="mb-3 w-75">
						<label for="password2" class="form-label">Confirm Password</label>
						<input type="password" class="form-control" id="password2" placeholder="Input your password again" name="password2">
					</div>
					<div class="mt-5 w-75">
						<button type="submit" class="btn shadow-sm w-100 btn-primary" name="submit" id="submit">Register</button>
					</div>
				</form>
				<div class="w-75 d-flex justify-content-center">
					Have an account?<a href="loginUser.php" class="ps-1">Sign In!</a>
				</div>
			</div>
      		<div class="col-6 d-flex flex-row align-items-center justify-content-end pe-5">
				<img src="../assets/img/logo.png" width="250px" height="185px" alt="">
        		<span class="h1 fw-bold">Triangle</span>
      		</div>
    	</div>
  	</body>
</html>