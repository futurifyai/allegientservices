<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Order extends CI_Controller {
	
	public function __construct()
	{
		 parent::__construct();
	   check_login_user();
       $this->load->model('common_model');
       $this->load->model('login_model');
	}
	public function index()
    {
        $data['totaluser'] = $this->common_model->totaluserid();
        $data['order_list'] = $this->common_model->get_all_orders();
        $data['totalorder'] = $this->common_model->totalorderlist();
        $data['main_content'] = $this->load->view('admin/order',$data, TRUE);
        $this->load->view('admin/index',$data);
    }
    
    public function get_graph(){
        
        $data = $this->common_model->get_graph_data(date('m'),date('Y'));
        print_r($data[0]);
        
    }
    
     public function view_orderDetails()
	{	
	    $id=$this->uri->segment(4);
		$data= array();
	    $data['order_details'] = $this->common_model->viewOrder_details($id);
		$data['main_content'] = $this->load->view('admin/view_orderDetails', $data, TRUE);
		if(isset($_GET['qr'])){
		    $user= $this->common_model->order_seen_Notifi($id);
		}
        $this->load->view('admin/index', $data);
	
	}
}