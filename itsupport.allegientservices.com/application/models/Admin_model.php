<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_model extends CI_Model
{

  public function __construct() {
    parent::__construct();
    $this->load->database(); 
}



public function signin_save($data) 
{ 
  if ($data) {
       $this->db->insert('user', $data); 
      return $this->db->insert_id(); 
  }
}

public function email_exists($email) {
  return $this->db->where('email', $email)->get('user')->num_rows() > 0;
}

public function get_user_by_email($email) {
  return $this->db->where('email', $email)->get('user')->row();
}


public function otp_save($email, $data)
{
    $this->db->where('email', $email);
    $this->db->update('user', $data);

    if ($this->db->affected_rows() > 0) {
        // Get user ID from email
        $user = $this->db->get_where('user', ['email' => $email])->row();
        return $user ? $user->id : false;
    }

    return false;
}

public function fetch_queries_ui($id) {
  $this->db->select('*');
  $this->db->from('client_tbl');
  $this->db->where_in('customer_id', $id);
  $query = $this->db->get();
  if ($query->num_rows() > 0) {
      return $query->result_array();
  } else {
      return [];
  }
}

public function fetch_query_single_ui($id) {
 
  $this->db->select('*');
  $this->db->from('client_tbl');
  $this->db->where_in('customer_id', $id);
  $query = $this->db->get();
 
  if ($query->num_rows() > 0) {
      return $query->row_array();
  } else {
      return [];
  }
}

public function fetch_recentQuery(){
  $this->db->select('*');
  $this->db->order_by('id', 'DESC');     
  $this->db->limit(5);                   
  $query = $this->db->get('client_tbl');  
  $this->db->where('delete_status', 1); 
  return $query->result_array();  
}

public function get_ticket_status_data() {
  $query = $this->db->get('client_tbl');
  $this->db->where('delete_status', 1);
  return $query->result_array();
}


public function user_create($data) 
{ 
  if ($data) {
       $this->db->insert('admin', $data); 
       if ($this->db->affected_rows() > 0) {
        return true;
    } else {
        return false; 
    } 
      // return $this->db->insert_id(); 
  }
}


 public function Adminuser_update($userId, $adminData) 
  { 
    if ($userId) {
    $this->db->where('id', $userId);
    $this->db->update('admin', $adminData); 
    if ($this->db->affected_rows() > 0) {
      // print_r('test');die;
        return true;
    } else {
      // print_r('test2');die;
        return false; 
    }
    }
  }
  
  

public function company_save($id, $data) 
{ 
  if ($id) {

    $this->db->where('id', $id);
    $this->db->update('user', $data); 
    if ($this->db->affected_rows() > 0) {
        return true;
    } else {
        return false; 
    } 
      
  }
}









// public function login_save($email) 
// { 
//   $data = [
//     'currentdate' => date("Y-m-d"),
//     'login_status' => 'active' 
//   ];

// // print_r($data);die;

//   $this->db->where('email', $email);
//   $this->db->update('user', $data); 
//   if ($this->db->affected_rows() > 0) {
//       return true;
//   } else {
//       return false; 
//   }
// }


public function login_save($email, $data) 
{ 
  if ($email) {
    $this->db->where('email', $email);
    $this->db->update('user', $data); 
    if ($this->db->affected_rows() > 0) {
   
        return true;
    } else {
    
        return false; 
    }
  }
}


public function fetch_signin($email)
{
      $this->db->select('*');
      $this->db->from('user'); 
      $this->db->where('email', $email);
      $query = $this->db->get();
      if ($query->num_rows() > 0) {
          return $query->row_array(); 
      } else {
          return false; 
      }
}








// public function fetch_signin($email)
// {
//       $this->db->select('*');
//       $this->db->from('user'); 
//       $this->db->where('email', $email);
//       $query = $this->db->get();
//       if ($query->num_rows() > 0) {
//           return $query->row_array(); 
//       } else {
//           return false; 
//       }
// }

//   public function fetch_user($id)
//   {
//       $this->db->select('*');
//       $this->db->from('user'); 
//       $this->db->where('id', $id);
//       $query = $this->db->get();
//       if ($query->num_rows() > 0) {
//           return $query->row_array(); 
//       } else {
//           return false; 
//       }
//   }

  public function fetch_user($id)
  {
      $this->db->select('*');
      $this->db->from('user'); 
      $this->db->where('id', $id);
      $query = $this->db->get();
      if ($query->num_rows() > 0) {
          return $query->row_array(); 
      } else {
          return false; 
      }
  }
  
   public function Sign_Out_update($id, $data) 
  { 
    if ($id) {
    $this->db->where('id', $id);
    $this->db->update('user', $data); 
    if ($this->db->affected_rows() > 0) {
      // print_r('test');die;
        return true;
    } else {
      // print_r('test2');die;
        return false; 
    }
    }
  }
  

//   public function Sign_Out_update($id) 
//   { 
//     if ($id) {
//     $data = [
//       'currentdate' => date("Y-m-d"),
//       'login_status' => 'Inactive' 
//     ];
//     $this->db->where('id', $id);
//     $this->db->update('user', $data); 
//     if ($this->db->affected_rows() > 0) {
//         return true;
//     } else {
//         return false; 
//     }
//     }
//   }

public function login_password_update($id ,$hashed_newpassword ,$hashed_cpassword) 
{ 
  $data = [
    'currentdate' => date("Y-m-d"),
    'password' => $hashed_newpassword,
    'cpassword' => $hashed_cpassword 
  ];

  // print_r($data);die;
  $this->db->where('id', $id);
  $this->db->update('user', $data); 
  if ($this->db->affected_rows() > 0) {
      return true;
  } else {
      return false; 
  }
}

public function admin_password_update($id, $hashed_newpassword, $hashed_cpassword){

  $data = [
    'currentdate' => date("Y-m-d"),
    'password' => $hashed_newpassword,
    'cpassword' => $hashed_cpassword 
  ];

  // print_r($data);die;
  $this->db->where('id', $id);
  $this->db->update('admin', $data); 
  if ($this->db->affected_rows() > 0) {
      return true;
  } else {
      return false; 
  }
  
}


public function user_update($id, $data)
{
    if ($id && !empty($data)) {  
        $this->db->where('id', $id);
        if ($this->db->update('user',$data)) {
            return true;  
        } else {
            return false; 
        }
    } else {
        return false;  
    }
}


public function insert_getit($data) {
    $this->db->insert('getit_tb', $data);
     if ($this->db->affected_rows() > 0) {
      return true;  
    } else {
        return false; 
    }
  }


  public function insert_problem($data) {
      $this->db->insert('report_tbl', $data);
       if ($this->db->affected_rows() > 0) {
        return true;  
      } else {
          return false; 
      }
    }


    public function insert_client($data) {
      $this->db->insert('client_tbl', $data);
      if ($this->db->affected_rows() > 0) {
          return $this->db->insert_id();
      } else {
      
          return false;
      }
  }
  

    public function insert_portals($id,$data) {
      if ($id) {
        // print_r($id);die;
        $this->db->update('portal_tbl', $data);
        if ($this->db->affected_rows() > 0) {
         return true;  
       } else {
           return false; 
       }
       
      }
     
    }

    public function get_customer_queues()
    {
        $this->db->select('*');
        $this->db->from('client_tbl');
        $this->db->order_by('id','desc');
        $this->db->where('status!=', 'Cancel');
        $this->db->where('status!=', 'Resolved');
        $this->db->where('delete_status', 1);
  
        return $this->db->get()->result_array();
    }
    
     public function get_customer_Allqueues()
    {
        $this->db->select('*');
        $this->db->from('client_tbl');
        $this->db->order_by('id','desc');
        $this->db->where('delete_status', 1);
  
        return $this->db->get()->result_array();
    }

    public function fetch_client($id){
      $this->db->select('*');
      $this->db->from('client_tbl');
      $this->db->where('id', $id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->row_array();
    }



  public function get_last_user_no() {
    $this->db->select_max('CAST(SUBSTRING_INDEX(id, "/", -1) AS UNSIGNED)', 'max_no');
    $query = $this->db->get('user');
    $last_cartId = $query->row()->max_no;
    if ($last_cartId !== null) {
        return $last_cartId;
    } else {
        
        return 0;
    }
  }

  public function get_last_client_tbl_no() {
    $this->db->select_max('CAST(SUBSTRING_INDEX(id, "/", -1) AS UNSIGNED)', 'max_no');
    $query = $this->db->get('client_tbl');
    $last_cartId = $query->row()->max_no;
    if ($last_cartId !== null) {
        return $last_cartId;
    } else {
        
        return 0;
    }
  }

// public function insert_assigneperson($data){
//     $this->db->insert('support_tbl', $data);
//       if ($this->db->affected_rows() > 0) {
//         return true;  
//       } else {
//           return false; 
//       }
//   }

// public function fetchassignPerson(){
//     $this->db->select('*');
//     $this->db->from('support_tbl');
//     $this->db->order_by('id','desc');
//     $this->db->where('delete_status', 1);
 
//     return $this->db->get()->result_array();
// } 

// public function get_Assign_data($assign_id) {
//   if ($assign_id) {
//     $this->db->select('*');
//     $this->db->from('support_tbl');
//     $this->db->where('id', $assign_id);
//     $this->db->where('delete_status', 1);
//     return $this->db->get()->row_array();
//   }
   
// }

  public function insert_assigneperson($data){
    $this->db->insert('admin', $data);
       if ($this->db->affected_rows() > 0) {
        return true;  
      } else {
          return false; 
      }
  }


public function fetchassignPerson(){
    $this->db->select('*');
    $this->db->from('admin');
    $this->db->where('email !=', 'mp@allegientservices.com'); 
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);
 
    return $this->db->get()->result_array();
} 



public function get_Assign_data($assign_id) {
  if ($assign_id) {
    $this->db->select('*');
    $this->db->from('admin');
    $this->db->where('id', $assign_id);
    $this->db->where('delete_status', 1);
    return $this->db->get()->row_array();
  }
   
}



public function get_queue_data($queue_id) {
  if ($queue_id) {
    $this->db->select('*');
    $this->db->from('client_tbl');
    $this->db->where('id', $queue_id);
    $this->db->where('delete_status', 1);
    return $this->db->get()->row_array(); 
  }
 
}

public function insert_Assigne_Data($data){
//   print_r($data);die;

    $this->db->insert('assigne_tbl', $data);
       if ($this->db->affected_rows() > 0) {
        return true;  
      } else {
          return false; 
      }
}

public function fetch_assigning_Data(){
  $this->db->select('*');
  $this->db->from('assigne_tbl');
  $this->db->order_by('id','desc');
  $this->db->where('delete_status', 1);

  return $this->db->get()->result_array();
}


public function update_Assign_person($queue_id, $data_Assigned) {
  if ($queue_id) {
      $updateDate = date("Y-m-d");
      $data = array(
          'assigne_name' => $data_Assigned,    
          'update_date' => $updateDate
      );
      if (!empty($data)) {  
          $this->db->where('id', $queue_id);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
  return false; 
}


public function update_respondToCustomer($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}

public function update_inProgress($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}

public function update_escalate($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}

public function update_pending($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}

public function update_cancel($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}


public function update_resolved($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
} 

public function update_support($respondId, $data) {
  if ($respondId) {
      if (!empty($data)) {  
          $this->db->where('id', $respondId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}

public function update_closed($queryId, $data) {
  // print_r($queryId);die;
  if ($queryId) {
      if (!empty($data)) {  
          $this->db->where('id', $queryId);
          if ($this->db->update('client_tbl', $data)) {
              return true;  
          } else {
              return false; 
          }
      } else {
          return false;  
      }
  }
}


public function fetch_query($query_id){
  if ($query_id) {
    $this->db->select('*');
      $this->db->from('client_tbl');
      $this->db->where('id', $query_id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->row_array(); 
  }
}

public function insert_messages($data1, $rating_id = null) {

    if ($rating_id) {
       
        $this->db->where('id', $rating_id);
        $this->db->update('message_tbl', $data1);
    } else {
        // Insert new message
        $this->db->insert('message_tbl', $data1);
    }

    if ($this->db->affected_rows() > 0) {
        // If insert, return insert_id; if update, return true
        return $rating_id ? true : $this->db->insert_id();
    } else {
        return false;
    }
}


public function fetch_messages($customer_id, $client_tbl_id){
  if ($customer_id) {
    $this->db->select('id,customer_id,admin_id,message,rating, datetime');
      $this->db->from('message_tbl');
      $this->db->where('customer_id', $customer_id);
      $this->db->where('client_tbl_id', $client_tbl_id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->result_array(); 
  }
}


public function fetch_ratingID($customer_id, $client_tbl_id){
  if ($customer_id) {
    $this->db->select('id,customer_id,message,rating');
    $this->db->from('message_tbl');
      $this->db->where('customer_id', $customer_id);
      $this->db->where('client_tbl_id', $client_tbl_id);
       $this->db->where_in('rating', [1, 2, 3, 4, 5]);


      $this->db->where('delete_status', 1);
      return $this->db->get()->row_array(); 
  }
}




public function fetch_AllClosed_mgs(){
  $this->db->select('*');
  $this->db->from('user');
  $this->db->order_by('id','desc');
  $this->db->where('delete_status', 1);

  return $this->db->get()->result_array();
}

public function fetch_match_customer($customer_ids_string){
  if ($customer_ids_string) {
    $this->db->select('*');
      $this->db->from('client_tbl');
      $this->db->where('customer_id', $customer_ids_string);
   
      $this->db->where('delete_status', 1);
      return $this->db->get()->result_array(); 
  }
}

public function fetch_query_Msg($id) {
 
  $this->db->select('*'); 
  $this->db->from('message_tbl'); 
  $this->db->where_in('client_tbl_id', $id);
  $query = $this->db->get(); 
 
  if ($query->num_rows() > 0) {
      return $query->result_array();
  } else {
      return []; 
  }
}

public function fetch_query_single($id) {
 
  $this->db->select('*'); 
  $this->db->from('client_tbl'); 
  $this->db->where_in('id', $id);
  $query = $this->db->get(); 
 
  if ($query->num_rows() > 0) {
      return $query->row_array();
  } else {
      return []; 
  }
}

public function fetch_queries($ids) {
 
  $this->db->select('*'); 
  $this->db->from('client_tbl'); 
  $this->db->where_in('id', $ids);
  $query = $this->db->get(); 
 
  if ($query->num_rows() > 0) {
      return $query->result_array();
  } else {
      return []; 
  }
}

public function fetch_data_by_tab($tabNumber) {
 
  $this->db->select('*'); 
  $this->db->from('client_tbl'); 
  $this->db->where_in('id', $tabNumber);
  $query = $this->db->get(); 
 
  if ($query->num_rows() > 0) {
      return $query->result_array();
  } else {
      return []; 
  }
}



 public function get_queue_by_id($queue_id) {
  $this->db->where('id', $queue_id);
  $this->db->where('delete_status', 1); 
  $query = $this->db->get('client_tbl');
  return $query->row_array(); 
}

public function get_queue_msg($msg_id) {
  $this->db->where('client_tbl_id', $msg_id);
  $this->db->where('delete_status', 1); 
  $query = $this->db->get('message_tbl');
  return $query->result_array(); 
}

public function fetch_msg($msg_id) {
  $this->db->where('id', $msg_id);
  $this->db->where('delete_status', 1); 
  $query = $this->db->get('message_tbl');
  return $query->row_array(); 
}
















    























 
 


  // <-----------------------Start Admin Login Query systam ---------------------------->
    public function LoginUser($email) {
      $this->db->select('*');
      $this->db->from('admin');
      $this->db->where('email', $email);
      return $this->db->get()->row_array(); 
    }
    
    public function check_email_exists($email) {
      $this->db->select('id');
      $this->db->from('admin');
      $this->db->where('email', $email);
      return $this->db->get()->num_rows() > 0;
    }
    
    
     public function fetch_exist_email($email) {
      $this->db->select('*');
      $this->db->from('admin');
      $this->db->where('email', $email);
       return $this->db->get()->row_array(); 
     
    }
    
    public function get_Admin_by_email($email) {
        return $this->db->where('email', $email)->get('admin')->row();
      }
    
    public function fetch_admin($id) {
      $this->db->select('*');
      $this->db->from('admin');
      $this->db->where('id', $id);
       return $this->db->get()->row_array(); 
     
    }
    
    

    public function save_admin($data) {
      return $this->db->insert('admin', $data);
    }

  

    public function otp_save_admin($session_email, $data)
    {
      $this->db->where('email', $session_email);
      $this->db->where('delete_status', 1);
      $this->db->update('admin', $data);

        if ($this->db->affected_rows() > 0) {
            // Get user ID from email
            $admin = $this->db->get_where('admin', ['email' => $session_email])->row();
            return $admin ? $admin->id : false;
        }

        return false;
    }
  
    public function fetchadmin() {
    $this->db->select('*');
    $this->db->from('admin');
    $this->db->where('email !=', 'mp@allegientservices.com');
    $this->db->where_in('type', ['admin', 'user']); // allow both types
    $this->db->where('delete_status', 1);
    $this->db->where('admin_email_otp !=', 0);

    $query = $this->db->get();
    return $query->result_array();
}


    public function Adminuser_delete($id) {
      $data = array(
        'delete_status' => 2
      );

      $this->db->where('id', $id);
      return $this->db->update('admin', $data);
  }

  public function count_admin() {
    $this->db->where('email !=', 'mp@allegientservices.com');
    $this->db->where('status','active');
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('admin');
  }

  public function count_AllQuery() {
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('client_tbl');
  }

  public function count_CancelQuery() {
    $this->db->where('status','Cancel'); 
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('client_tbl');
  }

  public function count_DoneQuery() {
    $this->db->where('status','Resolved'); 
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('client_tbl');
  }

  public function count_OpenQuery() {
    $this->db->where('status !=','Cancel'); 
    $this->db->where('status !=','Resolved'); 
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('client_tbl');
  }

  public function count_ClosedQuery() {
    $this->db->where_in('status', ['Cancel', 'Resolved']);
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('client_tbl');
}

public function customer_rating(){
  $this->db->select('rating'); 
  $this->db->from('message_tbl'); 
  $this->db->where('delete_status', 1);
  $query = $this->db->get();
  return $query->result_array();
}


// <------------------------- End Admin Query systam -------------------------->


// <------------ Start service function --------------------------->
  public function service_save($data) { 
    // print_r($data);die;
    if ($data) {
        return $this->db->insert('service', $data); 
    }
  }


  public function fetchservice($limit = null)
  {
      $this->db->select('*');
      $this->db->from('service');
      $this->db->order_by('id','desc');
      $this->db->where('delete_status', 1);
      
      if (!empty($limit)) {
          $this->db->limit($limit);
      }

      return $this->db->get()->result_array();
  }


  public function get_service($id) {
    $this->db->select('*');
    $this->db->from('service');
    $this->db->where('id', $id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get()->row_array();
    return $query;
  } 


  public function service_update($update_id, $update) { 
    if ($update_id) {
        $this->db->where('id', $update_id);
        // print_r($customerData);die;
        return $this->db->update('service', $update); 
    } else {
        return $this->db->insert('service', $update);
    }
  }

  public function service_delete($id) {
      $data = array(
        'delete_status' => 2 
      );

    $this->db->where('id', $id);
    return $this->db->update('service', $data);
  }

  public function count_services() {
    $this->db->where('delete_status', 1);
    return $this->db->count_all_results('service');
  }


  // <---------------------- Start Company ----------------------->
    public function save_company($id ,$data) { 
      // print_r($id);die;
      if ($id) {
        $this->db->where('id', $id);
        $this->db->where('delete_status', 1);
          return $this->db->update('company', $data); 
      }
    }

    public function insert_portal($id) {
      $this->db->where('id', $id);
      $this->db->where('delete_status', 1);
      $query = $this->db->get('portal_tbl'); 
      return $query->row_array();
    } 



    

   

  // <----------------------- end company --------------------------------->


// <----------------------------------- Start Slider model ------------------------------->

public function slider_save($data) { 
  // print_r($data);die;
  if ($data) {
      return $this->db->insert('slider', $data); 
  }
}

public function fetchSlider($limit = null)
{
    $this->db->select('*');
    $this->db->from('slider');
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);

    if (!empty($limit)) {
      $this->db->limit($limit);
  }
    return $this->db->get()->result_array();
}

public function get_slider($id) {
  $this->db->select('*');
  $this->db->from('slider');
  $this->db->where('id', $id);
  $this->db->where('delete_status', 1);
  $query = $this->db->get()->row_array();
  return $query;
}


public function sliderUpdate($update_id, $update) { 
  if ($update_id) {
      $this->db->where('id', $update_id);
      // print_r($customerData);die;
      return $this->db->update('slider', $update); 
  } else {
      return $this->db->insert('slider', $update);
  }
}

public function slider_delete($id) {
    $data = array(
      'delete_status' => 2 
    );

  $this->db->where('id', $id);
  return $this->db->update('slider', $data);
}

public function count_slider() {
  $this->db->where('delete_status', 1);
  return $this->db->count_all_results('slider');
}

// <------------------------- fetching user data --------------------------------->

    public function fetchUser()
    {
       $this->db->select('*');
        $this->db->from('user');
        $this->db->order_by('id','desc');
        $this->db->where('delete_status', 1);
        return $this->db->get()->result_array();
    }

    public function count_user() {
      $this->db->where('delete_status', 1);
      return $this->db->count_all_results('user');
    }

    public function export_user() {
  $response = array();
  $this->db->select('c.id, c.name, c.email, c.phone, c.message, c.subject, c.currentdate');
  $this->db->from('query c');
  $this->db->where('c.delete_status', '1');
 
  $q = $this->db->get();
  $response = $q->result_array();
  return $response;
}


//<------------------------------------  Start blog ----------------------------------->


public function save_blog($data) {
  // print_r($data);die;
  if ($data) {
      return $this->db->insert('blog', $data);
  }
}
 
public function fetchblog($limit = null)
{
    $this->db->select('*');
    $this->db->from('blog');
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);
 
    if (!empty($limit)) {
      $this->db->limit($limit);
  }
    return $this->db->get()->result_array();
} 
 

public function get_blog($id) {
  $this->db->select('*');
  $this->db->from('blog');
  $this->db->where('id', $id);
  $this->db->where('delete_status', 1);
  $query = $this->db->get()->row_array();
  return $query;
}
 
public function blog_update($update_id, $update) {
  if ($update_id) {
      $this->db->where('id', $update_id);
      return $this->db->update('blog', $update);
  } else {
      return $this->db->insert('blog', $update);
  }
}
 
public function blog_delete($id) {
    $data = array(
      'delete_status' => 2
    );
 
  $this->db->where('id', $id);
  return $this->db->update('blog', $data);
}
 
public function count_blog() {
  $this->db->where('delete_status', 1);
  return $this->db->count_all_results('blog');
}



//<------------------------------------  Start Gallery ----------------------------------->

public function save_gallery($data) { 
  // print_r($data);die;
  if ($data) {
      return $this->db->insert('gallery', $data); 
  }
} 

public function fetchgallery($limit = null)
{
    $this->db->select('*');
    $this->db->from('gallery');
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);

    if (!empty($limit)) {
      $this->db->limit($limit);
  }
    return $this->db->get()->result_array();
}


public function get_gallery($id) {
  $this->db->select('*');
  $this->db->from('gallery');
  $this->db->where('id', $id);
  $this->db->where('delete_status', 1);
  $query = $this->db->get()->row_array();
  return $query;
}

public function gallery_update($update_id, $update) { 
  if ($update_id) {
      $this->db->where('id', $update_id);
      return $this->db->update('gallery', $update); 
  } else {
      return $this->db->insert('gallery', $update);
  }
}

public function gallery_delete($id) {
    $data = array(
      'delete_status' => 2 
    );

  $this->db->where('id', $id);
  return $this->db->update('gallery', $data);
}

public function count_gallery() {
  $this->db->where('delete_status', 1);
  return $this->db->count_all_results('gallery');
}


public function insert_contact($data) { 

  if ($data) {
      return $this->db->insert('query', $data); 
  }
}


// <------------------ Save Category ----------------------->

public function category_save($data) { 
  // print_r($data);die;
  if ($data) {
    return $this->db->insert('category', $data); 
  }  
}


public function fetchcategory() {
    $this->db->select('*');
    $this->db->from('category');
    $this->db->where('delete_status', 1);
    $query = $this->db->get(); // 'category' is your table name
    return $query->result_array(); // Return the result as an array of objects
}

public function cat_Data() {
  $this->db->select('*');
  $this->db->from('category');
  $this->db->where('categorytypeid', 0);
  $this->db->where('delete_status', 1);
  $query = $this->db->get();
  return $query->result_array(); 
}

public function get_cat_image($id) {
  $this->db->select('*');
  $this->db->from('category');
  $this->db->where('id', $id);
  $this->db->where('delete_status', 1);
  $query = $this->db->get()->row_array();
  return $query;
}


public function category_Update_byID($update_id, $update) {
  if ($update_id) {
    $this->db->where('id', $update_id);
    return $this->db->update('category', $update);
  }


}


public function cat_delete($category_id) {
  $data = array(
    'delete_status' => 2 
  );

$this->db->where('id', $category_id);
return $this->db->update('category', $data);
}


public function get_category($id) {
  $this->db->select('*');
  $this->db->from('category');
  $this->db->where('id', $id);
  $this->db->where('delete_status', 1);
  $query = $this->db->get()->row_array();
  return $query;
} 

public function get_category_by_id($category_id)
{
    $this->db->select('*');
    $this->db->from('category');
    $this->db->where('id', $category_id);
    $this->db->where('delete_status', 1);
    return $this->db->get()->row_array();
    // $data = $this->db->get()->result_array();
    // print_r($data);die;
}


public function fetchSub_category($categoryId)
{
    $this->db->select('*');
    $this->db->from('category');
    $this->db->where('categorytypeid', $categoryId);
    $this->db->where('delete_status', 1);
    return $this->db->get()->result_array();
    // $data = $this->db->get()->result_array();
    // print_r($data);die;
}



 public function insert_product($data) {
  // print_r($data);die;
    $this->db->insert('product', $data);
     if ($this->db->affected_rows() > 0) {
      return true;  
    } else {
        return false; 
    }
  }


  
  public function fetchProduct($limit = null, $offset = 0) {
    $this->db->select('*');
    $this->db->from('product');
    $this->db->order_by('id', 'desc');
    $this->db->where('delete_status', 1);
   
    // Apply limit and offset if they are provided
    if (!empty($limit)) {
        $this->db->limit($limit, $offset);
    }
   
    // Execute the query and return the results
    $query = $this->db->get();
    return $query->result_array();
  }


  public function fetchProduct_auto($limit = null, $offset = 8) 
  {
    $this->db->select('*');
    $this->db->from('product');
    $this->db->order_by('id', 'desc');
    $this->db->where('delete_status', 1);

    // Apply limit and offset if they are provided
    if (!empty($limit)) {
        $this->db->limit($limit, $offset);
    }

    // Execute the query and return the results
    $query = $this->db->get();
    return $query->result_array();
  }
  
  
  
  

  public function get_Product_by_id($product_id)
  {
      $this->db->select('*');
      $this->db->from('product');
      $this->db->where('id', $product_id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->row_array();
     
  }



  public function update_product($p_id, $data) { 
    // print_r($p_id);die;
    if ($p_id) {
        $this->db->where('id', $p_id);
        $this->db->where('delete_status', 1);
        // print_r($customerData);die;
        return $this->db->update('product', $data); 
    } else {
        return $this->db->insert('product', $data);
    }
  }

  public function get_product_image($p_id) {
    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('id', $p_id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get()->row_array();
    return $query;
  }



// Get products based on category_id and categorytype_id
public function get_products_by_category($cat_id, $sub_cat_id) {
   
    if (empty($cat_id) || empty($sub_cat_id)) {
        return []; 
    }
    $this->db->select('*');
    $this->db->from('product');
    $this->db->where('cat_id', (int)$cat_id); 
    $this->db->where('sub_cat_id', (int)$sub_cat_id); 
    $this->db->where('delete_status', 1); 

    // Execute the query
    $query = $this->db->get();

    // Check if any rows are returned
    if ($query->num_rows() > 0) {
        return $query->result_array(); 
    } else {
        return []; 
    }
}

  
  public function fetch_Sub_category($cat_id, $sub_cat_id) {
    $this->db->select('*');
    $this->db->from('category');
    $this->db->where('categorytypeid', $cat_id);
    $this->db->where('id', $sub_cat_id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get();
    return $query->row_array();
    // $data = $query->row_array();
    // print_r($data);die;
  }

  // Get products based on category_id and categorytype_id
  public function get_product_variant($product_id) {
    $this->db->select('*');
    $this->db->from('variant');
    $this->db->where('product_id', $product_id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get();
    return $query->result_array();
  }


  
public function product_delete($p_id) {
  $data = array(
    'delete_status' => 2 
  );

  $this->db->where('id', $p_id);
  return $this->db->update('product', $data);
}


// <---------------- Product Variant --------------->
public function insert_product_variant($variant_id =null, $data) {
  // print_r($data);die;

    if(!empty($variant_id)){
      $this->db->where('id', $variant_id);
      $this->db->update('variant', $data);
      if ($this->db->affected_rows() > 0) {
      return true;  
      } else {
          return false; 
      }
    }else{

      $this->db->insert('variant', $data);
      if ($this->db->affected_rows() > 0) {
      return true;  
      } else {
          return false; 
      }

    }
   
  } 
  
  

  public function fetch_Product_variant()
    {
       $this->db->select('*');
        $this->db->from('variant');
        $this->db->order_by('id','desc');
        $this->db->where('delete_status', 1);
        return $this->db->get()->result_array();
    }

    public function variant_delete($id) {
      $data = array(
        'delete_status' => 2
      );
      $this->db->where('id', $id);
      return $this->db->update('variant', $data);
  }

//   public function fetch_Single_variant($variant_id)
//   {
//     if(!empty($variant_id)) {
//       $this->db->select('*');
//       $this->db->from('variant');
//       $this->db->where('id',$variant_id);
//       $this->db->where('delete_status', 1);
//       return $this->db->get()->row_array();
//     }
     
//   }


    public function fetch_Single_variant($variant_id)
    {
        if(!empty($variant_id)) {
          $this->db->select('*');
          $this->db->from('variant');
          $this->db->where('id',$variant_id);
          $this->db->where('delete_status', 1);
          return $this->db->get()->row_array();
        }
         
      }


  public function fetch_variant_Product($product_id)
  {
    if(!empty($product_id)) {
      $this->db->select('*');
      $this->db->from('variant');
      $this->db->where('product_id',$product_id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->result_array();
    }
     
  }
  
// <----------------- fetch Product data for Cart --------------------->
public function product_insert_cart($cart_data) { 
  if (!empty($cart_data)) {
      $this->db->insert('cart', $cart_data); 
      return $this->db->insert_id(); 
  }
  return false; 
}



public function product_update_cart($variant_id, $cart_data) { 
  // print_r($variant_id);die;

  if (!empty($variant_id)) {
    $this->db->where('variant_id', $variant_id);
    return $this->db->update('cart', $cart_data); 

  }
}

public function update_cart($variant_id) {
  // print_r('test');die;
  if (!empty($variant_id)) {
      $this->db->where('variant_id', $variant_id);
      return $this->db->delete('cart');
  }
  return false;
}

public function updateMultipleCartItems($cart_data) {
  $cart = $this->session->userdata('cart') ? $this->session->userdata('cart') : array();
  // print_r($cart);die;
  if (empty($cart_data)) {
      return false; 
  }

  foreach ($cart_data as $item_data) {
      $variant_id = $item_data['variant_id'];
      // Prepare updated data
      $update_data = [
          'quantity' => $item_data['quantity'],
          'total_price' => $item_data['total_with_quantity']
          // 'subtotal_with_quantity_sub' => $item_data['total_with_quantity']
      ];

      // Check if the product exists in the session cart
      $exists = false;
      foreach ($cart as &$item) {
          if ($item['variant_id'] == $variant_id) {
            $cart_id = $item['id'];
            // print_r($cart_id);die;
              $item['quantity'] = $update_data['quantity'];
              $item['total_price'] = $update_data['total_price'];
              // $item['subtotal_with_quantity_sub'] = $update_data['total_with_quantity'];
              // Update the database directly
              $this->db->where('id', $cart_id);
              $this->db->where('variant_id', $variant_id);
              $this->db->update('cart', $update_data);
              $exists = true;
              break;
          }
      }

      if (!$exists) {
          $cart[] = [
              'variant_id' => $variant_id,
              'quantity' => $update_data['quantity'],
              'total_price' => $update_data['total_price']
              // 'subtotal_with_quantity_sub' => $update_data['total_with_quantity']
          ];
      }
  }

  // Update the session with the modified cart
  $this->session->set_userdata('cart', $cart);
  return true;
}


 public function get_product_for_cart($product_id) {
  $this->db->select('*');
  $this->db->from('product');
  $this->db->where('id', $product_id);
  // $this->db->where('quantity', $quantity);
  $this->db->where('delete_status', 1);
  $query = $this->db->get();
  return $query->row_array();
}


// <--------------------- End Product ----------------->
public function banner_save($data) { 
  // print_r($data);die;
  if ($data) {
      return $this->db->insert('banner', $data); 
  }
}

  public function fetchbanner($limit = null){
      $this->db->select('*');
      $this->db->from('banner');
      $this->db->order_by('id','desc');
      $this->db->where('delete_status', 1);
      
      if (!empty($limit)) {
          $this->db->limit($limit);
      }

      return $this->db->get()->result_array();
  }

  public function get_banner($id) {
    $this->db->select('*');
    $this->db->from('banner');
    $this->db->where('id', $id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get()->row_array();
    return $query;
  } 

  public function get_banner_image($id) {
    $this->db->select('*');
    $this->db->from('banner');
    $this->db->where('id', $id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get()->row_array();
    return $query;
  }


  public function banner_Update_byID($update_id, $update) {
    if ($update_id) {
      $this->db->where('id', $update_id);
      return $this->db->update('banner', $update);
    }
  
  
  }


  public function banner_delete($deleteId) {
    // print_r($deleteId);die;
    $data = array(
      'delete_status' => 2 
    );
    $this->db->where('id', $deleteId);
    return $this->db->update('banner', $data);
  }

  public function message_save($data) { 
    // print_r($data);die;
    if ($data) {
        return $this->db->insert('query', $data); 
    }
  }
  
  public function fetchquery(){
    $this->db->select('*');
    $this->db->from('query');
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);

    return $this->db->get()->result_array();
  }
  
  public function query_delete($deleteId) {
    $data = array(
      'delete_status' => 2 
    );
    $this->db->where('id', $deleteId);
    return $this->db->update('query', $data);
  }
  
public function searchProducts($search_query) {

    $this->db->where('delete_status', 1); 
  
    $this->db->group_start(); // Start of OR group
    $this->db->like('name', $search_query);
    $this->db->or_like('cat_name', $search_query);
    $this->db->group_end(); // End of OR group
 
    // Running the query on the 'product' table
    $query = $this->db->get('product');
    // Returning the result as an array
    return $query->result_array();
}
  
    // Start Vendor
  public function vendor_save($data) { 
    // print_r($data);die;
    if ($data) {
        return $this->db->insert('vendor', $data); 
    }
  }

     // Start Vendor
public function sgt_save($data) { 
      // print_r($data);die;
      if ($data) {
          return $this->db->insert('gst', $data); 
      }
    }

  public function fetchvendor() {
    $this->db->select('*');
    $this->db->from('vendor');
    $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);
    $query = $this->db->get(); 
    return $query->result_array(); 
}

public function order_save($data) { 
  // print_r($data);die;
  if ($data) {
      return $this->db->insert('order', $data); 
  }
}


  
  public function user_delete($deleteId) {
    // print_r($deleteId);die;
    $data = array(
      'delete_status' => 2 
    );
  
    $this->db->where('id', $deleteId);
    return $this->db->update('user', $data);
  }

 public function get_last_order_no() {
    $this->db->select_max('CAST(SUBSTRING_INDEX(id, "/", -1) AS UNSIGNED)', 'max_no');
    $query = $this->db->get('orders');
    $last_cartId = $query->row()->max_no;
    if ($last_cartId !== null) {
        return $last_cartId;
    } else {
        
        return 0;
    }
  }

  public function get_last_paymentreceipt_no() {
    $this->db->select_max('CAST(SUBSTRING_INDEX(id, "/", -1) AS UNSIGNED)', 'max_no');
    $query = $this->db->get('razorpay_orders');
    $last_cartId = $query->row()->max_no;
    if ($last_cartId !== null) {
        return $last_cartId;
    } else {
        
        return 0;
    }
  }
  

    
public function orders_data($data) { 
        if ($data) {
            $this->db->insert('orders', $data);
            return $this->db->insert_id();
        }
        return false;
    }

public function razorpay_orders_data($data) { 
//   print_r($data);die;
  if ($data) {
    return $this->db->insert('razorpay_orders', $data);
}
}

public function razorpay_orders_data_fetch($inserted_id) { 
    
      if ($inserted_id) {
        $this->db->select('*');
        $this->db->from('razorpay_orders');
        $this->db->where('id', $inserted_id);
        $this->db->where('delete_status', 1);
        $query = $this->db->get(); 
        return $query->row_array(); 
     
      }
    
    } 


public function save_cart_items($cart_items) {
  $this->db->insert_batch('cart_items', $cart_items);
}

public function getCustomer_Today_Order($customer_id) { 
  $todayDate = date("Y-m-d");
  if (!empty($customer_id)) {
    $this->db->select('*');
    $this->db->from('razorpay_orders');
    $this->db->where('customer_id_Acc', $customer_id);
    $this->db->where('DATE(currentdate)', $todayDate); 
    $this->db->where('delete_status', 1);
    $query = $this->db->get(); 
    return $query->result_array(); 
 
  }
}

    public function get_variant_ProductsByIds($variant_ids) { 
      if (empty($variant_ids)) {
          return [];
      }
    
      $this->db->where_in('id', $variant_ids); 
      $this->db->where('delete_status', 1);
      $query = $this->db->get('variant'); 
      $products = $query->result_array();
    
      $orderedProducts = [];
      $productMap = [];
      
      foreach ($products as $product) {
          $productMap[$product['id']] = $product;
      }
    
      foreach ($variant_ids as $id) {
          if (isset($productMap[$id])) {
              $orderedProducts[] = $productMap[$id];
          }
      }
      // print_r($orderedProducts);die;
      return $orderedProducts; 
    }

    
      public function getProductsByIds($variant_ids) { 
      if (empty($variant_ids)) {
          return [];
      }

      $this->db->where_in('id', $variant_ids); 
      $this->db->where('delete_status', 1);
      $query = $this->db->get('variant'); 
      $products = $query->result_array();
      $orderedProducts = [];
      $productMap = [];
      
      foreach ($products as $product) {
          $productMap[$product['id']] = $product;
      }
    
      foreach ($variant_ids as $id) {
          if (isset($productMap[$id])) {
              $orderedProducts[] = $productMap[$id];
          }
      }
      // print_r($orderedProducts);die;
      return $orderedProducts; 
    }

public function getCustomer_all_Order($customer_id) { 
  if ($customer_id) {
    $this->db->select('*');
    $this->db->from('razorpay_orders');
    $this->db->where('customer_id_Acc', $customer_id);
    $this->db->where('delete_status', 1);
    $query = $this->db->get(); 
    return $query->result_array(); 
 
  }
}

  public function fetchcountry(){
    $this->db->select('*');
    $this->db->from('all_country');
    // $this->db->order_by('id','desc');
    $this->db->where('delete_status', 1);
    return $this->db->get()->result();
  }

 
    // public function get_states_by_country($country_id) {
    //     $this->db->select('id, state'); 
    //     $this->db->where('country_id', $country_id); 
    //     // $this->db->where('delete_status', 1); 
    //     $query = $this->db->get('state'); 

    //     return $query->result_array(); 
    // }
    
    public function get_states_by_country($country_id) {
      // print_r($country_id);die;
        $this->db->select('*'); 
        $this->db->where('country_id', $country_id); 
        $this->db->where('delete_status', 1); 
        $query = $this->db->get('states'); 
        return $query->result_array(); 
    }

    public function get_states_by_city($state_id) {
      // print_r($country_id);die;
        $this->db->select('*'); 
        $this->db->where('state_id', $state_id); 
        // $this->db->where('delete_status', 1); 
        $query = $this->db->get('cities'); 
        return $query->result_array(); 
    }
    
    // public function review_save($email, $product_id, $data) {
    //   $this->db->where('email', $email);
    //   $this->db->where('product_id', $product_id);
    //   $query = $this->db->get('review');
      
    //   if ($query->num_rows() > 0) {
    //       // If record exists, update it
    //       $this->db->where('email', $email);
    //       $this->db->where('product_id', $product_id);
    //       return $this->db->update('review', $data);
    //   } else {
    //       // If record does not exist, insert a new one
    //       return $this->db->insert('review', $data);
    //   }
    // }
    
     public function review_update($review_id, $data) {
      $this->db->where('id', $review_id);
      $query = $this->db->get('review');
      
      if ($query->num_rows() > 0) {
         
          $this->db->where('id', $review_id);
          return $this->db->update('review', $data);
      } else {
          // If record does not exist, insert a new one
          return $this->db->insert('review', $data);
      }
    }
    
    public function get_Review_by_id($review_id)
    {
        $this->db->select('*');
        $this->db->from('review');
        $this->db->where('id', $review_id);
        $this->db->where('delete_status', 1);
        return $this->db->get()->row_array();
       
    }
    
    public function Review_del($review_id)
    {
       $data = array(
      'delete_status' => 2 
    );
  
    $this->db->where('id', $review_id);
    return $this->db->update('review', $data);
       
    }
    

    
public function fetchProduct_related($cat_id,$sub_cat_id) {
        $this->db->select('*');
        $this->db->from('variant');
        $this->db->where('cat_id', $cat_id);
        $this->db->where('sub_cat_id', $sub_cat_id);
        $this->db->where('delete_status', 1);
    
        $query = $this->db->get(); 
        return $query->result_array(); 
  }
  
   public function get_review_Atproduct($product_id) {
    if($product_id) {
      $this->db->select('*');
      $this->db->from('review');
      $this->db->where('product_id', $product_id);
      $this->db->where('delete_status', 1);
      $query = $this->db->get();
      return $query->result_array();
    }
  
  }

    public function countReviewsById($product_id) {
        $this->db->where('product_id', $product_id);
        $this->db->where('delete_status', 1); 
        return $this->db->count_all_results('review');
    }
    
    
    public function get_order_productName($variant_id)
    {
        if (empty($variant_id)) {
            return [];
        }
        // Convert the product_id string into an array
        $ids_array = explode(',', $variant_id);

        // Fetch products from the database
        $this->db->where_in('id', $ids_array);
        $query = $this->db->get('variant');
        $products = $query->result_array();

        // Reorder the products to match the order in $ids_array
        $orderedProducts = [];
        $productMap = [];

        // Create a map with product ID as the key
        foreach ($products as $product) {
            $productMap[$product['id']] = $product;
        }

        // Order products based on the input $ids_array
        foreach ($ids_array as $id) {
            if (isset($productMap[$id])) {
                $orderedProducts[] = $productMap[$id];
            }
        }

        return $orderedProducts;
    }
    
   

    public function get_Order_by_id($order_id)
    {
        $this->db->select('*');
        $this->db->from('razorpay_orders');
        $this->db->where('id', $order_id);
        $this->db->where('delete_status', 1);
        return $this->db->get()->result_array();
       
    }


    public function get_Customer_details($customer_id) {
   
      $this->db->where('id', $customer_id);
      $query = $this->db->get('user'); 

      if ($query->num_rows() > 0) {
          return $query->row(); 
      } else {
          return null; 
      }
    }

    public function by_Customer_Allorder($customer_id) {
      $this->db->select('*');
      $this->db->from('razorpay_orders');
      $this->db->where('customer_id_Acc', $customer_id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->result_array();
    }
    
    
    public function fetchReview($limit = null) {
      $this->db->select('*');
      $this->db->from('review');
      $this->db->order_by('id','desc');
      $this->db->where('delete_status', 1);
    
      if (!empty($limit)) {
        $this->db->limit($limit);
      }
      $query = $this->db->get();
      return $query->result_array();
    }




     public function fetchCustomer() {
      $this->db->select('*');
      $this->db->from('orders');
      $this->db->order_by('id','desc');
      $this->db->where('delete_status', 1);
      $query = $this->db->get();
      return $query->result_array();
    }
    




    public function total_order_count()
    {
        $this->db->where('delete_status', 1);
        $this->db->from('razorpay_orders');
        return $this->db->count_all_results();
    }

    public function total_order_count_success()
    {
        $this->db->where('delete_status', 1);	
        $this->db->where('razorpay_status', 1);	
        $this->db->from('razorpay_orders');
        return $this->db->count_all_results();
    }

    public function total_order_count_failed()
    {
        $this->db->where('delete_status', 1);
        $this->db->where('razorpay_status', 2);
        $this->db->from('razorpay_orders');
        return $this->db->count_all_results();
    }
    
     public function fetch_product_total()
    {
      $this->db->where('delete_status', 1);
      $this->db->from('product');
      return $this->db->count_all_results();
    }

    public function fetch_product_active(){
      $active = 'Published';
      $this->db->where('delete_status', 1);
      $this->db->where('status', $active);
      $this->db->from('product');
      return $this->db->count_all_results();
    }

    public function fetch_product_inactive(){
      $Inactive = 'Inactive';
      $this->db->where('delete_status', 1);
      $this->db->where('status', $Inactive);
      $this->db->from('product');
      return $this->db->count_all_results();
    }

    public function fetch_variant_total(){
      $this->db->where('delete_status', 1);
      $this->db->from('variant');
      return $this->db->count_all_results();
    }

    public function fetch_variant_active(){
      $active = 'Active';
      $this->db->where('delete_status', 1);
      $this->db->where('status', $active);
      $this->db->from('variant');
      return $this->db->count_all_results();
    }

    public function fetch_variant_inactive()
    {
      $Inactive = 'Inactive';
      $this->db->where('delete_status', 1);
      $this->db->where('status', $Inactive);
      $this->db->from('variant');
      return $this->db->count_all_results();
    }


    public function fetch_category_total()
    {
      $this->db->where('delete_status', 1);
      $this->db->from('category');
      return $this->db->count_all_results();
    }

    public function fetch_category_active()
    {
      $this->db->where('delete_status', 1);
      $this->db->where('categorytypeid', 0);
      $this->db->from('category');
      return $this->db->count_all_results();
    }

    public function fetch_category_inactive()
    {
      $this->db->where('delete_status', 1);
      $this->db->where('categorytypeid !=', 0);
      $this->db->from('category');
      return $this->db->count_all_results();
    }

    public function fetch_profile($admin_id)
    {
      $this->db->select('*');
      $this->db->from('admin');
      $this->db->where('id', $admin_id);
      $this->db->where('delete_status', 1);
      $query = $this->db->get()->row_array();
      return $query;
    }

    
    public function getAdminsByIds($ids)
    {
        if (empty($ids)) return [];
    
        $unique_ids = array_unique($ids); // fetch only unique from DB
        $this->db->where_in('id', $unique_ids);
        $result = $this->db->get('admin')->result_array();
    
        // Create ID-to-data map
        $map = [];
        foreach ($result as $row) {
            $map[$row['id']] = $row;
        }
    
        // Return repeated mapping
        $final_result = [];
        foreach ($ids as $id) {
            $final_result[] = isset($map[$id]) ? $map[$id] : null;
        }
    
        return $final_result;
    }

    
    // public function getUsersByIds($customer_ids)
    // {
    //   if (empty($customer_ids)) return [];
        
   
    //     // Get unique IDs to optimize SQL query
    //     $unique_id = array_unique($customer_ids);
       
    //     // Fetch users from database
    //     $this->db->where_in('id', $unique_id);
    //     $results = $this->db->get('user')->result_array();
         
    //     // Create map of id => user data
    //     $map = [];
    //     foreach ($results as $row) {
    //         $map[$row['id']] = $row;
    //     }
  
    //     // Create final result preserving duplicates
    //     $final_results = [];
    //     foreach ($customer_ids as $id) {
    //         $final_results[] = isset($map[$id]) ? $map[$id] : null;
    //     }
    //   echo "<pre>";
    //   print_r($final_results);die;
    //     return $final_results;
    // }
    
    public function getUsersByIds($customer_ids)
{
    if (empty($customer_ids)) {
        return [];
    }

    // Ensure all IDs are integers
    $customer_ids = array_map('intval', $customer_ids);

    // Get unique IDs to optimize SQL query
    $unique_ids = array_unique($customer_ids);

    // Fetch users from database
    $this->db->where_in('id', $unique_ids);
    $results = $this->db->get('user')->result_array();

    // Create a map of id => user
    $map = [];
    foreach ($results as $row) {
        $map[$row['id']] = $row;
    }

    // Return result preserving original order and duplicates
    $final_results = [];
    foreach ($customer_ids as $id) {
        $final_results[] = isset($map[$id]) ? $map[$id] : null;
    }

    return $final_results;
}



  
   
    public function update_myProfile($id, $data)
    {
      // print_r($data);die;
      $this->db->where('id', $id);
      $this->db->where('delete_status', 1);
      return $this->db->update('admin', $data);
    }


    public function insert_membership($updateID =null, $data) 
    {
      // print_r($data);die;
    
        if(!empty($updateID)){
          $this->db->where('id', $updateID);
          $this->db->update('membership_plans', $data);
          if ($this->db->affected_rows() > 0) {
          return true;  
          } else {
              return false; 
          }
        }else{
    
          $this->db->insert('membership_plans', $data);
          if ($this->db->affected_rows() > 0) {
          return true;  
          } else {
              return false; 
          }
    
        }
       
    } 


  public function fetchmembership()
  {
      $this->db->select('*');
      $this->db->from('membership_plans');
      $this->db->order_by('id','desc');
      $this->db->where('delete_status', 1);
      return $this->db->get()->result_array();
  } 

  public function membership_fetch($id)
  {
      $this->db->select('*');
      $this->db->from('membership_plans');
      $this->db->where('id', $id);
      $this->db->where('delete_status', 1);
      return $this->db->get()->row_array();
  }

  public function membership_fetch_all()
  {
      $this->db->select('*');
      $this->db->from('membership_plans'); 
      $this->db->where('delete_status', 1); 
      return $this->db->get()->result_array(); 
  }
  
  
  public function membership_delete($id)
  {
    $data = array(
      'delete_status' => 2
    );
 
  $this->db->where('id', $id);
  return $this->db->update('membership_plans', $data);
  }


  public function get_last_membership_Cart_No() {
    $this->db->select_max('CAST(SUBSTRING_INDEX(id, "/", -1) AS UNSIGNED)', 'max_no');
    $query = $this->db->get('memberships_cart');
    $last_cartId = $query->row()->max_no;
    if ($last_cartId !== null) {
        return $last_cartId;
    } else {
        
        return 0;
    }
  }

  

  public function membership_Cart($data) 
  {
    // print_r($data);die;
  
      if(!empty($data)){
        $this->db->insert('memberships_cart', $data);
        if ($this->db->affected_rows() > 0) {
          return $this->db->insert_id(); 
          
        } else {
            return false; 
        }
      }
     
  }
  
  
  public function membership_update_cart($variant_id, $cart_data) { 
    // print_r($variant_id);die;
  
    if (!empty($variant_id)) {
      $this->db->where('variant_id', $variant_id);
      return $this->db->update('memberships_cart', $cart_data); 
  
    }
  }

  public function get_company_data($id)
  {
      $this->db->select('*');
      $this->db->from('portal_tbl'); 
      $this->db->where('id', $id);
      $query = $this->db->get();
      if ($query->num_rows() > 0) {
          return $query->row_array(); 
      } else {
          return false; 
      }
  }
  
      
      
      
      

  


  
  
}



?>
