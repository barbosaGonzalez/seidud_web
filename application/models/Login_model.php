<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model {
	public function __construct()
	{
		parent::__construct();
		//Do your magic here
	}

	public function login($username, $pass)
	{  //ya es active record
		$this->db->select('id, username, nivel');
		$this->db->where('username',$username);
		$this->db->where('password',$pass);
		$this->db->where('nivel', 0);
		$result = $this->db->get('users');
		//$result = $this->db->query("SELECT id_usuario, nombre, appat, apmat, nick, nivel FROM USUARIOS WHERE nick = '".$username."' AND password = '".$pass."'");
		return $result->result();
	}
}

/* End of file Inicio 3.php */
/* Location: .//C/Users/Edsel/AppData/Local/Temp/fz3temp-2/Inicio 3.php */