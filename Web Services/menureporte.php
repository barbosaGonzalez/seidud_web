<?php
	include('conn.php');

	$valores = "";

	$donde = (string)$_POST['donde'];

	$query = "SELECT DISTINCT $donde FROM registros";
	$result = mysqli_query($conn,$query);
	while ($fila = mysqli_fetch_array($result))
		$valores .= $fila[0].",";
	
	//return $valores;
	echo $valores;

	mysqli_close($conn);
?>