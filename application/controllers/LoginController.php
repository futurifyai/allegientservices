<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LoginController extends CI_Controller
{
     public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->model('Admin_model');
	}
	
    public function index()
    {
        $data['title'] = 'Allegient Unified Technology - Complete IT Infrastructure Services';
        $data['keywords'] = 'best IT companies, Delhi, India, Allegient, Unified Technology, IT infrastructure services, advanced solutions, consulting services';
        $data['description'] = 'Allegient Unified Technology is a leading IT infrastructure services company providing advanced solutions and consulting services.';
        $data['canonical'] = 'https://www.allegientservices.com';
        $data['menu'] = '';

        $this->load->view('admin/login', $data);
    }
    // Start Customers
    //  public function customers()
    // {
    //     $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
    //     $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
    //     $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
    //     $data['canonical'] = 'https://www.allegientservices.com/customers';
    //     $data['menu'] = '';
    //     $this->load->view('pages/customers', $data);
    // }
    public function userlogin(){
                $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
                $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
                // Run validation
                if ($this->form_validation->run() == FALSE) {
                    // print_r('test1');die;
                    $this->load->view('admin/login');
                    // redirect('admin');
                } else {
                    // print_r('test2');die;
                    $email = $this->input->post('email');
                    $password = $this->input->post('password');
                    // print_r($email);die;
			        $user = $this->Admin_model->LoginUser($email, $password);
                    if ($user) {
                        $this->session->set_userdata('admin_logged_in', true);
                        $this->session->set_userdata('user_id', $user['id']);
                        $this->session->set_userdata('user_email', $user['email']);
                        $this->load->view('admin/index');
                    } else {
                        $this->session->set_flashdata('error', 'Invalid email or password!');
                        redirect('admin');
                    }
                }
    }

    public function logout(){
        $this->session->unset_userdata('admin_logged_in');
        $this->session->unset_userdata('user_id'); 
        $this->session->unset_userdata('user_email'); 
        $this->session->sess_destroy();
        redirect('admin'); 
    
    }
}

