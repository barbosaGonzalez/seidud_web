<?php
	include('conn.php');

	$valores = "";

	$opcion = (string)$_POST['opcion'];
	$username = (string)$_POST['username'];
	$password = (string)$_POST['password'];

	if($opcion == "1")
	{
		$query = "SELECT username FROM users WHERE nivel = 0";
		$result = mysqli_query($conn,$query);
		while ($fila = mysqli_fetch_array($result))
		{
			$valores .= $fila[0].",";
		}
	}
	elseif ($opcion == "2")
	{
		# code...
		$query = "SELECT password FROM users WHERE username = '".$username."' and nivel = 0";
		$result = mysqli_query($conn,$query);
		while ($fila = mysqli_fetch_array($result))
			$valores = $fila[0];
	}
	elseif ($opcion == "3")
	{
		# code...
		$query = "UPDATE users SET password='".$password."' WHERE username ='".$username."'";
		$result = mysqli_query($conn,$query);
		/*while ($fila = mysqli_fetch_array($result))
			$valores = $fila[0];*/

		if($result>0)
			$valores = 1;
		else
			$valores = 0;
	}
	
	//return $valores;
	echo $valores;

	mysqli_close($conn);
?>