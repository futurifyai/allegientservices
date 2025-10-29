<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BaseController extends CI_Controller
{


    public function __construct()
	{
		parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('LoginController'); 
        }
        
		$this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->model('Admin_model');
        // $this->load->library('session');
        
		
	}

    public function index(){
        $data['dashbord'] = "Dashboard";

        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        
        $data['recentQuery'] = $this->Admin_model->fetch_recentQuery();
         $data['rating'] = $this->Admin_model->customer_rating(); 
        // print_r($data['recentQuery']);die;

        $data['countService'] = $this->Admin_model->count_services(); 
        $data['countBlog'] = $this->Admin_model->count_blog(); 
        $data['countSlider'] = $this->Admin_model->count_slider(); 
        $data['countUser'] = $this->Admin_model->count_user(); 
        
        $data['countGallery'] = $this->Admin_model->count_gallery(); 
        $data['countAdminUser'] = $this->Admin_model->count_admin();

        $data['countAllQuery'] = $this->Admin_model->count_AllQuery(); 
        $data['countCancelQuery'] = $this->Admin_model->count_CancelQuery(); 
        $data['countDoneQuery'] = $this->Admin_model->count_DoneQuery(); 
        $data['countOpenQuery'] = $this->Admin_model->count_OpenQuery(); 
        $data['countClosedQuery'] = $this->Admin_model->count_ClosedQuery(); 

        
        // echo "<pre>";
        //   print_r($data);die;
        $this->load->view('admin/dashboard',$data);
    }
    
    public function get_donut_data() {
        $data = $this->Admin_model->get_ticket_status_data();
        
        echo json_encode([
            'data' => $data
        ]);
    }

    // <---------------- Add New User --------------------->

    public function AddNewuser()
    {
        $this->form_validation->set_rules('name', 'Username', 'required|min_length[2]|regex_match[/^[a-zA-Z]+$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[user.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('password', 'Create Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
        $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]|matches[password]'); 
        if ($this->form_validation->run() == FALSE) {
            $errors = array(
                'name' => form_error('name'),
                'email'    => form_error('email'),
                'phone'    => form_error('phone'),
                'password' => form_error('password'),
                'cpassword' => form_error('cpassword')
            );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);

        } else {

            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $password = $this->input->post('password');
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $cpassword = $this->input->post('cpassword');
            $chashed_password = password_hash($cpassword, PASSWORD_BCRYPT);
            $currentDate = date("Y-m-d");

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
            }else{
                $image = "Dummy Image";  
            }
                $data = array(
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'image' => $image,
                    'password' => $hashed_password,
                    'cpassword' => $chashed_password,
                    'type' => "admin",
                    'status' => 'inactive',
                    'currentdate'=> $currentDate
                );
                // print_r($data);die;

                $result = $this->Admin_model->user_create($data);
                // print_r($result);die;
                if ($result) {
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'User Create Successfully!',
                        // 'redirect_url' => site_url('myProfile') 
                    ]);

                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while User Create Failed.'
                    ]);
                }
    
            
        }
    }


   
    // <--------------------- My Profile -------------------->
    
     public function myProfile()
    {
        $data['myProfile'] = "My Profile";
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $this->load->view('admin/myProfile', $data);
    }

    public function profile_update()
    {
       $id = $this->input->post('admin_id');
       $email = $this->input->post('email');
       $name = $this->input->post('name');
       $phone = $this->input->post('phone');
       $updateDate = date('Y-m-d');

       if ($id) {
           $match = $this->Admin_model->fetch_profile($id);
           $imagePath = $match['image']; 
        //    $password = $match['password']; 
       }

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
        }else{
            $image = $imagePath;  
        }

            $data = array(
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'image' => $image,
                'updated_at' => $updateDate
            );
            // print_r($data);die;

            $result = $this->Admin_model->update_myProfile($id, $data);
            if ($result) {
                $response = array('success' => true, 'message' => 'Admin Profile Update successfully');
            } else {
                $response = array('success' => false, 'message' => 'Admin Profile Update Failed');
            }
            
            echo json_encode($response);
    }
    
    
    public function admin_update()
    {
        $admin_id = $this->input->post('update_id');
        $profile = $this->Admin_model->fetch_profile($admin_id);
        //   print_r($profile); die;
           
           
        if ($profile) {
            echo json_encode(['success' => true, 'data' => $profile]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Profile not found']);
        }
           
           
           
        // $this->load->view('admin/myProfile', $data);
    }
    
    
    public function change_Password()
    {
      
            $this->form_validation->set_rules('current_password', 'Current Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
            $this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]');
            $this->form_validation->set_rules('cpassword', 'Confirm Password', 'required|min_length[8]|regex_match[/[a-z]/]|regex_match[/[0-9]/]|regex_match[/[!@#$%^&*(),.?":{}|<>]/]|matches[new_password]');
            if ($this->form_validation->run() == FALSE) {
            //    print_r('test');die;
                $errors = array(
                    
                    'currentpassword'    => form_error('current_password'),
                    'newpassword' => form_error('new_password'),
                    'cpassword' => form_error('cpassword')
                    
                );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
            } else {
                // print_r('testing2');die;
                $id = $this->input->post('id');
                $currentpassword = $this->input->post('current_password');
                $newpassword = $this->input->post('new_password');
                $cpassword = $this->input->post('cpassword');
                $updatedate = date("Y-m-d");
              
                $signin = $this->Admin_model->fetch_admin($id);
                  // print_r($password);die;
                if ($signin) {
                    if (password_verify($currentpassword, $signin['password'])) {

                        $hashed_newpassword = password_hash($newpassword, PASSWORD_BCRYPT);
                        $hashed_cpassword = password_hash($cpassword, PASSWORD_BCRYPT);

                        $result = $this->Admin_model->admin_password_update($id ,$hashed_newpassword, $hashed_cpassword);
                        // print_r($result);die;

                        if ($result) {
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'Password Update Successfully!',
                                'redirect_url' => site_url('myProfile')
                            ]);
                        } else {
                            $errors = array(
                                'currentpassword' => 'Some Error. Password Do not Change.',
                                
                            );
                            echo json_encode([
                                'status' => 'error',
                                'errors' => $errors
                            ]);
                        }
                    }else{
                        $errors = array(
                            'currentpassword' => 'Current Password Do Not matched.',
                            
                        );
                        echo json_encode([
                            'status' => 'error',
                            'errors' => $errors
                        ]);

                    }
                } else {

                    $errors = array(
                        'currentpassword' => 'Current Password Do Not matched.',
                        
                    );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
                }
            }
       
    }

    
    //<-------------------  Start Channels ---------------------->

    public function portal(){
        $id = "1";
        $data['portal'] = $this->Admin_model->get_company_data($id);
        $this->load->view('admin/channels/portal', $data);
    }

    // public function save_portal(){

    //     $id = $this->input->post('id');
    //         $portal = $this->Admin_model->get_company_data($id);

    //         $portalurl = $this->input->post('portalurl');
    //         $portalname = $this->input->post('portalname');
    //         $description = $this->input->post('description');
    //         // print_r($portalurl);die;

    //         $createDate = date("Y-m-d");
    //         $currentdate = $portal['portaltext'];

    //         $data ="";
    //         if (!empty($_FILES['image']['name'])) {
    //             $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
    //             $config['allowed_types'] = '*'; 
    //             $config['encrypt_name'] = TRUE;  
    //             $this->upload->initialize($config);

    //             if ($this->upload->do_upload('image')) {
    //                 $uploadData = $this->upload->data();
    //                 $image = $uploadData['file_name'];
    //             } else {
    //                 $image = $portal['file'];
    //                 $this->session->set_flashdata('error', $this->upload->display_errors());
    //                 echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);
    //             }
    //         }else{
    //             $image = $portal['file'];
    //             $this->session->set_flashdata('error', $this->upload->display_errors());
    //             echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);

    //         }

    //             $data = array(
    //                 'portalurl' => $portalurl,
    //                 'portalname' => $portalname,
    //                 'portaltext' => $description,
    //                 'file' => $image,
    //                 'currentdate' => $currentdate,
    //                 'update_date' => $createDate
    //             );
    //             // print_r($data);die;
    //             $result = $this->Admin_model->insert_portals($id ,$data);
    
    //             if ($result) {
    //                 echo json_encode([
    //                     'status' => 'success',
    //                     'message' => 'Message Send Successfully!'
    //                     // 'redirect_url' => site_url('portal')
    //                 ]);
                   
    //             } else {
    //                 echo json_encode([
    //                     'status' => 'error',
    //                     'message' => 'An error occurred while Data Send.'
    //                 ]);
    //             }
         
         
       
    // }

    public function save_portal() {
        // Get POST data
        $id = $this->input->post('id');
        $portal = $this->Admin_model->get_company_data($id);
    
        $portalurl = $this->input->post('portalurl');
        $portalname = $this->input->post('portalname');
        $description = $this->input->post('description');
        
        // Get current date for update
        $createDate = date("Y-m-d");
        $currentdate = $portal['portaltext'];
    
        // Default data initialization
        $image = $portal['file']; // Default image, if no new image is uploaded
    
        // Handle file upload if an image is provided
        if (!empty($_FILES['image']['name'])) {
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; // You can restrict this to specific types like 'jpg|png|gif'
            $config['encrypt_name'] = TRUE;  // Encrypt file name to prevent collision
            $this->upload->initialize($config);
    
            if ($this->upload->do_upload('image')) {
                // If file is uploaded successfully, store the file name
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
            } else {
                // If there is an error during the file upload, use the existing image and return the error message
                $this->session->set_flashdata('error', $this->upload->display_errors());
                echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);
                return; // Exit the function after showing the error
            }
        }
    
        // Prepare data array for database insertion
        $data = array(
            'portalurl' => $portalurl,
            'portalname' => $portalname,
            'portaltext' => $description,
            'file' => $image,
            'currentdate' => $currentdate,
            'update_date' => $createDate
        );
    
        // Insert or update portal data
        $result = $this->Admin_model->insert_portals($id, $data);
    
        if ($result) {
            // If the operation was successful
            echo json_encode([
                'status' => 'success',
                'message' => 'Portal updated successfully!'
            ]);
        } else {
            // If the operation failed
            echo json_encode([
                'status' => 'error',
                'message' => 'An error occurred while updating the portal.'
            ]);
        }
    }
    

