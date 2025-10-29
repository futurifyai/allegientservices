<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Slider extends CI_Controller{
    public function __construct()
    {
        parent::__construct();
        check_login_user();
        $this->load->model('common_model');
        $this->load->model('login_model');
    }
    public function index()
      {
        $data['slider'] = $this->common_model->get_all_slider();
        $data['count'] = $this->common_model->get_user_totalsli();
         $data['main_content']=$this->load->view('admin/slider',$data,TRUE);
        $this->load->view('admin/index', $data);
    }
   public function add_slider()
   {
       if($_POST){
           
           $upPath="./upload/slider/";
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
                    $config['file_name'] = $this->input->post('simage');
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('simage'))
                    { 
                        $imageDetailArray = $this->upload->data();
                        $sliderimage =  $imageDetailArray['file_name'];
                        
                    }else{
                        $sliderimage='';
                       
                    }
                $data = array(
				'slider_img' =>             $sliderimage,
				'slider_heading' =>       $_POST['sheading'],
				'slider_quotation' =>       $_POST['quotation'],
                'status' => 1,
                'create_date' =>date("y-m-d H:i:s"),
				'create_update'=>date("y-m-d H:i:s"),	
            );
            
           // $data = $this->security->xss_clean($data);
            if (!empty($data)) {
              // $user_id = $this->common_model->insert($data, 'slider');
           
               /* if ($this->input->post('role') == "user") {
                    $actions = $this->input->post('role_action');
                    foreach ($actions as $value) {
                        $role_data = array(
                            'user_id' => $user_id,
                            'action' => $value
                        ); 
                       $role_data = $this->security->xss_clean($role_data);
                       $this->common_model->insert($role_data, 'user_role');
                    }
                }*/
                $this->common_model->insert($data,'slider');
                $this->session->set_flashdata('msg','Slider added Successfully');
                redirect(base_url('admin/slider'));
            } else {
                $this->session->set_flashdata('error_msg', 'Something went wrong,please try again');
                redirect(base_url('admin/slider/add_slider'));
            }   
        }
        $data['slider'] = $this->db->get('slider')->result_array();
        $data['main_content'] = $this->load->view('admin/add_slider',$data, TRUE);
        $this->load->view('admin/index', $data);
   }
   //-- update slider info
	public function update($id)
    {
     if ($_POST) {
         
         if($_FILES['simage']['name']){
           $upPath="./upload/slider/";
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
                    'max_width' => "1920"
                    );
                $this->load->library('upload');

                    $config['file_name'] = $this->input->post('simage');
                    $this->upload->initialize($config);
                    if($this->upload->do_upload('simage'))
                    { 
                        $imageDetailArray = $this->upload->data();
                        $sliderimage =  $imageDetailArray['file_name'];
                    }else{
                        $sliderimage='';
                    }
         }else{
            $sliderimage = $_POST['slider_img']; 
         }
           $data = array(
				'slider_img' =>             $sliderimage,
				'slider_heading' =>       $_POST['sheading'],
				'slider_quotation' =>       $_POST['quotation'],
                'status' => 1,
                'create_date' =>date("y-m-d H:i:s"),
				'create_update'=>date("y-m-d H:i:s"),	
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

            $this->common_model->edit_option($data, $id, 'slider');
            $this->session->set_flashdata('msg', 'Information Updated Successfully');
            redirect(base_url('admin/slider'));

        }
        $data['slider'] = $this->common_model->get_single_slider_info($id);
        //$data['user_role'] = $this->common_model->get_user_rolep($id);
        $data['main_content'] = $this->load->view('admin/edit_slider',$data, TRUE);
        $this->load->view('admin/index', $data);
        
    }
    //-- delete slider
	  public function delete($id)
    {
        $this->common_model->delete($id,'slider'); 
        $this->session->set_flashdata('msg', 'slider deleted Successfully');
        redirect(base_url('admin/slider'));
    }
    //-- active slider
    public function active($id) 
    {
        $data = array(
            'status' => 1
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'slider');
        $this->session->set_flashdata('msg', 'slider active Successfully');
        redirect(base_url('admin/slider'));
    }
	
	//-- deactive slider
    public function deactive($id) 
    {
        $data = array(
            'status' => 0
        );
        $data = $this->security->xss_clean($data);
        $this->common_model->update($data, $id,'slider');
        $this->session->set_flashdata('msg', 'slider deactive Successfully');
        redirect(base_url('admin/slider'));
    }
}
?>