<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LoginController extends CI_Controller
{


    public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->model('Admin_model');
        $this->load->library('session');

		
	}

    // <--------------------------------------------------Start Admin Login -------------------------------------------------------->

    public function index(){
        $data['Login'] = "login";
        $this->load->view('admin/login', $data);
    }


      // Login Function
      public function userlogin() {
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            $this->load->view('admin/login');
        } else {

            $email = $this->input->post('email');
            $password = $this->input->post('password');
            // $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            
            $user = $this->Admin_model->LoginUser($email);
            // print_r($user['password']);die; 
            if ($user && password_verify($password, $user['password'])) { 
                //  print_r($user['id']);die; 
                $this->session->set_userdata([
                    'logged_in' => true,
                    'user_id' => $user['id'],
                    'user_type' => $user['type'],
                    'user_name' => $user['name'],
                    'user_email' => $user['email'],
                ]);
               
                redirect('BaseController'); 
            } else {
                // print_r('test');die;
                $this->session->set_flashdata('error', 'Invalid email or password!');
                $this->load->view('admin/login');
            }
        }
    }




    public function valid_password($password) {
        if (!preg_match('/[a-z]/', $password)) {
            $this->form_validation->set_message('valid_password', 'The {field} must contain at least one lowercase letter.');
            return FALSE;
        }

        // if (!preg_match('/[A-Z]/', $password)) {
        //     $this->form_validation->set_message('valid_password', 'The {field} must contain at least one uppercase letter.');
        //     return FALSE;
        // }

        if (!preg_match('/[0-9]/', $password)) {
            $this->form_validation->set_message('valid_password', 'The {field} must contain at least one number.');
            return FALSE;
        }

        if (!preg_match('/[\W_]/', $password)) {
            $this->form_validation->set_message('valid_password', 'The {field} must contain at least one special character.');
            return FALSE;
        }

        return TRUE;
    }

    public function logout(){
    $this->session->unset_userdata('logged_in');
    $this->session->unset_userdata('user_id'); 
    $this->session->unset_userdata('user_email'); 
    $this->session->unset_userdata('user_image'); 
    $this->session->sess_destroy();
    redirect('admin'); 


    }


    // public function forget(){
    //     $data['forget'] = "forget";
    //     $this->load->view('admin/forget', $data);
    // }



    // <--------------------------------------------------------- End Admin Login --------------------------------------------------------->
}





