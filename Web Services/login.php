<?php
	include('conn.php');
	$user = $_POST['username'];
	$pswd = $_POST['password'];
	$nivel = $_POST['nivel'];
	//$conn = mysqli_connect("mysql.hostinger.mx","u560192251_seidu","seidud","u560192251_seidu");
	 
	$query = "SELECT * FROM users WHERE username='$user' AND password='$pswd' AND nivel = $nivel";
	$result = mysqli_query($conn,$query);

	if(mysqli_num_rows($result)>0)
		echo 1;
	else
		echo 0;
	mysqli_close($conn);
?>