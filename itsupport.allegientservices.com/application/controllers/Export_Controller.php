<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Export_Controller extends CI_Controller
{


    public function __construct()
	{
		parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('LoginController'); 
        }
        
		$this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->model('Admin_model');
        $this->load->model('Export_model');
        // $this->load->library('session');
        
		
	}

    public function export_Query_data(){

        $filename = 'queryData_'.date('Ymd').'.csv'; 
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$filename"); 
        header("Content-Type: application/csv; ");
        
        $query = $this->Export_model->export_Query();
        $file 	= fopen('php://output', 'w');
        $header = array('CUSTOMER QUERY KEY','ASSIGNE PERSON NAME','SUMMARY','SERVICE TYPE','STATUS','CURRENT DATE');
        fputcsv($file, $header);
        foreach ($query as $key => $line){ 
            fputcsv($file,$line); 
        }
        fclose($file); 
        exit; 

    }

    public function export_Customer_data(){

        $filename = 'customerData_'.date('Ymd').'.csv'; 
        header("Content-Description: File Transfer"); 
        header("Content-Disposition: attachment; filename=$filename"); 
        header("Content-Type: application/csv; ");
        
        $query = $this->Export_model->export_Customer();
        $file 	= fopen('php://output', 'w');
        $header = array('CUSTOMER NAME','CUSTOMER EMAIL','CUSTOMER KEY','COMPANY NAME','PHONE','CURRENT DATE');
        fputcsv($file, $header);
        foreach ($query as $key => $line){ 
            fputcsv($file,$line); 
        }
        fclose($file); 
        exit; 

    }

   

}




