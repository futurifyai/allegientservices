<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Category extends CI_Controller {
	
	public function __construct()
	{
		 parent::__construct();
	   check_login_user();
       $this->load->model('common_model');
       $this->load->model('login_model');
	}
	public function index()
    {
        $data['category'] = $this->common_model->get_all_category();
		
       // $data['country'] = $this->common_model->select('country');
        $data['count'] = $this->common_model->get_user_total();
        $data['main_content'] = $this->load->view('admin/category', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
	
	//-- add new user by admin
    public function add()
    {   
	  
        $data = array();
        $data['page_title'] = 'User';
        $data['country'] = $this->common_model->select('country');
        $data['power'] = $this->common_model->get_all_power('user_power');
        
        if ($_POST) {

            $data = array(
                'Cat_Name' => $_POST['catname'],
                'Status' => 1,
                'Date' =>date("Y-m-d H:i:s"),
            );

            $data = $this->security->xss_clean($data);
            
            //-- check duplicate email
            //$email = $this->common_model->check_email($_POST['email']);

            if (empty($email)) {
                $user_id = $this->common_model->insert($data, 'category');
            
                if ($this->input->post('role') == "user") {
                    $actions = $this->input->post('role_action');
                    foreach ($actions as $value) {
                        $role_data = array(
                            'user_id' => $user_id,
                            'action' => $value
                        ); 
                       $role_data = $this->security->xss_clean($role_data);
                       $this->common_model->insert($role_data, 'user_role');
                    }
                }
                $this->session->set_flashdata('msg', 'Category added Successfully');
                redirect(base_url('admin/category'));
            } else {
                $this->session->set_flashdata('error_msg', 'Email already exist, try another email');
                redirect(base_url('admin/category/add'));
            }
            
        }
		$data['main_content'] = $this->load->view('admin/add', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
	//-- update category info
	public function update($id)
    {
        if ($_POST) {

            $data = array(
                'Cat_Name' => $_POST['catname'],
                'Status' => 1,
                'Date' =>date("Y-m-d H:i:s"),
            );
            $data = $this->security->xss_clean($data);

            $powers = $this->input->post('role_action');
            if (!empty($powers)) {
                $this->common_model->delete_user_role($id, 'category');
                foreach ($powers as $value) {
                   $role_data = array(
                        'user_id' => $id,
                        'action' => $value
                    ); 
                   $role_data = $this->security->xss_clean($role_data);
                   $this->common_model->insert($role_data, 'category');
                }
            }

            $this->common_model->edit_option($data, $id, 'category');
            $this->session->set_flashdata('msg', 'Information Updated Successfully');
            redirect(base_url('admin/category'));

        }

        $data['category'] = $this->common_model->get_single_user_info($id);
        $data['user_role'] = $this->common_model->get_user_role($id);
       // $data['power'] = $this->common_model->select('user_power');
        //$data['country'] = $this->common_model->select('country');
        $data['main_content'] = $this->load->view('admin/edit_category',$data, TRUE);
        $this->load->view('admin/index', $data);
        
    }
       //-- delete category
	  public function delete($id)
    {
        $this->common_model->delete($id,'category'); 
        $this->session->set_flashdata('msg', 'Category deleted Successfully');
        redirect(base_url('admin/category'));
    }
	
    //-- active category
    public function active($id) 
    {
        $data = array(
            'status' => 1
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'category');
        $this->session->set_flashdata('msg', 'Category active Successfully');
        redirect(base_url('admin/category'));
    }
	
	//-- deactive category
    public function deactive($id) 
    {
        $data = array(
            'status' => 0
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'category');
        $this->session->set_flashdata('msg', 'Category deactive Successfully');
        redirect(base_url('admin/category'));
    }
     
}

?>