<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ui_Controller extends CI_Controller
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
    
    public function index() 
    {
        $data['signup'] = "Welcome To Sign Up";
        $this->load->view('pages/signup', $data);
    }

    public function signup()
    {
        $data['signup'] = "Welcome To Sign Up";
        $this->load->view('pages/signup', $data); 
    }

    public function login()
    {
        $data['login'] = "Welcome To Login";
        $this->load->view('pages/login', $data);
    }


    public function send_otp()
    {
        $this->form_validation->set_rules('comp_name', 'Company Name', 'required');
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[2]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone','Phone','required|regex_match[/^[0-9\-\+\s\(\)]+$/]',
            array(
                'required' => 'The %s field is required.',
                'regex_match' => 'The %s field must contain a valid phone number.'
            )
        );
        $this->form_validation->set_rules('password', 'Create Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $errors = array(
                'comp_name'  => form_error('comp_name'),
                'username'  => form_error('username'),
                'email'     => form_error('email'),
                'phone'  => form_error('phone'),
                'password'  => form_error('password'),
                'cpassword' => form_error('cpassword')
            );

            echo json_encode([
                'status' => 'error',
                'errors' => $errors
            ]);
            return;
        }

        $this->load->library('email');

        $comp_name = $this->input->post('comp_name');
        $username = $this->input->post('username');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $password = $this->input->post('password');
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $cpassword = $this->input->post('cpassword');
        $chashed_password = password_hash($cpassword, PASSWORD_BCRYPT);
        $currentDate = date("Y-m-d");

         // Create Order Number
         $customerId = $this->Admin_model->get_last_user_no();
         $unique_id = $customerId + 1;
         $currentYear = date('Y');
         // $currentDates = date('Ymd');
         $Create_custNumber = "CST/CUST/" . $currentYear ."/". str_pad($unique_id, 3, '0', STR_PAD_LEFT);
            
                

               

            // Check if email already exists
            if ($this->Admin_model->email_exists($email)) {

                $user = $this->Admin_model->get_user_by_email($email);

                if ($user) {
                    if ($user->cust_email_otp != 0) {
                        // Email exists and OTP is not 0
                        echo json_encode([
                            'status' => 'error',
                            'errors' => ['email' => 'Email already exists.']
                        ]);
                        return;
                    } else {
                        $this->db->where('email', $email)->update('user', [
                        'company_name' => $comp_name,
                        'fname' => $username,
                        'email' => $email,
                        'company_contact' => $phone,
                        'password' => $hashed_password,
                        'cpassword' => $chashed_password,
                        'customer_no' => $Create_custNumber,
                        'currentdate'=> $currentDate

                        ]);
                        $this->load->library('email');
                         // Generate OTP
                        $otp = rand(100000, 999999);
                        // Save OTP & Email in Session
                        $this->session->set_userdata('otp_email', $email);
                        $this->session->set_userdata('otp_code', $otp);
                        $this->session->set_userdata('otp_time', time());

                        // Email config
                        $config = [
                            'protocol'  => 'smtp',
                            'smtp_host' => 'smtp.office365.com',
                            'smtp_port' => 587,
                            'smtp_user' => 'sales@team365.io',
                            'smtp_pass' => 'RtusmA@2050@#@',
                            'smtp_crypto' => 'tls',
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                        ];

                        $this->email->initialize($config);
                        $this->email->from('sales@team365.io', 'CST Support Team');
                        $this->email->to($email);
                        $this->email->subject('Your OTP Code');
                        $this->email->message("Your OTP code is: <strong>$otp</strong>");

                        if ($this->email->send()) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'OTP sent successfully!',
                                'redirect_url' => site_url('verify_otp')
                            ]);
                        } else {
                            echo json_encode([
                                'status' => 'error',
                                'errors' => ['email' => 'Failed to send OTP. Please try again.']
                            ]);
                        }

                    }

                } else {

                    $data = array(
                        'company_name' => $comp_name,
                        'fname' => $username,
                        'email' => $email,
                        'company_contact' => $phone,
                        'password' => $hashed_password,
                        'cpassword' => $chashed_password,
                        'customer_no' => $Create_custNumber,
                        'currentdate'=> $currentDate
                        
                    );

                    if ($this->Admin_model->signin_save($data)) {
                        // Generate OTP
                        $this->load->library('email');
                        $otp = rand(100000, 999999);
                        // Save OTP & Email in Session
                        $this->session->set_userdata('otp_email', $email);
                        $this->session->set_userdata('otp_code', $otp);
                        $this->session->set_userdata('otp_time', time());

                        // Email config
                        $config = [
                            'protocol'  => 'smtp',
                            'smtp_host' => 'smtp.office365.com',
                            'smtp_port' => 587,
                            'smtp_user' => 'sales@team365.io',
                            'smtp_pass' => 'RtusmA@2050@#@',
                            'smtp_crypto' => 'tls',
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                        ];

                        $this->email->initialize($config);

                        $this->email->from('sales@team365.io', 'CST Support Team');
                        $this->email->to($email);
                        $this->email->subject('Your OTP Code');
                        $this->email->message("Your OTP code is: <strong>$otp</strong>");

                        if ($this->email->send()) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'OTP sent successfully!',
                                'redirect_url' => site_url('verify_otp')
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
                            'errors' => ['email' => 'Failed to send OTP. Please try again.']
                        ]);

                    }

                
                }

            }else {

                // print_r('test');die;
               
                    $data = array(
                        'company_name' => $comp_name,
                        'fname' => $username,
                        'email' => $email,
                        'company_contact' => $phone,
                        'password' => $hashed_password,
                        'cpassword' => $chashed_password,
                        'customer_no' => $Create_custNumber,
                        'currentdate'=> $currentDate
                    );
                    // print_r($data);die;
                    if ($this->Admin_model->signin_save($data)) {
                        // print_r('test2');die;
                        // Generate OTP
                        $this->load->library('email');
                        $otp = rand(100000, 999999);
                        // Save OTP & Email in Session
                        $this->session->set_userdata('otp_email', $email);
                        $this->session->set_userdata('otp_code', $otp);
                        $this->session->set_userdata('otp_time', time());

                        // Email config
                        $config = [
                            'protocol'  => 'smtp',
                            'smtp_host' => 'smtp.office365.com',
                            'smtp_port' => 587,
                            'smtp_user' => 'sales@team365.io',
                            'smtp_pass' => 'RtusmA@2050@#@',
                            'smtp_crypto' => 'tls',
                            'mailtype'  => 'html',
                            'charset'   => 'utf-8',
                            'newline'   => "\r\n",
                        ];

                        $this->email->initialize($config);

                        $this->email->from('sales@team365.io', 'CST Support Team');
                        $this->email->to($email);
                        $this->email->subject('Your OTP Code');
                        $this->email->message("Your OTP code is: <strong>$otp</strong>");

                        if ($this->email->send()) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'OTP sent successfully!',
                                'redirect_url' => site_url('verify_otp')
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
                            'errors' => ['email' => 'Failed to send OTP. Please try again.']
                        ]);

                    }  
                
            }
        
    }

    public function verify_otp()
    {
        $data['otp'] = "Welcome To Verify OTP ";
        $this->load->view('pages/verify_otp', $data);
    }

    public function verify_otp_and_register()
    {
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
            'cust_email_otp' => $otp_input,
            'otpTime'        => date("Y-m-d H:i:s", $otp_time),
            'currentdate'    => $currentDate
        );

        $result = $this->Admin_model->otp_save($session_email, $data);

        if ($result) {
            $this->session->unset_userdata('otp_email');
            $this->session->unset_userdata('otp_code');
            $this->session->unset_userdata('otp_time');

            echo json_encode([
                'status' => 'success',
                'message' => 'Account created successfully!',
                // 'redirect_url' => site_url('customers/' . $result)
                'redirect_url' => site_url('login')
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Account creation failed.'
            ]);
        }
    }

    public function save_login()
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
        if ($this->form_validation->run() == FALSE) {
            $errors = array(
                'email'    => form_error('email'),
                'password' => form_error('password')
                
            );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);
        } else {
            // $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $signin = $this->Admin_model->fetch_signin($email);
            if ($signin) {
                if (password_verify($password, $signin['password'])) {
                 
                    $data = array(
                        'updatedate' => date("Y-m-d H:i:s")
                    );
                    $result = $this->Admin_model->login_save($email, $data);
                    if ($result) {
                        // print_r($result);die;
                         $user_data = [
                            'customer_id' => $signin['id'],
                            'Customer_email' => $signin['email'],
                            'Customer_fname' => $signin['fname'],
                            'Customerlogged_in' => TRUE 

                        ];
                        $this->session->set_userdata($user_data);
                        // $id = $this->session->userdata('customer_id');
                        // print_r($id);die;
                    //   $customer_id = $this->session->userdata('customer_id');
                       
                    //   print_r($customer_id);die;
                        
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'User Login successfully!',
                            'redirect_url' => site_url('dashboard')
                        ]);
                    } else {

                        $errors = array(
                            'message' => 'User Login failed. Incorrect password.',
                            
                        );
                        echo json_encode([
                            'status' => 'error',
                            'errors' => $errors
                        ]);
                    }
                } else {
                    $errors = array(
                        'message' => 'User Login failed. Incorrect password.',
                        
                    );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);

                }
            } else {

                $errors = array(
                    'email' => 'User Login failed. Incorrect Email.',
                    
                );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);
            }
        }
    }

    public function cust_forget()
    {
        $data['dashboard'] = "Welcome To Customer Forget Password";
        $this->load->view('pages/forget', $data); 
       
    }


    public function forget_Password()
    {
        // Form Validation Rules
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        // $this->form_validation->set_rules('password', 'Create Password','required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
        // $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|matches[password]');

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

        $email = $this->input->post('email');
        $currentDate = date("Y-m-d");

        

        // Update user date (password update is pending OTP verification)
        $this->db->where('email', $email)->update('user', [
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
                'redirect_url' => site_url('forget_otp_send')
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'errors' => ['email' => 'Failed to send OTP. Please try again.']
            ]);
        }
    }

    public function forget_otp_Send()
    {
        //  print_r('test');die;
        $data['forgetOtp'] = "Welcome To Forget OTP Page";
        $this->load->view('pages/forget_otp', $data);
       
    }

    public function forget_otp_Verify()
    {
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
            'cust_email_otp' => $otp_input,
            'otpTime'        => date("Y-m-d H:i:s", $otp_time),
            'currentdate'    => $currentDate
        );

        $result = $this->Admin_model->otp_save($session_email, $data);
        if ($result) {
            $this->session->unset_userdata('otp_email');
            $this->session->unset_userdata('otp_code');
            $this->session->unset_userdata('otp_time');

            echo json_encode([
                'status' => 'success',
                'message' => 'Your Email Verify successfully!',
                // 'redirect_url' => site_url('create_password')
                'redirect_url' => site_url('create_password/' . $result)
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email Verify failed.'
            ]);
        }
       
    }

    public function create_password($user_id)
    {
        $data['cust_id'] = $user_id;
        $data['forgetOtp'] = "Welcome To Create Password Page";
        $this->load->view('pages/create_password', $data);
    }


    public function create_Password_Save()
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

        $cust_id = $this->input->post('cust_id');
        $password = $this->input->post('password');
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        $currentDate = date("Y-m-d");

        $update = $this->db->where('id', $cust_id)->update('user', [
            'password' => $hashed_password,
            'currentdate' => $currentDate
        ]);

        if ($update) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Password changed successfully!',
                'redirect_url' => site_url('login')
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'errors' => ['password' => 'Failed to change password. Please try again.']
            ]);
        }
    }

    
     public function cust_history()
    {
        if ($this->session->userdata('Customerlogged_in')) {
    
            $id = $this->session->userdata('customer_id');
            $user = $this->Admin_model->fetch_user($id);
            $data['user'] = $user;
            $data['customer'] = $user;
    
            if ($id) {
                $queryDone = $this->Admin_model->fetch_queries_ui($id);
    
                if ($queryDone) {
                    $data['queryDone'] = $queryDone;
                    $client_tbl_id = $queryDone[0]['id'];
    
                    $querySingle = $this->Admin_model->fetch_query_single_ui($id);
                    $data['querySingle'] = $querySingle;
    
                    $querymsg = $this->Admin_model->fetch_query_Msg($client_tbl_id);
    
                    // Step 1: Collect unique admin and customer IDs
                    $admin_ids = [];
                    $customer_ids = [];
                
                    foreach ($querymsg as $item) {
                        if (!empty($item['admin_id']) && $item['admin_id'] != 0) {
                            $admin_ids[] = $item['admin_id'];
                        }
                        if (!empty($item['customer_id'])) {
                            $customer_ids[] = $item['customer_id'];
                        }
                    }
                
                    $admin_ids = array_unique($admin_ids);
                    $customer_ids = array_unique($customer_ids);
                
                    // Step 2: Fetch related data from database
                    $admin_data = $this->Admin_model->getAdminsByIds($admin_ids);
                    $user_data = $this->Admin_model->getUsersByIds($customer_ids);
                
                    // Step 3: Map users/admins by their IDs
                    $admin_map = [];
                    foreach ($admin_data as $admin) {
                        $admin_map[(int)$admin['id']] = $admin;
                    }
                    
                    $user_map = [];
                    foreach ($user_data as $user) {
                        $user_map[(int)$user['id']] = $user;
                    }
                    
                
                    foreach ($querymsg as &$msg) {
                        if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                            $msg['user_info'] = $admin_map[(int)$msg['admin_id']] ?? null;
                        } else {
                            $msg['user_info'] = $user_map[(int)$msg['customer_id']] ?? null;
                        }
                    }
                    unset($msg);
                    
                    $data['querySingleMsg'] = $querymsg;

                    // echo "<pre>";
                    //      print_r($data['querySingleMsg']);die; 
                    // Load view (uncomment in real use)
                    $this->load->view('pages/cust_history', $data);
    
                } else {
                    $data['noData'] = "No Data Found";
                    $this->load->view('pages/no_cust_history', $data);
                }
            }
    
        } else {
            redirect('login');
        }
    }

 
 
    public function fetch_custhistory() {
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);

            $tabNumber = $this->input->post('tabNumber');
            $customer = $this->Admin_model->fetch_user($id);
            // print_r($tabNumber); die;
            if (!$tabNumber) {
                echo json_encode(['error' => 'No tab number received']);
                return;
            }
    
            $data = $this->Admin_model->fetch_data_by_tab($tabNumber);
            if (!empty($data)) {
                $id = $data[0]['id'];
    
                // $customer_id = $data[0]['customer_id'];
                $SingleMsg = $this->Admin_model->fetch_query_Msg($id);
                
              
                // Step 1: Collect unique admin and customer IDs
                $admin_ids = [];
                $customer_ids = [];
            
                foreach ($SingleMsg as $item) {
                    if (!empty($item['admin_id']) && $item['admin_id'] != 0) {
                        $admin_ids[] = $item['admin_id'];
                    }
                    if (!empty($item['customer_id'])) {
                        $customer_ids[] = $item['customer_id'];
                    }
                }
            
                $admin_ids = array_unique($admin_ids);
                $customer_ids = array_unique($customer_ids);
            
                // Step 2: Fetch related data from database
                $admin_data = $this->Admin_model->getAdminsByIds($admin_ids);
                $user_data = $this->Admin_model->getUsersByIds($customer_ids);
            
                // Step 3: Map users/admins by their IDs
                $admin_map = [];
                foreach ($admin_data as $admin) {
                    $admin_map[(int)$admin['id']] = $admin;
                }
                
                $user_map = [];
                foreach ($user_data as $user) {
                    $user_map[(int)$user['id']] = $user;
                }
                
            
                foreach ($SingleMsg as &$msg) {
                    if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                        $msg['user_info'] = $admin_map[(int)$msg['admin_id']] ?? null;
                    } else {
                        $msg['user_info'] = $user_map[(int)$msg['customer_id']] ?? null;
                    }
                }
                unset($msg);
                
                $querySingleMsg = $SingleMsg;

                // print_r($querySingleMsg); die;
                  
                  
                echo json_encode([
                    'data' => $data[0],
                    'querySingleMsg' => $querySingleMsg,
                    'customer' => $customer
                ]);
            } else {
                echo json_encode(['error' => 'No data found for this tab.']);
            }
        }else{
            redirect('login');
        }
    }

    public function dashboard()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);

            $data['dashboard'] = "Welcome To Dashboard";
            $this->load->view('pages/dashboard', $data); 
        }else{
             redirect('login');
        }

       
    }


    public function customers($userId)
    {
            $data['user_id'] = $userId;
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);

            $data['customer'] = "Customer Details ";
            $this->load->view('pages/customer_detail', $data);
    }

    public function user(){
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);

            $data['dashboard'] = "Welcome To User Profile";
            $this->load->view('pages/userprofile' , $data);
        }else{
            redirect('login');
        }
    }

    public function changepassword()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $this->form_validation->set_rules('currentpassword', 'Current Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
            $this->form_validation->set_rules('newpassword', 'New Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
            $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]|matches[newpassword]');
            if ($this->form_validation->run() == FALSE) {
                $errors = array(
                    'currentpassword'    => form_error('currentpassword'),
                    'newpassword' => form_error('newpassword'),
                    'cpassword' => form_error('cpassword')
                    
                );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
            } else {
                $id = $this->input->post('id');
                $currentpassword = $this->input->post('currentpassword');
                $newpassword = $this->input->post('newpassword');
                $cpassword = $this->input->post('cpassword');
                $updatedate = date("Y-m-d");
                // print_r($password);die;
                $signin = $this->Admin_model->fetch_user($id);
                if ($signin) {
                    if (password_verify($currentpassword, $signin['password'])) {

                        $hashed_newpassword = password_hash($newpassword, PASSWORD_BCRYPT);
                        $hashed_cpassword = password_hash($cpassword, PASSWORD_BCRYPT);

                        $result = $this->Admin_model->login_password_update($id ,$hashed_newpassword, $hashed_cpassword);
                        // print_r($result);die;

                        if ($result) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'Password Update Successfully!',
                                'redirect_url' => site_url('user')
                            ]);
                        } else {
                            $errors = array(
                                'message' => 'Some Error. Password Do not Change.',
                                
                            );
                            echo json_encode([
                                'status' => 'error',
                                'errors' => $errors
                            ]);
                        }
                    }else{
                        $errors = array(
                            'message' => 'Current Password Do Not matched.',
                            
                        );
                        echo json_encode([
                            'status' => 'error',
                            'errors' => $errors
                        ]);

                    }
                } else {

                    $errors = array(
                        'email' => 'User Login failed.',
                        
                    );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
                }
            }
        }else{
            redirect('login');
        }
    }

    public function Userupdate()
    {
        if ($this->session->userdata('Customerlogged_in')) {

            $this->form_validation->set_rules('username', 'User Name', 'required|min_length[2]');
            if ($this->form_validation->run() == FALSE) {
                $errors = array(
                    'username'    => form_error('username')
                    
                );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
            } else {
                $id = $this->input->post('id');
                $username = $this->input->post('username');
                $email = $this->input->post('email');
                $cname = $this->input->post('cName');
                $ccontact = $this->input->post('cContact');
                $cemail = $this->input->post('cEmail');
                $updatedate = date("Y-m-d");

                $data = [
                    'updatedate' => $updatedate,
                    'fname' => $username,
                    'company_name' => $cname,
                    'company_contact' => $ccontact,
                    'company_email' => $cemail,
                    
                ];

                    if ($id) {
                        $result = $this->Admin_model->user_update($id,$data);
                        if ($result) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'User Profile Update Successfully!',
                                'redirect_url' => site_url('dashboard')
                            ]);
                        } else {
                            $errors = array(
                                'message' => 'Some Error. Password Do not Change.', 
                            );
                            echo json_encode([
                                'status' => 'error',
                                'errors' => $errors
                            ]);
                        }
                    }else{
                        $errors = array(
                            'message' => 'Current Password Do Not matched.', 
                        );
                        echo json_encode([
                            'status' => 'error',
                            'errors' => $errors
                        ]);

                    }
            
            }
        }else{
            redirect('login');
        }
    }


    public function signout(){
        $id = $this->session->userdata('customer_id');
        if ($id) {
            $updatedate = date("Y-m-d H:i:s");
            $data = array(
              'updatedate' => $updatedate,
               );

            $LogOut_result = $this->Admin_model->Sign_Out_update($id, $data);
            if ($LogOut_result) {
                $this->session->unset_userdata('Customerlogged_in');
                $this->session->unset_userdata('customer_id'); 
                $this->session->unset_userdata('Customer_email'); 
                $this->session->unset_userdata('Customer_fname'); 

                echo json_encode([
                    'status' => 'success',
                    'message' => 'User Logout successfully!',
                    'redirect_urls' => site_url('login')
                ]);
            }
        }  
    }

    public function commanrequest(){
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            // print_r($data);die;
            $data['dashboard'] = "Comman Request Page";
            $this->load->view('pages/commanrequest' , $data);
        }else{
            redirect('login');
        }
    }


    public function save_Client() {
        if ($this->session->userdata('Customerlogged_in')) {
            $this->form_validation->set_rules('summary', 'Summary', 'required');
            $this->form_validation->set_rules('description', 'Description', 'required');

            if ($this->form_validation->run() == FALSE) {
                $errors = array(
                    'summary' => form_error('summary'),
                    'description'    => form_error('description'),
                    'message1'    => form_error('message1'),
                    'messahe2'    => form_error('messahe2'),
                    'message3'    => form_error('message3'),
                );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);

            } else {

                // Create Order Number
                $customerId = $this->Admin_model->get_last_client_tbl_no();
                $unique_id = $customerId + 1;
                $currentYear = date('Y');
                // $currentDates = date('Ymd');
                $clientkey = "CST-". str_pad($unique_id, 3, '0', STR_PAD_LEFT);
                // $customer_id = $this->session->userdata('customer_id');

        
                if ($this->input->post('email')) {
                    $customer_id = $this->input->post('email');
                    $admin_id = "0";
                } else {
                    $customer_id = "0";
                    $admin_id = "0";
                }

                if ($this->input->post('summary')) {
                    $summary = $this->input->post('summary');
                } else {
                    $summary = "Dummay data";
                }

                if ($this->input->post('description')) {
                    $description = $this->input->post('description');
                } else {
                    $description = "Dummay data";
                }

                if ($this->input->post('message1')) {
                    $message1 = $this->input->post('message1');
                } else {
                    $message1 = "Dummay data";
                }

                if ($this->input->post('message2')) {
                    $message2 = $this->input->post('message2');
                } else {
                    $message2 = "Dummay data";
                }

                if ($this->input->post('message3')) {
                    $message3 = $this->input->post('message3');
                } else {
                    $message3 = "Dummay data";
                }

                if ($this->input->post('service_type')) {
                    $service_type = $this->input->post('service_type');
                } else {
                    $service_type = "Dummay data";
                }
                
                $linked = "linked";
                $issue = "Issue";
                $pending = "Pending";
                $supporter_request = "supporter request";
                $assigne = "UnAssigned";
                $status = "Waiting for support";  
                $createDate = date("Y-m-d");


                $data = '';
                if (isset($_FILES['image']) && !empty($_FILES['image']['name'])) {
                    $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('image')) {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    } else {
                        $image = '';
                    }
                }else{
                    $image = 'dummyImage';
                }

                $data = array(
                    'summary' => $summary,
                    'description' => $description,
                    'message1' => $message1,
                    'message2' => $message2,
                    'message3' => $message3,
                    'service_type' => $service_type,
                    'assigne_name' => $assigne,
                    'file' => $image,
                    'customer_id' => $customer_id,
                    'admin_id' => $admin_id,
                    'querykey' => $clientkey,
                    'status' => $status,
                    'issue' => $issue,
                    'pending' => $pending,
                    'supporter_request' => $supporter_request,
                    'linked' => $linked,
                    'currentdate' => $createDate
                );
               
                $resultid = $this->Admin_model->insert_client($data);
                if ($resultid) {
                    $data1 = array(
                        'client_tbl_id' => $resultid,
                        'summary' => $summary,
                        'description' => $description,
                        'message' => $summary,
                        'message1' => $message1,
                        'message2' => $message2,
                        'message3' => $message3,
                        'service_type' => $service_type,
                        'assigne_name' => $assigne,
                        'file' => $image,
                        'customer_id' => $customer_id,
                        'admin_id' => $admin_id,
                        'querykey' => $clientkey,
                        'status' => $status,
                        'issue' => $issue,
                        'pending' => $pending,
                        'supporter_request' => $supporter_request,
                        'linked' => $linked,
                        'currentdate' => $createDate
                    );
                    // print_r($data1);die;
                    $result= $this->Admin_model->insert_messages($data1);
                        $this->send_email($resultid); 
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Message Sent Successfully!',
                        'view_url' => site_url('commanrequest_view'),
                        'id' => $resultid 
                    ]);
                
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while sending data.'
                    ]);
                }


            }
        }else{
            redirect('login');
        }
    }


    public function save_comment() 
    {
    
        if ($this->session->userdata('Customerlogged_in')) {
            $description = $this->input->post('summary');
            $query_id = $this->input->post('query_id');

            if (empty($description)) {
                echo json_encode(['status' => 'error', 'message' => 'Description is required']);
                return;
            }

            if ($query_id) {
                $customerData = $this->Admin_model->fetch_query($query_id);
                //  print_r($customerData);die;

                $updatedate = date("Y-m-d");
                // $cust_id = $this->session->userdata('customer_id');
                $admin_ID = $this->session->userdata('user_id');

                if ($customerData['customer_id'] == '0') {
                    $admin_id = $admin_ID;
                    $customer_id = "0";
                }else{
                    $customer_id = $customerData['customer_id'];
                    $admin_id = "0";
                }

                // print_r($admin_id);die;
                if ($customerData) {
                    $data1 = array(
                        'admin_id' => $admin_id,
                        'customer_id' => $customer_id,
                        'client_tbl_id' => $query_id,
                        'querykey' => $customerData['querykey'],
                        'assigne_name' => $customerData['assigne_name'],
                        'summary' => $customerData['summary'],
                        'description' => $customerData['description'],
                        'message1' => $customerData['message1'],
                        'message2' => $customerData['message2'],
                        'message3' => $customerData['message3'],
                        'service_type' => $customerData['service_type'],
                        'file' => $customerData['file'],
                        'status' => $customerData['status'],
                        'linked' => $customerData['linked'],
                        'issue' => $customerData['issue'],
                        'pending' => $customerData['pending'],
                        'supporter_request' => $customerData['supporter_request'],
                        'currentdate' => $customerData['currentdate'],
                        
                        'message' => $description,
                        'update_date' => $updatedate 
                    );
                    // print_r($data1);die;
                    $messageID= $this->Admin_model->insert_messages($data1);
                    // print_r($messageID);die;
                    
                    if ($messageID) {
                        $this->send_email($query_id ,$messageID);
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Message Sent Successfully!',
                            // 'view_url' => site_url('commanrequest_view'),
                            'id' => $messageID 
                        ]);
                    
                        // $this->send_email($customer_id); // Send email if needed
                    } else {
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'An error occurred while sending data.'
                        ]);
                    }

                }
            }else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'An error occurred while sending data.'
                ]);
            }
        }else{
            redirect('login');
        }  
        
    }


    public function commanrequest_view($id_q){
        if ($this->session->userdata('Customerlogged_in')) {

            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);

            $clientData = $this->Admin_model->fetch_client($id_q);
            $client_tbl_id = $id_q;
            $data['clientData'] = $clientData;
            $customer_id = $clientData['customer_id'];
            $data['customerData'] = $this->Admin_model->fetch_user($customer_id);

            $messages = $this->Admin_model->fetch_messages($customer_id, $client_tbl_id);
            
              // Step 1: Collect IDs
                    $admin_ids = [];
                    $customer_ids = [];
    
                    foreach ($messages as $item) {
                        if (!empty($item['admin_id']) && $item['admin_id'] != 0) {
                            $admin_ids[] = $item['admin_id'];
                        } elseif (!empty($item['customer_id'])) {
                            $customer_ids[] = $item['customer_id'];
                        }
                    }
    
                    // Step 2: Get admin & customer data
                    $admin_data = $this->Admin_model->getAdminsByIds($admin_ids);
                    $user_data = $this->Admin_model->getUsersByIds($customer_ids);
    
                    // Step 3: Convert both to ID => data maps
                    $admin_map = [];
                    foreach ($admin_data as $admin) {
                        $admin_map[$admin['id']] = $admin;
                    }
    
                    $user_map = [];
                    foreach ($user_data as $user) {
                        $user_map[$user['id']] = $user;
                    }
    
                    // Step 4: Attach user info to each message
                    foreach ($messages as &$msg) {
                        if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                            $msg['user_info'] = $admin_map[$msg['admin_id']] ?? null;
                        } else {
                            $msg['user_info'] = $user_map[$msg['customer_id']] ?? null;
                        }
                    }
    
                    unset($msg); // break reference
    
                    $data['messages'] = $messages;
            
            
            
            
            
            
            
            
            
            
            // echo "<pre>";
            // print_r($data['messages']);die;
            $data['clien'] = "Client View Page";
            $this->load->view('pages/commanrequest_view' , $data);
        }else{
            redirect('login');
        }
    }

    public function review_queue($id_m){
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            // prinr_r($data['user']);die;

            $clientData = $this->Admin_model->fetch_client($id_m);
            $data['clientData'] = $clientData;
            $customer_id = $clientData['customer_id'];
            $client_tbl_id = $id_m;

            $data['messages'] = $this->Admin_model->fetch_messages($customer_id, $client_tbl_id);
            
            $ratings = $this->Admin_model->fetch_ratingID($customer_id,$client_tbl_id);
            
            if($ratings){
                $data['rating'] = $ratings;
            }else{
                $data['rating'] = "";
            }
            
            //  print_r($ratings);die;
            
            
            $data['clien'] = "Client View Page";
            // echo "<pre>";
            //     print_r($data);die;
            $this->load->view('pages/review_queue' , $data);
        }else{
            redirect('login');
        }
    }

    public function save_review()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $this->form_validation->set_rules('rating', 'Rating', 'required');
            $this->form_validation->set_rules('review', 'Review', 'required');
            if ($this->form_validation->run() == FALSE) {
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $this->form_validation->error_array()
                    ]);
            } else {
            
                $rating = $this->input->post('rating');
                $review = $this->input->post('review');
                $query_id = $this->input->post('query_id');
                
                $rating_id = $this->input->post('rating_id');

                if ($query_id) {
                    $customerData = $this->Admin_model->fetch_query($query_id);
                    $updatedate = date("Y-m-d");
                    $customer_id = $this->session->userdata('customer_id');
                    if ($customerData) {
                        
                        // if($rating){
                        //     $status = "Closedlink";
                        // }else{
                        //     $status = $customerData['status'];
                        // }
                        
                        $data1 = array(
                            // 'customer_id' => $customer_id,
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $query_id,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $customerData['status'],
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'pending' => $customerData['pending'],
                            'supporter_request' => $customerData['supporter_request'],
                            'currentdate' => $customerData['currentdate'],
                            
                            'message' => $review,
                            'rating' => $rating,
                            'update_date' => $updatedate 
                        );
                        
                        // print_r($rating_id);die;
                        $messageID= $this->Admin_model->insert_messages($data1,$rating_id);
                        if ($messageID) {
                            $this->send_email($query_id ,$messageID);
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'Review Sent Successfully!',
                                'view_url' => site_url('commanrequest')
                                // 'id' => $messageID 
                            ]);
                        
                        } else {
                            echo json_encode([
                                'status' => 'error',
                                'message' => 'An error occurred while sending data.'
                            ]);
                        }
            
                    }
                }else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while sending data.'
                    ]);
                } 



                //     print_r($data);die;
                //    $result = $this->Admin_model->review_save($email,$product_id,$data);

                //     if ($result) {
                //         echo json_encode([
                //             'success' => true,
                //             'message' => 'Thanks For Your Review!'
                //         ]);
                //     } else {
                //         echo json_encode([
                //             'error' => false,
                //             'message' => 'An error occurred while Add Your Review.'
                //         ]);
                //     }

                
            }
        }else{
            redirect('login');
        }
    }



    public function send_email($resultid = null, $messageID = null)
    {
        $this->load->library('email');
        if (!empty($resultid)) {
            $clientData = $this->Admin_model->fetch_client($resultid);
            // print_r($clientData);die;
            $customer_id = $clientData['customer_id'];  
            $dataUser = $this->Admin_model->fetch_user($customer_id);
            
            
            // Check if user data exists
            if (empty($dataUser)) {
                echo json_encode(['status' => 'error','message' => 'User data not found!']);
                return;
            }

            // Email configuration settings
            $this->email->initialize([
                'protocol'  => 'smtp',
                'smtp_host' => 'smtp.office365.com',
                'smtp_port' => 587,
                'smtp_user' => 'sales@team365.io', 
                'smtp_pass' => 'RtusmA@2050@#@',   
                'smtp_crypto' => 'tls',               
                'mailtype'  => 'html',                
                'charset'   => 'utf-8',
                'newline'   => "\r\n",
            ]);

            // Extract client data
            $summary = $clientData['summary'];                   
            $querykey = $clientData['querykey']; 
            // $status = $clientData['status'];
        



            if (!empty($messageID)) {
                $clientMsg = $this->Admin_model->fetch_msg($messageID);
                // print_r($clientMsg);die;
                $description = $clientMsg['message'];
            }else{
                $description = $clientData['description'];
            }
            
            // Extract user data
            $fname = $dataUser['fname'];
            $name = " Customer Name : " . $fname;

            $email = $dataUser['email'];
            $customer_no = $dataUser['customer_no'];

            $company_name = $dataUser['company_name'];
            $comp_name = "Company Name : - " . $company_name;

            $company_contact = $dataUser['company_contact'];
            $comp_mob = " Mob : - " . $company_contact;

            $company_email = $dataUser['company_email'];
            $currentdate = $dataUser['currentdate'];

            // $url = base_url('BaseController/view_queue/' . $resultid); 
            // http://localhost/public_html/commanrequest_view/42
            
            
            $url = base_url('BaseController/view_queue/' . intval($resultid)); 

            // Email subject
            $subject = "$customer_no - $company_name";
            $cust_summary = "$querykey : - $summary";
            $urlmsg = "Please copy the link below and paste it into your browser to access the response: - ";
            $bstmsg = "Best Regards";


            $message_body = '
            Hello, Support Team<br><br>
            ' . $cust_summary . '<br>
            ' . $description . '<br>
            <strong>' . $urlmsg . '<br></strong>
            ' . $url . '<br><br><br>
            <strong>' . $bstmsg . '<br></strong>
            ' . $name . '<br>
            ' . $comp_name . '<br>
            ' . $comp_mob . '
        ';

        $testemail = "dev2@team365.io";
        $supportemail = "globalsupport@allegientservices.com";

        $this->email->set_mailtype("html");
        $this->email->from('sales@team365.io', 'CST Support Team');
        // $this->email->to($email . ',' . $supportemail); 
        $this->email->to($supportemail); 
        $this->email->subject($subject);
        $this->email->message($message_body);
        $this->email->send();



            // echo $this->email->print_debugger(); 
            // print_r('test');die;

            // Send the email and check for success
            // if ($this->email->send()) {
            //     echo json_encode([
            //         'status' => 'success',
            //         'message' => 'Email Sent Successfully!'
            //     ]);
            // } else {
            //     echo json_encode([
            //         'status' => 'error',
            //         'message' => 'Email Send Failed!'
            //     ]);
            //     echo $this->email->print_debugger(); // Debugging for errors
            // }

        }else{
            echo json_encode(['status' => 'error','message' => 'Client ID not found!' ]);
            return;
        }
    
    }
    
    
    
    public function save_company()
    {
        // print_r('test');die;
            $id = $this->input->post('user_id');

            if ($this->input->post('cName')) {
                $cname = $this->input->post('cName');
            } else {
                $cname = "No Data";
            }

            if ($this->input->post('cContact')) {
                $cContact = $this->input->post('cContact');
            } else {
                $cContact = "1234567890";
            }

            if ($this->input->post('cEmail')) {
                $cemail = $this->input->post('cEmail');
            } else {
                $cemail = "No Data";
            }

            if ($this->input->post('country')) {
                $country = $this->input->post('country');
            } else {
                $country = "No Data";
            }

            if ($this->input->post('state')) {
                $state = $this->input->post('state');
            } else {
                $state = "No Data";
            }

            if ($this->input->post('city')) {
                $city = $this->input->post('city');
            } else {
                $city = "No Data";
            }

            $currentDate = date("Y-m-d");


            if ($id) {
                    $data = array(
                        'company_name' => $cname,
                        'company_contact' => $cContact,
                        'company_email' => $cemail,
                        'country' => $country,
                        'state' => $state,
                        'city' => $city,
                        'updatedate'=> $currentDate
                    );
                    // print_r($data);die;

                    $result = $this->Admin_model->company_save($id, $data);
                    if ($result) {
                        echo json_encode([
                            'status' => 'success',
                            'message' => 'Data Save Successfully!',
                            'redirect_url' => site_url('login') 
                        ]);
    
                    } else {
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'An error occurred while Sign in the User.'
                        ]);
                    }
               
            }else{

            }

           
    
            
        
    }


   
    public function computers(){
        if ($this->session->userdata('Customerlogged_in')) {

            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            $data['dashboard'] = "Computers Page";
            $this->load->view('pages/computers' , $data);
        }else{
            redirect('login');
        }
    }

   
    public function logicaccount(){
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            $data['dashboard'] = "logic accounts Page";
            $this->load->view('pages/logicaccount' , $data);
        }else{
            redirect('login');
        }
    }

    public function request_report(){
        if ($this->session->userdata('Customerlogged_in')) {

            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            $data['dashboard'] = "Application Page";
            $this->load->view('pages/application' , $data);
        }else{
            redirect('login');
        }
    }

    public function service()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $id = $this->session->userdata('customer_id');
            $data['user'] = $this->Admin_model->fetch_user($id);
            
            $data['dashboard'] = "Services Page";
            $this->load->view('pages/service', $data);
        }else{
            redirect('login');
        }
    }

    



























    public function fetch_products_ajax() 
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $limit = 8;
            $offset = ($page - 1) * $limit;
    
            // Fetch products based on search query for AJAX request
            if (!empty($search_query)) {
                $product = $this->Admin_model->searchProducts($search_query);
            } else {
                $product = $this->Admin_model->fetchProduct_auto($limit, $offset);
            }
    
            // Fetch variant products if any
            $variant_product = [];
            if (!empty($product)) {
                foreach ($product as $item) {
                    $product_id = $item['id'];
                    $variants = $this->Admin_model->fetch_variant_Product($product_id);
                    $variant_product[$product_id] = $variants;
                }
            }
    
            // Prepare the response data for AJAX
            $response = [
                'product' => $product,
                'variant_product' => $variant_product
            ];
    
            // Return the data as JSON for AJAX call
            echo json_encode($response);
        }else{
            redirect('login');
        }
    }
           
    public function check_Out()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    $this->load->view('pages/Cat_Product', $data);
            }else{
                    
                    $data['title_comp'] = 'Check Out - Allegient Unified Technology';
                    $data['cart_items'] = $this->session->userdata('cart'); 
                    $data['country'] = $this->Admin_model->fetchcountry();
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/Check_out', $data);
                     
            }
        }else{
            redirect('login');
        }
        
    }

    public function templete()
    {
        if ($this->session->userdata('Customerlogged_in')) {
            $data['category'] = $this->Admin_model->fetchcategory(); 
            $data['title_comp'] = 'Allegient Unified Technology - Complete IT Infrastructure Services';
            $data['canonical'] = 'https://www.allegientservices.com';
            $data['menu'] = '';

            $this->load->view('pages/index', $data);
        }else{
            redirect('login');
        }
    }
    
    
    public function migration()
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    $data['migration'] = "Migration Page";
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/migration', $data);
                }
            
            
       
    }
    
    public function aiservices()
    {
        $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    $data['aiservices'] = "Ai Services Page";
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/aiservices', $data);
                }
            
       
    }
    
    public function dataleakage()
    {
        
        $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    $data['dataleakage'] = " Data leakage prevention on Cloud Page";
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/dataleakage', $data);
                }
    }
    
    public function Cat_Product()
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            $cat_id = $this->input->get('cat_id');
            $sub_cat_id = $this->input->get('sub_cat_id');

            if ($cat_id && $sub_cat_id) {
                $data['category'] = $this->Admin_model->fetchcategory();
                $data['sub_category'] = $this->Admin_model->fetch_Sub_category($cat_id, $sub_cat_id);
                //   print_r($cat_id);die;
                $product = $this->Admin_model->get_products_by_category($cat_id, $sub_cat_id);
                $variant_product = [];
                if (!empty($product)) {
                    foreach ($product as $item) {
                        $product_id = $item['id'];
                        $variants = $this->Admin_model->fetch_variant_Product($product_id);
                        $variant_product[$product_id] = $variants; 
                    }
                } else {
                    $product = []; 
                }
               
                $data['product'] = $product;
                $data['variant_product'] = $variant_product;
                $this->load->view('pages/Cat_Product', $data);

            } else if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory();
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                   
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    // $data['banner'] = $this->Admin_model->fetchbanner();
                    //   print_r($data);die;
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    $this->load->view('pages/error_page', $data);
                }
        
    }

    public function Product_variant()
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                      $product_id = $this->uri->segment(2);  
                        if ($product_id) {
                            $single_product = $this->Admin_model->get_product_variant($product_id);
                            $data['single_product'] = $single_product;
                
                            // $cat_id = $single_product['0']['cat_id'];
                            // $sub_cat_id = $single_product['0']['sub_cat_id'];
                            // $data['related_Product'] = $this->Admin_model->fetchProduct_related($cat_id,$sub_cat_id);
                
                            $data['review'] = $this->Admin_model->get_review_Atproduct($product_id);
                            $data['reviewCount'] = $this->Admin_model->countReviewsById($product_id);
                            $data['category'] = $this->Admin_model->fetchcategory();
                           
                            $this->load->view('pages/product_variant', $data);
                        } else {
                         
                            $this->load->view('error_view'); 
                        }
                }
        
    }
    
    public function Single_Product($product_id,$variant_id)
    {
         $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                      if ($product_id){

                        $data['review'] = $this->Admin_model->get_review_Atproduct($product_id);
                        $data['reviewCount'] = $this->Admin_model->countReviewsById($product_id);
                        $data['category'] = $this->Admin_model->fetchcategory();
                        
                       $product = $this->Admin_model->get_Product_by_id($product_id);
                       $product_id = $product['id'];
                       $cat_id = $product['cat_id'];
                       $sub_cat_id = $product['sub_cat_id'];
                       $product_img = $product['product_img'];
            
                       $data['related_Product'] = $this->Admin_model->fetchProduct_related($cat_id,$sub_cat_id);
            
                        $variant_product = [];
                        $Single_variant = $this->Admin_model->fetch_Single_variant($variant_id);
                        //  echo "<pre>";
                        // print_r($Single_variant);die;
            
                        $variants = $this->Admin_model->get_product_variant($product_id);
                        if (!empty($variants)) {
                            $variant_product['Single_variants'] = $Single_variant; 
                            $variant_product['product_image'] = $product_img; 
                            $variant_product['All_variantData'] = $variants; 
                          
                        } else {
                            $product = []; 
                        }
            
                        // echo "<pre>";
                        // print_r($data['related_Product']);die;
                        $data['variant_product'] = $variant_product;
                        $this->load->view('pages/Single_Product', $data);
                    } else {
                        $this->load->view('error_view'); 
                    }
                }
        
    }
    
    public function about()
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                     $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/about', $data);
                }
        
    }
    
    public function contact()
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    
                     $data['category'] = $this->Admin_model->fetchcategory(); 
                     $this->load->view('pages/contact', $data);
                }
        
    }

    public function blogs()
     {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $data['blog'] = $this->Admin_model->fetchblog();
                    $this->load->view('pages/blogs', $data);
                }
        
    }

    public function blog_detail($blog_id = null)
    {
            $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                    
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $limit = "4";
                    $data['category'] = $this->Admin_model->fetchcategory();
                    $data['blog'] = $this->Admin_model->fetchblog($limit);
                    $data['blog_detail'] = $this->Admin_model->get_blog($blog_id);
                    if ($data['blog_detail']) {
                        $this->load->view('pages/blogDetail', $data);
                    } else {
                        $this->load->view('pages/error_page', $data);
                        
                    }
                }
        
    }
    









    public function get_states() {
        if ($this->session->userdata('Customerlogged_in')) {
            $country_id = $this->input->post('country_id');
            $country_types = explode(':',$country_id);
            $country_id=  $country_types[0];
            $country_name=  $country_types[1];

            // print_r($country_id);die;
            if ($country_id) {
                $states = $this->Admin_model->get_states_by_country($country_id);
                if (!empty($states)) {
                    echo json_encode(['success' => true, 'states' => $states]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No states found']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid country ID']);
            }
        }else{
            redirect('login');
        }
    }

    public function get_states2() {
        if ($this->session->userdata('Customerlogged_in')) {
            $country_id = $this->input->post('country_id');
            $country_types = explode(':',$country_id);
            $country_id=  $country_types[0];
            $country_name=  $country_types[1]; 
            // print_r($country_id);die;
            if ($country_id) {
                $states = $this->Admin_model->get_states_by_country($country_id);
                if (!empty($states)) {
                    echo json_encode(['success' => true, 'states' => $states]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No states found']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid country ID']);
            }
        }else{
            redirect('login');
        }
    }
    
    public function get_city() {
        if ($this->session->userdata('Customerlogged_in')) {
            $state_id = $this->input->post('state_id');
            // print_r($state_id);die;
            $state_types = explode(':',$state_id);
            $state_id=  $state_types[0];
            $state_name=  $state_types[1]; 
        
            if ($state_id) {
                $cities = $this->Admin_model->get_states_by_city($state_id);
                //   print_r($cities);die;
                if (!empty($cities)) {
                    echo json_encode(['success' => true, 'cities' => $cities]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No states found']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid state ID']);
            }
        }else{
            redirect('login');
        }
    }

    public function get_city2() {
        if ($this->session->userdata('Customerlogged_in')) {
            $state_id = $this->input->post('state_id');
            // print_r($state_id);die;
            $state_types = explode(':',$state_id);
            $state_id=  $state_types[0];
            $state_name=  $state_types[1]; 
        
            if ($state_id) {
                $cities = $this->Admin_model->get_states_by_city($state_id);
                //   print_r($cities);die;
                if (!empty($cities)) {
                    echo json_encode(['success' => true, 'cities' => $cities]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'No City found']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Invalid City ID']);
            }
        }else{
            redirect('login');
        }
    }
    
   

    
    public function save_message()
    {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            // print_r('tedt');die;
            $this->load->view('pages/Single_Product');
           
        } else {
            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');
            $currentDate = date("Y-m-d");
            

                $data = array(
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'message' => $message,
                    'subject' => $subject,
                    'currentdate'=> $currentDate
                );
                // print_r($data);die;
               $query = $this->Admin_model->message_save($data);

               if ($query) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Message Send Successfully!'
                ]);
            } else {
                echo json_encode([
                    'error' => false,
                    'message' => 'An error occurred while Add Your Message.'
                ]);
            }
               
    
            
        }
    }

    

    
}