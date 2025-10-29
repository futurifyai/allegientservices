
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct(){
       parent::__construct();
       check_login_user();
       $this->load->model('common_model');
       $this->load->model('login_model');
    }
    public function index()
	{
        $data['user_list'] = $this->common_model->get_all_user();
		$data['count'] = $this->common_model->get_user_totallist();
        $data['main_content'] = $this->load->view('admin/userlist',$data, TRUE);
        $this->load->view('admin/index',$data);
    }
    public function view_userDetails()
	{
		$id=$this->uri->segment(4);
		$data= array();
	    $data['user_details'] = $this->common_model->user_notification($id);
		$data['order_details'] = $this->common_model->user_order_notification($id);
		$data['main_content'] = $this->load->view('admin/view_userDetails', $data, TRUE);
	    $user= $this->common_model->user_seen_Notifi($id);
        $this->load->view('admin/index',$data);
	}
	 //-- active user
    public function active($id) 
    {
        $data = array(
            'Status' => 1
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'popupform');
        $this->session->set_flashdata('msg', 'user active Successfully');
        redirect(base_url('admin/user'));
    }
	
	//-- deactive user
    public function deactive($id) 
    {
        $data = array(
            'status' => 0
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'popupform');
        $this->session->set_flashdata('msg', 'user deactive Successfully');
        redirect(base_url('admin/user'));
    }
}