// <--------------------- Get GetStarted -------------------------->
    public function GetStarted(){
        $id = "1";
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
       
        $data['portal'] = $this->Admin_model->get_company_data($id);
        $this->load->view('admin/getstarted/getstarted', $data);
    }
        
    //<----------------------- Start Queues --------------------------->
    public function Queues(){
        $data['customer_queues'] = $this->Admin_model->get_customer_queues();
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        
        $this->load->view('admin/queues/queues', $data);
    }


    public function queuenew() {
        $id = "1";  
        $data['company'] = $this->Admin_model->get_company_data($id);
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

        $data['customer_queues'] = $this->Admin_model->get_customer_queues(); 

        $data['assignData'] = $this->Admin_model->fetchassignPerson();
        // print_r($data['customer_queues']);die;
    
        if (!empty($data['customer_queues'])) {
            foreach ($data['customer_queues'] as &$queue) {
                $customer_id = $queue['customer_id'];
                $user = $this->Admin_model->fetch_user($customer_id);
                if (!empty($user)) {
                  
                    $queue['user_fname'] = $user['fname'];
                }
            }
        } else {
            echo 'No customer queues found for this ID.';
        }
        $this->load->view('admin/queuenew/queuenew', $data);
    }


    public function save_assigneParson() {
        $this->form_validation->set_rules('name', 'Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[support_tbl.email]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
    
    
        if ($this->form_validation->run() == FALSE) {
            $errors = array(
                'name' => form_error('name'),
                'email'    => form_error('email'),
                'phone'    => form_error('phone'),
            );
                echo json_encode([
                    'status' => 'error',
                    'errors' => $errors
                ]);
    
        } else {
            $login_id = $this->session->userdata('user_id');
            $loginName = $this->session->userdata('user_name');

            $name = $this->input->post('name');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone'); 
            $createDate = date("Y-m-d");
              
                $data = array(
                    'login_id' => $login_id,
                    'login_name' => $loginName,
                   
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'currentdate' => $createDate
                );
                // print_r($data);die;
                $result = $this->Admin_model->insert_assigneperson($data);
    
                if ($result) {
    
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data Save  Successfully!'
                        // 'view_url' => site_url('commanrequest_view')
                    ]);
    
                    // $this->send_email($customer_id);
                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                }
        }
    }

    public function save_assignData() {

            $assign_id = $this->input->post('assign_id');
            $queue_id = $this->input->post('queue_id');
            // print_r($person_id);die;

            if ($assign_id && $queue_id) {

                $assign_Data = $this->Admin_model->get_Assign_data($assign_id);
                $queue_Data = $this->Admin_model->get_queue_data($queue_id);
                $createDate = date("Y-m-d");

                if ($queue_Data && $assign_Data) {
                    $query_id = $queue_Data['id'];
                    $customer_id = $queue_Data['customer_id'];
                    $query_summary = $queue_Data['summary'];
                    $query_description = $queue_Data['description'];
                    $query_message1 = $queue_Data['message1'];
                    $query_message2 = $queue_Data['message2'];
                    $query_message3 = $queue_Data['message3'];
                    $query_service_type = $queue_Data['service_type'];
                    $query_file = $queue_Data['file'];
                    $query_status = $queue_Data['status'];
                    $query_key = $queue_Data['querykey'];
                    $query_date = $queue_Data['currentdate'];
                    $support_id = $assign_Data['id'];
                    $login_id = $assign_Data['id'];
                    $login_name = $assign_Data['name'];
                    $support_name = $assign_Data['name'];
                    $support_email = $assign_Data['email'];
                    $support_phone = $assign_Data['phone'];
                    $support_date = $assign_Data['currentdate'];

                }
                $data_Assigned = $support_name;

                $data = array(
                        'customer_id' => $customer_id,    
                        'query_key' => $query_key,
                        'login_id' => $login_id,
                        'login_name' => $login_name,
                        'support_id' => $support_id,
                        'support_name' => $support_name,
                        'support_email' => $support_email,
                        'support_phone' => $support_phone,
                        'query_id' => $query_id,
                        'query_summary' => $query_summary,
                        'query_description' => $query_description,
                        'query_message1' => $query_message1,
                        'query_message2' => $query_message2,
                        'query_message3' => $query_message3,
                        'query_service_type' => $query_service_type,
                        'query_file' => $query_file,
                        'query_status' => $query_status,
                        'query_date' => $query_date,
                        'support_date' => $support_date,
                        'currentdate' => $createDate
                );
                // print_r($data);die;
              
                $results = $this->Admin_model->insert_Assigne_Data($data);
                $results2 = $this->Admin_model->update_Assign_person($queue_id,$data_Assigned);

                if ($results) {
                   
                    echo json_encode([
                    'status' => 'success',
                    'message' => 'Data Save  Successfully!',
                    'queuenew' => site_url('queuenew')
                    ]);        
                } else {
                     echo json_encode([
                    'status' => 'error',
                    'message' => 'An error occurred while Data Send.'
                    ]);
                 }
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Missing required data'
                ]);
            }
    }

    

    public function Assigned(){
        $id = "1";
        $data['company'] = $this->Admin_model->get_company_data($id);

        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

        $data['customer_queues'] = $this->Admin_model->get_customer_queues(); 
        $data['assignData'] = $this->Admin_model->fetchassignPerson();

        // print_r($data['assignData']);die;
        // $data['assigningData'] = $this->Admin_model->fetch_assigning_Data();
        // $data['assigningDataId'] = $this->Admin_model->fetch_assigning_Data();

        $this->load->view('admin/queuenew/Assigned', $data);
    }


    public function save_respondToCustomer(){
        $respondId = $this->input->post('respondId');
        $descSystem = $this->input->post('descSystem');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 



        if (empty($respondId) || empty($descSystem) || $descSystem == '<p><br></p>') {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
                $waitCustomer = "Waitnig For Customer";
                $updatedate = date("Y-m-d");
                $data = array(
                    'status' => $waitCustomer,
                    'update_date' => $updatedate
                );
             
                $result = $this->Admin_model->update_respondToCustomer($respondId, $data);
                if ($result) {
                    $customerData = $this->Admin_model->fetch_query($respondId);

                    if ($customerData) {                                        
                   
                        $data1 = array(
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $respondId,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $waitCustomer,
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'pending' => $customerData['pending'],
                            'supporter_request' => $customerData['supporter_request'],
                            'currentdate' => $customerData['currentdate'],
                            
                            // 'customer_id' => $customer_id,
                            'admin_id' => $admin_id,
                            'message' => $descSystem,
                            'update_date' => $updatedate 
                        );

                        // print_r($data1);die;
                        $messageID= $this->Admin_model->insert_messages($data1);
                        // print_r($messageID);die;
                       

                        if ($messageID) {
                            $this->send_email($respondId ,$messageID);
                        }
                    }
            
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data Update  Successfully!'
                        // 'view_url' => site_url('commanrequest_view')
                    ]);
    
                    // $this->send_email($customer_id); 
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                } 
    }

    public function save_inProgress(){

        $inProgressId = $this->input->post('inProgressId');
        $descSystem = $this->input->post('descSystem');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

          
        if (empty($inProgressId) || empty($descSystem) || $descSystem == '<p><br></p>') {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
                $inProgress = "In Progress";
                $updatedate = date("Y-m-d");

                $data = array(
                    'status' => $inProgress,
                    'update_date' => $updatedate
                );
               
                $result = $this->Admin_model->update_inProgress($inProgressId, $data);
                if ($result) {
                    $customerData = $this->Admin_model->fetch_query($inProgressId);

                    if ($customerData) {
                        $data1 = array(
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $inProgressId,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $inProgress,
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'pending' => $customerData['pending'],
                            'supporter_request' => $customerData['supporter_request'],
                            'currentdate' => $customerData['currentdate'],
                            
                            // 'customer_id' => $customer_id,
                            'admin_id' => $admin_id,
                            'message' => $descSystem,
                            'update_date' => $updatedate 
                        );

                        // print_r($data1);die;
                        $messageID= $this->Admin_model->insert_messages($data1);

                        if ($messageID) {
                            $this->send_email($inProgressId ,$messageID);
                        }
                    }

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data Update  Successfully!'
                        // 'view_url' => site_url('commanrequest_view')
                    ]);
    
                    // $this->send_email($customer_id);
                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                }
        
      
      
           
    }

    
    public function save_escalate(){

        $escalateId = $this->input->post('escalateId');
        $descSystem = $this->input->post('descSystem');
        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

          
        if (empty($escalateId) || empty($descSystem) || $descSystem == '<p><br></p>') {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
                $escalate = "EscalateId";
                $updatedate = date("Y-m-d");

                $data = array(
                    'status' => $escalate,
                    'update_date' => $updatedate
                );
               
                $result = $this->Admin_model->update_escalate($escalateId, $data);
                if ($result) {

                    $customerData = $this->Admin_model->fetch_query($escalateId);
                    if ($customerData) {
                        $data1 = array(
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $escalateId,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $escalate,
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'pending' => $customerData['pending'],
                            'supporter_request' => $customerData['supporter_request'],
                            'currentdate' => $customerData['currentdate'],
                            
                            // 'customer_id' => $customer_id,
                            'admin_id' => $admin_id,
                            'message' => $descSystem,
                            'update_date' => $updatedate 
                        );

                        // print_r($data1);die;
                        $messageID= $this->Admin_model->insert_messages($data1);
                        if ($messageID) {
                            $this->send_email($escalateId ,$messageID);
                        }
                    }

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data Update  Successfully!'
                        // 'view_url' => site_url('commanrequest_view')
                    ]);
    
                    // $this->send_email($customer_id);
                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                }
        
      
      
           
    } 


    public function save_pending() {
        // Get input data
        $pendingId = $this->input->post('pendingId');
        $linked = $this->input->post('linked');
        $pending = $this->input->post('pending');
        $descSystem = $this->input->post('descSystem');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

        
        // Validate inputs
        if (empty($pendingId) || empty($descSystem) || $descSystem == '<p><br></p>' || empty($linked) || empty($pending)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
    
        // Define pending status and updated date
        $pendingstatus = "Pending";
        $updatedate = date("Y-m-d");
    
        // Prepare data for update
        $data = array(
            'linked' => $linked,
            'pending' => $pending,
            'status' => $pendingstatus,
            'update_date' => $updatedate
        );
    
        // Perform the update operation
        $result = $this->Admin_model->update_pending($pendingId, $data);
    
        if ($result) {
            // Fetch the customer data after update
            $customerData = $this->Admin_model->fetch_query($pendingId);
            if ($customerData) {
                // Prepare message data
                $data1 = array(
                    'customer_id' => $customerData['customer_id'],
                    'client_tbl_id' => $pendingId,
                    'querykey' => $customerData['querykey'],
                    'assigne_name' => $customerData['assigne_name'],
                    'summary' => $customerData['summary'],
                    'description' => $customerData['description'],
                    'message1' => $customerData['message1'],
                    'message2' => $customerData['message2'],
                    'message3' => $customerData['message3'],
                    'service_type' => $customerData['service_type'],
                    'file' => $customerData['file'],
                    'status' => $pendingstatus,
                    'linked' => $linked,
                    'issue' => $customerData['issue'],  // Assuming you need 'issue' from the database
                    'pending' => $pending,
                    'supporter_request' => $customerData['supporter_request'],
                    'currentdate' => $customerData['currentdate'],
                    // 'customer_id' => $customer_id,
                    'admin_id' => $admin_id,
                    'message' => $descSystem,
                    'update_date' => $updatedate
                );
    
                // Insert new message into the database
                $messageID = $this->Admin_model->insert_messages($data1);
                if ($messageID) {
                    $this->send_email($pendingId ,$messageID);
                }
                if (!$messageID) {
                    // If message insertion fails, log it
                    log_message('error', 'Failed to insert message for pending ID: ' . $pendingId);
                }
            }
    
            // Return success response
            echo json_encode([
                'status' => 'success',
                'message' => 'Data updated successfully!'
            ]);
    
        } else {
            // Return error response if update failed
            echo json_encode([
                'status' => 'error',
                'message' => 'An error occurred while sending data.'
            ]);
        }
    }
    

    public function save_cancel(){
        $cancelId = $this->input->post('cancelId');
        $linked = $this->input->post('linked');
        $resolution = $this->input->post('resolution');
        $descSystem = $this->input->post('descSystem');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

    
        // Validate input fields
        if (empty($cancelId) || empty($descSystem) || $descSystem == '<p><br></p>' || empty($linked) || empty($resolution)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
    
        $status = "Cancel";
        $updatedate = date("Y-m-d");
    
        $data = array(
            'linked' => $linked,
            'supporter_request' => $resolution,
            'status' => $status,
            'update_date' => $updatedate
        );
    
        // Update data in database
        $result = $this->Admin_model->update_cancel($cancelId, $data);
    
        if ($result) {
            // Fetch customer data after successful update
            $customerData = $this->Admin_model->fetch_query($cancelId);
            if ($customerData) {
                $data1 = array(
                    'customer_id' => $customerData['customer_id'],
                    'client_tbl_id' => $cancelId,
                    'querykey' => $customerData['querykey'],
                    'assigne_name' => $customerData['assigne_name'],
                    'summary' => $customerData['summary'],
                    'description' => $customerData['description'],
                    'message1' => $customerData['message1'],
                    'message2' => $customerData['message2'],
                    'message3' => $customerData['message3'],
                    'service_type' => $customerData['service_type'],
                    'file' => $customerData['file'],
                    'status' => $status,
                    'linked' => $linked,
                    'supporter_request' => $resolution,
                    'currentdate' => $customerData['currentdate'],
                    // 'customer_id' => $customer_id,
                    'admin_id' => $admin_id,
                    'message' => $descSystem,
                    'update_date' => $updatedate 
                );
    
                // Insert new message in the messages table
                $messageID = $this->Admin_model->insert_messages($data1);
                if ($messageID) {
                    $this->send_email($cancelId ,$messageID);
                }
            }
            
            echo json_encode([
                'status' => 'success',
                'message' => 'Data Update Successfully!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'An error occurred while updating the data.'
            ]);
        }
    }
    
    public function save_resolved(){
        $resolveId = $this->input->post('resolveId');
        $linked = $this->input->post('linked');
        $resolution = $this->input->post('resolutionresolve');
        $descSystem = $this->input->post('descSystem');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

    
        // Validate input fields
        if (empty($resolveId) || empty($descSystem) || $descSystem == '<p><br></p>' || empty($linked) || empty($resolution)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
    
        $status = "Resolved";
        $updatedate = date("Y-m-d");
    
        $data = array(
            'linked' => $linked,
            'supporter_request' => $resolution,
            'status' => $status,
            'update_date' => $updatedate
        );
    
        // Update data in database
        $result = $this->Admin_model->update_resolved($resolveId, $data);
    
        if ($result) {
            // Fetch customer data after successful update
            $customerData = $this->Admin_model->fetch_query($resolveId);
            if ($customerData) {
                $data1 = array(
                    'customer_id' => $customerData['customer_id'],
                    'client_tbl_id' => $resolveId,
                    'querykey' => $customerData['querykey'],
                    'assigne_name' => $customerData['assigne_name'],
                    'summary' => $customerData['summary'],
                    'description' => $customerData['description'],
                    'message1' => $customerData['message1'],
                    'message2' => $customerData['message2'],
                    'message3' => $customerData['message3'],
                    'service_type' => $customerData['service_type'],
                    'file' => $customerData['file'],
                    'status' => $status,
                    'linked' => $linked,
                    'supporter_request' => $resolution,
                    'currentdate' => $customerData['currentdate'],
                    // 'customer_id' => $customer_id,
                    'admin_id' => $admin_id,
                    'message' => $descSystem,
                    'update_date' => $updatedate 
                );
    
                // Insert new message in the messages table
                $messageID = $this->Admin_model->insert_messages($data1);
                if ($messageID) {
                    $this->send_email($resolveId ,$messageID);
                }
            }
    
            echo json_encode([
                'status' => 'success',
                'message' => 'Data Update Successfully!'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'An error occurred while updating the data.'
            ]);
        }
    }
    

    public function save_support(){
        // print_r("test");die;
        $queueId = $this->input->post('queueId');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 

       
        if (empty($queueId)) {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
                $status = "Waiting For Support";
                $updatedate = date("Y-m-d");

                $data = array(
                    'status' => $status,
                    'update_date' => $updatedate
                );
                // print_r($data);die;
                $result = $this->Admin_model->update_support($queueId, $data);
                if ($result) {

                    $customerData = $this->Admin_model->fetch_query($queueId);
                    if ($customerData) {
                        $data1 = array(
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $queueId,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $status,
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'supporter_request' => $resolution,
                            'currentdate' => $customerData['currentdate'],
                            // 'customer_id' => $customer_id,
                            'admin_id' => $admin_id,
                            'message' => $descSystem,
                            'update_date' => $updatedate 
                        );

                        // print_r($data1);die;
                        $messageID= $this->Admin_model->insert_messages($data1);
                        if ($messageID) {
                            $this->send_email($queueId ,$messageID);
                        }
                    }
    
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Status Update  Successfully!'
                        // 'view_url' => site_url('queuenew')
                    ]);
    
                    // $this->send_email($customer_id);
                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                }
        
      
      
           
    }


    public function Unassigned(){
        $id = "1";  
        $data['company'] = $this->Admin_model->get_company_data($id);
        $data['customer_queues'] = $this->Admin_model->get_customer_queues(); 

        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

        $data['assignData'] = $this->Admin_model->fetchassignPerson();
        // print_r($data['customer_queues']);die;
    
        if (!empty($data['customer_queues'])) {
            foreach ($data['customer_queues'] as &$queue) {
                $customer_id = $queue['customer_id'];
                $user = $this->Admin_model->fetch_user($customer_id);
                if (!empty($user)) {
                  
                    $queue['user_fname'] = $user['fname'];
                }
            }
        } else {
            echo 'No customer queues found for this ID.';
        }

        $this->load->view('admin/queuenew/unassigned', $data);
    }


    public function close_query(){

        $queryId = $this->input->post('queryId');
        // print_r($id);die;
          
        if (!empty($queryId)) {

            $status = "Closed";
            $updatedate = date("Y-m-d");

            $data = array(
                'status' => $status,
                'update_date' => $updatedate
            );

            $result = $this->Admin_model->update_closed($queryId, $data);
            print_r($result);die;

            if ($result) {
                // $customerData = $this->Admin_model->fetch_query($queryId);
                // print_r($customerData);die;
                // if ($customerData) {
                //     $data1 = array(
                //         'customer_id' => $customerData['customer_id'],
                //         'client_tbl_id' => $escalateId,
                //         'querykey' => $customerData['querykey'],
                //         'assigne_name' => $customerData['assigne_name'],
                //         'summary' => $customerData['summary'],
                //         'description' => $customerData['description'],
                //         'message1' => $customerData['message1'],
                //         'message2' => $customerData['message2'],
                //         'message3' => $customerData['message3'],
                //         'service_type' => $customerData['service_type'],
                //         'file' => $customerData['file'],
                //         'status' => $escalate,
                //         'linked' => $customerData['linked'],
                //         'issue' => $customerData['issue'],
                //         'pending' => $customerData['pending'],
                //         'supporter_request' => $customerData['supporter_request'],
                //         'currentdate' => $customerData['currentdate'],
                        
                //         'message' => $descSystem,
                //         'update_date' => $updatedate 
                //     );

                //     // print_r($data1);die;
                //     $messageID= $this->Admin_model->insert_messages($data1);
                //     if ($messageID) {
                //         $this->send_email($escalateId ,$messageID);
                //     }
                // }

                echo json_encode([
                    'status' => 'success',
                    'message' => 'Data Update  Successfully!'
                    // 'view_url' => site_url('commanrequest_view')
                ]);

                // $this->send_email($customer_id);
               
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'An error occurred while Data Send.'
                ]);
            }
            
        }  
           
    }

    public function save_BackProgress(){

        $inProgressId = $this->input->post('escalateId');
        // print_r($inProgressId);die;
        $descSystem = $this->input->post('descSystem');
          
        if (empty($inProgressId) || empty($descSystem) || $descSystem == '<p><br></p>') {
            echo json_encode(array('status' => 'error', 'message' => 'Please fill in all fields with a valid response.'));
            return;
        }
                $inProgress = "In Progress";
                $updatedate = date("Y-m-d");

                $data = array(
                    'status' => $inProgress,
                    'update_date' => $updatedate
                );
               
                $result = $this->Admin_model->update_inProgress($inProgressId, $data);
                if ($result) {
                    $customerData = $this->Admin_model->fetch_query($inProgressId);

                    if ($customerData) {
                        $data1 = array(
                            'customer_id' => $customerData['customer_id'],
                            'client_tbl_id' => $inProgressId,
                            'querykey' => $customerData['querykey'],
                            'assigne_name' => $customerData['assigne_name'],
                            'summary' => $customerData['summary'],
                            'description' => $customerData['description'],
                            'message1' => $customerData['message1'],
                            'message2' => $customerData['message2'],
                            'message3' => $customerData['message3'],
                            'service_type' => $customerData['service_type'],
                            'file' => $customerData['file'],
                            'status' => $inProgress,
                            'linked' => $customerData['linked'],
                            'issue' => $customerData['issue'],
                            'pending' => $customerData['pending'],
                            'supporter_request' => $customerData['supporter_request'],
                            'currentdate' => $customerData['currentdate'],
                            
                            'message' => $descSystem,
                            'rating' => "4",
                            'update_date' => $updatedate 
                        );

                        // print_r($data1);die;
                        $messageID= $this->Admin_model->insert_messages($data1);

                        if ($messageID) {
                            $this->send_email($inProgressId ,$messageID);
                        }
                    }

                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Data Update  Successfully!'
                        // 'view_url' => site_url('commanrequest_view')
                    ]);
    
                    // $this->send_email($customer_id);
                   
                } else {
                    echo json_encode([
                        'status' => 'error',
                        'message' => 'An error occurred while Data Send.'
                    ]);
                }
           
    }




     //<----------------  orderlist -------------------->
     public function orderlist(){
        $data['orderlist'] = "orderlist";
        $data['total_order'] = $this->Admin_model->total_order_count();
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

         $data['total_orderSuccess'] = $this->Admin_model->total_order_count_success();
         $data['total_orderFailed'] = $this->Admin_model->total_order_count_failed();
        $this->load->view('admin/order/orderList', $data);
    } 
    

    public function fetch_Orderlist() {
        // Fetch all closed messages data
        $data = $this->Admin_model->fetch_AllClosed_mgs();
        
        // If no data is returned, exit early
        if (empty($data)) {
            echo json_encode(['message' => 'No data found in fetch_AllClosed_mgs.']);
            return;
        }
    
            // Prepare the output
            $output = array(
                "draw" => intval($this->input->get('draw')),
                "recordsTotal" => count($data),
                "recordsFiltered" => count($data),
                "data" => array_map(function($entry) use ($customer_map) {
                    // Get the customer data for the current entry
                    $customer_id = $entry['customer_id'] ?? null;
                    $customer_data = $customer_map[$customer_id] ?? null;
    
                    // Prepare the final response for each order
                    return array(
                        "id" => $entry['id'] ?? null,
                        "fname" => $entry['fname'] ?? '',
                        "email" => $entry['email'] ?? '',
                        "login_status" => $entry['login_status'] ?? null,
                        "company_name" => $entry['company_name'] ?? '',
                        "company_contact" => $entry['company_contact'] ?? '',
                        "company_email" => $entry['company_email'] ?? '',
                        "currentdate" => $entry['currentdate'] ?? '',
                        "customer_name" => $customer_data['fname'] ?? '',
                        "customer_email" => $customer_data['email'] ?? '',
                        "customer_contact" => $customer_data['phone'] ?? '', // Assuming phone is available in related_data
                    );
                }, $data)
            );
   
            echo json_encode($output);
    }




    public function order_view(){

        $order_id = $this->input->get('id');
       
        if (!$order_id) {
            echo "Invalid parameters!";
            return; 
        } else {
           
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id);
            $data['cat_total'] = $this->Admin_model->cat_Data();
            $data['category'] = $this->Admin_model->fetchcategory();
    
            $order_data = $this->Admin_model->get_Order_by_id($order_id);

            $data['order_Data'] = [];
            $data['orderDetails'] = 'Customer All Order Details';
    
            if (!empty($order_data)) {
                foreach ($order_data as $order) {
                    if (!empty($order['variant_id'])) {
                        $variant_ids = explode(',', $order['variant_id']);
                        $quantities = !empty($order['quantity']) ? explode(',', $order['quantity']) : [];
    
                        $product_details = $this->Admin_model->getProductsByIds($variant_ids);

                        $order['product_details'] = [];
                        foreach ($product_details as $index => $product) {
                            $product['quantity'] = $quantities[$index] ?? 0;
                            $order['product_details'][] = $product; 
                        }

                    } else {
                        $order['product_details'] = [];
                    }
                    $data['order_Data'][] = $order;
                }
            } else {
            
                $data['order_Data'] = [];
            }
    
            $this->load->view('admin/order/order_view.php', $data);  
        }
    }

    public function order_details() {

        $order_id = $this->input->get('id');
        $customer_id = $this->input->get('customer_id');
    
        if (!$order_id || !$customer_id) {
            echo "Invalid parameters!";
            return; 
        } else {
          
            $data['cat_total'] = $this->Admin_model->cat_Data();
            $data['category'] = $this->Admin_model->fetchcategory();
            $data['customer_details'] = $this->Admin_model->get_Customer_details($customer_id);
    
            $order_data = $this->Admin_model->get_Order_by_id($order_id);
        
            $data['order_Data'] = [];
            $data['orderDetails'] = 'Customer All Order Details';
    
            if (!empty($order_data)) {
                foreach ($order_data as $order) {
                    if (!empty($order['variant_id'])) {
                        $variant_ids = explode(',', $order['variant_id']);
                        $quantities = !empty($order['quantity']) ? explode(',', $order['quantity']) : [];
    
                        $product_details = $this->Admin_model->getProductsByIds($variant_ids);
                        // echo "<pre>";
                        // print_r($product_details);die;

                        $order['product_details'] = [];
                        foreach ($product_details as $index => $product) {
                            $product['quantity'] = $quantities[$index] ?? 0;
                            $order['product_details'][] = $product; 
                        }

                    } else {
                        $order['product_details'] = [];
                    }
                    $data['order_Data'][] = $order;
                }
            } else {
            
                $data['order_Data'] = [];
            }
    
           
            // echo "<pre>";
            // print_r($data);  
            // die;
            $this->load->view('admin/order/order_details', $data);
        }
    }

    public function orderDetails(){
        $data['orderDetails'] = "Order Details";
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

        $this->load->view('admin/order/orderDetails', $data);
    }
    
    public function order_delete_page() {
        $data['order_id'] = $this->input->get('id');
       
        if ($data['order_id']) {
            // $this->load->view('admin/product/product_delete', $data);
            $this->load->view('admin/order/order_delete', $data);
        } 
       
    }

    
     public function closeData(){
        $id = "1";
        $data['company'] = $this->Admin_model->get_company_data($id);

        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        if (isset($_GET['id'])) {
            $ids = explode(',', $_GET['id']); 
            $id = $ids['0'];
            // print_r($id);die;
            $querySingle = $this->Admin_model->fetch_query_single($id);
            $data['querySingle'] = $querySingle;
            $customer_id = $querySingle['customer_id'];
            $data['customer'] = $this->Admin_model->fetch_user($customer_id);
        
            $querySingleMsg = $this->Admin_model->fetch_query_Msg($id);
            $data['queryDone'] = $this->Admin_model->fetch_queries($ids);

            // Step 1: Collect IDs
            $admin_ids = [];
            $customer_ids = [];

            foreach ($querySingleMsg as $item) {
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
            foreach ($querySingleMsg as &$msg) {
                if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                    $msg['user_info'] = $admin_map[$msg['admin_id']] ?? null;
                } else {
                    $msg['user_info'] = $user_map[$msg['customer_id']] ?? null;
                }
            }

            unset($msg); // break reference

            $data['querySingleMsg']= $querySingleMsg;



            //     echo "<pre>";
            //    print_r($data['queryDone']);die;

        } else {
            echo "No IDs provided.";
        }
        $this->load->view('admin/order/closedData', $data);
    }

    public function fetch_queryData() {
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
    
        $tabNumber = $this->input->post('tabNumber'); 
        $data = $this->Admin_model->fetch_data_by_tab($tabNumber);
    
        if (empty($data)) {
            echo json_encode(['error' => 'No data found for this tab.']);
            return;
        }
    
        $id = $data[0]['id'];
        $customer_id = $data[0]['customer_id'];
    
        $querySingleMsg = $this->Admin_model->fetch_query_Msg($id);
    
        // Step 1: Collect unique admin and customer IDs
        $admin_ids = [];
        $customer_ids = [];
    
        foreach ($querySingleMsg as $item) {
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
        
    
        foreach ($querySingleMsg as &$msg) {
            if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                $msg['user_info'] = $admin_map[(int)$msg['admin_id']] ?? null;
            } else {
                $msg['user_info'] = $user_map[(int)$msg['customer_id']] ?? null;
            }
        }
        unset($msg);
        
        $data['querySingleMsg'] = $querySingleMsg;

        // echo "<pre>";
        //  print_r($data['querySingleMsg']);die; 
    
    
        echo json_encode($data);
    }
    
    public function view_queue($queue_id) {
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
       
        $queue_detail = $this->Admin_model->get_queue_by_id($queue_id);
        // print_r($queue_detail);die;
        $data['queue_detail'] = $queue_detail; 

        $msg_id = $queue_detail['id'];
        $customer_id = $queue_detail['customer_id'];

        $data['customerData'] = $this->Admin_model->fetch_user($customer_id);

        $query_Msg = $this->Admin_model->get_queue_msg($msg_id);

         // Step 1: Collect IDs
         $admin_ids = [];
         $customer_ids = [];

         foreach ($query_Msg as $item) {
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
         foreach ($query_Msg as &$msg) {
             if (!empty($msg['admin_id']) && $msg['admin_id'] != 0) {
                 $msg['user_info'] = $admin_map[$msg['admin_id']] ?? null;
             } else {
                 $msg['user_info'] = $user_map[$msg['customer_id']] ?? null;
             }
         }

         unset($msg); // break reference

         $data['queue_msg'] = $query_Msg;


        // echo "<pre>";
        // print_r($data['queue_msg']);die;
        $data['queuePage'] = "Queues Page";

        $this->load->view('admin/queuenew/queue_detail_view', $data);
    }



    public function save_comment() {
        // print_r('test jobb');die;
        $description = $this->input->post('summary');
        $query_id = $this->input->post('query_id');

        $user_id = $this->session->userdata('user_id'); 
        // print_r($user_id);die;
        if ($user_id) {
            $admin_id = $user_id;
            // $cust_id = $this->session->userdata('customer_id'); 
            // $customer_id = $cust_id;
        }else{
            $admin_id = "0";
            $customer_id = "0";
        } 
    
        if (empty($description)) {
            echo json_encode(['status' => 'error', 'message' => 'Description is required']);
            return;
        }
    
        if ($query_id) {
            $customerData = $this->Admin_model->fetch_query($query_id);
            //  print_r($customerData);die;
    
            $updatedate = date("Y-m-d");
            // $customer_id = $this->session->userdata('customer_id');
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
                    
                    // 'customer_id' => $customer_id,
                    'admin_id' => $admin_id,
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



    public function send_email($resultid = null, $messageID = null)
    {
    //   print_r($messageID);die;
        $this->load->library('email');
        if (!empty($resultid)) {
            $clientData = $this->Admin_model->fetch_client($resultid);
            $customer_id = $clientData['customer_id'];
            // print_r($clientData);die;

            $dataUser = $this->Admin_model->fetch_user($customer_id);
            //  print_r($dataUser);die;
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
                'mailtype'  => 'text',                
                'charset'   => 'utf-8',
                'newline'   => "\r\n",
            ]);

            // Extract client data
            $summary = $clientData['summary'];                   
            $querykey = $clientData['querykey'];
            $status = $clientData['status'];


            // if (!empty($status) && $status == "Waiting For Customer") {
            //     $url = base_url('commanrequest_view/' . intval($resultid)); 
            // } else if (!empty($status) && $status == "In Progress") { 
            //     $url = base_url('commanrequest_view/' . intval($resultid)); 
            // } else if (!empty($status) && $status == "EscalateId") { 
            //     $url = base_url('commanrequest_view/' . intval($resultid)); 
            // } else if (!empty($status) && $status == "Pending") { 
            //     $url = base_url('commanrequest_view/' . intval($resultid)); 
            // } else if (!empty($status) && $status == "Cancel") {
            //     $url = base_url('review_queue/' . intval($resultid)); 
            // } else if(!empty($status) && $status == "Resolved") {
            //     $url = base_url('review_queue/' . intval($resultid));
            // }else{
            //     $url = base_url('commanrequest_view/' . intval($resultid));
            // }
            
            
            
            
            if (!empty($status) && in_array($status, ["Waiting For Customer", "In Progress", "EscalateId", "Pending"])) {
                $url = base_url('commanrequest_view/' . intval($resultid) . '?mgsid=' . urlencode($mgsid));
            } else if (!empty($status) && in_array($status, ["Cancel", "Resolved"])) {
                $url = base_url('review_queue/' . intval($resultid) . '?mgsid=' . urlencode($mgsid));
            } else {
                $url = base_url('commanrequest_view/' . intval($resultid) . '?mgsid=' . urlencode($mgsid));
            }

            

            if (!empty($messageID)) {
                $clientMsg = $this->Admin_model->fetch_msg($messageID);
                // print_r($clientMsg);die;
                $description = $clientMsg['message'];

                $supporter_request = $clientMsg['supporter_request'];  
                if (!empty($supporter_request)&& $supporter_request == "supporter request") {
                    
                }else{
                    $Resolution = "Resolution : - " . $supporter_request;
                }
               

                $statuss = $clientMsg['status'];
                $status = "Query status : - " . $statuss;
            }else{
                $description = $clientData['description'];
            }
            

            // Extract user data
            $fname = $dataUser['fname'];
            $email = $dataUser['email'];
            $customer_no = $dataUser['customer_no'];
            $company_name = $dataUser['company_name'];
            $company_contact = $dataUser['company_contact'];
            $company_email = $dataUser['company_email'];
            $currentdate = $dataUser['currentdate'];

            // $url = base_url('commanrequest_view/' . intval($resultid)); 
            $urlmsg = "Please copy the link below and paste it into your browser to access the response: ";
            $bstmsg = "Thanks & best regards,";
            $sup = "Team Support ";
            $comp_name = "Allegient Unified Technology Pvt Ltd ";

            $otherurl1 = "Click Here for Support any time  🚀
            http://localhost/public_html/";

            $otherurl2 = "Stay Updated with the Latest in AI & Buy Online Software  🚀
            https://futurifyai.in/    |    https://clicknbuy.ai/   |  https://zarishi.com/";

           
            // print_r($url);die;
            // Email subject
            $subject = "$customer_no - $company_name";
            $supportemail = "globalsupport@allegientservices.com";

            // Message body
            $message_body = '
                Hello, Mr / Mrs<br><br>
                ' . $Resolution . '<br>
                ' . $description . '<br>
                ' . $status . '<br>
                 <strong>' . $urlmsg . '<br></strong>
                ' . $url . '<br><br><br><br><br>
                 <strong>' . $bstmsg . '<br></strong>
                ' . $sup . '<br>
                ' . $comp_name . '<br>
                ' . $otherurl1 . '<br>
                ' . $otherurl2 . '
            ';


            // Set the email details
            $this->email->set_mailtype("html");
            $this->email->from('sales@team365.io', 'Allegient Support Team');
            // $this->email->to($email . ',' . $supportemail); 
            $this->email->to($email);              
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
    

    


   









































































     //<---------------------  Vendor Add ------------------->



        public function save_vendor() {
       
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('phone', 'Phone', 'required');
        
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('admin/index');
            } else {
                $name = $this->input->post('name');
                $email = $this->input->post('email');
                $phone = $this->input->post('phone');
                $address = $this->input->post('address');

                // $description = $this->input->post('description');
                $currentDate = date("Y-m-d");
                
                $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
                $config['allowed_types'] = '*'; 
                // $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;  
        
                $this->upload->initialize($config);
        
                if (!$this->upload->do_upload('image')) {
                    $error = $this->upload->display_errors();
                    echo json_encode(['success' => false, 'message' => $error]);
                } else {
                    $uploadData = $this->upload->data();
                    $image = $uploadData['file_name'];
        
                    $data = array(
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'address' => $address,
                        'image' => $image,
                        'currentdate'=> $currentDate
                    );
                    // print_r($data);die;
                    $this->Admin_model->vendor_save($data);
        
                    echo json_encode(['success' => true, 'message' => 'Vendor Save Successfully', 'msg' => 'Vendor Failed']);
                }
            }
        }

    // <--------- Start Products -------------------->
        public function product(){
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        
            $data['Products'] = "Products";
            $data['category'] = $this->Admin_model->fetchcategory(); 
             $data['vendor'] = $this->Admin_model->fetchvendor(); 
            // print_r($data['category']);die;
            $this->load->view('admin/product/product', $data);
        } 

        public function productList(){
            
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
            $data['productList'] = "productList";
            $data['totalProduct'] = $this->Admin_model->fetch_product_total();
            $data['activeProduct'] = $this->Admin_model->fetch_product_active();
            $data['inactiveProduct'] = $this->Admin_model->fetch_product_inactive();
            $this->load->view('admin/product/productList', $data);
        } 

        public function save_product() {
            $name = $this->input->post('name');
            $sku = $this->input->post('sku');
            $barcode = $this->input->post('barcode');
            $title = $this->input->post('title');
            $short_description = $this->input->post('short_description');
            $add_information = $this->input->post('add_information');
            $systam_requirements = $this->input->post('systam_requirements');
            $reviews = $this->input->post('reviews');
            $status = $this->input->post('statusorg');
            $tags = $this->input->post('producttags');
            $description = $this->input->post('description');
 
            // print_r('test');die; 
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
                
                
                $cat_Data = $this->input->post('categoryorg');
                $cat_types = explode(':',$cat_Data);

                $cat_id=$cat_types[0];
                $cat_name=$cat_types[1];

                $sub_catData = $this->input->post('subcategoryorg');
                $sub_categorytypes = explode(':',$sub_catData);

                $categorytypeid=$sub_categorytypes[0];
                $categoryname=$sub_categorytypes[1];
                
                $vendor = $this->input->post('vendor');
                $vendortype = explode(':',$vendor);
                 
                $vendor_id = $vendortype[0];
                $vendor_name = $vendortype[1];
                 

                $data = array(
                    'name' => $name,
                    'sku' => $sku,
                    'barcode' => $barcode,
                    'title' => $title,
                    'short_description' => $short_description,
                    'add_information' => $add_information,
                    'systam_requirements' => $systam_requirements,
                    'reviews' => $reviews,
                    'description' => $description,
                    'vendor_id' => $vendor_id,
                    'vendor_name' => $vendor_name,
                    'cat_id' => $cat_id,
                    'cat_name' => $cat_name,
                    'sub_cat_id' => $categorytypeid,
                    'sub_cat_name' => $categoryname,
                    'status' => $status,
                    'tags' => $tags,
                    'product_img' => $image
                );

            }

            // print_r($data);die;
            // Save product data using model
            $result = $this->Admin_model->insert_product($data);
            //  print_r($result);die;
        
            if ($result) {
                $response = array('success' => true, 'message' => 'Product saved successfully');
            } else {
                $response = array('success' => false, 'message' => 'Failed to save product');
            }
            
            echo json_encode($response);
        }

        public function fetch_Product() {
            $data = $this->Admin_model->fetchProduct();
            // print_r($data);die;

            $output = array(
                "draw" => intval($this->input->get('draw')),
                "recordsTotal" => count($data),
                "recordsFiltered" => count($data),
                "data" => array_map(function($item) {
                    return array(
                        "id" => $item['id'] ?? null,  
                        "cat_id" => $item['cat_id'] ?? null,  
                        "sub_cat_name" => $item['sub_cat_name'] ?? '',
                        "cat_name" => $item['cat_name'] ?? '',
                        "name" => $item['name'] ?? '',
                        "sku" => $item['sku'] ?? '',
                        "barcode" => $item['barcode'] ?? '',
                        "title" => $item['title'] ?? '',
                        "year" => $item['year'] ?? '',
                        "actul_price" => $item['actul_price'] ?? 0,
                        "total_price" => $item['total_price'] ?? 0,
                        "discount_price" => $item['discount_price'] ?? 0,
                        "vendor_id" => $item['vendor_id'] ?? null,  
                        "vendor_name" => $item['vendor_name'] ?? '',
                        "collection" => $item['collection'] ?? '',
                        "status" => $item['status'] ?? '',
                        "delete_status" => $item['delete_status'] ?? '',
                        "currentdate" => $item['currentdate'] ?? '',
                        "datetime" => $item['datetime'] ?? '',
                        "tags" => $item['tags'] ?? '',
                        "product_img" => $item['product_img'] ?? ''
                    );
                }, $data)
            );
            // print_r($output);die;
            echo json_encode($output);
        }

        public function product_update(){
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
            $data['Product_Update'] = "Product Update";
            $data['vendor'] = $this->Admin_model->fetchvendor();
            $product_id = $this->input->get('id');
            
            if (empty($product_id)) {
                show_error('No Product ID provided');
            }
            $product_data = $this->Admin_model->get_Product_by_id($product_id);
            // print_r($product_data);die;

            if ($product_data) {
                $data['cat_total'] = $this->Admin_model->cat_Data();
                // print_r($category_data);die;
                $data['product'] = $product_data;
                $this->load->view('admin/product/product_update', $data);  
            } else {
                show_error('Product not found');
            }  
        } 

        
        public function update_product() {
            // Get product details from POST data
            $p_id = $this->input->post('p_id');
            $name = $this->input->post('name');
            $sku = $this->input->post('sku');
            $barcode = $this->input->post('barcode');
            $title = $this->input->post('title');

            $short_description = $this->input->post('short_description');
            $add_information = $this->input->post('add_information');
            $systam_requirements = $this->input->post('systam_requirements');
            $reviews = $this->input->post('reviews');
            $description = $this->input->post('description');

            $vendor = $this->input->post('vendor');
            $vendorType = explode(':', $vendor);
            $vendor_id = $vendorType[0]; 
            $vendor_name = $vendorType[1];

            $update_date = date('Y-m-d'); 
        
            // Process category and subcategory
            $cat_Data = $this->input->post('categoryorg');
            $cat_types = explode(':', $cat_Data);
            $cat_id = $cat_types[0]; 
            $cat_name = $cat_types[1]; 
        
            $sub_catData = $this->input->post('subcategoryorg');
            $sub_categorytypes = explode(':', $sub_catData);
            $categorytypeid = $sub_categorytypes[0]; 
            $categoryname = $sub_categorytypes[1]; 
        
            $match = $this->Admin_model->get_product_image($p_id);
            $imagePath = $match['product_img'];
        
         
            $image = ""; 
            
            if (!empty($_FILES['image']['name'])) {
                $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
                $config['allowed_types'] = 'jpg|jpeg|png|gif'; // Define allowed file types
                $config['encrypt_name'] = TRUE;  
                $this->upload->initialize($config);
                
                if ($this->upload->do_upload('image')) {
                    $uploadData = $this->upload->data();
                    $image = $uploadData['file_name']; 
                } else {
                    $this->session->set_flashdata('error', $this->upload->display_errors());
                    echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);
                    return; 
                }
            } else {
                $image = $imagePath;
            }
          
            // Prepare the data array for updating the product
            $data = array(
                'name' => $name,
                'sku' => $sku,
                'barcode' => $barcode,
                'title' => $title,
                'short_description' => $short_description,
                'add_information' => $add_information,
                'systam_requirements' => $systam_requirements,
                'reviews' => $reviews,
                'description' => $description,

                'vendor_id' => $vendor_id,
                'vendor_name' => $vendor_name,

                'cat_id' => $cat_id,
                'cat_name' => $cat_name,
                'sub_cat_id' => $categorytypeid,
                'sub_cat_name' => $categoryname,
                'status' => $this->input->post('statusorg'),
                'tags' => $this->input->post('producttags'),
                'product_img' => $image,
                'update_date' => $update_date,
            );
        
            // echo "<pre>";
            // print_r($data); die;
        
            $p_update = $this->Admin_model->update_product($p_id, $data);
        
            if ($p_update) {
                $response = array('success' => true, 'message' => 'Product updated successfully');
            } else {
                $response = array('success' => false, 'message' => 'Failed to update product');
            }
        
            echo json_encode($response); 
        }
        

        public function product_delete_page() {
            
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
            $data['p_id'] = $this->input->get('id');
            
            if ($data['p_id']) {
                $this->load->view('admin/product/product_delete', $data);
            } 
           
        }
        
        public function product_delete() {
            $p_id = $this->input->post('delete_id');
            // print_r($category_id);die;
            $delete = $this->Admin_model->product_delete($p_id);
                if ($delete) {
                    $this->session->set_flashdata('success', 'Data Delete Successfully');
                    echo json_encode(['success' => true, 'message' => 'Data Delete Successfully']);
                   }else{
                    $this->session->set_flashdata('error', 'Data Delete Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Delete Failed']);
                }
        } 

        public function product_delete_Cancel() {
            $category_id = $this->input->post('delete_id');
            // print_r($category_id);die;
                if ($category_id) {
                    $this->session->set_flashdata('success', 'Data Operation Failed');
                    echo json_encode(['success' => true, 'message' => 'Data Operation Failed']);
                   
                   }else{
                    $this->session->set_flashdata('error', 'Data Operation Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Operation Failed']);
                }     
        }

        // Product Variant
        public function variantlist(){
            
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
            $data['productList'] = "product Variant list";
            $data['product'] = $this->Admin_model->fetchProduct();
            
            $data['totalVariant'] = $this->Admin_model->fetch_variant_total();
            $data['activeVariant'] = $this->Admin_model->fetch_variant_active();
            $data['inactiveVariant'] = $this->Admin_model->fetch_variant_inactive();
            $this->load->view('admin/product/variantlist', $data);
        } 

          public function saveProductFeatures() {

            $this->form_validation->set_rules('product', 'Product Name', 'required');
            $this->form_validation->set_rules('pricetype', 'Price Type', 'required');
            $this->form_validation->set_rules('productprice', 'Product Price', 'required');
            $this->form_validation->set_rules('productDiscountedPrice', 'Product Discounted Price in (%)', 'required');
            $this->form_validation->set_rules('additional_info', 'Additional Information', 'required');
            $this->form_validation->set_rules('system_req', 'System Requrement', 'required');
            $this->form_validation->set_rules('status', 'Status ', 'required');
    
            if ($this->form_validation->run() == FALSE) {
                $this->load->view('admin/variantlist');
            } else {
                
                $variant_id = $this->input->post('updateID');
                if ($variant_id) {
                    $variant = $this->Admin_model->fetch_Single_variant($variant_id);
                    $imageupdate = $variant['variant_img'];
                }

                $productData = $this->input->post('product');
                $image = $this->input->post('img');
                // print_r($productData);die;
                $pricetype = $this->input->post('pricetype');
                $productprice = $this->input->post('productprice');
                $productDiscountedPrice = $this->input->post('productDiscountedPrice');
                $discount_price = $productprice* $productDiscountedPrice / 100;
                $total_price = $productprice - $discount_price;
                $additional_info = $this->input->post('additional_info');
                $system_req = $this->input->post('system_req');
                $title = $this->input->post('title');
                $price_desc = $this->input->post('price_desc');
                $status = $this->input->post('status');
                $currentDate = date("Y-m-d");
                $groupData = $this->input->post('group-a');  
                // print_r($groupData); die;  
                if (!empty($productData)) {
                    $productParts = explode(':', $productData);
                    $productId = $productParts[0];
                    $productName = $productParts[1];
                    $cat_id = $productParts[2];
                    $sub_cat_id = $productParts[3];
                    $vendor_id = $productParts[4];

                    $product_img = $productParts[5];
                    if ($product_img === "undefined") {
                        $image = $imageupdate;
                    } else {
                        $image = $product_img;
                    }
                    // Prepare arrays to store the data
                    $licenseData = [];
                    foreach ($groupData as $group) {
                        $licenseData[] = isset($group['variant_feature']) ? $group['variant_feature'] : '';
                    }
                    // Implode the arrays into strings to save in the database
                    $licenseString = implode("<br>", $licenseData);

                    $data = [
                        'product_id' => $productId,
                        'product_name' => $productName,
                        'cat_id' => $cat_id,
                        'sub_cat_id' => $sub_cat_id,
                        'vendor_id' => $vendor_id,
                        'variant_img' => $image,
                        'pricetype' => $pricetype,
                        'productprice' => $productprice,
                        'discount_price' => $discount_price,
                        'total_price' => $total_price,
                        'productDiscountedPrice' => $productDiscountedPrice,
                        'additional_info' => $additional_info,
                        'system_req' => $system_req,
                        'price_title' => $title,
                        'price_desc' => $price_desc,
                        'variant_feature' => $licenseString,
                        'currentdate' => $currentDate,
                        'status' => $status
                        
                    ];

                    // print_r($data);die;

                    $result = $this->Admin_model->insert_product_variant($variant_id, $data);

                    if ($result) {
                        echo json_encode(['status' => 'success', 'message' => 'Product Variant saved successfully']);
                    } else {
                        echo json_encode(['status' => 'error', 'message' => 'Failed to save product Variant']);
                    }
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Invalid Variant data']);
                }
            } 
                
        }
        
         public function fetch_Productvariant()
        {
   
            $data = $this->Admin_model->fetch_Product_variant();
 
        $output = array(
            "draw" => intval($this->input->get('draw')),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => array_map(function($item) {
                return array(
                    "id" => $item['id'] ?? null,
                    "cat_id" => $item['cat_id'] ?? null,
                    "sub_cat_id" => $item['sub_cat_id'] ?? null,
                    "vendor_id" => $item['vendor_id'] ?? null,
                    "product_name" => $item['product_name'] ?? '',
                    "pricetype" => $item['pricetype'] ?? '',
                    "productprice" => $item['productprice'] ?? 0,
                    "discount_price" => $item['productDiscountedPrice'] ?? 0,
                    "total_price" => $item['total_price'] ?? 0,
                    "additional_info" => $item['additional_info'] ?? '',
                    "system_req" => $item['system_req'] ?? '',
                    "price_title" => $item['price_title'] ?? '',
                    "price_desc" => $item['price_desc'] ?? '',
                    "variant_feature" => $item['variant_feature'] ?? '',
                    "status" => $item['status'] ?? '',
                    "created_at" => $item['currentdate'] ?? '',
                    "variant_img" => base_url('uploads/' . ($item['variant_img'] ?? 'default.jpg'))
                );
            }, $data)
        );
 
   
        echo json_encode($output);
    }  

        
         public function fetch_variant()
        {
            $variant_id = $this->input->post('id');
            $variant = $this->Admin_model->fetch_Single_variant($variant_id);
            $products = $this->Admin_model->fetchProduct();
            // $data['product'] = $this->Admin_model->fetchProduct();
            // print_r($variant);die;
        
            if ($variant) {
                $response = [
                    'status' => 'success',
                    'data' => [
                        'id' => $variant['id'],
                        'product_id' => $variant['product_id'], 
                        'product_name' => $variant['product_name'], 
                        'productprice' => $variant['productprice'],
                        'productDiscountedPrice' => $variant['productDiscountedPrice'],
                        'additional_info' => $variant['additional_info'],
                        'system_req' => $variant['system_req'],
                        'price_title' => $variant['price_title'],
                        'price_desc' => $variant['price_desc'],
                        'variant_feature' => $variant['variant_feature'],
                        'status' => $variant['status'],
                        'pricetype' => $variant['pricetype'],
                        'variant_img' => $variant['variant_img'],
                        'all_products' => $products 
                    ]
                ];
            } else {
                $response = [
                    'status' => 'error',
                    'message' => 'Variant not found'
                ];
            }
        
            // Send JSON response
            echo json_encode($response);
        }
        
        public function variant_del()
        {
            // $deleteId = $this->input->post('id');
            $variant_id = $this->input->post('id');
            // print_r($variant_id);die;
            $delete = $this->Admin_model->variant_delete($variant_id);
                if ($delete) {
                    $this->session->set_flashdata('success', 'Data Delete Successfully');
                    echo json_encode(['success' => true, 'message' => 'Data Delete Successfully']);
                   }else{
                    $this->session->set_flashdata('error', 'Data Delete Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Delete Failed']);
                }
        }
        
        
        


    // Start Banner

    public function bannerList(){
        $data['banner'] = 'Banner List Data';
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $this->load->view('admin/banner/bannerList', $data);
    }

    public function save_banner() {
       
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            // $description = $this->input->post('description');
            $currentDate = date("Y-m-d");
            
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                $data = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    // 'description' => $description,
                    'image' => $image,
                    'currentdate'=> $currentDate
                );
                // print_r($data);die;
                $this->Admin_model->banner_save($data);
    
                echo json_encode(['success' => true, 'message' => 'Banner Save Successfully', 'msg' => 'Banner Failed']);
            }
        }
    }

    public function fetch_banner(){
        $data = $this->Admin_model->fetchbanner();
        // print_r($data);die;
        if ($data) {
            echo json_encode($data);
        }

    } 

    public function fetch_banner_service(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $id_service = $this->input->get('id');
        $data['update'] = $this->Admin_model->get_banner($id_service);
        // print_r($data['update']);die;
        $this->load->view('admin/banner/banner_update', $data); 
    } 

    public function update_banner() {

            $this->form_validation->set_rules('title', 'Title', 'required');
            $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
            
            if ($this->form_validation->run() == FALSE) {
    
                $validation_errors = validation_errors();
                echo json_encode(['success' => false, 'message' => $validation_errors]);
                // $this->load->view('admin/index');
            } else {
    
                    $update_id = $this->input->post('update_id');
                    
                    $title = $this->input->post('title');
                    $short_desc = $this->input->post('short_desc');
                    $update_date = date('Y-m-d'); 
    
                    $match = $this->Admin_model->get_banner_image($update_id);
            
                    $imagePath = $match['image'];
                    //    print_r($imagePath);die;
                    $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
                    $config['allowed_types'] = '*'; 
                    // $config['max_size']      = 2048;
                    $config['encrypt_name']  = TRUE;  
            
                    $this->upload->initialize($config);
    
                        // Check if a file is being uploaded
                    if ($_FILES['image']['name']) {
                        if (!$this->upload->do_upload('image')) {
                            $error = $this->upload->display_errors();
                            echo json_encode(['success' => false, 'message' => $error]);
                            return;
                        } else {
                            $uploadData = $this->upload->data();
                            $image = $uploadData['file_name'];
                        }
                    } else {
                        $image = $imagePath;  
                    }
    
    
    
                    $update = array(
                        'title' => $title,
                        'short_desc' => $short_desc,
                        'image' => $image,
                        'updated_at' => $update_date
                    );
    
                    // print_r($update);die;
                   
                    $update =    $this->Admin_model->banner_Update_byID($update_id, $update);
                    if ($update) {
                     $this->session->set_flashdata('success', 'Data Updated Successfully');
                     echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
                    }else{
                     $this->session->set_flashdata('error', 'Data Update Failed');
                     echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
                    }
    
            }
            // print_r('test');die;
        
        } 


    public function banner_del() 
    {
            $deleteId = $this->input->post('deleteId');
            // print_r($category_id);die;
            $delete = $this->Admin_model->banner_delete($deleteId);
                if ($delete) {
                    $this->session->set_flashdata('success', 'Data Delete Successfully');
                    echo json_encode(['success' => true, 'message' => 'Data Delete Successfully']);
                   }else{
                    $this->session->set_flashdata('error', 'Data Delete Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Delete Failed']);
                }
    }

    // <------------------ Start categoryList---------------------->

    public function categoryList(){
        $data['categoryList'] = "categoryList";
        
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        
        $data['total_category'] = $this->Admin_model->fetch_category_total();
        $data['category'] = $this->Admin_model->fetch_category_active();
        $data['subcategory'] = $this->Admin_model->fetch_category_inactive();
        $this->load->view('admin/category/categoryList', $data);
    } 
  
    
     // Create Category
    public function save_category() {
       
        $this->form_validation->set_rules('categorytitle', 'Category Title', 'required');
        $this->form_validation->set_rules('category', 'Category', 'required');
        // $this->form_validation->set_rules('categorystatus', 'Category Status', 'required');
        
        // Check if the form validation passes
        if ($this->form_validation->run() == FALSE) {
            // Validation failed, send back validation errors
            $validation_errors = validation_errors();
            echo json_encode(['success' => false, 'message' => $validation_errors]);
        } else {
          
           
            $category = $this->input->post('category');
            // print_r($category);die;
            $categorytype = $this->input->post('categorytype');
            $categorytitle = $this->input->post('categorytitle');
            $descriptions = $this->input->post('descriptions');
            $categorystatus = $this->input->post('categorystatus');
            // print_r($categorytype);die;
            // File upload configuration
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; // Define allowed file types
            $config['encrypt_name'] = TRUE;  
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                echo json_encode(['success' => false, 'message' => $this->upload->display_errors()]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                // Process category based on categorytype
                if ($categorytype == 0) {
                    $categorytypeid = 0;
                    $categoryname = $category;
                } else {
                    $categorytypes = explode(':', $categorytype);
                    $categorytypeid = $categorytypes[0];
                    $categoryname = $categorytypes[1];
                }
    
                // Prepare data for saving
                $data = array(
                    'category' => $category,
                    'categorytypeid' => $categorytypeid,
                    'parent_categoryname' => $categoryname,
                    'categorytitle' => $categorytitle,
                    'categorytitle' => $descriptions,
                    'categorystatus' => $categorystatus,
                    'image' => $image,
                    'created_at' => date('y-m-d'),
                    'delete_status' => 1
                );
        //  print_r($data);die;
                // Save the data
                $this->Admin_model->category_save($data);
    
                // Send success response
                echo json_encode(['success' => true, 'message' => 'Category Created Successfully']);
            }
        }
    }
    
    // Category select  for select box
    public function CategoryData() {
        $data = $this->Admin_model->cat_Data();
        $output = array(
            "data" => array_map(function($item) {
                // Format the data for each item
                return array(
                    "id" => $item['id'],
                    "parent_categoryname" => $item['parent_categoryname'],
                    "categorytypeid" => $item['categorytypeid'],
                   
                    "category" => $item['category'],
                   
                  
                );
            }, $data) 
        );
        // print_r($output);die;
        echo json_encode($output);
    }

    // Function to get categories Listing data via Ajax
    public function fetch_Category() {

        $data = $this->Admin_model->fetchcategory();

        $output = array(
            "draw" => intval($this->input->get('draw')), // Draw count
            "recordsTotal" => count($data), // Total number of records
            "recordsFiltered" => count($data), // Filtered number of records
            "data" => array_map(function($item) {

                if($item['categorytypeid'] == 0){
                    $type = 'Category';
                }else{
                    $type = 'Sub Category';
                }
                // Format the data for each item
                return array(
                    "id" => $item['id'],
                    "image" => $item['image'],
                    "parent_categoryname" => $item['parent_categoryname'],
                    "category" => $item['category'],
                    "type" => $type,
                    "categorytitle" => $item['categorytitle'],
                    "descriptions" => $item['descriptions'],
                    "categorystatus" => $item['categorystatus'],
                    "created_at" => $item['created_at'],
                    

                    // "delete_status" => $item['delete_status'],
                );
            }, $data) // Map through each record and prepare it for DataTables
        );

        // print_r($output);die;
        
        echo json_encode($output);
    }

    // Update ID get
    public function category_update(){
        $data['category_update'] = "category_update";
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $category_id = $this->input->get('id');
        
        if (empty($category_id)) {
            show_error('No category ID provided');
        }
        $category_data = $this->Admin_model->get_category_by_id($category_id);
        // print_r($data);die;

        if ($category_data) {
            $data['cat_total'] = $this->Admin_model->cat_Data();
            // print_r($category_data);die;
            $data['category'] = $category_data;
            $this->load->view('admin/category/category_update', $data);  
        } else {
            show_error('Category not found');
        }  
    } 

    // Update Ctegory Save
    public function update_category() {

        $this->form_validation->set_rules('categorytitle', 'Category Title', 'required');
        $this->form_validation->set_rules('category', 'Category', 'required');
        
        if ($this->form_validation->run() == FALSE) {

            $validation_errors = validation_errors();
            echo json_encode(['success' => false, 'message' => $validation_errors]);
            // $this->load->view('admin/index');
        } else {

                $update_id = $this->input->post('update_id');
                
                $category = $this->input->post('category');
                $categorytype = $this->input->post('categorytype');
                $categorytitle = $this->input->post('categorytitle');
                $descriptions = $this->input->post('descriptions');
                $categorystatus = $this->input->post('categorystatus');
                $update_date = date('Y-m-d'); 

                $match = $this->Admin_model->get_cat_image($update_id);
        
                $imagePath = $match['image'];
                //    print_r($imagePath);die;
                $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
                $config['allowed_types'] = '*'; 
                // $config['max_size']      = 2048;
                $config['encrypt_name']  = TRUE;  
        
                $this->upload->initialize($config);

                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }



                $update = array(
                    'category' => $category,
                    'parent_categoryname' => $categorytype,
                    'categorytitle' => $categorytitle,
                    'descriptions' => $descriptions,
                    'categorystatus' => $categorystatus,
                    'image' => $image,
                    'updated_at' => $update_date
                );

                // print_r($update);die;
               
                $update =    $this->Admin_model->category_Update_byID($update_id, $update);
                if ($update) {
                 $this->session->set_flashdata('success', 'Data Updated Successfully');
                 echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
                }else{
                 $this->session->set_flashdata('error', 'Data Update Failed');
                 echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
                }

        }
        // print_r('test');die;
    
    } 
            
            
    public function cat_delete_page() {
        $data['category_id'] = $this->input->get('id');
         $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        // print_r($data['category_id']);die;
        if ($data['category_id']) {
            $this->load->view('admin/category/cat_delete', $data);
        } 
       
    } 

        public function category_delete() {
            $category_id = $this->input->post('delete_id');
            // print_r($category_id);die;
            $delete = $this->Admin_model->cat_delete($category_id);
                if ($delete) {
                    $this->session->set_flashdata('success', 'Data Delete Successfully');
                    echo json_encode(['success' => true, 'message' => 'Data Delete Successfully']);
                   }else{
                    $this->session->set_flashdata('error', 'Data Delete Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Delete Failed']);
                }
        }

        public function category_delete_Cancel() {
            $category_id = $this->input->post('delete_id');
            // print_r($category_id);die;
                if ($category_id) {
                    $this->session->set_flashdata('success', 'Data Operation Failed');
                    echo json_encode(['success' => true, 'message' => 'Data Operation Failed']);
                   
                   }else{
                    $this->session->set_flashdata('error', 'Data Operation Failed');
                    echo json_encode(['success' => false, 'message' => 'Data Operation Failed']);
                }     
        }


        public function fetch_Category_id(){
            $id = $this->input->get('id'); 
            $data = $this->Admin_model->fetchcategoryUpdate($id); 
            //    print_r($data);die;
            if ($data) {
                echo json_encode($data);
            }

        }


        public function SubCategoryData(){
            $categoryId = $this->input->post('categoryId'); 
            $subcategories = $this->Admin_model->fetchSub_category($categoryId); 
            //    print_r($subcategories);die;
            if ($subcategories) {
                // echo json_encode($data);
                echo json_encode(['data' => $subcategories]);
            }

        }



 // <---------------- Start Query -------------------->
        public function queryList(){
            $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id);
            
             $data['all_queues'] = $this->Admin_model->get_customer_Allqueues(); 
             
            $data['query'] = 'Query List Data';
            $this->load->view('admin/query/queryList', $data);
        }

        public function fetch_query(){
            $data = $this->Admin_model->fetchquery();
            // print_r($data);die;
            if ($data) {
                echo json_encode($data);
            }
    
        }






