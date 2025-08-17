<?php
session_start();
require 'function.php';

if(!isset($_SESSION['login'])){
	header( 'location: auth/loginUser.php');
	exit;
}

if($_SESSION['role'] == 'seller' || $_SESSION['role'] == 'buyer'){
	if(isset($_SESSION['login'])){
		header( 'location: buyer/dashboard.php');
		exit;
	}
}
else if($_SESSION['role'] == 'admin'){
	if(isset($_SESSION['login'])){
		header( 'location: admin/dashboard.php');
	exit;
	}
}

?>