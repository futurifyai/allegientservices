<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    /* * Fetch user data */
    function getRows($params = [])
    {
        $this->db->select('*');
        $this->db->from('tbl_registration');
        //fetch data by conditions
        if (array_key_exists("conditions", $params)) {
            foreach ($params['conditions'] as $key => $value) {
                $this->db->where($key, $value);
            }
        }
        if (array_key_exists("id", $params)) {
            $this->db->where('id', $params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        } else {
            //set start and limit
            if (array_key_exists("start", $params) && array_key_exists("limit", $params)) {
                $this->db->limit($params['limit'], $params['start']);
            } elseif (!array_key_exists("start", $params) && array_key_exists("limit", $params)) {
                $this->db->limit($params['limit']);
            }
            if (array_key_exists("returnType", $params) && $params['returnType'] == 'count') {
                $result = $this->db->count_all_results();
            } elseif (array_key_exists("returnType", $params) && $params['returnType'] == 'single') {
                $query = $this->db->get();
                $result = $query->num_rows() > 0 ? $query->row_array() : false;
            } else {
                $query = $this->db->get();
                $result = $query->num_rows() > 0 ? $query->result_array() : false;
            }
        }
        //return fetched data
        return $result;
    }
    /* * Insert user data */
    public function insert($data)
    {
        //add created and modified date if not exists
        if (!array_key_exists("created", $data)) {
            $data['created'] = date("Y-m-d H:i:s");
        }
        if (!array_key_exists("modified", $data)) {
            $data['modified'] = date("Y-m-d H:i:s");
        }
        //insert user data to users table
        $insert = $this->db->insert('tbl_registration', $data);
        //return the status
        return $insert ? $this->db->insert_id() : false;
    }
    public function dbSetOTP($email, $otpnum)
    {
        if (!empty($otpnum)) {
            return $this->db->where(['email' => $email])->update('tbl_registration', ['otp' => $otpnum]);
        }
    }
    // admin model your
     public function insertdata($tbl, $data) {
    // print_r($data);die;

    $query=$this->db->insert($tbl,$data);
    if($query){
      return 1;
  }
  else{
      return 2;
  }
}


public function fetchdata()
{
    $this->db->select('*');
    $this->db->from('category');
    $this->db->where('delete_status', 1);
    return $this->db->get()->result_array();

}

public function fetch_sco_query($result_id) {
    $this->db->where('id', $result_id);
    $this->db->where('delete_status', 1); 
    $query = $this->db->get('sco');
    return $query->row_array(); 
}



public function LoginUser($email, $password) {
  // Fetch user details based on the provided email
  $this->db->select('*');
  $this->db->from('user');
  $this->db->where('email', $email);
  $query = $this->db->get();
  

  // Check if the query returns a result
  if ($query->num_rows() > 0) {
      $loginData = $query->row_array();
      // print_r($password);die;

      // Verify the password using password_verify (for hashed passwords)
      if ($password == $loginData['password']) {
    
        // print_r('test');die;
          return $loginData;  // Return user data if the password is correct
          // return $this->db->insert_id();

      } else {
        // print_r('test2');die;
          return false;  // Return false if the password is incorrect
      }
  } else {
      return false;  // Return false if no user is found with the provided email
  }
}



public function customer_save($customerData) { 

  if ($customerData) {
      return $this->db->insert('category', $customerData); 
  }
}

public function contact_save($contactData) { 

  if ($contactData) {
      return $this->db->insert('contact', $contactData); 
  }
}

public function save_sco($data) { 
    if ($data) {
        $this->db->insert('sco', $data); 
        return $this->db->insert_id();
    }
    return false; 
}


public function customer_update($cust, $customerData) { 
  
  if ($cust) {
      $this->db->where('id', $cust);
      // print_r($customerData);die;
      return $this->db->update('category', $customerData); 
  } else {
      return $this->db->insert('category', $customerData);
  }
}



 public function delete_customer($id) {
      $data = array(
        'delete_status' => 2 
    );

  $this->db->where('id', $id);
  return $this->db->update('category', $data); // Assumin
  }

  public function update_customer($id) {
   $this->db->select('*');
   $this->db->from('category');
  $this->db->where('id', $id);
  $query = $this->db->get()->row_array();

  return $query;
}
}
?>
