<?php
session_start();

// Koneksi ke database
$conn = mysqli_connect( "localhost", "root", "", "login_multiuser");

function query($query){
	global $conn;
	$result = mysqli_query($conn, $query);
	$rows = [];
	while ($row = mysqli_fetch_assoc($result)) {
		$rows[] = $row;
	}
	return $rows;
}

function registrasi($data){
	global $conn;
	$name = htmlspecialchars(strtolower($data['name']));
	$email = htmlspecialchars($data['email']);
	$image = 'default.png';
	$is_active = 1;
	$password = htmlspecialchars(mysqli_real_escape_string($conn, $data['password']));
	$password2 = htmlspecialchars(mysqli_real_escape_string($conn, $data['password2']));

	// cek username sudah ada atau belum
	$result = mysqli_query($conn, "select name from tb_users where name = '$name'");
	
	if(mysqli_fetch_assoc($result)){
		echo "<script>alert('Username sudah ada');</script>";
		return false;
	}


	// cek konfirmasi password
	if ($password !== $password2) {
		echo "<script>
				alert('konfirmasi password tidak sesuai!')
			</script>
		";
		return false;
	}

	//enkripsi password
	$password = password_hash($password, PASSWORD_DEFAULT);

	// tambahkan user baru ke database
	mysqli_query($conn, "insert into tb_users (name, email, image, password, is_active) values ('$name', '$email', '$image', '$password', '$is_active')");

	$user_id = mysqli_insert_id($conn);
	var_dump($user_id);
	$address = '-';
	$phone_number = '-';
	mysqli_query($conn, "insert into tb_pembeli (user_id, username, address, phone_number) values ('$user_id', '$name', '$address', '$phone_number')");

	return mysqli_affected_rows($conn);
}

function registrasiSeller($data){
	global $conn;
	$user_id = $_SESSION['user_id'];
	$name = htmlspecialchars(strtolower($data['name']));
	$image = upload();
	if(!$image){
		return false;
	}
	$desc = htmlspecialchars($data['desc']) ?? 'Hello There!';
	$is_active = 0;

	// cek username sudah ada atau belum
	$result = mysqli_query($conn, "select seller_name from tb_penjual where seller_name = '$name'");
	
	if(mysqli_fetch_assoc($result)){
		echo "<script>alert('Nama seller sudah ada');</script>";
		return false;
	}

	// tambahkan user baru ke database
	mysqli_query($conn, "insert into tb_penjual (user_id, seller_name, seller_logo, description, is_active) values ('$user_id', '$name', '$image', '$desc', '$is_active')");

	return mysqli_affected_rows($conn);
}

function requestSeller($data, $is_active){
	global $conn;
    $id = intval($data);
    $status = $is_active;

    if ($status == 2) {
        $query_delete = "DELETE FROM tb_penjual WHERE id = '$id'";
        return mysqli_query($conn, $query_delete);
    }

	$query = "UPDATE tb_penjual SET is_active = $status WHERE id = $id";
    return mysqli_query($conn, $query);
}

function upload(){
	$namaFile = $_FILES['image']['name'];
	$ukuranFile = $_FILES['image']['size'];
	$error = $_FILES['image']['error'];
	$tmpName = $_FILES['image']['tmp_name'];

	// cek apakah tidak ada gambar yang diupload
	if ($error === 4) {
		echo "<script>alert('Pilih gambar terlebih dahulu');</script>";
		return false;
	}

	// cek apakah yang diupload adalah gambar
	$ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
	$ekstensiGambar = explode('.', $namaFile);
	$ekstensiGambar = strtolower(end($ekstensiGambar));
	if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
		echo "<script>alert('Yang diupload bukan gambar');</script>";
		return false;
	}

	// cek jika ukurannya terlalu besar
	if($ukuranFile > 1000000){
		echo "<script>alert('Ukuran gambar terlalu besar');</script>";
		return false;
	}

	// lolos pengecekan, gambar siap diupload
	$namaGambarBaru = uniqid();
	$namaGambarBaru .= '.';
	$namaGambarBaru .= $ekstensiGambar;
	move_uploaded_file($tmpName, '../assets/upload/'.$namaGambarBaru);
	return $namaGambarBaru;
}