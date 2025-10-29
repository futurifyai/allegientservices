<?php   defined('BASEPATH') OR exit('No direct script access allowed');
//require 'PHPMailer/PHPMailerAutoload.php';
class Email_lib 
{
    private $_CI;
    public function __construct() {
        $this->_CI = & get_instance();
        //$this->_CI->load->model('Public_model');
        $this->_CI->load->library('email');
    }
    public function send_email($to, $subject, $message, $from = NULL)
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
		    $this->_CI->email->initialize($config);
            $this->_CI->email->set_crlf("\r\n");
            $this->_CI->email->set_newline("\r\n");
		    $this->_CI->email->from($config['smtp_user']);
		    $this->_CI->email->to($to);//$admin_email $useremail
		    $this->_CI->email->subject($subject);//'Product Order - #'.$order_id
           //$output='';
                //$output = $this->load->view('razorpay/failed', $data, TRUE);
    		    $this->_CI->email->message($message);
                $this->_CI->email->set_mailtype('html');
                $this->_CI->email->send();
            
    }
}