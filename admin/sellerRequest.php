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

$result = query("select * from tb_penjual where is_active = '0'");
if( !$result ){
	echo mysqli_error($conn);
}

if(isset($_POST['accept'])){
	requestSeller($_POST['accept'], 1);
	echo "<script>
			alert('Accepted!')
			window.location.href = 'sellerRequest.php'
		</script>";
}

if(isset($_POST['reject'])){
	requestSeller($_POST['reject'], 2);
	echo "<script>
			alert('Rejected!')
			window.location.href = 'sellerRequest.php'
		</script>";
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
			<div class="col-9 mx-auto py-5 table-responsive">
				<div class="h1 ps-5 pb-5">
					Table Seller Request
				</div>
				<table class="table w-75 table-striped table-hover table-bordered align-middle text-center m-auto">
					<thead class="table-dark">
					<tr>
						<th>No</th>
						<th>Action</th>
						<th>Store Picture</th>
						<th>Seller Name</th>
						<th>User ID</th>
						<th>Description</th>
						<th>Created_at</th>
					</tr>
					</thead>
					<tbody>
					<?php $i = 1; ?>
					<?php foreach($result as $row): ?>
						<tr>
						<td><?= $i; ?></td>
						<td>
							 <form action="" method="post" style="display:inline;">
								<button type="submit" class="btn btn-sm btn-success" value="<?= $row['id']; ?>" name="accept">Accept</button>
							</form>
							<form action="" method="post" style="display:inline;" onsubmit="return confirm('Yakin?')">
								<button type="submit" class="btn btn-sm btn-danger" value="<?= $row['id']; ?>" name="reject">Reject</button>
							</form>
						</td>
						<td><img src="../assets/upload/<?= $row['seller_logo']; ?>" width="50" class="rounded-circle" alt="Logo"></td>
						<td><?= $row['seller_name'];?></td>
						<td><?= $row['user_id'];?></td>
						<td class="text-start"><?= $row['description'];?></td>
						<td><?= $row['created_at'];?></td>
						</tr>
						<?php $i++ ?>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
  	</body>
</html>
