<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller {

	public function __construct(){
        parent::__construct();
        check_login_user();
        $this->load->model('common_model');
    }

    
    public function index(){
        $data = array();
        $data['page_title'] = 'Dashboard';
        $data['count'] = $this->common_model->get_user_total();
        $data['totalorder'] = $this->common_model->totalorderlist();
        $data['totalproduct'] = $this->common_model->totalproduct();
        $data['totaluser'] = $this->common_model->totaluserid();
      // print_r($data['totalorder']);die;
        $data['main_content'] = $this->load->view('admin/home',$data,TRUE);
        $this->load->view('admin/index',$data);
    }

    public function backup($fileName='db_backup.zip'){
        $this->load->dbutil();
        $backup =$this->dbutil->backup();
        $this->load->helper('file');
        write_file(FCPATH.'/downloads/'.$fileName,$backup);
        $this->load->helper('download');
        force_download($fileName, $backup);
    }
    public function notification ()
    {
        
    }

}