// <---------------------- allcustomers ---------------------->
    public function allcustomers(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $data['allcustomers'] = "All Customers";
        $this->load->view('admin/customer/allcustomers', $data);
    } 
    
    
     public function fetch_customer() {
        $data = $this->Admin_model->fetchCustomer();
        $output = array(
            "draw" => intval($this->input->get('draw')),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => array_map(function($item) {
                return array(
                    "id" => $item['id'] ?? null,  
                    "customer_number" => $item['customer_number'] ?? '',  
                    "fname" => $item['fname'] ?? '',  
                    "phone" => $item['phone'] ?? '', 
                    "email" => $item['email'] ?? '',  
                    "sname" => $item['sname'] ?? '',  
                    "country" => $item['country_name'] ?? '',  
                    "state" => $item['state_name'] ?? '', 
                );
            }, $data)
        );
        echo json_encode($output);
    }


    public function overview(){
        $data['overview'] = "All Customers overview";
        $this->load->view('admin/customer/overview', $data);
    } 


    public function security(){
        $data['security'] = "All Customers security";
        $this->load->view('admin/customer/security', $data);
    } 


    public function addressBilling(){
        $data['addressBilling'] = "All Customers address Billing";
        $this->load->view('admin/customer/addressBilling', $data);
    } 

    public function notifications(){
        $data['notifications'] = "All Customers notifications ";
        $this->load->view('admin/customer/notifications', $data);
    } 


    public function manageReviews(){
        $data['manageReviews'] = "All Customers manageReviews ";
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $data['review'] = $this->Admin_model->fetchReview();
        

        $this->load->view('admin/customer/manageReviews', $data);
    } 
    
    public function fetch_review() {
        $data = $this->Admin_model->fetchReview();
        
          $output = array(
            "draw" => intval($this->input->get('draw')),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => array_map(function($item) {
                return array(
                    "id" => $item['id'] ?? null,
                    "product_id" => $item['product_id'] ?? null,
                    "product_name" => $item['product_name'] ?? '',
                    "name" => $item['name'] ?? '',
                    "email" => $item['email'] ?? '',
                    "review" => $item['review'] ?? '',
                    "date" => $item['currentdate'] ?? '',
                    "rating" => $item['rating'] ?? '',
                );
            }, $data)
        );
        echo json_encode($output);
   
    }
    
    public function review_update(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $review_id = $this->input->get('id');
        if (empty($review_id)) {
            show_error('No Review Found');
        }
        $data['review_data'] = $this->Admin_model-> get_Review_by_id($review_id);
       
 
        if ($data['review_data']) {
            $this->load->view('admin/customer/review_update', $data);  
        } else {
            show_error('review not found');
        }  
       
    } 
    
    public function save_review_update()
    {
        $this->form_validation->set_rules('rating', 'Rating', 'required');
        $this->form_validation->set_rules('review', 'Review', 'required');
        if ($this->form_validation->run() == FALSE) {
                echo json_encode([
                    'status' => 'error',
                    'errors' => $this->form_validation->error_array()
                ]);
        } else {
            
            $review_id = $this->input->post('review_id');
            $rating = $this->input->post('rating');
            $review = $this->input->post('review');
            $currentDate = date("Y-m-d");
                $data = array(
                    'rating' => $rating,
                    'review' => $review,
                    'currentdate'=> $currentDate
                );
                // print_r($email);die;

               $result = $this->Admin_model->review_update($review_id,$data);

                if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Thanks For Your Review!'
                    ]);
                } else {
                    echo json_encode([
                        'error' => false,
                        'message' => 'An error occurred while Add Your Review.'
                    ]);
                }
    
            
        }
    }
    
    public function review_delete(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $data['review_id'] = $this->input->get('id');
        $this->load->view('admin/customer/review_delete',$data); 
    } 
    
    public function review_del(){
        $review_id = $this->input->post('review_id');
        
        if (!empty($review_id)) {
           $result = $this->Admin_model->Review_del($review_id);
           
           if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Thanks For Your Review!'
                    ]);
                } else {
                    echo json_encode([
                        'error' => false,
                        'message' => 'An error occurred while Add Your Review.'
                    ]);
                }
        }
       
    } 
    
    public function referrals(){
        $data['referrals'] = "All Customers referrals ";

      
        $this->load->view('admin/customer/referrals', $data);
    } 
    
    public function query_del(){
        $deleteId = $this->input->post('deleteId');
        
        // print_r($deleteId);die;
        
        if (!empty($deleteId)) {
           $result = $this->Admin_model->query_delete($deleteId);
           
           if ($result) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Query Deleted Successfully!'
                    ]);
                } else {
                    echo json_encode([
                        'error' => false,
                        'message' => 'Query Delete Failed!'
                    ]);
                }
        }
       
    } 

        public function storeDetails(){
        $data['storeDetails'] = " Settings ";

      
        $this->load->view('admin/setting/storeDetails', $data);
    } 

      public function payments(){
        $data['payments'] = " payments ";

      
        $this->load->view('admin/setting/payments', $data);
    } 


      public function checkout(){
        $data['checkout'] = " Settings  checkout";
        
        $this->load->view('admin/setting/checkout', $data);
    } 


      public function shippingdelivery(){
        $data['shippingdelivery'] = " shipping delivery ";

      
        $this->load->view('admin/setting/shippingdelivery', $data);
    } 





    //<------------------------------------  Start Company ------------------------------------->
    public function company(){
        $data['companytest'] = "Company Name";

        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
      
        $this->load->view('admin/company/company', $data);
    } 

    public function update_company() {
        // Set validation rules
        $this->form_validation->set_rules('companyname', 'Company Name', 'required|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]');
        $this->form_validation->set_rules('whatsapp', 'WhatsApp', 'numeric');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'max_length[200]');

        $id = $this->input->post('company_id');

        $match_comp = $this->Admin_model->get_company_data($id);

        $logoPath = $match_comp->logo;
        $iconPath = $match_comp->icon;
        $footerPath = $match_comp->footer_logo;
        // print_r($footerPath);die;
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/company/company');
            // echo json_encode(['status' => 'error', 'errors' => validation_errors()]);
        } else {
            $data = [
                
                'companyname' => $this->input->post('companyname'),
                'email' => $this->input->post('email'),
                'phone' => $this->input->post('phone'),
                'whatsapp' => $this->input->post('whatsapp'),
                'address' => $this->input->post('address'),
                'short_address' => $this->input->post('short_address'),
                'company_email' => $this->input->post('company_email'),
                'office_hours' => $this->input->post('office_hours'),
                'working_days' => $this->input->post('working_days'),
                'facebook_url' => $this->input->post('facebook'),
                'twitter_url' => $this->input->post('twitter'),
                'linkedin_url' => $this->input->post('linkedin'),
                'instagram_url' => $this->input->post('instagram'),
                'youtube_url' => $this->input->post('youtube'),
                'copyright' => $this->input->post('copyright'),
                'short_desc' => $this->input->post('short_desc'),
                'meta_title' => $this->input->post('meta_title'),
                'meta_desc' => $this->input->post('meta_desc'),
                'meta_keyword' => $this->input->post('meta_keyword')
            ];
    
            // Handle file uploads
            if (!empty($_FILES['icon']['name'])) {
                $data['icon'] = $this->uploadFile('icon');
            } else {
                $data['icon'] = $iconPath;  
            }

            if (!empty($_FILES['logo']['name'])) {
                $data['logo'] = $this->uploadFile('logo');
            } else {
                $data['logo'] = $logoPath;  
            }

            if (!empty($_FILES['footer_logo']['name'])) {
                $data['footer_logo'] = $this->uploadFile('footer_logo');
            } else {
                $data['footer_logo'] = $footerPath;  
            }
    
            if ($this->Admin_model->save_company($id ,$data)) {
               
                echo json_encode(['status' => 'success', 'message' => 'Data Update Successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to Update Data']);
            }
        }
    }

    private function uploadFile($field_name) {
        $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
        $config['allowed_types'] = '*'; 
        $config['encrypt_name'] = TRUE;  
        $this->upload->initialize($config);
    
        if ($this->upload->do_upload($field_name)) {
            return $this->upload->data('file_name');

        } else {
            return null;
        }
    }

    //<------------------------------------ End Company ------------------------------------->
    


    // <-------------------------------------- Start Banner ----------------------------------------------------------------->
    // public function service_page(){
    //     $data['service'] = "Service Page";
    //     $id = "1"; 
    //     $data['company'] = $this->Admin_model->get_company_data($id); 
    //     $this->load->view('admin/service/service', $data);
    // }

    public function save_service() {
       
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $currentDate = date("Y-m-d");
            
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                $data = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'currentdate'=> $currentDate
                );
                // print_r($data);die;
                $this->Admin_model->service_save($data);
    
                echo json_encode(['success' => true, 'message' => 'Service Save Successfully', 'msg' => 'Service Failed']);
            }
        }
    }


    public function fetch_service(){
        $data = $this->Admin_model->fetchservice();
        if ($data) {
            echo json_encode($data);
        }

    } 

    public function delete_service() {
        $id = $this->input->post('deleteId');
        // print_r($id);die;
        if ($this->Admin_model->service_delete($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Customer deleted successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to delete customer.'
            );
        }
        echo json_encode($response);
    } 


    public function fetch_update_service(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);

        $id_service = $this->input->get('id');
        $data['update'] = $this->Admin_model->get_service($id_service);
        $this->load->view('admin/service/service_update', $data); 
    } 

    public function service_update(){
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {

            $update_id = $this->input->post('update_id');
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $update_date = date('Y-m-d'); 

           $match = $this->Admin_model->get_service($update_id);
           $imagePath = $match['image'];

        //    print_r($imagePath);die;
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);

                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }

                $update = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'updated_at' => $update_date
                );
                // print_r($update);die;
               $update = $this->Admin_model->service_update($update_id, $update);
               if ($update) {
                $this->session->set_flashdata('success', 'Data Updated Successfully');
                echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
               }else{
                $this->session->set_flashdata('error', 'Data Update Failed');
                echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
               }
                
        }
        // print_r('test');die;
    }

    // <-------------------------------------- End Services ----------------------------------------------------------------->

    // <-------------------------- Start Blogs ------------------------------------------------>

    public function blog(){
        $data['blog'] = "Blog Page";
        $admin_id = $this->session->userdata('user_id');
            $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
      
        $this->load->view('admin/blog/blog', $data);
    }

    
      public function blog_save() {
        // Set validation rules for the form inputs
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
        $this->form_validation->set_rules('description', 'Description', 'required');
 
        if ($this->form_validation->run() == FALSE) {
            // Return validation errors if validation fails
            echo json_encode(['success' => false, 'message' => validation_errors()]);
            return;
        }
 
        // Gather form data
        $title = $this->input->post('title');
        $short_desc = $this->input->post('short_desc');
        $description = $this->input->post('description');
        $currentDate = date("Y-m-d");
 
        // Set up the upload configuration for the image
        $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
        $config['allowed_types'] = 'jpg|jpeg|png|gif';  // Limit allowed file types
        $config['max_size'] = 2048;  // Max file size (2MB)
        $config['encrypt_name'] = TRUE;
 
        // Initialize the upload library with the configuration
        $this->upload->initialize($config);
 
        // Check if an image is uploaded
        if (!$this->upload->do_upload('image')) {
            // If the upload fails, send the error message back
            $error = $this->upload->display_errors();
            echo json_encode(['success' => false, 'message' => $error]);
            return;
        }
 
        // If upload is successful, get the file data
        $uploadData = $this->upload->data();
        $image = $uploadData['file_name'];  // Store the uploaded image name
 
        // Prepare the data to be saved in the database
        $data = array(
            'title' => $title,
            'short_desc' => $short_desc,
            'description' => $description,
            'image' => $image,
            'currentdate' => $currentDate
        );
 
        // Call the model's method to save the blog data
        $result = $this->Admin_model->save_blog($data);
 
        // Respond with a success or failure message
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Blog saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save blog']);
        }
    }


    public function fetch_blog(){
        $data = $this->Admin_model->fetchblog();
        // print_r($data);die;
        if ($data) {
            echo json_encode($data);
        }
 
    }
 
    public function fetch_update_blog(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
       
        $id_blog = $this->input->get('id');
     
        $data['update'] = $this->Admin_model->get_blog($id_blog);
        $this->load->view('admin/blog/blog_update', $data);
    }
 
    public function blog_update(){
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
       
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
 
            $update_id = $this->input->post('update_id');
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $update_date = date('Y-m-d');
 
           $match = $this->Admin_model->get_blog($update_id);
           $imagePath = $match['image'];
 
        //    print_r($imagePath);die;
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*';
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
   
            $this->upload->initialize($config);
 
                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }
 
                $update = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'updated_at' => $update_date
                );
               
                // echo json_encode(['success' => true, 'message' => 'Data Updated Successfully']);
               
                $update = $this->Admin_model->blog_update($update_id, $update);
               if ($update) {
                $this->session->set_flashdata('success', 'Data Updated Successfully');
                echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
               }else{
                $this->session->set_flashdata('error', 'Data Update Failed');
                echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
               }
 
        }
        // print_r('test');die;
    }
 
   
    public function delete_blog() {
        $id = $this->input->post('deleteId');
   
        // Assuming that Admin_model->blog_delete returns a boolean value
        if ($this->Admin_model->blog_delete($id)) {
            $response = array(
                'success' => true, // Change to 'success'
                'message' => 'Blog deleted successfully!'
            );
        } else {
            $response = array(
                'success' => false, // Change to 'success'
                'message' => 'Failed to delete Blog.'
            );
        }
   
        echo json_encode($response);
    }


    //<------------------------- Start Prime Memberships -------------------------->
    public function memberships(){
        //  print_r('test');die;
        $data['memberships'] = "memberships Page";
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 
        $this->load->view('admin/membership/membership', $data);
    }


    public function saveMembership() 
    {
        // print_r('test');die;
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('planetype', 'Price Type', 'required');
        $this->form_validation->set_rules('price', 'Price', 'required');
        $this->form_validation->set_rules('DiscountedPrice', 'Product Discounted Price in (%)', 'required');
        $this->form_validation->set_rules('quantity', 'Quantity', 'required');
        $this->form_validation->set_rules('desc', 'desc', 'required');
        $this->form_validation->set_rules('status', 'Status ', 'required'); 
        // $this->form_validation->set_rules('service_feature', 'Service feature ', 'required'); 

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/membership');
        } else {

            $updateID = $this->input->post('updateID');
            $title = $this->input->post('title');
            // $image = $this->input->post('img');
            // print_r($productData);die;
            $planetype = $this->input->post('planetype');
            $price = $this->input->post('price');
            $DiscountedPrice = $this->input->post('DiscountedPrice');
            $quantity = $this->input->post('quantity');

            

            $discount_price = $price* $DiscountedPrice / 100;
            $total_prices = $price - $discount_price;
            $total_price = $total_prices * $quantity;

            $desc = $this->input->post('desc');
           
            $status = $this->input->post('status');
            $currentDate = date("Y-m-d");
            $groupData = $this->input->post('group-a'); 
            // print_r($groupData);die;

            $licenseData = [];
            if (!empty($groupData)) {
                foreach ($groupData as $group) {
                    $licenseData[] = isset($group['service_feature']) ? $group['service_feature'] : '';
                }
            }
            $licenseString = implode("<br>", $licenseData); // Concatenate features
            // print_r($licenseString);die;
            
                $data = [
                    'title' => $title,
                    'planetype' => $planetype,
                    'price' => $price,
                    'discountprice' => $DiscountedPrice,
                    'total_prices' => $total_price,
                    'quantity' => $quantity,
                    'desc' => $desc,
                    'membership_feature' => $licenseString,
                    'currentdate' => $currentDate,
                    'status' => $status
                    
                ];

                // print_r($data);die;

                $result = $this->Admin_model->insert_membership($updateID, $data);
                // $result = $this->Admin_model->insert_membership($data);
                // print_r($result);die;

                if ($result) {
                    echo json_encode(['status' => 'success', 'message' => 'Data Saved successfully']);
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Failed to Save Data']);
                }
           
        } 
            
    }

    public function fetch_membership(){
        $data = $this->Admin_model->fetchmembership();
        // print_r($data);die;
        if ($data) {
            echo json_encode($data);
        }
 
    }

    public function fetch_membershipData() {
        $id = $this->input->post('id');
        $data = $this->Admin_model->membership_fetch($id);

        // print_r($data);die;
        if ($data) {

            $response = [
                'status' => 'success',
                'data' => [
                    'id' => $data['id'],
                    'titlemembership' => $data['title'], 
                    'planetype' => $data['planetype'], 
                    'price' => $data['price'],
                    'discountprice' => $data['discountprice'],
                    'quantity' => $data['quantity'],
                    'desc' => $data['desc'],
                    'membership_feature' => $data['membership_feature'],
                    'statusmembership' => $data['status'] 
                ]
            ];

        // print_r($response);die;
            echo json_encode($response);
        }
   
    }

    public function delete_membership() {
        $id = $this->input->post('deleteId');
   
        // Assuming that Admin_model->blog_delete returns a boolean value
        if ($this->Admin_model->membership_delete($id)) {
            $response = array(
                'success' => true, // Change to 'success'
                'message' => 'Data deleted successfully!'
            );
        } else {
            $response = array(
                'success' => false, // Change to 'success'
                'message' => 'Failed to delete Data.'
            );
        }
   
        echo json_encode($response);
    }


    // public function saveMembership() {
    //     // Debugging
    //     ini_set('display_errors', 1);
    //     error_reporting(E_ALL);
    
    //     $this->form_validation->set_rules('title', 'Title', 'required');
    //     $this->form_validation->set_rules('planetype', 'Price Type', 'required');
    //     $this->form_validation->set_rules('price', 'Price', 'required');
    //     $this->form_validation->set_rules('DiscountedPrice', 'Product Discounted Price in (%)', 'required|numeric');
    //     $this->form_validation->set_rules('quantity', 'Quantity', 'required|numeric');
    //     $this->form_validation->set_rules('desc', 'Description', 'required');
    //     $this->form_validation->set_rules('status', 'Status', 'required');
    
    //     if ($this->form_validation->run() == FALSE) {
    //         // Validation errors
    //         echo json_encode(['status' => 'error', 'message' => validation_errors()]);
    //         return;
    //     } else {
    //         $title = $this->input->post('title');
    //         $planetype = $this->input->post('planetype');
    //         $price = $this->input->post('price');
    //         $DiscountedPrice = $this->input->post('DiscountedPrice');
    //         $quantity = $this->input->post('quantity');
    //         $desc = $this->input->post('desc');
    //         $status = $this->input->post('status');
    //         $currentDate = date("Y-m-d");
    
    //         $groupData = $this->input->post('group-a');
    //         $licenseData = [];
    //         if (!empty($groupData)) {
    //             foreach ($groupData as $group) {
    //                 $licenseData[] = isset($group['service_feature']) ? $group['service_feature'] : 'No feature';
    //             }
    //         }
    
    //         $licenseString = implode("<br>", $licenseData);
    //         $discount_price = ($price * $DiscountedPrice) / 100;
    //         $total_price = $price - $discount_price;
    
    //         $data = [
    //             'title' => $title,
    //             'planetype' => $planetype,
    //             'price' => $price,
    //             'discountprice' => $discount_price,
    //             'total_prices' => $total_price,
    //             'quantity' => $quantity,
    //             'desc' => $desc,
    //             'membership_feature' => $licenseString,
    //             'currentdate' => $currentDate,
    //             'status' => $status
    //         ];
    
    //         // Debugging query
    //         $this->db->insert('membership_plans', $data);
    //         echo $this->db->last_query(); // Display the last query
    
    //         if ($this->db->affected_rows() > 0) {
    //             echo json_encode(['status' => 'success', 'message' => 'Data Saved successfully']);
    //         } else {
    //             echo json_encode(['status' => 'error', 'message' => 'Failed to Save Data']);
    //         }
    //     }
    // }
    

    // <--------------------------- End memberships -------------------------------->


     // <-------------------------- Start Gallery ------------------------------------------------>

     public function gallerys(){
        $data['gallery'] = "Gallery Page";
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $this->load->view('admin/gallery/gallery', $data);
    }


    public function gallery_save() {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            // print_r($cust_id);die;
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $currentDate = date("Y-m-d");


            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                $data = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'currentdate' => $currentDate
                );
                // print_r($data);die;
                $this->Admin_model->save_gallery($data);
    
                echo json_encode(['success' => true, 'message' => 'Gallery Save Successfully', 'msg' => 'Gallery Failed']);
            }
        }
    }

    public function fetch_gallery(){
        $data = $this->Admin_model->fetchgallery();
        // print_r($data);die;
        if ($data) {
            echo json_encode($data);
        }

    }

    public function fetch_update_gallery(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);

        $id_blog = $this->input->get('id');
        $data['update'] = $this->Admin_model->get_gallery($id_blog);
        $this->load->view('admin/gallery/gallery_update', $data); 
    }

    public function gallery_update(){
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {

            $update_id = $this->input->post('update_id');
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $update_date = date('Y-m-d'); 

           $match = $this->Admin_model->get_gallery($update_id);
           $imagePath = $match['image'];

        //    print_r($imagePath);die;
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);

                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }

                $update = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'updated_at' => $update_date
                );
               
                // echo json_encode(['success' => true, 'message' => 'Data Updated Successfully']); 

                $update =  $this->Admin_model->gallery_update($update_id, $update);
                if ($update) {
                 $this->session->set_flashdata('success', 'Data Updated Successfully');
                 echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
                }else{
                 $this->session->set_flashdata('error', 'Data Update Failed');
                 echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
                }

        }
        // print_r('test');die;
    }

    public function delete_gallery() {
        $id = $this->input->post('deleteId');
        // print_r($id);die;
        if ($this->Admin_model->gallery_delete($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Data deleted successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to delete Data.'
            );
        }
        echo json_encode($response);
    }


    // <----------------------------- Start Slider ---------------------------------------------->

    public function slider(){
        $data['slider'] = "Slider Page";
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $this->load->view('admin/slider/slider', $data);
    }

    public function save_slider() {
        // Set form validation rules
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            // print_r($cust_id);die;
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $currentDate = date("Y-m-d");
            
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                $data = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'currentdate'=> $currentDate
                );
                // print_r($data);die;
                $this->Admin_model->slider_save($data);
    
                echo json_encode(['success' => true, 'message' => 'Slider save successfully', 'msg' => 'Slider Failed']);
            }
        }
    }


    public function fetch_slider(){
        $data = $this->Admin_model->fetchSlider();
        if ($data) {
            echo json_encode($data);
        }

    }

    public function delete_slider() {
        $id = $this->input->post('deleteId');
        // print_r($id);die;
        if ($this->Admin_model->slider_delete($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Slider deleted successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to delete Slider.'
            );
        }
        echo json_encode($response);
    }


    public function fetch_update_slider(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);

        $id_slider = $this->input->get('id');
        $data['update'] = $this->Admin_model->get_slider($id_slider);
        $this->load->view('admin/slider/slider_update', $data); 
    }

    public function slider_update(){
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {

            $update_id = $this->input->post('update_id');
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $update_date = date('Y-m-d'); 

           $match = $this->Admin_model->get_slider($update_id);
           $imagePath = $match['image'];

        //    print_r($imagePath);die;
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);

                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }

                $update = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'updated_at' => $update_date
                );
               
                // echo json_encode(['success' => true, 'message' => 'Data Updated Successfully']);

                $update =   $this->Admin_model->sliderUpdate($update_id, $update);
                if ($update) {
                 $this->session->set_flashdata('success', 'Data Updated Successfully');
                 echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
                }else{
                 $this->session->set_flashdata('error', 'Data Update Failed');
                 echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
                }
            

        }
        // print_r('test');die;
    }


