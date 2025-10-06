<?php
	include('conn.php');

	$localidad = (string)$_POST['Localidad'];
	$municipio = (string)$_POST['Municipio'];
	$estado = (string)$_POST['Estado'];
	$jurisdiccion = intval($_POST['Jurisdiccion']);
	$fecha = (string)$_POST['Fecha'];
	$morbilidad = (string)$_POST['Morbilidad'];
	$croquis = (string)$_POST['Croquis'];
	$densidad = (string)$_POST['Densidad'];
	$infraestructura = (string)$_POST['Infraestructura'];
	$tipo_fenomeno= (string)$_POST['Tipo_fenomeno'];
	$caracteristicas_fenomeno = (string)$_POST['Caracteristicas_fenomeno'];
	$mortalidad1 = (string)$_POST['Mortalidad1'];
	$mortalidad1_cuantos = (string)$_POST['Mortalidad1_cuantos'];
	$mortalidad1_comentarios = (string)$_POST['Mortalidad1_comentarios'];
	$morbilidadEnSalud = (string)$_POST['morbilidadEnSalud'];
	$morbilidad_cuantos = (string)$_POST['morbilidad_cuantos'];
	$morbilidad_comentarios = (string)$_POST['morbilidad_comentarios'];
	$Tipo_infraestructura = (string)$_POST['Tipo_infraestructura'];
	$Sin_Daños = intval($_POST['Sin_Danos']);
	$Funciona = intval($_POST['Funciona']);
	$Destruida = intval($_POST['Destruida']);
	$Medica_danos = (string)$_POST['Medica_danos'];
	$A_medica_lesiones = intval($_POST['A_medica_lesiones']);
	$A_medica_defunciones = intval($_POST['A_medica_defunciones']);
	$Enfermeria_danos = (string)$_POST['Enfermeria_danos'];
	$A_enfermeria_lesiones = intval($_POST['A_enfermeria_lesiones']);
	$A_enfermeria_defunciones = intval($_POST['A_enfermeria_defunciones']);
	$Personal_danos = (string)$_POST['Personal_danos'];
	$A_personal_lesiones = intval($_POST['A_personal_lesiones']);
	$A_personal_defunciones = intval($_POST['A_personal_defunciones']);
	$agua = (string)$_POST['agua'];
	$alcantarilla = (string)$_POST['alcantarilla'];
	$energia = (string)$_POST['energia'];
	$comunicacion = (string)$_POST['comunicacion'];
	$Higiene_vivienda = (string)$_POST['Higiene_vivienda'];
	$viviendas_afectadas = (string)$_POST['viviendas_afectadas'];

	$recomendaciones = (string)$_POST['recomendaciones'];
	$evaluador = (string)$_POST['evaluador'];
	$autoridad = (string)$_POST['autoridad'];
	$ueyd = (string)$_POST['ueyd'];
	
	$query = "INSERT INTO registros (localidad, municipio, estado, jurisdiccion, fecha , morbilidad, croquis, densidad, infraestructura, tipo_fenomeno, caracteristicas_fenomeno, mortalidad1, mortalidad1_cuantos, mortalidad1_comentarios, morbilidadEnSalud, morbilidad_cuantos, morbilidad_comentarios, Tipo_infraestructura, Sin_Daños, Funciona, Destruida, A_medica_daños, A_medica_lesiones, A_medica_defunciones, A_enfermeria_daños, A_enfermeria_lesiones, A_enfermeria_defunciones, A_personal_daños, A_personal_lesiones, A_personal_defunciones, agua, alcantarilla, energia, comunicacion, Higiene_vivienda, viviendas_afectadas, recomendaciones, evaluador, autoridad, ueyd) VALUES ('$localidad','$municipio', '$estado', $jurisdiccion, '$fecha', '$morbilidad', '$croquis', '$densidad', '$infraestructura','$tipo_fenomeno','$caracteristicas_fenomeno','$mortalidad1','$mortalidad1_cuantos', '$mortalidad1_comentarios', '$morbilidadEnSalud', '$morbilidad_cuantos', '$morbilidad_comentarios', '$Tipo_infraestructura', '$Sin_Daños', '$Funciona', '$Destruida', '$Medica_danos', '$A_medica_lesiones', '$A_medica_defunciones', '$Enfermeria_danos', '$A_enfermeria_lesiones', '$A_enfermeria_defunciones', '$Personal_danos', '$A_personal_lesiones', '$A_personal_defunciones', '$agua', '$alcantarilla', '$energia', '$comunicacion', '$Higiene_vivienda', '$viviendas_afectadas', '$recomendaciones', '$evaluador', '$autoridad', '$ueyd')";
	$result = mysqli_query($conn,$query);
	if($result>0)
		echo 1;
	else
		echo 0;
	mysqli_close($conn);
?>