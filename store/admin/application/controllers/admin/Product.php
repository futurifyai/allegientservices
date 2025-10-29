<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product extends CI_Controller {
	
	public function __construct()
	{
	   parent::__construct();
	   check_login_user();
       $this->load->model('common_model');
       $this->load->model('login_model');
	}
	public function index()
    {
        $data['count'] = $this->common_model->get_user_totalp();
        $data['product'] = $this->common_model->get_all_product();
        $data['totalproduct'] = $this->common_model->totalproduct();
        $data['main_content'] = $this->load->view('admin/product', $data, TRUE);
        $this->load->view('admin/index', $data);
    }
	
	//-- add new user by admin
    public function add_product()
	  {			
        $data = array();
        //$data['page_title'] = 'User';
        $data['country'] = $this->common_model->select('country');
        $data['power'] = $this->common_model->get_all_power('user_power');
         if ($_POST) {
           $upPath="./upload/product/";
             if(!file_exists($upPath)) 
             {
             mkdir($upPath, 0777, true);
             }

                $config = array(
                    'upload_path' => $upPath,
                    'allowed_types' => "gif|jpg|png|jpeg",
                    'overwrite' => TRUE,
                    'max_size' => "2048000", 
                    'max_height' => "768",
                    'max_width' => "1024"
                    );
                $this->load->library('upload');
                    $config['file_name'] = $this->input->post('pimage');
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('pimage'))
                    { 
                        $imageDetailArray = $this->upload->data();
                        $prodimage =  $imageDetailArray['file_name'];
                    }else{
                        $prodimage='';
                    }
            $data = array(
			    'Product_category' =>    $_POST['catname'],
				'Product_subcat' =>      $_POST['subcat'],
			    'Product_name' =>        $_POST['pname'],
				'Product_Img' =>         $prodimage,
				'Product_Brand' =>       $_POST['pbrand'],
                'Product_MRP_price' =>   $_POST['mrpprice'],
				'Sale_price' =>          $_POST['saleprice'],
				'Product_GST' =>		 $_POST['gstrate'],
				'Product_description' => $_POST['description'],
				'Product_quantity' =>    $_POST['pqty'],                              
                'Status' => 1,
                'Create_date' =>date("y-m-d H:i:s"),
				'Create_update'=>date("y-m-d H:i:s"),
            );
            $data = $this->security->xss_clean($data);
            if (empty($email)) {
                $user_id = $this->common_model->insert($data, 'product');
            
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
                $this->session->set_flashdata('msg', 'product added Successfully');
                redirect(base_url('admin/product'));
            } else {
                  // $data = array('image_metadata' => $this->upload->data());
                 // $this->load->view('files/upload_result', $data);
                $this->session->set_flashdata('error_msg', 'product already exist, try another product');
                redirect(base_url('admin/product/add_product'));
            }
            
        }
		$data['category'] = $this->db->get('category')->result_array();
		$data['subcategory'] = $this->db->get('subcategory')->result();
		$data['main_content'] = $this->load->view('admin/add_product',$data, TRUE);
        $this->load->view('admin/index', $data);
    }
	//-- update product info
	public function update($id)
    {
     if ($_POST) {
         
         if($_FILES['pimage']['name']){
           $upPath="./upload/product/";
             if(!file_exists($upPath)) 
             {
             mkdir($upPath, 0777, true);
             }

                $config = array(
                    'upload_path' => $upPath,
                    'allowed_types' => "gif|jpg|png|jpeg",
                    'overwrite' => TRUE,
                    'max_size' => "2048000", 
                    'max_height' => "768",
                    'max_width' => "1024"
                    );
                $this->load->library('upload');

                    $config['file_name'] = $this->input->post('pimage');
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('pimage'))
                    { 
                        $imageDetailArray = $this->upload->data();
                        $prodimage =  $imageDetailArray['file_name'];
                    }else{
                        $prodimage='';
                    }
         }else{
            $prodimage = $_POST['pro_image']; 
         }
           $data = array(
			    'Product_category' =>    $_POST['catname'],
				'Product_subcat' =>      $_POST['subcat'],
			    'Product_name' =>        $_POST['pname'],
			    'Product_Img' =>         $prodimage,
				'Product_Brand' =>       $_POST['pbrand'],
                'Product_MRP_price' =>   $_POST['mrpprice'],
				'Sale_price' =>          $_POST['saleprice'],
				'Product_GST' =>		 $_POST['gstrate'],
				'Product_description' => $_POST['description'],
				'Product_quantity' =>    $_POST['pqty'],
                'Status' => 1,
                'Create_date' =>date("y-m-d H:i:s"),
				'Create_update'=>date("y-m-d H:i:s"),
            );
            $data = $this->security->xss_clean($data);

           /* $powers = $this->input->post('role_action');
            if (!empty($powers)) {
                $this->common_model->delete_user_role($id, 'product');
                foreach ($powers as $value) {
                   $role_data = array(
                        'user_id' => $id,
                        'action' => $value
                    ); 
                   $role_data = $this->security->xss_clean($role_data);
                   $this->common_model->insert($role_data, 'product');
                }
            }*/

            $this->common_model->edit_option($data, $id, 'product');
            $this->session->set_flashdata('msg', 'Information Updated Successfully');
            redirect(base_url('admin/product'));

        }
        $data['category'] = $this->db->get('category')->result_array();
		$data['subcategory'] = $this->db->get('subcategory')->result_array();
        $data['product'] = $this->common_model->get_single_user_infop($id);
        $data['user_role'] = $this->common_model->get_user_rolep($id);
     // $data['power'] = $this->common_model->select('user_power');
     // $data['country'] = $this->common_model->select('country');
        $data['main_content'] = $this->load->view('admin/edit_product',$data, TRUE);
        $this->load->view('admin/index', $data);
        
    }
	   //-- delete subcategory
	  public function delete($id)
    {
        $this->common_model->delete($id,'product'); 
        $this->session->set_flashdata('msg', 'product deleted Successfully');
        redirect(base_url('admin/product'));
    }
	 //-- active product
    public function active($id) 
    {
        $data = array(
            'status' => 1
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'product');
        $this->session->set_flashdata('msg', 'product active Successfully');
        redirect(base_url('admin/product'));
    }
	
	//-- deactive product
    public function deactive($id) 
    {
        $data = array(
            'status' => 0
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'product');
        $this->session->set_flashdata('msg', 'product deactive Successfully');
        redirect(base_url('admin/product'));
    }
	
}

?>