//   <----------------------------------  Start Testimonials ----------------------------------->

    public function testimonial(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $data['Testimonials'] = "Testimonials Page";
        $this->load->view('admin/testimonial/testimonial', $data);
    }

    public function testimonial_save() {
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            // print_r($cust_id);die;
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $currentDate = date("Y-m-d");


            
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('image')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $image = $uploadData['file_name'];
    
                $data = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'currentdate' => $currentDate
                );
                // print_r($data);die;
                $this->Admin_model->save_testimonial($data);
    
                echo json_encode(['success' => true, 'message' => 'Testimonial save successfully', 'msg' => 'Testimonial Failed']);
            }
        }
    }

    public function fetch_testimonial(){
        $data = $this->Admin_model->fetchtestimonial();
        if ($data) {
            echo json_encode($data);
        }

    }

    public function fetch_update_testimonial(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id);

        $id_testimonial = $this->input->get('id');
        $data['update'] = $this->Admin_model->get_testimonial($id_testimonial);
        $this->load->view('admin/testimonial/testimonial_update', $data); 
    }

    public function testimonial_update(){
        $this->form_validation->set_rules('title', 'Title', 'required');
        $this->form_validation->set_rules('short_desc', 'Short Description', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {

            $update_id = $this->input->post('update_id');
            $title = $this->input->post('title');
            $short_desc = $this->input->post('short_desc');
            $description = $this->input->post('description');
            $update_date = date('Y-m-d'); 

           $match = $this->Admin_model->get_testimonial($update_id);
           $imagePath = $match['image'];

        //    print_r($imagePath);die;
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = '*'; 
            // $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            $this->upload->initialize($config);

                    // Check if a file is being uploaded
                if ($_FILES['image']['name']) {
                    if (!$this->upload->do_upload('image')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $image = $uploadData['file_name'];
                    }
                } else {
                    $image = $imagePath;  
                }

                $update = array(
                    'title' => $title,
                    'short_desc' => $short_desc,
                    'description' => $description,
                    'image' => $image,
                    'updated_at' => $update_date
                );
               
                // echo json_encode(['success' => true, 'message' => 'Data Updated Successfully']); 

                
                $update =    $this->Admin_model->testimonial_update($update_id, $update);
                if ($update) {
                 $this->session->set_flashdata('success', 'Data Updated Successfully');
                 echo json_encode(['success' => true, 'message' => 'Data Update Successfully']);
                }else{
                 $this->session->set_flashdata('error', 'Data Update Failed');
                 echo json_encode(['success' => false, 'message' => 'Data Updated Failed']);
                }

        }
        // print_r('test');die;
    }

    public function delete_testimonial() {
        $id = $this->input->post('deleteId');
        // print_r($id);die;
        if ($this->Admin_model->testimonal_delete($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Testimonial deleted successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Failed to delete testimonial.'
            );
        }
        echo json_encode($response);
    }

    // <----------------------------- Start User ---------------------------------------------->

    public function user(){
        $id = "1"; 
        $data['company'] = $this->Admin_model->get_company_data($id); 
        $data['user'] = "User Page";
        $this->load->view('admin/user/user', $data);
    } 


    public function userList(){
        $admin_id = $this->session->userdata('user_id');
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id);
        
        $users = $this->Admin_model->fetch_AllClosed_mgs();
        $user_data = [];
    
        foreach ($users as $user) {
            $related_data = $this->Admin_model->fetch_match_customer($user['id']); 
            $user['user_data'] = $related_data;
            $user_data[] = $user;
        }
    
        $data['users'] = $user_data;
        $data['query'] = 'User List Data';
        // echo "<pre>";
        // print_r($data);die;
        $this->load->view('admin/user/userList', $data);
    }

    

  
    

    public function Admin_Export(){ 
        // print_r('test');die;
		$filename = 'query_data_'.date('Ymd').'.csv'; 
		header("Content-Description: File Transfer"); 
		header("Content-Disposition: attachment; filename=$filename"); 
		header("Content-Type: application/csv; ");
		$usersData = $this->Admin_model->export_user();
        // print_r($usersData);die;
		$file 	= fopen('php://output', 'w');
		$header = array('No.','Name','Email','Phone','Subject' ,'Message.' ,'Current Date');
		
		fputcsv($file, $header);
		foreach ($usersData as $key => $line){ 
			fputcsv($file,$line); 
		}
		fclose($file); 
		exit; 
	}


    // <--------------------Create users ------------------------------->
    public function AdminUser(){
        $id = $this->session->userdata('user_id');
        $data['company'] = $this->Admin_model->get_company_data($id);
        
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id); 

        $data['adminUsers'] = "Create Admin Users";
        $this->load->view('admin/createadmin/createadmin', $data);
    }

    public function fetch_Adminuser(){
         $data = $this->Admin_model->fetchadmin(); 
        if ($data) {
            echo json_encode($data);
        }

    }
    
    // public function adminForm(){
        
    //     $admin_id = $this->session->userdata('user_id'); 
    //     $data['profile'] = $this->Admin_model->fetch_profile($admin_id);
        
    //     $id = $this->session->userdata('user_id');
    //     $data['company'] = $this->Admin_model->get_company_data($id); 
        
    //     $data['AdminForm'] = "Admin Form";
      
    //     $this->load->view('admin/createadmin/adminform', $data);
    // } 

    // public function admin_save() {
    //     $this->form_validation->set_rules('admin_name', 'Admin Name', 'trim|required');
    //     $this->form_validation->set_rules('admin_email', 'Admin Email', 'trim|required|valid_email|is_unique[admin.email]');
    //     $this->form_validation->set_rules('admin_phone', 'Admin Phone', 'trim|required');
    //     $this->form_validation->set_rules('admin_password', 'Admin Password', 'trim|required|min_length[8]');
    //     $this->form_validation->set_rules('admin_confirm_password', 'Admin Confirm Password', 'trim|required|matches[admin_password]');

    //     if ($this->form_validation->run() == FALSE) {
    //         $this->session->set_flashdata('error', validation_errors());
    //         redirect('adminForm');
    //         $this->load->view('admin/createadmin/adminform');
    //     } else {
    //         $name = $this->input->post('admin_name');
    //         $email = $this->input->post('admin_email');
    //         $phone = $this->input->post('admin_phone');
    //         $password = password_hash($this->input->post('admin_password'), PASSWORD_DEFAULT); // Hash the password
    //         $status = "active";
    //         $created_at = date("Y-m-d");
    //         $updated_at = date("Y-m-d");
    //         $type = "type";

    //         // Check if email already exists
    //         if ($this->Admin_model->check_email_exists($email)) {
    //             $this->session->set_flashdata('error', 'Email already exists!');
    //             redirect('adminForm');
    //         }

    //         // File upload configuration
    //         $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
    //         $config['allowed_types'] = '*'; // Define allowed file types
    //         $config['encrypt_name'] = TRUE;  
    //         $this->upload->initialize($config);

    //         if (!$this->upload->do_upload('image')) {
    //             $this->session->set_flashdata('error', $this->upload->display_errors());
    //             redirect('adminForm');
    //         } else {
    //             $uploadData = $this->upload->data();
    //             $image = $uploadData['file_name'];

    //             // Prepare admin data
    //             $adminData = [
    //                 'image' => $image,
    //                 'name' => $name,
    //                 'email' => $email,
    //                 'phone' => $phone,
    //                 'password' => $password,
    //                 'status' => $status,
    //                 'type' => $type,
    //                 'created_at' => $created_at,
    //                 'updated_at' => $updated_at,
    //             ];

    //             // Save admin data
    //             if ($this->Admin_model->save_admin($adminData)) {
    //                 $this->session->set_flashdata('success', 'Admin Successfully Created');
    //                 redirect('AdminUser'); // Redirect to admin list or another page
    //             } else {
    //                 $this->session->set_flashdata('error', 'Failed to save admin data.');
    //                 $this->load->view('admin/createadmin/adminform');
    //             }
    //         }
    //     }
    // }


 public function adminForm(){
        
        $admin_id = $this->session->userdata('user_id'); 
        $data['profile'] = $this->Admin_model->fetch_profile($admin_id);
        
        $id = $this->session->userdata('user_id');
        $data['company'] = $this->Admin_model->get_company_data($id); 
        
        $data['AdminForm'] = "Admin Form";
      
        $this->load->view('admin/createadmin/adminform', $data);
    } 


    public function admin_save() {
        $this->form_validation->set_rules('admin_name', 'Admin Name', 'trim|required');
        $this->form_validation->set_rules('admin_email', 'Admin Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('admin_type', 'Type', 'required');

        $this->form_validation->set_rules('admin_phone', 'Admin Phone', 'trim|required');
        $this->form_validation->set_rules('admin_password', 'Admin Password', 'trim|required|min_length[8]');
        $this->form_validation->set_rules('admin_confirm_password', 'Admin Confirm Password', 'trim|required|matches[admin_password]');
        $this->load->library('email');
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('adminForm');
            return; // stop execution
        }
    
        $name     = $this->input->post('admin_name');
        $email    = $this->input->post('admin_email');
        $phone    = $this->input->post('admin_phone');
        $password = password_hash($this->input->post('admin_password'), PASSWORD_DEFAULT);
        $status   = "active";
        $type    = $this->input->post('admin_type');
        // $type     = "user";
        $date     = date("Y-m-d");

        $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
        $config['allowed_types'] = '*'; // Define allowed file types
        $config['encrypt_name'] = TRUE;  
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            $image = "No image Found";
            // $this->session->set_flashdata('error', $this->upload->display_errors());
            // redirect('adminForm');
        } else {
            $uploadData = $this->upload->data();
            $image = $uploadData['file_name'];
        }
    
        // Check if email already exists
        if ($this->Admin_model->check_email_exists($email)) {
            $user = $this->Admin_model->get_Admin_by_email($email);
            if ($user && $user->admin_email_otp != 0) {
                $this->session->set_flashdata('error', 'Email already exists!');
                redirect('adminForm');
                return;
            }
    
            // Update existing admin with email and otp == 0
            $updateData = [
                'image'      => $image,
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'password'   => $password,
                'cpassword'  => $password,
                'status'     => $status,
                'type'       => $type,
                'updated_at' => $date
            ];
            $this->db->where('email', $email)->update('admin', $updateData);
        } else {
            // Create new admin
            $adminData = [
                'image'      => $image,
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'password'   => $password,
                'cpassword'   => $password,
                'status'     => $status,
                'type'       => $type,
                'created_at' => $date,
                'updated_at' => $date
            ];
    
            if (!$this->Admin_model->save_admin($adminData)) {
                $this->session->set_flashdata('error', 'User Create Failed. Please try again.');
                redirect('adminForm');
                return;
            }
        }
    
        // Send OTP
        $otp = rand(100000, 999999);
        $this->session->set_userdata('admin_otp_email', $email);
        $this->session->set_userdata('admin_otp_code', $otp);
        $this->session->set_userdata('admin_otp_time', time());
    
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

        $this->email->initialize($config);

        $this->email->from('sales@team365.io', 'CST Support Team');
        $this->email->to($email);
        $this->email->subject('Your OTP Code');
        $this->email->message("Your OTP code is: <strong>$otp</strong>");
    
        if ($this->email->send()) {
            $this->session->set_flashdata('success', 'OTP Send Successfully');
            redirect('Admin_otp_page');
        } else {
            $this->session->set_flashdata('error', 'Failed to send OTP. Please try again.test');
            redirect('adminForm');
        }
    }
    
 

    public function Admin_otp_page(){
        $data['otp_page'] = "Admin Otp Page";
        $this->load->view('admin/createadmin/adminOtpform');
    }

    
    public function verify_otp_Admin()
    {
        // print_r('test');die;
        $otp_input = $this->input->post('otp');
        $session_otp_admin   = $this->session->userdata('admin_otp_code');
        $session_email_admin  = $this->session->userdata('admin_otp_email');
        $otp_time_admin       = $this->session->userdata('admin_otp_time');
        $updated_at = date("Y-m-d");

        if (!$session_otp_admin || !$session_email_admin || !$otp_time_admin) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Session expired or invalid access.'
            ]);
            return;
        }

        if (time() - $otp_time_admin > 300) {
            echo json_encode([
                'status' => 'error',
                'message' => 'OTP expired. Please try again.'
            ]);
            return;
        }

        if ($otp_input != $session_otp_admin) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Incorrect OTP.'
            ]);
            return;
        }

        $data = array(
            'admin_email_otp' => $otp_input,
            'otpTime'        => date("Y-m-d H:i:s", $otp_time_admin),
            'updated_at'    => $created_at
            
        );

        $result = $this->Admin_model->otp_save_admin($session_email_admin, $data);
        // print_r($result);die;

        if ($result) {
            $this->session->unset_userdata('admin_otp_email');
            $this->session->unset_userdata('admin_otp_code');
            $this->session->unset_userdata('admin_otp_time');

            echo json_encode([
                'status' => 'success',
                'message' => 'Your Email Verify successfully!',
                // 'redirect_url' => site_url('create_password')
                'redirect_url' => site_url('AdminUser')
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email Verify failed.'
            ]);
        }
       
    }


    public function delete_Adminuser() {
        $id = $this->input->post('deleteId');
        // print_r($id);die;
        if ($this->Admin_model->Adminuser_delete($id)) {
            $response = array(
                'status' => 'success',
                'message' => 'Created Admin User deleted Successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'Create Admin User Delete Failed.'
            );
        }
        echo json_encode($response);
    }
    
     public function update_Adminuser() {
        $userId = $this->input->post('userId');
        $name = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $type = $this->input->post('userType');
        
        $userimage = $this->input->post('userimage');

         $date     = date("Y-m-d");

        $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
        $config['allowed_types'] = '*'; // Define allowed file types
        $config['encrypt_name'] = TRUE;  
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            $image = $userimage;
            // $this->session->set_flashdata('error', $this->upload->display_errors());
            // redirect('adminForm');
        } else {
            $uploadData = $this->upload->data();
            $image = $uploadData['file_name'];
        }
        
         $adminData = [
                'image'      => $image,
                'name'       => $name,
                'email'      => $email,
                'phone'      => $phone,
                'type'       => $type,
                'created_at' => $date,
                'updated_at' => $date
            ];
            
        // print_r($adminData);die;
        if ($this->Admin_model->Adminuser_update($userId, $adminData)) {
            $response = array(
                'status' => 'success',
                'message' => 'User Update Successfully!'
            );
        } else {
            $response = array(
                'status' => 'error',
                'message' => 'User Update Failed.'
            );
        }
        echo json_encode($response);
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

























}




