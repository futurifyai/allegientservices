<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

public function __construct()
	{
		 parent::__construct();
	   
       $this->load->model('common_model');
        $this->load->library(array('cart','email_lib'));
	}
	//for home page
	public function index()
	{
	    $data['category'] = $this->common_model->get_all_category();
	    $data['subcategory'] = $this->common_model->get_all_subcategory();
	    $data['product'] = $this->common_model->get_all_subsp();
	    $data['products'] = $this->common_model->get_all_submicrosoft();
	    $data['productmicro'] = $this->common_model->get_all_subscriptionms();
	  // $data['product'] = $this->common_model->get_all_product();
	    $data['slider'] = $this->common_model->get_all_slider();
		$this->load->view('home',$data);
	}
	/*********add to shoppingcart start*********/
	public function savecart()
	{
        $proid      = $this->input->post('pro_id');
        
        $this->db->where('id',$proid);
        $product_detail = $this->db->get('product')->row_array(); //die;
        if(isset($proid)){
        $dataArr= array(
            "id"        => $proid,
            "qty"       => 1,
            "price"     => $product_detail['Sale_price'],
            "name"      => $product_detail['Product_name'],
            "image"     => $product_detail['Product_Img']
            
            );
         
         if($this->cart->insert($dataArr)){
             echo 200;
         }else{
             echo 201;
         }
        
        }
	}
 /*public function show_cart(){ 
        $output = '';
        $no = 0;
        foreach ($this->cart->contents() as $items) {
            $no++;
            $output .='
                <tr>
                    <td>'.$items['userid'].'</td>
                    <td>'.number_format($items['proid']).'</td>
                    <td>'.$items['quantity'].'</td>
                    <td>'.number_format($items['catid']).'</td>
                    <td><button type="button" id="'.$items['rowid'].'" class="romove_cart btn btn-danger btn-sm">Cancel</button></td>
                </tr>
            ';
        }
        $output .= '
            <tr>
                <th colspan="3">Total</th>
                <th colspan="2">'.'Rp '.number_format($this->cart->total()).'</th>
            </tr>
        ';
        return $output;
    }
    public function load_cart(){ 
        echo $this->show_cart();
    }*/
   public function delete_cart()
   { 
      // $this->cart->destroy();
       $pro_id = $this->input->post('row_id'); //die;
       if($pro_id){
            if($this->cart->remove($pro_id)){
           echo "200";
          }
           else{
             echo "201"; 
         }
       }
    }
     public function allCart_clear()
    {
     $this->cart->destroy();
    }
    public function update_qty()
    {
    
    // $row_id = $_POST["row_id"];
     $itemData = array( 
        'rowid' => $_REQUEST['row_id'], 
        'qty' => $_REQUEST['qty'] 
    ); 
    $updateItem = $this->cart->update($itemData); 
     
    // Return status 
    echo $updateItem?'ok':'err';
    }
    /************end shopping cart*****/
	public function contact()
	{
		$this->load->view('contact');
	}
	/*******checkout page start ****/
	public function buy_now()
	{ 
        $userid     = $this->session->userdata('user_id');
        if( $userid){
        $data['cartItems'] = $this->cart->contents();
        $data['grand_total'] = $this->cart->total();
	    $data['row'] = $this->common_model->getcart();
	    $data['profile'] = $this->common_model->getprofile();
	    $data['country'] = $this->common_model->fetch_country();
	    $this->common_model->fetch_state($this->input->post('country_id'));
	    $this->common_model->fetch_city($this->input->post('state_id'));
	    //Razorpay
	    $data['title']              = 'Checkout payment | Allegient Services';  
        //$data['callback_url']       = base_url().'payment-callback';
        $data['surl']               = base_url().'payment-success';;
        $data['furl']               = base_url().'payment-failed';;
        $data['currency_code']      = 'INR';    
		$this->load->view('buy_now',$data);
        }else{
            redirect(base_url());
        }
	}
	  // initialized cURL Request
    private function curl_handler($payment_id, $amount)  {
        $url            = 'https://api.razorpay.com/v1/payments/'.$payment_id.'/capture';
        $key_id         = "rzp_live_ueohvN1q49h0Vj";
        $key_secret     = "dsCAQFVmc7jNbCRtK6Twd2iD";
        $fields_string  = "amount=$amount";
        //cURL Request
        $ch = curl_init();
        //set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_USERPWD, $key_id.':'.$key_secret);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        return $ch; 
    }    
    // callback method for rozarpay 
    public function callback_rozarpay() {  
        //print_r($this->input->post()); 
		//exit;
        if (!empty($this->input->post('razorpay_payment_id')) && !empty($this->input->post('merchant_order_id'))) {
            $razorpay_payment_id = $this->input->post('razorpay_payment_id');
             $merchant_order_id = $this->input->post('merchant_order_id');
            
            $this->session->set_flashdata('razorpay_payment_id', $this->input->post('razorpay_payment_id'));
            $this->session->set_flashdata('merchant_order_id', $this->input->post('merchant_order_id'));
            $currency_code = 'INR';
            $amount = $this->input->post('merchant_total');
            $success = false;
            $error = '';
            try {                
                $ch = $this->curl_handler($razorpay_payment_id, $amount);
                //execute post
                 $result = curl_exec($ch);
                 $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);//die;
                if ($result === false) {
                    $success = false;
                    $error = 'Curl error: '.curl_error($ch);
                } else {
                    $response_array = json_decode($result, true);
                        //Check success response
                        if ($http_status === 200 and isset($response_array['error']) === false) {
                            $success = true;
                        } else {
                            $success = false;
                            if (!empty($response_array['error']['code'])) {
                                $error = $response_array['error']['code'].':'.$response_array['error']['description'];
                            } else {
                                $error = 'RAZORPAY_ERROR:Invalid Response <br/>'.$result;
                            }
                        }
                }
                //close curl connection
                curl_close($ch);
            } catch (Exception $e) {
                $success = false;
                $error = 'Request to Razorpay Failed';
            }
           
				$product_id	= $this->input->post('product_id');
				$razorpayPayment	= $this->input->post('razorpay_payment_id');
				$merchant_order_id	= $this->input->post('merchant_order_id');
				$merchant_trans_id	= $this->input->post('merchant_trans_id');
				$merchantProductInfo= $this->input->post('merchant_product_info_id');
				$merchant_total		= $this->input->post('merchant_total')/100;
				$merchant_amount	= $this->input->post('merchant_amount');
			    $id_name			= $this->input->post('id_name');  //die;
				$id_phone			= $this->input->post('id_phone');
				$id_email			= $this->input->post('id_email');
				$id_address_line_1	= $this->input->post('id_address_line_1');
				$id_city			= $this->input->post('id_city');
				$id_postalcode		= $this->input->post('id_postalcode');
				$id_state			= $this->input->post('id_state');
				$id_country			= $this->input->post('country');
				$bill_name			= $this->input->post('bill_name');
				$bill_phone			= $this->input->post('bill_phone');
				$bill_email			= $this->input->post('bill_email');
				$bill_address       = $this->input->post('bill_address_line_1');
				$bill_city			= $this->input->post('bill_city');
				$bill_postalcode	= $this->input->post('bill_postalcode');
				$bill_state			= $this->input->post('bill_state');
				$bill_country		= $this->input->post('bill_country');
				$qty			    = $this->input->post('qty');
				$productname	    = $this->input->post('productname');
				$ip 				= $this->input->ip_address();
            if ($success === true) {
                 foreach($this->cart->contents() as $cardata){ 
                    // print_r($cardata);die;
				$dataArr = array(
					'order_id' 		=> $merchant_order_id,
					'payment_id' 	=> $razorpayPayment,
					'user_id' 		=> $this->session->userdata('user_id'),
					'product_id' 	=> $product_id,
					'pro_name'   	=> $productname,
					'user_name' 	=> $id_name,
					'user_phone' 	=> $id_phone,
					'user_email' 	=> $id_email,
					'user_address' 	=> $id_address_line_1,
					'user_country'  => $id_country,
					'user_city' 	=> $id_city,
					'user_state' 	=> $id_state,
					'user_pin' 		=> $id_postalcode,
					'bill_name' 	=> $bill_name,
					'bill_phone' 	=> $bill_phone,
					'bill_email' 	=> $bill_email,
					'bill_address' 	=> $bill_address,
					'bill_country'  => $bill_country,
					'bill_city' 	=> $bill_city,
					'bill_state' 	=> $bill_state,
					'bill_pin' 		=> $bill_postalcode,
					'product_price' => $cardata['price'],
					'order_quantity'=> $cardata['qty'],
					'subtotal_price' 	=> $cardata['subtotal'],
					'total_price' 	=> $this->cart->total(),
					'trans_id' 		=> $merchant_trans_id,
					'currency' 		=> 'INR',
					'payment_method'=> 'online',
					'payment_status'=> 1,
					'payment_date' 	=> date('Y-m-d H:i:s'),
					'status' 		=> 1,
					'order_date' 	=> date('Y-m-d H:i:s'),
					'ip' 			=> $ip
				);
				  print_r($dataArr);
				$dataId=$this->common_model->AddOrder($dataArr);
                 
				if($dataId){
					$data = array(
					   'order_id'      => $merchant_order_id,
					  'pay_status' => 'success',
					  'price'      => $merchant_total
					);
					$this->session->set_userdata($data);
				}     
            }
            redirect(base_url('home/success'));
               /* if(!empty($this->session->userdata('ci_subscription_keys'))) {
                    $this->session->unset_userdata('ci_subscription_keys');
                }*/
               
                    //redirect($this->input->post('merchant_surl_id'));
               // echo "<script>
             
              //alert('payment successfull');
              // window.location.href='".base_url('home/sucess')."';
              //</script>";

            } else {
                foreach($this->cart->contents() as $cardata){ 
                    //print_r($cardata);die;
				$dataArr = array(
					'order_id' 		=> $merchant_order_id,
					'payment_id' 	=> $razorpayPayment,
					'user_id' 		=> $this->session->userdata('user_id'),
					'product_id' 	=> $product_id,
					'pro_name'   	=> $productname,
					'user_name' 	=> $id_name,
					'user_phone' 	=> $id_phone,
					'user_email' 	=> $id_email,
					'user_address' 	=> $id_address_line_1,
					'user_country'  => $id_country,
					'user_city' 	=> $id_city,
					'user_state' 	=> $id_state,
					'user_pin' 		=> $id_postalcode,
					'bill_name' 	=> $bill_name,
					'bill_phone' 	=> $bill_phone,
					'bill_email' 	=> $bill_email,
					'bill_address' 	=> $bill_address,
					'bill_country'  => $bill_country,
					'bill_city' 	=> $bill_city,
					'bill_state' 	=> $bill_state,
					'bill_pin' 		=> $bill_postalcode,
					'product_price' => $cardata['price'],
					'order_quantity'=> $cardata['qty'],
					'subtotal_price' 	=> $cardata['subtotal'],
					'total_price' 	=> $this->cart->total(),
					'trans_id' 		=> $merchant_trans_id,
					'currency' 		=> 'INR',
					'payment_method'=> 'online',
					'payment_status'=> 0,
					'payment_date' 	=> date('Y-m-d H:i:s'),
					'status' 		=> 1,
					'order_date' 	=> date('Y-m-d H:i:s'),
					'ip' 			=> $ip
				);
				$dataId=$this->common_model->AddOrder($dataArr);
				
				if($dataId){
					$data = array(
					  'order_id'      => $merchant_order_id,
					  'pay_status' => 'failed',
					  'price'      => $merchant_total
					);
					$this->session->set_userdata($data);
				}
                }
                 $this->allCart_clear();
                 redirect(base_url('home/failed'));
			// echo "<script>
             
              //alert('payment failed');
               //window.location.href='".base_url('home/failed')."';
              //</script>";
               // redirect($this->input->post('merchant_furl_id'));
            }
        } else {
            echo 'An error occured. Contact site administrator, please!';
        }
    } 
	
	  public function success(){
	    $order_id = $this->session->userdata('order_id');
		if(empty($order_id)){
			redirect(base_url());
		}
		 $data['orders']=$this->common_model->getOrderById($order_id)->result();
	        foreach($data['orders'] as $val => $row){
				$useremail = $row->user_email;
				$order_id = $row->order_id;
			}
			$subject='Product Order - #'.$order_id;
			$output = $this->load->view('mail/success', $data, TRUE);
          
         $this->email_lib->send_email($useremail,$subject,$output);//mail to users
         $this->email_lib->send_email('mp@allegientservices.com',$subject,$output);//mail to admin
         $this->allCart_clear(); 
         $this->load->view('payment_successful');
    }
    public function failed(){
               $order_id = $this->session->userdata('order_id');
		if(empty($order_id)){
			redirect(base_url());
		}	
		 $data['orders']=$this->common_model->getOrderById($order_id)->result();
	        foreach($data['orders'] as $val => $row){
				$useremail = $row->user_email;
				$order_id = $row->order_id;
			}
			$subject='Product Order - #'.$order_id;
		  $output = $this->load->view('mail/failed', $data, TRUE);
          
         $this->email_lib->send_email($useremail,$subject,$output);//mail to users
         $this->email_lib->send_email('mp@allegientservices.com',$subject,$output);//mail to admin
         $this->allCart_clear(); 
        $this->load->view('payment_failed');
    }
	/************ checkout page end*****/
	
	/********User Profile start*********/
	public function profile()
	{
	    
	    $data['profile'] = $this->common_model->getprofile();
	    $data['order_list'] = $this->common_model->getOrderby_userid();
	   // print_r($data['frofile']);
		$this->load->view('profile',$data);
	}
	/*********User Profile End*****/
	public function customer_portal()
	{
		$this->load->view('customer_portal');
	}
	
	//load product list by ajax call with lazzy pagenation
	public function loadScrollProduct()	
    {  
	    sleep(1);
	   // echo "hello"; die;
        $category = $this->input->post('category');
        $subcategory = $this->input->post('subcategory');
        $subscriptionadob = $this->input->post('subscriptionadob');
        $submicrosoft = $this->input->post('submicrosoft');
        $subscriptionms = $this->input->post('subscriptionms');
        //$category_id = $_POST['category_id']; 
        //$this->load->library('pagination');
        $config = array();
        $config['base_url'] = '';
        $config['total_rows'] = $this->common_model->count_all($category, $subcategory,$subscriptionadob,$submicrosoft,$subscriptionms);
        $config['per_page'] = 12;
        $config['uri_segment'] = 3;
        $config['use_page_numbers'] = TRUE;
        $config['full_tag_open'] = '<ul class="pagination">';
        $config['full_tag_close'] = '</ul>';
        $config['first_tag_open'] = '<li>';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open'] = '<li>';
        $config['last_tag_close'] = '</li>';
        $config['next_link'] = '&gt;';
        $config['next_tag_open'] = '<li>';
        $config['next_tag_close'] = '</li>';
        $config['prev_link'] = '&lt;';
        $config['prev_tag_open'] = '<li>';
        $config['prev_tag_close'] = '</li>';
        $config['cur_tag_open'] = "<li class='active'><a href='#'>";
        $config['cur_tag_close'] = '</a></li>';
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['num_links'] = 3;
        $this->pagination->initialize($config);
        $page = $this->uri->segment(3); //die;
        $start = ($page - 1) * $config['per_page'];
		//$products = $this->common_model->showProducts($category_id,$_POST["limit"],$_POST["start"]);
	    //$products = $this->common_model->get_all_product($category,$subcategory);
		$output=array(
		    'pagination_link'  => $this->pagination->create_links(),
		    'product_list'   => $this->common_model->get_all_product($config["per_page"],$start,$category,$subcategory,$subscriptionadob,$submicrosoft,$subscriptionms),
		    
		    );
		    echo json_encode($output);
        
    }
 
 /********Login/Register Part Start*******/   
   public function register()
    { 
        
        $name=$this->input->post('uname');
        $email=$this->input->post('uemail');
        if(isset($name)){  
        $this->form_validation->set_rules('uname','Your Name','required');
        $this->form_validation->set_rules('uemail','Your Email','required');
        $this->form_validation->set_rules('mnumber','Your Mobile Number','required');
        $this->form_validation->set_rules('upass','Your Paswword','required');
        if($this->form_validation->run()==false){
        $this->session->set_flashdata('err_message', 'Something Went Wrongsss!');
         redirect(base_url());
        }else{
         $this->load->model('common_model');
         $regform=array();
         $regform['uname']=$this->input->post('uname');
         $regform['uemail']=$this->input->post('uemail');
         $regform['umobileno']=$this->input->post('mnumber');
         $regform['upassword']=md5($this->input->post('upass'));
         $regform['create_at']=date('Y-m-d H:i:s');
         $regform['Status']=1;
        $id= $this->common_model->create($regform);
           // $this->common_model->notifications();
        if($id){
             // $regform['notification_type']=$id;
             // $regform['user_id']=1;
                $data['user_id']=$id;
                $data['uname']=$this->input->post('uname');
                  $output ='Thank You! Your registration successful<br>
                   <p>Your Email:'.$this->input->post('uemail').'</p><br>
                   <p>Your Password:'.$this->input->post('upass').'</p><br> .';
                   //send mail       
                  $this->email_lib->send_email($email,'Activate Acoount',$output);//mail to users
                  $data['uemail']=$this->input->post('uemail');
                  $this->session->set_userdata($data);
                  $this->session->set_flashdata('succ_message', 'Your are registration successfully');
         redirect(base_url());
        }else{
            $this->session->set_flashdata('err_message', 'Something Went Wrong!');
         redirect(base_url());
        }
        }  
      }
    }
    
    public function checkexist()
    {
      if($this->common_model->checkemail($_POST['uemail']))
      {
        echo '<i class="fa fa-times" aria-hidden="true"></i>&nbsp;Duplicate Entry';
        echo "<script>$('#saveData').prop('disabled',true);</script>";
      }
      else
      {
        echo "<script>$('#saveData').prop('disabled',false);</script>";
      } 
    }
    
  public function login(){
      $this->load->model('common_model');
      $this->form_validation->set_rules('uemail','Your Email','required');
      $this->form_validation->set_rules('upass','Your Password','required');
      if($this->form_validation->run() == true){
          $email=$this->input->post('uemail');
          $user=$this->common_model->checkuser($email);
          
          if(!empty($user)){
              $passwprd=$this->input->post('upass');
              
              $user=$this->common_model->checkloginuser($email,$passwprd);
              
              if($user){
                  
                  if($user['Status']==1){
                  $data['user_id']=$user['id'];
                  $data['uname']=$user['uname'];
                  $data['uemail']=$user['uemail'];
                  $this->session->set_userdata($data);
                  $this->session->set_flashdata('success_message', 'You are signed successfully');
                    redirect(base_url()); 
                  }else{
                      $this->session->set_flashdata('error_message', 'Your account has been suspended');
                      redirect(base_url());  
                  }
              }
              else{
                  $this->session->set_flashdata('error_message', 'email or Password is incorrect,Please Try Again!');
                redirect(base_url()); 
              }
              
          }else{
              $this->session->set_flashdata('error_message', 'Please enter registerd email address!');
            redirect(base_url()); 
          }
          
      }else{
       $this->session->set_flashdata('error_message', 'Please Try Again!');
            redirect(base_url()); 
      }
  }
  public function logout(){
        $this->session->sess_destroy();
        redirect(base_url()); 
  }
    public function forgetpass()
    {
     $email = $this->input->post('uemail');
    $findemail = $this->common_model->forgotPassword($email);
    if($findemail) {
       //create otp randomly 
       $set = '1234567890';
       $activation_code = substr(str_shuffle($set), 0, 6);
       
       $output ='Hello<br>
               <h1>'.$activation_code.'</h1><br>
              Enter the given code And Reset Password.';
       //send mail       
       $this->email_lib->send_email($email,'Verify Otp',$output);//mail to users
       $data = array(
           'verification_code' => $activation_code
           );
           //update verification code
      $this->db->where('uemail',$email)->update('popupform',$data);
      redirect(base_url('home/verifyotp'));
      
    } else {
       // echo "<script>alert('$email not found, please enter correct email id')</script>";
       // echo 'window.location.href ="'.base_url().'"';
        //redirect();
        
        echo "<script>
             
              alert('$email not found, please enter correct email id');
               window.location.href='".base_url()."';
              </script>";
    }
}
    public function verifyotp()
    {
     $this->load->view('checkotp');
    }
   public function checkOtpexist(){
       
         if ($otp=$this->input->post('otp')){
             if($user_details = $this->common_model->checkotp($otp)){
                 $userid = $user_details['id'];
                 $useremail = $user_details['uemail'];
                 $this->session->set_userdata('forgot_userid',$userid);
                 $this->session->set_userdata('forgot_useremail',$useremail);
               echo 200;  
             }else{
                 echo 201;
             }
         }
     
  }
  public function resetpassword(){
      if($this->session->userdata('forgot_userid')){
     $this->load->view('reset_password');
      }else{
          redirect(base_url());
      }
  }
 public function updatepassword(){
       
    if ($password=$this->input->post('password')){
        $data = array(
           'upassword' => md5($password)
           );
        //update verification code
         $reflected_data = $this->db->where('id',$this->session->userdata('forgot_userid'))->update('popupform',$data);
           if($reflected_data){
               $output ='Thank You! Your Password Updated successful<br>
                   <p>Your New Password:'.$this->input->post('upass').'</p><br> .';
                   //send mail       
                   $this->email_lib->send_email($this->session->userdata('forgot_useremail'),'Password Update',$output);//mail to users
               //echo "updated"; die;
               $this->session->unset_userdata(array('forgot_userid','forgot_useremail'));
               echo 200;  
            }else{
                 echo 201;
             }
              
         }
     
  } 
  
  
/*************Login/Register part end*****/ 

   public function delete_buyproduct()
    {
      $this->load->model('common_model');
      $id=$this->input->post('id');
      $user=$this->common_model->getdep($id);
    if(empty($user))
    {
      $this->session->set_flashdata('faile','Record not found in database');
      redirect(base_url().'buy_now');
    }
    else{
      $this->common_model->deleteproduct($id);
      $this->session->set_flashdata('succ_msg','Delete Successfully');
      redirect(base_url().'buy_now');
    }
   }
   // country name
  // state name
    function fetch_state()
   {
   if($this->input->post('country_id'))
  {
   echo $this->common_model->fetch_state($this->input->post('country_id'));
  }
 }
// city name
 function fetch_city()
 {
  if($this->input->post('state_id'))
  {
   echo $this->common_model->fetch_city($this->input->post('state_id'));
  }
 }   
}