<?php
class Common_model extends CI_Model {
    
    public function __construct()
	{
		 parent::__construct();
      //$mail = $this->phpmailer_lib->load();
	}
     
    public function SaveCart($dataArr){
         $this->db->insert('product_cart',$dataArr);
         return $this->db->insert_id();
    } 
     
    public function getcart(){
         $id=$this->session->userdata('id');
         $this->db->select('product_cart.id,product.Product_name, product.Sale_price, product.Product_GST, product.Product_quantity, product.Product_description,product.Product_Img, 
         popupform.uname, popupform.uemail, popupform.umobileno, product_cart.pro_qty ');
         $this->db->from('product_cart');
         $this->db->join('product', 'product_cart.product_id = product.id');
         $this->db->join('popupform', 'product_cart.user_id = popupform.id');
         $this->db->where('product_cart.user_id',$id);
         $this->db->where('product_cart.status',1);
         return $row=$this->db->get()->result_array();
    
    } 
     
     public function getprofile(){
         $user_id=$this->session->userdata('user_id');
         $this->db->where('id',$user_id);
         return $row=$this->db->get('popupform')->row_array();
     }
     
     public function getOrderby_userid(){
         $user_id=$this->session->userdata('user_id');
         $this->db->where('user_id',$user_id);
         return $row=$this->db->get('order_list')->result_array();
     }
     
     
    public function checkemail($email)
    {
      $this->db->where('uemail' , $email);
      $query = $this->db->get('popupform');
      if($query->num_rows()>0)
      {
        return true;
      }
      else
      {
        return false;
      }
    }
     public function checkotp($otp)
    {
      $this->db->where('verification_code',$otp);
      $query = $this->db->get('popupform');
      if($query->num_rows()>0)
      {
         return $data = $query->row_array();
         
        //return true;
      }
      else
      {
        return false;
      }
    }
    function create($regform){
        $this->db->insert('popupform',$regform);
        return $this->db->insert_id();
    }
    function checkuser($email){
        $this->db->where('uemail',$email);
        return $row=$this->db->get('popupform')->row_array();
    }
    public function checkloginuser($email,$password){
         $this->db->where('uemail',$email);
         $this->db->where('upassword',md5($password));
         $this->db->where('Status',1);
        return $row=$this->db->get('popupform')->row_array();
    }
    //-- get Forgetpassword 
     public function forgotPassword($email)
   {
    $this->db->select('uemail');
    $this->db->from('popupform');
    $this->db->where('uemail', $email);
    $query=$this->db->get();
    return $query->row_array();
 }
 
 public function sendpassword($data)
{
    $email = $data['uemail'];
    $query1=$this->db->query("SELECT * from popupform where uemail = '".$email."' ");
    $row=$query1->result_array();
    if ($query1->num_rows()>0)
{
       $config = array(
              'protocol'    => 'smtp',
              'smtp_host'   => 'smtp.office365.com',
              'smtp_port'   =>  587,
              'smtp_crypto' => 'tls',
              'smtp_user'   => 'no-reply@allegientservices.com', // change it to yours
              'smtp_pass'   => 'Lus95456', // change it to yours
              'mailtype'    => 'html',
              'wordwrap'    => TRUE,
              'crlf'        => "\r",
              'newline'     => "\n",
              'charset'     => "utf-8",
              'wordwrap'    => TRUE
            );
            $this->load->library('email', $config);
            $this->email->set_newline("\r\n");
            $this->email->from($config['smtp_user']);
            $this->email->to($email);
            $this->email->subject('Activate Your Account');
            $this->email->message('Hello<br>
            <h1>'.$activation_code.'</h1><br>
            Enter the given code where prompted by password to activate your account.');
        $this->email->set_mailtype('html');
        if($this->email->send())
      {
                echo $this->session->set_flashdata('msg','Registration Successful');       
        }
     }
   }
    //-- get all category with type 2
    function get_all_category(){
        $this->db->select('*');
        $this->db->from('category');
        $this->db->order_by('id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
   //-- get all subcategory with type 2
    function get_all_subcategory(){
        $this->db->select('*');
        $this->db->from('subcategory');
        $this->db->order_by('Id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
    function get_all_subsp(){
        $this->db->select('*');
        $this->db->from('product');
        $this->db->order_by('id','ASC');
        $this->db->where('Product_category','13');
        $this->db->where('Product_subcat','24');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
    function get_all_submicrosoft(){
        $this->db->select('*');
        $this->db->from('product');
        $this->db->order_by('id','ASC');
        $this->db->where('Product_category','18');
        $this->db->where('Product_subcat','24');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
    function get_all_subscriptionms(){
        $this->db->select('*');
        $this->db->from('product');
        $this->db->order_by('id','ASC');
        $this->db->where('Product_category','18');
        $this->db->where('Product_subcat','25');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
    //Demo
    function make_query($category,$subcategory,$subscriptionadob,$submicrosoft,$subscriptionms)
      {
     
  $query = "
  SELECT * FROM product 
  WHERE Status = '1' 
  ";
 
  if(isset($category))
  {
   $category = implode("','", $category);
   $query .= "
    AND Product_category IN('".$category."')
   ";
  }
  if(isset($subcategory))
  {
   $subcategory = implode("','", $subcategory);
  
   $query .= "
    AND Product_subcat IN('".$subcategory."')
   ";
  }
 if(isset($subscriptionadob))
  {
   $subscriptionadob = implode("','", $subscriptionadob);
  
   $query .= "
    AND id IN('".$subscriptionadob."')
   ";
  }
 if(isset($submicrosoft))
  {
   $submicrosoft = implode("','", $submicrosoft);
  
   $query .= "
    AND id IN('".$submicrosoft."')
   ";
  }
  if(isset($subscriptionms))
  {
   $subscriptionms = implode("','", $subscriptionms);
  
   $query .= "
    AND id IN('".$subscriptionms."')
   ";
  }
  return $query;
 }
 
    //End Demo
    
   function count_all($category,$subcategory,$subscriptionadob,$submicrosoft,$subscriptionms)
 {
  $query = $this->make_query($category,$subcategory,$subscriptionadob,$submicrosoft,$subscriptionms);
  $data = $this->db->query($query);
  return $data->num_rows();
 } 
    
    //-- get all product 
    function get_all_product($limit='',$start='',$category='',$subcategory='',$subscriptionadob='',$submicrosoft='',$subscriptionms='')
    { 
     $query = $this->make_query($category,$subcategory,$subscriptionadob,$submicrosoft,$subscriptionms);

  $query .= ' LIMIT '.$start.', ' . $limit;

    $data = $this->db->query($query);
        
       // $query = $data->result_array();  
       //return $query;die;
        
        
        $output = '';
  if($data->num_rows() > 0)
  {
      	$output .= '<div class="row">';
   foreach($data->result_array() as $all_product)
   {
    if($all_product["Product_Img"]){
                 $path = base_url('admin/upload/product/'.$all_product['Product_Img']);
             }else{
                $path = base_url('upload/product/product_dummy.jpg');
             }
			
        $userid     = $this->session->userdata('user_id');
	      $output .= '<div class="col-lg-4 col-md-6 col-sm-12 col-12">
                            <div class="product-cat-inner">
                                <div class="left-layer"></div>
                                <div class="right-layer"></div>
                                
                                <img src="'. $path.'" "width="50px" height="50px">
                                <h4>'. $all_product["Product_name"].'</h4>
                                <h5><del>₹'. $all_product["Product_MRP_price"].'/-</del></h5>
                                <h5>Sale Price ₹'. $all_product["Sale_price"].'/-</h5>
                                <p id="prd_desc">'. substr($all_product["Product_description"],0,500).'</p>
                                <div class="row">
                                   <form action="" method="post">
                                    <input type="hidden" name="proid" value="'.$all_product["id"].'">
                                    <input type="hidden" name="catid" value="'.$all_product["Product_category"].'">
                                    <div class="col-lg-12 col-md-6 col-sm-12 col-12">';
                                    if(isset($userid)){
                                        $output .= '<button class="add_cart" onclick="addCart('.$all_product["id"].')" name="save" type="button" >Add to card</button>';
                                        
                                    }else{
                                        $output .= '<button type="button" data-toggle="modal" data-target="#modalLRForm" >Add to card</button>';
                                    }
                                    $output .= '</div>
                                    </form>
                                </div>
                            </div>
                        </div>';
				
		         }
		         $output .='</div>';
		}else{
		    $output .='<h3>No Data Found</h3>';
		}
		 return $output;
         //$query ='';
       
      /* if(isset($category))
        {
             $query = " SELECT * FROM product 
                   WHERE Status = '1'";
          $category_filter = implode("','", $category);
          $query .= "AND Product_category IN('".$category_filter."')";
        }
        if($subcategory !== 0)
        {
          $subcategory_filter = implode("','", $subcategory);
          $query .= "AND Product_subcat IN('".$subcategory_filter."')";
        }
        $query .= ' ORDER BY id ASC';
        $query .= ' LIMIT '.$start.', ' . $limit;
        
        $this->db->select('*');
        $this->db->from('product');
        $this->db->order_by('id','ASC');
        $this->db->limit($limit,$start);
        $query = $this->db->get();
        $data = $this->db->query($query);
        $query = $data->result_array();  
        return $query;*/
        
    }
    public function deleteproduct($id)
        {
          $this->db->where('id',$id); 
          $this->db->delete('product_cart');
      }
      public function getdep($id) { 
            $this->db->where('id',$id); 
            return $user=$this->db->get('product_cart')->row_array();
      }
     public function fetch_country()
    {
    $this->db->order_by("name", "ASC");
    $query = $this->db->get("country");
    return $query->result();
    }

  public function fetch_state($country_id)
     {
      $this->db->where('country_id', $country_id);
      $this->db->order_by('name', 'ASC');
      $query = $this->db->get('state');
      $output = '<option value="">Select State</option>';
      foreach($query->result() as $row)
      {
       $output .= '<option value="'.$row->id.'">'.$row->name.'</option>';
      }
      return $output;
     }

  public function fetch_city($state_id)
 {
  $this->db->where('state_id', $state_id);
  $this->db->order_by('name', 'ASC');
  $query = $this->db->get('cities');
  $output = '<option value="">Select City</option>';
  foreach($query->result() as $row)
  {
   $output .= '<option value="'.$row->id.'">'.$row->name.'</option>';
  }
  return $output;
 }
 public function AddOrder($dataArr){
         $this->db->insert('order_list',$dataArr);
          //$this->db->order_by('id','DESC');
         return  $this->db->insert_id();
    } 
     public function getOrderById($orderid){
         $this->db->where('order_id',$orderid); 
         $this->db->order_by('id','DESC');
         $data=$this->db->get('order_list');
         
         return $data;
    } 
     public function product_by_id($proid){
         $this->db->where('id',$proid); 
         $data=$this->db->get('product')->row();
         
         return $data;
    } 
    //--slider Image
    function get_all_slider(){
        $this->db->select('*');
        $this->db->from('slider');
        $this->db->order_by('id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
    function notifications($noti)
    {
        $this->db->insert('notification',$noti);
        return $this->db->insert_id();
      
    }
}