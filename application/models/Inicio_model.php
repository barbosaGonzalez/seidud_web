<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inicio_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	/*public function contenedora($id_ubicacion, $fecha,$morbilidad, $densidad,$infraestructuratipo,$caracteristica,$tipo,$tipo_infra,$problemas,$red_agua,$red_alcantirillado,$red_energia,$comunicacion,$deterioro_vivienda,$afectadas,$comentarios_terminar,$evaluador,$autoridad,$ueyd,$id_morbilidad_mortalidad,$id_areas)
	{
		if($problemas==1)
		{
			$this->db->insert('contenedora', array(
				'Ubicacion' => $id_ubicacion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Densidad' => $densidad,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "1",
				'Funciona' => "0",
				'Destruida' => "0",
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd,
				'morbilidad_mortalidad' => $id_morbilidad_mortalidad,
				'afectacion_areas' => $id_areas
			));
		}
		else if($problemas==2)
		{
			$this->db->insert('contenedora', array(
				'Ubicacion' => $id_ubicacion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Densidad' => $densidad,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "0",
				'Funciona' => "1",
				'Destruida' => "0",
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd,
				'morbilidad_mortalidad' => $id_morbilidad_mortalidad,
				'afectacion_areas' => $id_areas
			));
		}
		else if($problemas==3)
		{
			$this->db->insert('contenedora', array(
				'Ubicacion' => $id_ubicacion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Densidad' => $densidad,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "0",
				'Funciona' => "0",
				'Destruida' => "1",
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd,
				'morbilidad_mortalidad' => $id_morbilidad_mortalidad,
				'afectacion_areas' => $id_areas
			));
		}
		return $this->db->insert_id();
	}

	public function ubicacion($municipio,$estado,$jurisdiccion,$croquis)
	{
		$this->db->insert('ubicacion', array(
			'estado' => $estado,
			'municipio' => $municipio,
			'jurisdiccion' => $jurisdiccion,
			'croquis' => $croquis
		));
		return $this->db->insert_id();
	}

	public function morbilidad($existe_mort,$cuan_morta,$comentario_mort,$existe_morb,$cuan_morbi,$comentario_morb)
	{
		$this->db->insert('morbilidad_mortalidad', array(
			'mortalidad1' => $existe_mort,
			'mortalidad1_cuantos' => $cuan_morta,
			'mortalidad1_comentarios' => $comentario_mort,
			'morbilidadEnSalud' => $existe_morb,
			'morbilidad_cuantos' => $cuan_morbi,
			'morbilidad_comentarios' => $comentario_morb
		));
		return $this->db->insert_id();
	}

	public function afectacion($existe_danos_medica,$cuantos_lesionados_medica, $cuantos_defunciones_medica,$existe_danos_enfermeria,$cuantos_lesionados_enfermeria, $cuantos_defunciones_enfermeria,$existe_danos_personal,$cuantos_lesionados_personal,$cuantos_defunciones_personal)
	{
		$this->db->insert('afectacion_areas', array(
			'A_medica_daños' => $existe_danos_medica,
			'A_medica_lesiones' => $cuantos_lesionados_medica,
			'A_medica_defunciones' => $cuantos_defunciones_medica,
			'A_enfermeria_daños' => $existe_danos_enfermeria,
			'A_enfermeria_lesiones' => $cuantos_lesionados_enfermeria,
			'A_enfermeria_defunciones' => $cuantos_defunciones_enfermeria,
			'A_personal_daños' => $existe_danos_personal,
			'A_personal_lesiones' => $cuantos_lesionados_personal,
			'A_personal_defunciones' => $cuantos_defunciones_personal
		));
		return $this->db->insert_id();
	}*/
	public function contenedora($centro,$municipio,$estado,$jurisdiccion,$fecha,$morbilidad,$densidad,$croquis,$infraestructuratipo,$caracteristica,$tipo,$existe_mort,$cuan_morta,$comentario_mort,$existe_morb,$cuan_morbi,$comentario_morb,$tipo_infra,$problemas,$existe_danos_medica,$cuantos_lesionados_medica,$cuantos_defunciones_medica,$existe_danos_enfermeria,$cuantos_lesionados_enfermeria,$cuantos_defunciones_enfermeria,$existe_danos_personal,$cuantos_lesionados_personal,$cuantos_defunciones_personal,$red_agua,$red_alcantirillado,$red_energia,$comunicacion,$deterioro_vivienda,$afectadas,$comentarios_terminar,$evaluador,$autoridad,$ueyd)
	{
		if($problemas==1)
		{
			$this->db->insert('registros', array(
				'Localidad' => $centro,
				'Municipio' => $municipio,
				'Estado' => $estado,
				'Jurisdiccion' => $jurisdiccion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Croquis' => $croquis,
				'Densidad' => $densidad,
				'mortalidad1' => $existe_mort,
				'mortalidad1_cuantos' => $cuan_morta,
				'mortalidad1_comentarios' => $comentario_mort,
				'morbilidadEnSalud' => $existe_morb,
				'morbilidad_cuantos' => $cuan_morbi,
				'morbilidad_comentarios' => $comentario_morb,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "1",
				'Funciona' => "0",
				'Destruida' => "0",
				'A_medica_daños' => $existe_danos_medica,
				'A_medica_lesiones' => $cuantos_lesionados_medica,
				'A_medica_defunciones' => $cuantos_defunciones_medica,
				'A_enfermeria_daños' => $existe_danos_enfermeria,
				'A_enfermeria_lesiones' => $cuantos_lesionados_enfermeria,
				'A_enfermeria_defunciones' => $cuantos_defunciones_enfermeria,
				'A_personal_daños' => $existe_danos_personal,
				'A_personal_lesiones' => $cuantos_lesionados_personal,
				'A_personal_defunciones' => $cuantos_defunciones_personal,
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd
			));
		}
		else if($problemas==2)
		{
			$this->db->insert('registros', array(
				'Localidad' => $centro,
				'Municipio' => $municipio,
				'Estado' => $estado,
				'Jurisdiccion' => $jurisdiccion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Croquis' => $croquis,
				'Densidad' => $densidad,
				'mortalidad1' => $existe_mort,
				'mortalidad1_cuantos' => $cuan_morta,
				'mortalidad1_comentarios' => $comentario_mort,
				'morbilidadEnSalud' => $existe_morb,
				'morbilidad_cuantos' => $cuan_morbi,
				'morbilidad_comentarios' => $comentario_morb,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "0",
				'Funciona' => "1",
				'Destruida' => "0",
				'A_medica_daños' => $existe_danos_medica,
				'A_medica_lesiones' => $cuantos_lesionados_medica,
				'A_medica_defunciones' => $cuantos_defunciones_medica,
				'A_enfermeria_daños' => $existe_danos_enfermeria,
				'A_enfermeria_lesiones' => $cuantos_lesionados_enfermeria,
				'A_enfermeria_defunciones' => $cuantos_defunciones_enfermeria,
				'A_personal_daños' => $existe_danos_personal,
				'A_personal_lesiones' => $cuantos_lesionados_personal,
				'A_personal_defunciones' => $cuantos_defunciones_personal,
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd
			));
		}
		else if($problemas==3)
		{
			$this->db->insert('registros', array(
				'Localidad' => $centro,
				'Municipio' => $municipio,
				'Estado' => $estado,
				'Jurisdiccion' => $jurisdiccion,
				'Fecha' => $fecha,
				'Morbilidad' => $morbilidad,
				'Croquis' => $croquis,
				'Densidad' => $densidad,
				'mortalidad1' => $existe_mort,
				'mortalidad1_cuantos' => $cuan_morta,
				'mortalidad1_comentarios' => $comentario_mort,
				'morbilidadEnSalud' => $existe_morb,
				'morbilidad_cuantos' => $cuan_morbi,
				'morbilidad_comentarios' => $comentario_morb,
				'Infraestructura' => $infraestructuratipo,
				'Tipo_fenomeno' => $tipo,
				'Caracteristicas_fenomeno' => $caracteristica,
				'Tipo_infraestructura' => $tipo_infra,
				'Sin_daños' => "0",
				'Funciona' => "0",
				'Destruida' => "1",
				'A_medica_daños' => $existe_danos_medica,
				'A_medica_lesiones' => $cuantos_lesionados_medica,
				'A_medica_defunciones' => $cuantos_defunciones_medica,
				'A_enfermeria_daños' => $existe_danos_enfermeria,
				'A_enfermeria_lesiones' => $cuantos_lesionados_enfermeria,
				'A_enfermeria_defunciones' => $cuantos_defunciones_enfermeria,
				'A_personal_daños' => $existe_danos_personal,
				'A_personal_lesiones' => $cuantos_lesionados_personal,
				'A_personal_defunciones' => $cuantos_defunciones_personal,
				'Agua' => $red_agua,
				'Alcantarilla' => $red_alcantirillado,
				'Energia' => $red_energia,
				'Comunicacion' => $comunicacion,
				'Higiene_vivienda' => $deterioro_vivienda,
				'Viviendas_afectadas' => $afectadas,
				'Recomendaciones' => $comentarios_terminar,
				'Evaluador' => $evaluador,
				'Autoridad' => $autoridad,
				'ueyd' => $ueyd
			));
		}
		return $this->db->insert_id();
	}
}

/* End of file Inicio 3.php */
/* Location: .//C/Users/Edsel/AppData/Local/Temp/fz3temp-2/Inicio 3.php */