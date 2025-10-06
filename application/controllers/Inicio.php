<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Inicio extends CI_Controller {
public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('inicio');
		$this->load->view('includes/footer');
	}

	public function contestar()
	{
		$this->load->view('includes/header');
		if($this->session->has_userdata('usuario'))
			$this->load->view('contestar');
		$this->load->view('includes/footer');
	}

	public function guardar()
	{
		$centro = $this->input->post('centro');
$municipio = $this->input->post('municipio');
$estado = $this->input->post('estado');
$jurisdiccion = $this->input->post('jurisdiccion');
$fecha = $this->input->post('fecha');
$morbilidad = $this->input->post('morbilidad');
$densidad = $this->input->post('densidad');
$croquis = $this->input->post('croquis');
$infraestructuratipo = $this->input->post('infraestructuratipo');
$caracteristica = $this->input->post('caracteristica');
$tipo = $this->input->post('tipo');
$existe_mort = $this->input->post('existe_mort');
$cuan_morta = $this->input->post('cuan_morta');
$comentario_mort = $this->input->post('comentario_mort');
$existe_morb = $this->input->post('existe_morb');
$cuan_morbi = $this->input->post('cuan_morbi');
$comentario_morb = $this->input->post('comentario_morb');
$tipo_infra = $this->input->post('tipo_infra');
$problemas= $this->input->post('problemas');
$existe_danos_medica = $this->input->post('existe_danos_medica');
$cuantos_lesionados_medica = $this->input->post('cuantos_lesionados_medica');
$cuantos_defunciones_medica = $this->input->post('cuantos_defunciones_medica');
$existe_danos_enfermeria = $this->input->post('existe_danos_enfermeria');
$cuantos_lesionados_enfermeria = $this->input->post('cuantos_lesionados_enfermeria');
$cuantos_defunciones_enfermeria = $this->input->post('cuantos_defunciones_enfermeria');
$existe_danos_personal = $this->input->post('existe_danos_personal');
$cuantos_lesionados_personal=$this->input->post('cuantos_lesionados_personal');
$cuantos_defunciones_personal=$this->input->post('cuantos_defunciones_personal');
$red_agua=$this->input->post('red_agua');
$red_alcantirillado=$this->input->post('red_alcantirillado');
$red_energia=$this->input->post('red_energia');
$comunicacion=$this->input->post('comunicacion');
$deterioro_vivienda=$this->input->post('deterioro_vivienda');
$afectadas=$this->input->post('afectadas');
$comentarios_terminar=$this->input->post('comentarios_terminar');
$evaluador=$this->input->post('evaluador');
$autoridad=$this->input->post('autoridad');
$ueyd=$this->input->post('ueyd');

                $id_contenedora = $this->inicio->contenedora($centro,$municipio,$estado,$jurisdiccion,$fecha,$morbilidad,$densidad,$croquis,$infraestructuratipo,$caracteristica,$tipo,$existe_mort,$cuan_morta,$comentario_mort,$existe_morb,$cuan_morbi,$comentario_morb,$tipo_infra,$problemas,$existe_danos_medica,$cuantos_lesionados_medica,$cuantos_defunciones_medica,$existe_danos_enfermeria,$cuantos_lesionados_enfermeria,$cuantos_defunciones_enfermeria,$existe_danos_personal,$cuantos_lesionados_personal,$cuantos_defunciones_personal,$red_agua,$red_alcantirillado,$red_energia,$comunicacion,$deterioro_vivienda,$afectadas,$comentarios_terminar,$evaluador,$autoridad,$ueyd);

                //$todo_junto = $id_ubicacion."-".$fecha."-".$morbilidad."-".$densidad."-".$infraestructuratipo."-".$caracteristica."-".$tipo."-".$tipo_infra."-".$problemas."-".$red_agua."-".$red_alcantirillado."-".$red_energia."-".$comunicacion."-".$deterioro_vivienda."-".$afectadas."-".$comentarios_terminar."-".$evaluador."-".$autoridad."-".$ueyd."-".$id_morbilidad_mortalidad."-".$id_afectacion;

                echo json_encode(array('status' => $id_contenedora));
        	}
        }
/* End of file controllername.php */
/* Location: ./application/controllers/controllername.php */