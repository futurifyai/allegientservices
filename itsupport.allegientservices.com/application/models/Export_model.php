<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Export_model extends CI_Model
{

    public function __construct() {
    parent::__construct();
    $this->load->database(); 
    }

    public function export_Query(){
        $response = array();
        $this->db->select('querykey,assigne_name,summary,service_type,status,currentdate');
        $query = $this->db->get('client_tbl');
        $response = $query->result_array();
        return $response;
    }

    public function export_Customer(){
        $response = array();
        $this->db->select('fname,email,customer_no,company_name,company_contact,currentdate');
        $query = $this->db->get('user');
        $response = $query->result_array();
        return $response;

    }

  
      

  
  
}



?>
