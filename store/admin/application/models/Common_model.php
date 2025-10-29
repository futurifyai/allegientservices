<?php
class Common_model extends CI_Model {
    
    public function __construct(){
        parent::__construct();
        $this->db->query('SET SESSION sql_mode =
                  REPLACE(REPLACE(REPLACE(
                  @@sql_mode,
                  "ONLY_FULL_GROUP_BY,", ""),
                  ",ONLY_FULL_GROUP_BY", ""),
                  "ONLY_FULL_GROUP_BY", "")');
    }
    //-- insert function
	public function insert($data,$table){
        $this->db->insert($table,$data);        
        return $this->db->insert_id();
    }

    //-- edit function
    function edit_option($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return;
    } 

    //-- update function
    function update($action, $id, $table){
        $this->db->where('id',$id);
        $this->db->update($table,$action);
        return;
    } 

    //-- delete function
    function delete($id,$table){
        $this->db->delete($table, array('id' => $id));
        return;
    }

    //-- category role delete function
    function delete_user_role($id,$table){
        $this->db->delete($table, array('id' => $id));
        return;
    }


  public function get_graph_data($month,$year)
  {
    $this->db->select_sum('total_price');
    $this->db->where('MONTH(order_date)', $month);
    $this->db->where('YEAR(order_date)', $year);
    $result=$this->db->get('order_list')->result_array();
    return $result;
  }




    //-- select function
    function select($table){
        $this->db->select();
        $this->db->from($table);
        $this->db->order_by('id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }

    //-- select by id
    function select_option($id,$table){
        $this->db->select();
        $this->db->from($table);
        $this->db->where('id', $id);
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    } 

    //-- check user role power
    function check_power($type){
        $this->db->select('ur.*');
        $this->db->from('user_role ur');
        $this->db->where('ur.user_id', $this->session->userdata('id'));
        $this->db->where('ur.action', $type);
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }

    public function check_email($email){
        $this->db->select('*');
        $this->db->from('user');
        $this->db->where('email', $email); 
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1) {                 
            return $query->result();
        }else{
            return false;
        }
    }

    public function check_exist_power($id){
        $this->db->select('*');
        $this->db->from('user_power');
        $this->db->where('power_id', $id); 
        $this->db->limit(1);
        $query = $this->db->get();
        if($query->num_rows() == 1) {                 
            return $query->result();
        }else{
            return false;
        }
    }


    //-- get all power 
    function get_all_power($table){
        $this->db->select();
        $this->db->from($table);
        $this->db->order_by('power_id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }

    //-- get logged category info
    function get_user_info(){
        $this->db->select('u.*');
        $this->db->select('c.name as country_name');
        $this->db->from('user u');
        $this->db->join('country c','c.id = u.country','LEFT');
        $this->db->where('u.id',$this->session->userdata('id'));
        $this->db->order_by('u.id','DESC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }

    //-- get single category info
    function get_single_user_info($id){
        $this->db->select('*');
       // $this->db->select('c.name as country_name');
        $this->db->from('category');
        //$this->db->join('country c','c.id = u.country','LEFT');
        $this->db->where('id',$id);
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }

    //-- get single category info
    function get_user_role($id){
        $this->db->select('*');
        $this->db->from('category');
        $this->db->where('id',$id);
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }


    //-- get all category with type 2
    function get_all_category(){
        $this->db->select('*');
       // $this->db->select('c.name as country, c.id as country_id');
        $this->db->from('category');
        //$this->db->join('country c','c.id = u.country','LEFT');
        $this->db->order_by('id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }


    //-- count active, inactive and total category
    function get_user_total(){
        $this->db->select('*');
        $this->db->select('count(*) as total');
        $this->db->select('(SELECT count(id)
                            FROM category 
                            WHERE (category.status = 1)
                            )
                            AS active_category',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM category 
                            WHERE (category.status = 0)
                            )
                            AS inactive_category',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM category 
                            WHERE (id = "admin")
                            )
                            AS admin',TRUE);

        $this->db->from('category');
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
    //-- image upload function with resize option
    function upload_image($max_size){
            
            //-- set upload path
            $config['upload_path']  = "./assets/images/";
            $config['allowed_types']= 'gif|jpg|png|jpeg';
            $config['max_size']     = '92000';
            $config['max_width']    = '92000';
            $config['max_height']   = '92000';

            $this->load->library('upload', $config);

            if ($this->upload->do_upload("photo")) {

                
                $data = $this->upload->data();

                //-- set upload path
                $source             = "./assets/images/".$data['file_name'] ;
                $destination_thumb  = "./assets/images/thumbnail/" ;
                $destination_medium = "./assets/images/medium/" ;
                $main_img = $data['file_name'];
                // Permission Configuration
                chmod($source, 0777) ;

                /* Resizing Processing */
                // Configuration Of Image Manipulation :: Static
                $this->load->library('image_lib') ;
                $img['image_library'] = 'GD2';
                $img['create_thumb']  = TRUE;
                $img['maintain_ratio']= TRUE;

                /// Limit Width Resize
                $limit_medium   = $max_size ;
                $limit_thumb    = 200 ;

                // Size Image Limit was using (LIMIT TOP)
                $limit_use  = $data['image_width'] > $data['image_height'] ? $data['image_width'] : $data['image_height'] ;

                // Percentase Resize
                if ($limit_use > $limit_medium || $limit_use > $limit_thumb) {
                    $percent_medium = $limit_medium/$limit_use ;
                    $percent_thumb  = $limit_thumb/$limit_use ;
                }

                //// Making THUMBNAIL ///////
                $img['width']  = $limit_use > $limit_thumb ?  $data['image_width'] * $percent_thumb : $data['image_width'] ;
                $img['height'] = $limit_use > $limit_thumb ?  $data['image_height'] * $percent_thumb : $data['image_height'] ;

                // Configuration Of Image Manipulation :: Dynamic
                $img['thumb_marker'] = '_thumb-'.floor($img['width']).'x'.floor($img['height']) ;
                $img['quality']      = ' 100%' ;
                $img['source_image'] = $source ;
                $img['new_image']    = $destination_thumb ;

                $thumb_nail = $data['raw_name']. $img['thumb_marker'].$data['file_ext'];
                // Do Resizing
                $this->image_lib->initialize($img);
                $this->image_lib->resize();
                $this->image_lib->clear() ;

                ////// Making MEDIUM /////////////
                $img['width']   = $limit_use > $limit_medium ?  $data['image_width'] * $percent_medium : $data['image_width'] ;
                $img['height']  = $limit_use > $limit_medium ?  $data['image_height'] * $percent_medium : $data['image_height'] ;

                // Configuration Of Image Manipulation :: Dynamic
                $img['thumb_marker'] = '_medium-'.floor($img['width']).'x'.floor($img['height']) ;
                $img['quality']      = '100%' ;
                $img['source_image'] = $source ;
                $img['new_image']    = $destination_medium ;

                $mid = $data['raw_name']. $img['thumb_marker'].$data['file_ext'];
                // Do Resizing
                $this->image_lib->initialize($img);
                $this->image_lib->resize();
                $this->image_lib->clear() ;

                //-- set upload path
                $images = 'assets/images/medium/'.$mid;
                $thumb  = 'assets/images/thumbnail/'.$thumb_nail;
                unlink($source) ;

                return array(
                    'images' => $images,
                    'thumb' => $thumb
                );
            }
            else {
                echo "Failed! to upload image" ;
            }
            
    }
	//-- get single subcategory info
    function get_single_user_infos($id){
        $this->db->select('*');
       // $this->db->select('c.name as country_name');
        $this->db->from('subcategory');
        //$this->db->join('country c','c.id = u.country','LEFT');
        $this->db->where('Id',$id);
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }

    //-- get single subcategory info
    function get_user_roles($id){
        $this->db->select('*');
        $this->db->from('subcategory');
        $this->db->where('Id',$id);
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


    //-- count active, inactive and total subcategory
    function get_user_totals(){
        $this->db->select('*');
        $this->db->select('count(*) as total');
        $this->db->select('(SELECT count(id)
                            FROM subcategory 
                            WHERE (subcategory.status = 1)
                            )
                            AS active_subcategory',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM subcategory 
                            WHERE (subcategory.status = 0)
                            )
                            AS inactive_subcategory',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM subcategory 
                            WHERE (id = "admin")
                            )
                            AS admin',TRUE);

        $this->db->from('subcategory');
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
	
	//-- get all product 
    function get_all_product(){
        $this->db->select('*');
       // $this->db->select('c.name as country, c.id as country_id');
        $this->db->from('product');
        //$this->db->join('country c','c.id = u.country','LEFT');
        $this->db->order_by('id','ASC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
	//-- count active, inactive and total product
    function get_user_totalp(){
        $this->db->select('*');
        $this->db->select('count(*) as total');
        $this->db->select('(SELECT count(id)
                            FROM product 
                            WHERE (product.status = 1)
                            )
                            AS active_product',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM product 
                            WHERE (product.status = 0)
                            )
                            AS inactive_product',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM product 
                            WHERE (id = "admin")
                            )
                            AS admin',TRUE);

        $this->db->from('product');
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
    function totalproduct(){
        $this->db->select('id');
        $this->db->from('product');
        $query = $this->db->get();
        $query = $query->num_rows();  
        return $query;
    }
	//-- get single product info
    function get_user_rolep($id){
        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id',$id);
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
//-- get single product info
    function get_single_user_infop($id){
        $this->db->select('*');
        $this->db->from('product');
        $this->db->where('id',$id);
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
    function categorybyid($catid){
        $this->db->select('*');
        $this->db->from('category');
        $this->db->where('id',$catid);
        $query = $this->db->get();
        $query = $query->row_array();  
        return $query;
    }
	function subcategorybyid($subcatid){
        $this->db->select('*');
        $this->db->from('subcategory');
        $this->db->where('Id',$subcatid);
        $query = $this->db->get();
        $query = $query->row_array();  
        return $query;
    }
    
    // order list
    function get_all_orders(){
        $this->db->select('* ,SUM(order_quantity) AS tqty,SUM(subtotal_price) AS subtotal');
       // $this->db->select('*');
       // $this->db->from('trs_nilai_sikap tns');
       // $this->db->join('trs_riwayat_nilai_sikap trns', 'trns.id_riwayat_nilai_sikap = tns.id_riwayat_nilai_sikap', 'inner');
        //$this->db->where('trns.id_tahun_ajar', 2);
        //$this->db->where('tns.nis', 1800217);
       // $this->db->where('trns.tipe_nilai', 1);
       $this->db->order_by('id','DESC');
       $this->db->group_by('order_id');
       $query = $this->db->get('order_list');
        return $query->result_array();
        
    }
    function viewOrder_details($orderid)
    {
        $this->db->select('*'); 
        $this->db->from('order_list');
        $this->db->where('order_id',$orderid);
        $this->db->order_by('id','DESC');
        $query = $this->db->get();
        $query = $query->result_array(); 
        return $query;
    }
    function totalorderlist()
    {
        $this->db->select('id');
        $this->db->from('order_list');
        $query = $this->db->get();
        $query = $query->num_rows();  
        return $query;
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
    //-- single Slider info
    function get_single_slider_info($id){
        $this->db->select('*');
        $this->db->from('slider');
        $this->db->where('id',$id);
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
    function get_user_totalsli(){
        $this->db->select('*');
        $this->db->select('count(*) as total');
        $this->db->select('(SELECT count(id)
                            FROM slider 
                            WHERE (slider.status = 1)
                            )
                            AS active_slider',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM slider 
                            WHERE (slider.status = 0)
                            )
                            AS inactive_slider',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM slider 
                            WHERE (id = "admin")
                            )
                            AS admin',TRUE);

        $this->db->from('slider');
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }
      function totaluserid(){
        $this->db->select('id');
        $this->db->from('popupform');
       
        $query = $this->db->get();
        $query = $query->num_rows();  
        return $query;
     } 
      function notification_details()
		{
			$this->db->select('*,order_list.id as oid,order_list.order_date as order_date');
            $this->db->where('order_list.order_seen',0);
            $this->db->limit(5);
			$this->db->join('product', 'order_list.product_id = product.id');
		    $query = $this->db->get('order_list');
		    
    		return $query;	
				
		}
		 function notification_user()
		{
			$this->db->select('*');
            $this->db->where('user_seen',null);
            $this->db->limit(5);
			$this->db->order_by('id','desc');
			$query = $this->db->get('popupform');
    		return $query->result_array();;	
				
		}
	function order_seen_Notifi($order_id)
	   {
	    
		$seen_data = array(
		     'order_seen' => 1
			 );
        $this->db->where('order_id',$order_id);
	    $this->db->update('order_list',$seen_data);
		return ;	
	}
	function get_all_user(){
        $this->db->select('*');
        $this->db->from('popupform');
        $this->db->order_by('id','DESC');
        $query = $this->db->get();
        $query = $query->result_array();  
        return $query;
    }
	// all user list active or inactive
	function get_user_totallist(){
        $this->db->select('*');
        $this->db->select('count(*) as total');
        $this->db->select('(SELECT count(id)
                            FROM popupform 
                            WHERE (popupform.status = 1)
                            )
                            AS active_user',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM popupform 
                            WHERE (popupform.status = 0)
                            )
                            AS inactive_user',TRUE);

        $this->db->select('(SELECT count(id)
                            FROM popupform 
                            WHERE (id = "admin")
                            )
                            AS admin',TRUE);

        $this->db->from('popupform');
        $query = $this->db->get();
        $query = $query->row();  
        return $query;
    }

	function user_notification($userid)
    {
        $this->db->select('*'); 
        $this->db->from('popupform');
        $this->db->where('id',$userid);
        $this->db->limit(5);
        $this->db->order_by('id','DESC');
        $query = $this->db->get();
        $query = $query->result_array(); 
        return $query;
    }
	function user_order_notification($orderid)
    {
        $this->db->select('*'); 
        $this->db->from('order_list');
        $this->db->where('user_id',$orderid);
        $this->db->order_by('id','DESC');
        $query = $this->db->get();
        $query = $query->result_array(); 
        return $query;
    }
    function user_seen_Notifi($user_id)
	   {
		$seen_data = array(
		     'user_seen' =>1
			 );
        $this->db->where('id',$user_id);
		$this->db->update('popupform',$seen_data);
		return true;
	}
}