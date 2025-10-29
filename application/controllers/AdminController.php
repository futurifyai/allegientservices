<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AdminController extends CI_Controller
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
        // print_r('admin');die;
        $data['title'] = 'Allegient Unified Technology - Complete IT Infrastructure Services';
        $data['keywords'] = 'best IT companies, Delhi, India, Allegient, Unified Technology, IT infrastructure services, advanced solutions, consulting services';
        $data['description'] = 'Allegient Unified Technology is a leading IT infrastructure services company providing advanced solutions and consulting services.';
        $data['canonical'] = 'https://www.allegientservices.com';
        $data['menu'] = '';

        $this->load->view('admin/index', $data);
    }
    
    // public function about()
    // {
    //     $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
    //     $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
    //     $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
    //     $data['canonical'] = 'https://www.allegientservices.com/about';
    //     $data['menu'] = '';

    //     $this->load->view('pages/about', $data);
    // } 
    
    // save Contact form
    
    public function save_Contact() { 
       
         $this->load->library('form_validation');
        // Set form validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('phone', 'Phone', 'required|regex_match[/^\+?[1-9]\d{1,14}$/]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('topic', 'Topic', 'required');
         $this->form_validation->set_rules('message', 'Message', 'required');
    
        if ($this->form_validation->run() == FALSE) {
             $errors = array(
                    'name'    => form_error('name'),
                    'phone' => form_error('phone'),
                    'email' => form_error('email'),
                    'topic' => form_error('topic'),
                    'message' => form_error('message')
                    
                );
                    echo json_encode([
                        'status' => 'error',
                        'errors' => $errors
                    ]);
        } else {
            
            $name = $this->input->post('name');
            $phone = $this->input->post('phone');
            $email = $this->input->post('email');
            $message = $this->input->post('message');
            $topic = $this->input->post('topic');
           
            //  print_r($name);die;
                $contactData = array(
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'message' => $message,
                    'topic' => $topic
                   
                );

                // print_r($customerData);die;
                $this->Admin_model->contact_save($contactData);
                
                  echo json_encode([
                                'status' => 'success',
                                'message' => 'Message Send Successfully!'
                              
                            ]);
                
    
                // echo json_encode(['success' => true, 'message' => 'Message Successfully Send', 'msg' => 'Message Sending Failed']);
        }
        
    }
    
    
    // save customers data
     public function save_customer() {
        // Set form validation rules
        $this->form_validation->set_rules('add_name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('add_phone', 'Phone', 'required|regex_match[/^\+?[1-9]\d{1,14}$/]');
        $this->form_validation->set_rules('add_email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('add_message', 'Message', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {
            // $cust_id = $this->input->post('cust_id');
            // print_r($cust_id);die;
            $name = $this->input->post('add_name');
            $phone = $this->input->post('add_phone');
            $email = $this->input->post('add_email');
            $message = $this->input->post('add_message');
            $description = $this->input->post('description');
            // print_r($description);die;

            // $config['upload_path'] = FCPATH . 'uploads/'; 
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; 
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            // Load the upload library
            // $this->load->library('upload', $config);
            $this->upload->initialize($config);
    
            if (!$this->upload->do_upload('add_logo')) {
                $error = $this->upload->display_errors();
                echo json_encode(['success' => false, 'message' => $error]);
            } else {
                $uploadData = $this->upload->data();
                $logo = $uploadData['file_name'];
    
                $customerData = array(
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'message' => $message,
                    'description' => $description,
                    'logo' => $logo
                );

                // print_r($customerData);die;
                $this->Admin_model->customer_save($customerData);
    
                echo json_encode(['success' => true, 'message' => 'Customer saved successfully', 'msg' => 'Customer Failed']);
            }
        }
    }
    
    public function sco_save() {
       
    //   print_r('test');die;
        // Set form validation rules
        $this->form_validation->set_rules('fname', 'First Name', 'required');
        $this->form_validation->set_rules('lname', 'Last Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required|regex_match[/^\+?[1-9]\d{1,14}$/]');
        // $this->form_validation->set_rules('cname', 'Company Name', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            //   print_r('test1');die;
            $this->load->view('pages/sco');
        } else {
            //  print_r('test2');die;
            $fname = $this->input->post('fname');
            $lname = $this->input->post('lname');
            $email = $this->input->post('email');
            $phone = $this->input->post('phone');
            $cname = $this->input->post('cname');
            $country = $this->input->post('country');
            $createdate = date("Y-m-d");
            // print_r($description);die;

    
                $data = array(
                    'fname' => $fname,
                    'lname' => $lname,
                    'email' => $email,
                    'phone' => $phone,
                    'cname' => $cname,
                    'country' => $country,
                    'create_date' => $createdate
                   
                );

            // print_r($data);die;
                 if ($data) {
                   $result_id = $this->Admin_model->save_sco($data);
                  $this->send_email($result_id);

                   redirect('thank-page');
                } 
                
                // if($this->Admin_model->save_sco($data)){
                //     redirect('thank-page');
                //     //  $this->load->view('pages/thankPage');
                // }
                
    
               
            
        }
    }


    public function send_email($result_id = null)
    {
        $this->load->library('email');
        
        //  print_r($result_id);die;
        if (!empty($result_id)) {
            $scoData = $this->Admin_model->fetch_sco_query($result_id);
            // print_r($scoData);die;
            if (empty($scoData)) {
                echo json_encode(['status' => 'error','message' => 'Data Not found!']);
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
            $fname = $scoData['fname'];                   
            $lname = $scoData['lname']; 
            $phone = $scoData['phone']; 
            $email = $scoData['email']; 
            $cname = $scoData['cname']; 
            
           
            $name = "Name : - " . $fname;
            $email = "Email : - " . $email;
            $mob = " Mob : - " . $phone;
            $comp_name = " Company Name : - " . $cname;

            // Email subject
            $subject = "Regarding Softwere";


            $message_body = '
            Hello, Sir <br><br>
            ' . $name . '<br>
            ' . $email . '<br>
            ' . $mob . '<br>
            ' . $comp_name . '<br>
        ';

        $testemail = "dev6@team365.io";
        $email = "mp@allegientservices.com";

        $this->email->set_mailtype("html");
        $this->email->from('sales@team365.io', 'Allegient Team');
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


    public function thank_page()
    {
        $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
        $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
        $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/about';
        $data['menu'] = '';

        $this->load->view('pages/thankPage', $data);
    }

    public function fetch_customer(){

        $customer = $this->Admin_model->fetchdata();
        // print_r($customer);die;
        if ($customer) {
            echo json_encode($customer);
        }

    }

    public function delete_customer() {
        $id = $this->input->post('id');
        // print_r($id);die;

        if ($this->Admin_model->delete_customer($id)) {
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



    public function fetch_update(){
        // print_r('test');die;

        $id = $this->input->post('id');
        $update = $this->Admin_model->update_customer($id);
        // print_r($update);die;
        if ($update) {
           
        echo json_encode($update);

        }

        
    }

    public function customer_update(){
        // print_r('test');die;

        $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('message', 'Message', 'required');
        
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/index');
        } else {


            $cust_id = $this->input->post('cust_id');
            $name = $this->input->post('name');
            $phone = $this->input->post('phone');
            $email = $this->input->post('email');
            $message = $this->input->post('message');
            $description = $this->input->post('description');
            $up_date = date('Y-m-d'); // Outputs in YYYY-MM-DD format

            $logoPath = $this->input->post('logoPath');
            


            //  $logoPath = $this->input->post('logoPath');
            // print_r($logoPath);die;
    
            // $config['upload_path'] = FCPATH . 'uploads/'; 
            $config['upload_path'] = realpath(FCPATH . 'uploads/') . DIRECTORY_SEPARATOR;
            $config['allowed_types'] = 'gif|jpg|png|jpeg'; 
            $config['max_size']      = 2048;
            $config['encrypt_name']  = TRUE;  
    
            // Load the upload library
            // $this->load->library('upload', $config);
            $this->upload->initialize($config);
    

                    // if (!$this->upload->do_upload('logo')) {
                    //     $error = $this->upload->display_errors();
                    //     echo json_encode(['success' => false, 'message' => $error]);
                    //     return;
                    // } else {
                    //     $uploadData = $this->upload->data();
                    //     $logo = $uploadData['file_name'];
                    // }


                    // Check if a file is being uploaded
                if ($_FILES['logo']['name']) {
                    if (!$this->upload->do_upload('logo')) {
                        $error = $this->upload->display_errors();
                        echo json_encode(['success' => false, 'message' => $error]);
                        return;
                    } else {
                        $uploadData = $this->upload->data();
                        $logo = $uploadData['file_name'];
                    }
                } else {
                    $logo = $logoPath;  // Use the existing path if no new file is uploaded
                }

                $customerData = array(
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'message' => $message,
                    'description' => $description,
                    'logo' => $logo,
                    'updated_at' => $up_date
                );
                // print_r($customerData);die;

                $this->Admin_model->customer_update($cust_id, $customerData);

                echo json_encode(['success' => true, 'message' => 'Data Updated successfully']);
            

        }
        // print_r('test');die;
    }
}

