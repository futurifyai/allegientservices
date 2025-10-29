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

    public function signup(){
        $data['signup'] = "Welcome To Sign Up";
        $this->load->view('pages/signup', $data); 
    }

    public function login(){
        $data['login'] = "Welcome To Login";
        $this->load->view('pages/login', $data);
    }

    public function save_signIN()
    {
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[2]|regex_match[/^[a-zA-Z]+$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[user.email]');
        $this->form_validation->set_rules('password', 'Create Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]|matches[password]'); 
        if ($this->form_validation->run() == FALSE) {
            $errors = array(
                'username' => form_error('username'),
                'email'    => form_error('email'),
                'password' => form_error('password'),
                'cpassword' => form_error('cpassword')
            );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);

        } else {

             // Create Order Number
             $customerId = $this->Admin_model->get_last_user_no();
             $unique_id = $customerId + 1;
             $currentYear = date('Y');
             // $currentDates = date('Ymd');
             $Create_custNumber = "CST/CUST/" . $currentYear ."/". str_pad($unique_id, 3, '0', STR_PAD_LEFT);



            $username = $this->input->post('username');
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $cpassword = $this->input->post('cpassword');
            $chashed_password = password_hash($cpassword, PASSWORD_BCRYPT);
            $currentDate = date("Y-m-d");
            
                $data = array(
                    'fname' => $username,
                    'email' => $email,
                    'password' => $hashed_password,
                    'cpassword' => $chashed_password,
                    'customer_no' => $Create_custNumber,
                    'login_status' => 'inactive',
                    'currentdate'=> $currentDate
                );

                $result = $this->Admin_model->signin_save($data);
               
               
              
                // print_r($result);die;
                if ($result) {
                    $userId = $result;
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'User Sign in Successfully!',
                        'redirect_url' => site_url('customers/' . $userId) 
                    ]);

                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Sign in the User.'
                    ]);
                }
    
            
        }
    }


    public function customers($userId){
        $data['user'] = $this->Admin_model->fetch_user($userId);
        $data['customer'] = "Customer Details ";
        $this->load->view('pages/customer_detail', $data);
    }

    public function save_company()
    {
        // print_r('test');die;
        $this->form_validation->set_rules('cName', 'Company Name', 'required');
        // $this->form_validation->set_rules('cContact', 'Company Contact', 'required');
        // $this->form_validation->set_rules('cEmail', 'Company Email', 'required|valid_email|is_unique');
        if ($this->form_validation->run() == FALSE) {
            // print_r('test');die;
            $errors = array(
                'cname' => form_error('cName'),
                'cContact'    => form_error('cContact'),
                'cemail' => form_error('cEmail')
            );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);

        } else {
            // print_r('test1');die;
            $id = $this->input->post('id');
            $cname = $this->input->post('cName');
            $cContact = $this->input->post('cContact');
            $cemail = $this->input->post('cEmail');
            $country = $this->input->post('country');
            $state = $this->input->post('state');
            $city = $this->input->post('city');
            $currentDate = date("Y-m-d");
            
                $data = array(
                    'company_name' => $cname,
                    'company_contact' => $cContact,
                    'company_email' => $cemail,
                    'country' => $country,
                    'state' => $state,
                    'city' => $city,
                    'updatedate'=> $currentDate
                );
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
            $updatedate = date("Y-m-d");
            // print_r($password);die;
            $signin = $this->Admin_model->fetch_signin($email);
            if ($signin) {
                if (password_verify($password, $signin['password'])) {
                    $result = $this->Admin_model->login_save($email, $password);

                    if ($result) {
                         $user_data = [
                            'customer_id' => $signin['id'],
                            'Customer_email' => $signin['email'],
                            'Customer_fname' => $signin['fname'],
                            'Customerlogged_in' => TRUE 

                        ];
                        $this->session->set_userdata($user_data);
                        // $id = $this->session->userdata('customer_id');
                        // print_r($id);die;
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


    public function dashboard()
    {
        $data['dashboard'] = "Welcome To Dashboard";
        $this->load->view('pages/dashboard', $data);
    }

    public function user(){
        $id = $this->session->userdata('customer_id');
        // print_r($id);die;
        $data['user'] = $this->Admin_model->fetch_user($id);
        $data['dashboard'] = "Welcome To User Profile";
        $this->load->view('pages/userprofile' , $data);
    }

    public function changepassword()
    {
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
    }


    public function Userupdate()
    {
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
    }


    public function signout(){
        $id = $this->session->userdata('customer_id');
        if ($id) {
            $LogOut_result = $this->Admin_model->Sign_Out_update($id);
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


// <------------------------Start commanrequest ------------------------->
public function commanrequest(){
    $id = $this->session->userdata('customer_id');
    $data['user'] = $this->Admin_model->fetch_user($id);
    $data['dashboard'] = "Comman Request Page";
    $this->load->view('pages/commanrequest' , $data);
}

// public function request(){
//     $id = $this->session->userdata('customer_id');
//     $data['user'] = $this->Admin_model->fetch_user($id);
//     $data['dashboard'] = "Comman Request Page";
//     $this->load->view('pages/commanrequest' , $data);
// }







public function save_Client() {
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
        $customer_id = $this->session->userdata('customer_id');
        
        if ($this->input->post('email')) {
            $customer_id = $this->input->post('email');
        } else {
            $customer_id = $customer_id;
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
          
  
        $data ="";
        // Handle image upload
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            $config['encrypt_name'] = TRUE;  
            $this->upload->initialize($config);
        
            if ($this->upload->do_upload('image')) {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);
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
                'querykey' => $clientkey,
                'status' => $status,
                'issue' => $issue,
                'pending' => $pending,
                'supporter_request' => $supporter_request,
                'linked' => $linked,
                'currentdate' => $createDate
            );
            // print_r($data);die;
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
                    'querykey' => $clientkey,
                    'status' => $status,
                    'issue' => $issue,
                    'pending' => $pending,
                    'supporter_request' => $supporter_request,
                    'linked' => $linked,
                    'currentdate' => $createDate
                );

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


    
    }
}



// public function send_email($resultid)
// {
//         // print_r($resultid);die;

//         $this->load->library('email');
//         $clientData = $this->Admin_model->fetch_client($resultid);
//         $customer_id = $clientData['customer_id'];  

//         $dataUser = $this->Admin_model->fetch_user($customer_id);
//         // print_r($dataUser);die;

//         // Email ke settings initialize karein
//         $this->email->initialize(array(
//             'protocol'  => 'smtp',
//             'smtp_host' => 'smtp.gmail.com',
//             'smtp_port' => 587,
//             'smtp_user' => 'futurifyai@gmail.com', 
//             'smtp_pass' => 'scdg jmoq oeex myqi',   
//             'smtp_crypto' => 'tls',               
//             'mailtype'  => 'html',                
//             'charset'   => 'utf-8',
//             'newline'   => "\r\n",
//         ));

//             $summary = $clientData['summary'];                   
//             $querykey = $clientData['querykey'];
//             $description = $clientData['description'];

//             $fname = $dataUser['fname'];
//             $email = $dataUser['email'];
//             $customer_no = $dataUser['customer_no'];

//             $company_name = $dataUser['company_name'];
//             $company_contact = $dataUser['company_contact'];
//             $company_email = $dataUser['company_email'];
//             $currentdate = $dataUser['currentdate'];

//             $url =  $base_url('');

//             $subject = "<p><strong> $customer_no </strong>, $company_name </p>";
//             // Message body
//             $message_body = "
//                 <h1>Hello, Support Team</h1>
//                <p><strong> $querykey </strong> $summary </p>
//                 <p> $description </p>
//                  <p> <a href=$url> Click Url </a> </p>   
//             ";

//             // print_r($message_body);die;
//         // Email ke details set karein
//         $this->email->from('dev6@team365.io', 'clicknbuy');
//         $this->email->to($email);              
//         $this->email->subject($subject);    
//         $this->email->message($message_body);
//         $this->email->send();

//         // Email send karein
//         if ($this->email->send()) {
//             echo json_encode([
//                 'status' => 'success',
//                 'message' => 'Email Send Successfully!'
//             ]);
//         } else {
//             echo json_encode([
//                 'status' => 'error',
//                 'message' => 'Email Send Failed!'
//             ]);
//             echo $this->email->print_debugger(); // Debugging ke liye
//         }
// }


public function save_comment() {
    // print_r('testing');die;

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
        $customer_id = $this->session->userdata('customer_id');
        if ($customerData) {
            $data1 = array(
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
    
}


public function commanrequest_view($id){
    $clientData = $this->Admin_model->fetch_client($id);
    $client_tbl_id = $id;

    $data['clientData'] = $clientData;
    $customer_id = $clientData['customer_id'];
    $data['customerData'] = $this->Admin_model->fetch_user($customer_id);

    $data['messages'] = $this->Admin_model->fetch_messages($customer_id, $client_tbl_id);
    // echo "</pre>";
    // print_r($customerData);die;
    $data['clien'] = "Client View Page";
    $this->load->view('pages/commanrequest_view' , $data);
}

public function review_queue($id){
    // print_r($id);die;
    $clientData = $this->Admin_model->fetch_client($id);
    $data['clientData'] = $clientData;
    $customer_id = $clientData['customer_id'];
    $client_tbl_id = $id;

    // $customer_id = $this->session->userdata('customer_id');
    //   print_r($customer_id);die;

    $data['messages'] = $this->Admin_model->fetch_messages($customer_id, $client_tbl_id);
    // print_r($data['messages']);die;
    $data['clien'] = "Client View Page";
    // echo "<pre>";
    //     print_r($data);die;
    $this->load->view('pages/review_queue' , $data);
}

public function save_review()
{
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

        if ($query_id) {
            $customerData = $this->Admin_model->fetch_query($query_id);
            $updatedate = date("Y-m-d");
            $customer_id = $this->session->userdata('customer_id');
            if ($customerData) {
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

    // print_r($data1);die;
                
                $messageID= $this->Admin_model->insert_messages($data1);
                if ($messageID) {
                    $this->send_email($query_id ,$messageID);
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Message Sent Successfully!',
                        'view_url' => site_url('commanrequest'),
                        'id' => $messageID 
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
        $url = base_url('commanrequest_view/' . intval($resultid)); 

        // Email subject
        $subject = "$customer_no - $company_name";
        $cust_summary = "$querykey : - $summary";
        $urlmsg = "Click this for Response : - ";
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

    $testemail = "dev6@team365.io";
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



// <------------------Start computers ------------------->
public function computers(){
    $id = $this->session->userdata('customer_id');
    $data['user'] = $this->Admin_model->fetch_user($id);
    $data['dashboard'] = "Computers Page";
    $this->load->view('pages/computers' , $data);
}

// <------------------- Logic Accounts --------------------->
public function logicaccount(){
    $id = $this->session->userdata('customer_id');
    $data['user'] = $this->Admin_model->fetch_user($id);
    $data['dashboard'] = "logic accounts Page";
    $this->load->view('pages/logicaccount' , $data);
}

// <---------------- Applications Request Report ------------------>
public function request_report(){
    $id = $this->session->userdata('customer_id');
    $data['user'] = $this->Admin_model->fetch_user($id);
    $data['dashboard'] = "Application Page";
    $this->load->view('pages/application' , $data);
}

public function service()
{
    $id = $this->session->userdata('customer_id');
    $data['user'] = $this->Admin_model->fetch_user($id);
    $data['dashboard'] = "Services Page";
     $this->load->view('pages/service', $data);
}

    



























    public function fetch_products_ajax() 
    {
        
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
    }
        
        
        
        
    public function check_Out()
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
                    
                    $data['title_comp'] = 'Check Out - Allegient Unified Technology';
                    $data['cart_items'] = $this->session->userdata('cart'); 
                    $data['country'] = $this->Admin_model->fetchcountry();
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $this->load->view('pages/Check_out', $data);
                     
                }
        
    }

    public function templete()
    {
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title_comp'] = 'Allegient Unified Technology - Complete IT Infrastructure Services';
        $data['canonical'] = 'https://www.allegientservices.com';
        $data['menu'] = '';

        $this->load->view('pages/index', $data);
    }
    
    // public function service()
    // {
    //     $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
    //     if (!empty($search_query)) {
    //             $data['service'] = $this->Admin_model->fetchservice();
    //             $data['category'] = $this->Admin_model->fetchcategory();
    //             $product = $this->Admin_model->searchProducts($search_query);
    //             $variant_product = [];
    //             if (!empty($product)) {
    //                 foreach ($product as $item) {
    //                     $product_id = $item['id'];
    //                     $variants = $this->Admin_model->fetch_variant_Product($product_id);
    //                     $variant_product[$product_id] = $variants; 
    //                 }
    //             } else {
    //                 $product = []; 
    //             }
               
    //             $data['product'] = $product;
    //             $data['variant_product'] = $variant_product;
    //             $this->load->view('pages/service', $data);
    //         }else{
    //             $data['service'] = $this->Admin_model->fetchservice();
    //             $data['category'] = $this->Admin_model->fetchcategory();
    //             $product = $this->Admin_model->fetchProduct();
    //             $variant_product = [];
    //             if (!empty($product)) {
    //                 foreach ($product as $item) {
    //                     $product_id = $item['id'];
    //                     $variants = $this->Admin_model->fetch_variant_Product($product_id);
    //                     $variant_product[$product_id] = $variants; 
    //                 }
    //             } else {
    //                 $product = []; 
    //             }
               
    //             $data['product'] = $product;
    //             $data['variant_product'] = $variant_product;

    //             $this->load->view('pages/service', $data);
                
    //         }
    
    // }
    
    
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
    }

    public function get_states2() {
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
    }
    
    public function get_city() {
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
    }

    public function get_city2() {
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

    
    public function slider_detail($slider_id = null)
    {
        // print_r($slider_id);die;
        $id = "1";
        $data['company'] = $this->Admin_model->get_company_data($id);
        $data['category'] = $this->Admin_model->fetchcategory(); 
        
        $limit = "4";
        $data['slider'] = $this->Admin_model->fetchslider($limit);
        $data['slider_detail'] = $this->Admin_model->get_slider($slider_id);
        // print_r($data['slider_detail']);die;
        $data['title_comp'] = 'Features Details- Allegient Unified Technology';
       
        if ($data['slider_detail']) {
            $this->load->view('pages/aboutDetail', $data);
        } else {
            $this->load->view('pages/error_page', $data);
            
        }
    }

    public function gallery()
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
                    $data['gallery'] = $this->Admin_model->fetchgallery();
                    $data['membershipPrime'] = $this->Admin_model->fetchmembership();
                    // print_r($data['membershipPrime']);die;
                    $this->load->view('pages/gallery', $data);
                }
                
    }


    public function membership()
    {
        $membershipID = $this->input->get('id');
        // $membershipID = $this->input->post('id');
        $data['membershipID'] = $this->Admin_model->membership_fetch($membershipID);
        $data['Allmembership'] = $this->Admin_model->membership_fetch_all();
        // print_r($data['Allmembership']);die;
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title'] = 'Membership Page - Allegient Unified Technology';
      
        $this->load->view('pages/membership', $data);
    }

    public function save_membership_Cart()
    {
       
        $m_prices = $this->input->post('m_prices');
        $m_discountprice = $this->input->post('m_discountprice');
        $m_total_prices = $this->input->post('m_total_prices');
        $m_planetype = $this->input->post('m_planetype');
        $m_quantity = $this->input->post('m_quantity');
        $m_id = $this->input->post('m_id');
        $currentDate = date("Y-m-d");

        $customer_id = $this->session->userdata('customer_id');
        $customer_email = $this->session->userdata('Customer_email');
        $first_name = $this->session->userdata('Customer_first_name');
        $last_name = $this->session->userdata('Customer_last_name');

        $last_cartId = $this->Admin_model->get_last_membership_Cart_No();
        $unique_id = $last_cartId + 1;
        $currentYear = date('Y');
        // $currentDates = date('Ymd');
        // $Create_membershipNumber = "CST/MEM/" . $currentYear ."/". str_pad($unique_id, 3, '0', STR_PAD_LEFT);
        $Create_membershipNumber = "CST/MEM/" . $currentYear . "/" . str_pad($unique_id, 3, '0', STR_PAD_LEFT);

        // print_r($user_email);die;

        // $membershipID = $this->input->post('id');
        $data['membershipID'] = $this->Admin_model->membership_fetch($membershipID);
        $data['Allmembership'] = $this->Admin_model->membership_fetch_all();

        // print_r($data['Allmembership']);die;
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title'] = 'Membership Page - Allegient Unified Technology';

        $m_cart_data = array(
            'membership_id' => $m_id,
            'customer_id' => $customer_id,
            'membership_Number' => $Create_membershipNumber,
            'customer_email' => $customer_email,
            'customer_first_name' => $first_name,
            'customer_last_name' => $last_name,
            'm_prices' => $m_prices,
            'm_discountprice' => $m_discountprice,
            'm_total_prices' => $m_total_prices,
            'm_planetype' => $m_planetype,
            'm_quantity' => $m_quantity,
            
            'currentdate'=> $currentDate
        );
        
        // $cart = $this->session->userdata('cart_data') ?: array();

        // print_r($cart);die;

        // $exists = false;
        // foreach ($cart as &$item) {
        //     if ($item['id'] == $cart_data['variant_id']) {
        //         $item['quantity'] += $quantity;
                
        //         $this->Admin_model->membership_update_cart($cart_data['variant_id'], $item);
        //         $exists = true;
        //         break;
        //     }
        // }

        // if (!$exists) {

        if ($m_cart_data) {
            $cart_id = $this->Admin_model->membership_Cart($m_cart_data);
            $m_cart_data['id'] = $cart_id;
            $this->session->set_userdata('cart_data', $m_cart_data);

            if ($cart_id) {
                // $m_cart_data[] = $m_cart_data;
                // $this->session->unset_userdata('cart_data');
                $this->session->sess_destroy();

              
                echo json_encode(['success' => true, 'message' => 'Cart added successfully']);
            } else {
               
                echo json_encode(['success' => false, 'message' => 'Failed to add to cart']);
                
            }
        }
        // }
    }

    public function team()
    {
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title_comp'] = 'Team Solutions - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/autocad';
        $data['menu'] = '';
        $this->load->view('pages/team', $data);
    }

    public function testimonials()
    {
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);
        $data['category'] = $this->Admin_model->fetchcategory();  
        $data['title_comp'] = 'testimonial - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/cloud-services';
        $data['menu'] = '';
        $this->load->view('pages/testimonials', $data);
    }

    public function faq()
    {
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title_comp'] = 'Frequently Asked Questions - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/faq';
        $data['menu'] = '';
        $this->load->view('pages/faq', $data);
    }

    public function error_page()
    {
        $id = "1";
        $data['company'] = $this->Admin_model->get_company_data($id);
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title_comp'] = '404_page - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/microsoft365';
        $data['menu'] = '';

        $this->load->view('pages/error_page', $data);
    }

    public function features()
    {
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $data['category'] = $this->Admin_model->fetchcategory(); 
        $data['title_comp'] = 'Features Solutions - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/mobility';
        $data['menu'] = '';

        $this->load->view('pages/features', $data);
    }

    public function security()
    {
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);
        $data['category'] = $this->Admin_model->fetchcategory();  
        $data['title_comp'] = 'Security - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/security';
        $data['menu'] = '';

        $this->load->view('pages/security', $data);
    }

    public function privacyPolicy()
    {
        $data['title'] = 'privacy-policy - clicknbuy';
        $data['keywords'] = 'privacy-policy, search engine optimization, website ranking';
        $data['description'] = 'Enhance your websites visibility and ranking with the SEO optimization services offered by clicknbuy.';
        $data['canonical'] = 'https://clicknbuy.ai/privacy-policy';
        $data['menu'] = '';

        $this->load->view('pages/privacy-policy', $data);
    }
    public function termsServices()
    {
            $data['title'] = 'terms-services - clicknbuy';
            $data['keywords'] = 'terms-services, search engine optimization, website ranking';
            $data['description'] = 'Enhance your websites visibility and ranking with the SEO optimization services offered by clicknbuy.';
            $data['canonical'] = 'https://clicknbuy.ai/terms_of_service';
            $data['menu'] = '';
    
            $this->load->view('pages/terms_of_service', $data);
        }

    public function saveContact() {
            // $id = "1"; 
            // $data['company'] = $this->Admin_model->get_company_data($id);
            $data['category'] = $this->Admin_model->fetchcategory();  
        
            $this->form_validation->set_rules('name', 'Name', 'required|alpha|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[user.email]');
            $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]');
        
            if ($this->form_validation->run() == FALSE) {
                echo json_encode(['success' => false, 'message' => validation_errors()]);
            } else {
                $contactData = array(
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'subject' => $this->input->post('subject'),
                    'message' => $this->input->post('message'),
                    'currentdate' => date("Y-m-d H:i:s")
                );
        
                if ($this->Admin_model->insert_contact($contactData)) {
                    echo json_encode(['success' => true, 'message' => 'Contact saved successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to save contact']);
                }
            }
        }
        
    public function refund_policy()
    {
        $data['category'] = $this->Admin_model->fetchcategory();
        $data['blog'] = $this->Admin_model->fetchblog();
        $data['title_comp'] = 'Blogs Solutions - Allegient Unified Technology';
        $data['canonical'] = 'https://www.allegientservices.com/blog';
        $data['menu'] = '';
        $this->load->view('pages/refund_policy', $data);
    }


    public function selfhosted()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/selfhosted', $data);
    }

    public function cloudhosted()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/cloudhosted', $data);
    }

    public function professionalservice()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/professionalservice', $data);
    }

    public function hostingservice()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/hostingservice', $data);
    }

    public function commercialsupport()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/commercialsupport', $data);
    }

    public function communityforum()
    {
        $data['menu'] = 'jhbiuhuihu';
        $this->load->view('pages/communityforum', $data);
    }



        

    // <--------------------------------------------------Admin all function  Satrt -------------------------------------------------------->



}





