<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller {
public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('login');
		$this->load->view('includes/footer');
	}

	public function verificar()
	{
 		$username = $this->input->post('usuario');
 		$pass = $this->input->post('password');
		//echo $username." ; ".$pass;
		$user = $this->login->login($username, $pass);
		$num_user = count($user);
		$this->user = $user;
		//echo json_encode(array('user' => $num_user));
		if($num_user==1)
		{
			$id=$user[0]->id;
			$usuario = $user[0]->username;
			$nivel = $user[0]->nivel;
			$userdata=array(
				"idUser"=>$id, 
				"nivel"=> $nivel, 
				"usuario"=>$usuario
			);
			$this->session->set_userdata( $userdata );
			//header("Location:".base_url()."panel");
			echo json_encode(array('status' => 'OK'));
		}
		elseif ($num_user==0)
			echo json_encode(array('status' => 'NO'));
	}

	public function logout()
	{
		$cookie = array(
			'name'   => 'informacion',
			'value'  => '',
			'expire' => 0
		);
		delete_cookie($cookie);
		$this->session->sess_destroy();
		header("Location:".base_url()."inicio");
	}

}
/* End of file controllername.php */
/* Location: ./application/controllers/controllername.php */