<?php
	include('conn.php');

	$tabla = (string)$_POST['tabla'];
	
	$query = "TRUNCATE TABLE $tabla";

	$result = mysqli_query($conn,$query);
	if($result>0)
		echo 1;
	else
		echo 0;
	mysqli_close($conn);
?>