<?php 
	$db_name = "u560192251_seidu";
	$mysql_username = "u560192251_seidu";
	$mysql_password = "seidud";
	$server_name = "mysql.hostinger.mx";
	$conn = mysqli_connect($server_name, $mysql_username, $mysql_password,$db_name);
	if (!$conn)
		die('No pudo conectarse: ' . mysql_error());
?>