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

    
     public function userlogin() {
        //  print_r('test');die;
        $this->load->library('form_validation');
    
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules(
            'password',
            'Password',
            'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]'
        );
    
        if ($this->form_validation->run() == FALSE) {
            // Return with field-level validation errors
            $this->load->view('admin/login'); // change if your view path is different
            return;
        }
    
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $user = $this->Admin_model->LoginUser($email);
    
        if ($user && password_verify($password, $user['password'])) {
            $this->session->set_userdata([
                'logged_in' => true,
                'user_id' => $user['id'],
                'user_type' => $user['type'],
                'user_name' => $user['name'],
                'user_email' => $user['email'],
                 'user_image' => $user['image'],
            ]);
            redirect('BaseController');
        } else {
            $data['login_error'] = 'Invalid email or password!';
            $this->load->view('admin/login', $data);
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


    public function forget(){
        $data['forget'] = "forget";
        $this->load->view('admin/forget', $data);
    } 

    public function forget_Psd()
    {
        
        $admin_id = $this->input->post('admin_id');
        if(!$admin_id){
            
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            if ($this->form_validation->run() === FALSE) {
                $errors = [
                    'email'     => form_error('email')
                ];
    
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);
                return;
            }
            
            
            //   print_r('test');die;
            $email = $this->input->post('email');
            $currentDate = date("Y-m-d");
    
    
           if ($this->Admin_model->check_email_exists($email)) {
               
               
              $Adminemail = $this->Admin_model->fetch_exist_email($email);
              $admin_id = $Adminemail['id'];
              
            //   print_r($admin_id);die;
               
                // Update user date (password update is pending OTP verification)
                $this->db->where('email', $email)->update('admin', [
                    'email' => $email,
                    'currentdate' => $currentDate
                ]);
        
                // Generate OTP
                $otp = rand(100000, 999999);
                // Save to session
                $this->session->set_userdata([
                    'otp_email'    => $email,
                    'otp_code'     => $otp,
                    'otp_time'     => time()
                ]);
    
            // Email Configuration
            $config = [
                'protocol'    => 'smtp',
                'smtp_host'   => 'smtp.office365.com',
                'smtp_port'   => 587,
                'smtp_user'   => 'sales@team365.io',
                'smtp_pass'   => 'RtusmA@2050@#@', 
                'smtp_crypto' => 'tls',
                'mailtype'    => 'html',
                'charset'     => 'utf-8',
                'newline'     => "\r\n"
            ];
    
            $this->load->library('email');
            $this->email->initialize($config);
    
            $this->email->from('sales@team365.io', 'CST Support Team');
            $this->email->to($email);
            $this->email->subject('Your OTP Code');
            $this->email->message("Your OTP code is: <strong>$otp</strong>");
    
            if ($this->email->send()) {
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'OTP sent successfully!',
                    // 'redirect_url' => site_url('forget_Admin')
                     'redirect_url' => site_url('forget_Admin/' . $admin_id)
                ]);
                
            } else {
                echo json_encode([
                    'status' => 'error',
                    'errors' => ['email' => 'Failed to send OTP. Please try again.']
                ]);
            }
               
           }else{
               
               echo json_encode([
                    'status' => 'error',
                    'errors' => ['email' => 'Email Do Not Exit. Please try again.']
                ]);
               
           }
       
        }else{
            
              $AdminData = $this->Admin_model->fetch_admin($admin_id);
              $email = $AdminData['email'];
              $currentDate = date("Y-m-d");
              
            //   print_r($admin_id);die;
               
                // Update user date (password update is pending OTP verification)
                $this->db->where('email', $email)->update('admin', [
                    'email' => $email,
                    'currentdate' => $currentDate
                ]);
        
                // Generate OTP
                $otp = rand(100000, 999999);
                // Save to session
                $this->session->set_userdata([
                    'otp_email'    => $email,
                    'otp_code'     => $otp,
                    'otp_time'     => time()
                ]);
    
            // Email Configuration
            $config = [
                'protocol'    => 'smtp',
                'smtp_host'   => 'smtp.office365.com',
                'smtp_port'   => 587,
                'smtp_user'   => 'sales@team365.io',
                'smtp_pass'   => 'RtusmA@2050@#@', 
                'smtp_crypto' => 'tls',
                'mailtype'    => 'html',
                'charset'     => 'utf-8',
                'newline'     => "\r\n"
            ];
    
            $this->load->library('email');
            $this->email->initialize($config);
    
            $this->email->from('sales@team365.io', 'CST Support Team');
            $this->email->to($email);
            $this->email->subject('Your OTP Code');
            $this->email->message("Your OTP code is: <strong>$otp</strong>");
    
            if ($this->email->send()) {
                
                echo json_encode([
                    'status' => 'success',
                    'message' => 'OTP sent successfully!',
                    // 'redirect_url' => site_url('forget_Admin')
                     'redirect_url' => site_url('forget_Admin/' . $admin_id)
                ]);
                
            } else {
                echo json_encode([
                    'status' => 'error',
                    'errors' => ['email' => 'Failed to send OTP. Please try again.']
                ]);
            }
               
           
            
        }
      

       
    }

    public function forget_admin($admin_id){
        
        $data['admin_id'] = $admin_id;
        $data['forgetAdmin'] = "Forget Otp";
        $this->load->view('admin/otp_page', $data);
 
    }

   

    public function verify_otp_Admin()
    {
        // print_r('test');die;
        $otp_input = $this->input->post('otp');
        $session_otp    = $this->session->userdata('otp_code');
        $session_email  = $this->session->userdata('otp_email');
        $otp_time       = $this->session->userdata('otp_time');
        $currentDate    = date("Y-m-d");

        if (!$session_otp || !$session_email || !$otp_time) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Session expired or invalid access.'
            ]);
            return;
        }

        if (time() - $otp_time > 300) {
            echo json_encode([
                'status' => 'error',
                'message' => 'OTP expired. Please try again.'
            ]);
            return;
        }

        if ($otp_input != $session_otp) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Incorrect OTP.'
            ]);
            return;
        }

        $data = array(
            'admin_email_otp' => $otp_input,
            'otpTime'        => date("Y-m-d H:i:s", $otp_time),
            'currentdate'    => $currentDate
        );

        $result = $this->Admin_model->otp_save_admin($session_email, $data);
        // print_r($result);die;

        if ($result) {
            $this->session->unset_userdata('otp_email');
            $this->session->unset_userdata('otp_code');
            $this->session->unset_userdata('otp_time');

            echo json_encode([
                'status' => 'success',
                'message' => 'Your Email Verify successfully!',
                // 'redirect_url' => site_url('create_password')
                'redirect_url' => site_url('create_psd_page/' . $result)
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email Verify failed.'
            ]);
        }
       
    }

    public function create_psd_page($admin_id)
    {
        // print_r($admin_id);die;
        $data['admin_id'] = $admin_id;
        $data['forgetOtp'] = "Welcome To Create Password Page";
        $this->load->view('admin/adminPassword_page', $data);
    }

    public function admin_Password_Save()
    {
        $this->form_validation->set_rules(
            'password',
            'Create Password',
            'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]'
        );
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() === FALSE) {
            $errors = [
                'password'  => form_error('password'),
                'cpassword' => form_error('cpassword')
            ];

            echo json_encode([
                'status' => 'error',
                'errors' => $errors
            ]);
            return;
        }

        $admin = $this->input->post('admin_id');
        $password = $this->input->post('password');
        // print_r($admin);die;
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $currentDate = date("Y-m-d");



        $update = $this->db->where('id', $admin)->update('admin', [
            'password' => $hashed_password,
            'currentdate' => $currentDate
        ]);

        if ($update) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Password changed successfully!',
                'redirect_url' => site_url('admin')
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'errors' => ['password' => 'Failed to change password. Please try again.']
            ]);
        }
    }


    


    // <--------------------------------------------------------- End Admin Login --------------------------------------------------------->
}





