<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Subcategory extends CI_Controller {
	
	public function __construct()
	{
		 parent::__construct();
	   check_login_user();
       $this->load->model('common_model');
       $this->load->model('login_model');
	}
	public function index()
    {
        $data['subcategory'] = $this->common_model->get_all_subcategory();
		
       // $data['country'] = $this->common_model->select('country');
        $data['count'] = $this->common_model->get_user_totals();
        $data['main_content'] = $this->load->view('admin/subcategory', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
	
	//-- add new user by admin
    public function add_subcategory()
    {   
	  
        $data = array();
        //$data['page_title'] = 'User';
        $data['country'] = $this->common_model->select('country');
        $data['power'] = $this->common_model->get_all_power('user_power');
        
        if ($_POST) {

            $data = array(
                'Cat_id' => $_POST['cat_id'],
				'Subcat_name' => $_POST['subcat'],
                'Status' => 1,
                'Date' =>date("y-m-d H:i:s"),
            );

            $data = $this->security->xss_clean($data);
            
            //-- check duplicate email
            //$email = $this->common_model->check_email($_POST['email']);

            if (empty($email)) {
                $user_id = $this->common_model->insert($data, 'subcategory');
            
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
                $this->session->set_flashdata('msg', 'subcategory added Successfully');
                redirect(base_url('admin/subcategory'));
            } else {
                $this->session->set_flashdata('error_msg', 'Email already exist, try another email');
                redirect(base_url('admin/subcategory/add_subcategory'));
            }
            
        }
		 $data['category'] = $this->db->get('category')->result_array();
		$data['main_content'] = $this->load->view('admin/add_subcategory', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
	//-- update subcategory info
	public function update($id)
    {
        if ($_POST) {

           $data = array(
                'Cat_id' => $_POST['cat_id'],
				'Subcat_name' => $_POST['subcat'],
                'Status' => 1,
                'Date' =>date("y-m-d H:i:s"),
            );
            $data = $this->security->xss_clean($data);

            $powers = $this->input->post('role_action');
            if (!empty($powers)) {
                $this->common_model->delete_user_role($id, 'subcategory');
                foreach ($powers as $value) {
                   $role_data = array(
                        'user_id' => $id,
                        'action' => $value
                    ); 
                   $role_data = $this->security->xss_clean($role_data);
                   $this->common_model->insert($role_data, 'subcategory');
                }
            }

            $this->common_model->edit_option($data, $id, 'subcategory');
            $this->session->set_flashdata('msg', 'Information Updated Successfully');
            redirect(base_url('admin/subcategory'));

        }
        $data['category'] = $this->db->get('category')->result_array();
        $data['subcategory'] = $this->common_model->get_single_user_infos($id);
        $data['user_role'] = $this->common_model->get_user_roles($id);
       // $data['power'] = $this->common_model->select('user_power');
        //$data['country'] = $this->common_model->select('country');
        $data['main_content'] = $this->load->view('admin/edit_subcategory',$data, TRUE);
        $this->load->view('admin/index', $data);
        
    }
	   //-- delete subcategory
	  public function delete($id)
    {
        $this->common_model->delete($id,'subcategory'); 
        $this->session->set_flashdata('msg', 'subcategory deleted Successfully');
        redirect(base_url('admin/subcategory'));
    }
	 //-- active subcategory
    public function active($id) 
    {
        $data = array(
            'status' => 1
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'subcategory');
        $this->session->set_flashdata('msg', 'subcategory active Successfully');
        redirect(base_url('admin/subcategory'));
    }
	
	//-- deactive subcategory
    public function deactive($id) 
    {
        $data = array(
            'status' => 0
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'subcategory');
        $this->session->set_flashdata('msg', 'subcategory deactive Successfully');
        redirect(base_url('admin/subcategory'));
    }
	
}

?>