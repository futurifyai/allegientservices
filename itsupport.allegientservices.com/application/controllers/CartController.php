<?php
defined('BASEPATH') or exit('No direct script access allowed');

    // Razorpay SDK include karein
    require_once APPPATH . 'third_party/razorpay/Razorpay.php';
    use Razorpay\Api\Api;

class CartController extends CI_Controller
{
    // live ID
    // private $api_key_id = 'rzp_live_VExVjvk6yWTIcY'; 
    // private $api_key_secret = 'ycxU1sZAejy0qVwn6GktfnoN'; 
    
    //   Local Test ID
    private $api_key_id = 'rzp_test_E97SCITa42kIPJ'; 
    private $api_key_secret = 'FmwyS0giuxBVhwGhwwKgFEak';

    public function __construct()
	{
		parent::__construct();
        // if (!$this->session->userdata('logged_in')) {
        //     redirect('LoginController'); 
        // }
        
		$this->load->helper('url');
        $this->load->library('form_validation');
        $this->load->library('upload');
        $this->load->model('Admin_model');
        // $this->load->library('session');
        
		
	}

    public function index()
    {
        $search_query = isset($_GET['searchInput']) ? $_GET['searchInput'] : '';
            if (!empty($search_query)) {
                    $data['category'] = $this->Admin_model->fetchcategory(); 
                    $product = $this->Admin_model->searchProducts($search_query);
                    $variant_product = [];
                    if (!empty($product)) {
                        foreach ($product as $item) {
                            $product_id = $item['id'];
                            $variants = $this->Admin_model->fetch_variant_Product($product_id);
                            $variant_product[$product_id] = $variants; 
                        }
                    } else {
                        $product = []; 
                    }
                    $data['product'] = $product;
                    $data['variant_product'] = $variant_product;
                    
                    $this->load->view('pages/Cat_Product', $data);
                }else{
                     $data['cart_page'] = "Cart Page";
                    $data['category'] = $this->Admin_model->fetchcategory();
                    $data['cart_items'] = $this->session->userdata('cart');  
                    $this->load->view('pages/cart_view', $data);
                }
        
    }

    public function add_to_cart() {
        // $this->session->unset_userdata('cart');
        // print_r('test');die;
        $variant_id = $this->input->post('variant_id');
        
        // print_r($variant_id);die;
        if ($variant_id) {
           
            // $product_id = $this->input->post('product_id');
            $quantity = $this->input->post('quantity');
            $subscriptionPlan = $this->input->post('subscriptionPlan');
            $product_price = $this->input->post('product_price');
            $total_price = $this->input->post('total_price');

                if ($quantity) {
                    $product_prices = $product_price * $quantity;
                    $total_prices = $total_price * $quantity;
                    $quantityNew = $quantity;
                } else {
                    $product_prices = $product_price ;
                    $total_prices = $total_price ;
                    $quantityNew = $quantity;
                }
           


            $variant_product = $this->Admin_model->fetch_Single_variant($variant_id);
            $product_id = $variant_product['product_id'];
            // print_r($product_id);die;

            $product = $this->Admin_model->get_product_for_cart($product_id);
           
    
            if (!$product || !$variant_product) {
                echo json_encode(['success' => false, 'message' => 'Invalid product or variant']);
                return;
            }
    
            $cart_data = array(
                'variant_id' => $variant_product['id'],
                'var_product_name' => $variant_product['product_name'],
                'subscriptionPlanYear' => $variant_product['pricetype'],
                'productprice' => $product_prices,
                'percentage_discount_price' => $variant_product['productDiscountedPrice'],
                'discount_price' => $variant_product['discount_price'],
                'price' => $total_prices,
                'total_price' => $total_prices,
                'quantity' => $quantityNew,
                'var_price_desc' => $variant_product['price_desc'],
                'var_price_title' => $variant_product['price_title'],
                'var_system_req' => $variant_product['system_req'],
                'variant_feature' => $variant_product['variant_feature'],
                'var_status' => $variant_product['status'],
                'var_currentdate' => $variant_product['currentdate'],
                'var_tags' => $variant_product['tags'],
                'variant_img' => $variant_product['variant_img'],
                'product_id' => $product['id'],
                'name' => $product['name'],
                'cat_id' => $product['cat_id'],
                'sub_cat_id' => $product['sub_cat_id'],
                'sub_cat_name' => $product['sub_cat_name'],
                'sku' => $product['sku'],
                'barcode' => $product['barcode'],
                'title' => $product['title'],
                'description' => $product['description'],
                'vendor_id' => $product['vendor_id'],
                'vendor_name' => $product['vendor_name'],
                'collection' => $product['collection'],
                'cat_name' => $product['cat_name'],
                'status' => $product['status'],
                'currentdate' => $product['currentdate'],
                'update_date' => $product['update_date'],
                'tags' => $product['tags'],
                'product_img' => $product['product_img']
            );
            // print_r($cart_data);die;
            $cart = $this->session->userdata('cart') ?: array();

            // print_r($cart);die;
            // $cart = $this->session->userdata('cart') ? $this->session->userdata('cart') : array();
          
            $exists = false;
            foreach ($cart as &$item) {
                if ($item['variant_id'] == $cart_data['variant_id']) {
                    $item['quantity'] += $quantity;
                    $item['subscriptionPlanYear'] = $subscriptionPlan;
                    $item['subtotal_with_quantity_sub'] = $item['total_price'] * $item['quantity'];
                    $this->Admin_model->product_update_cart($cart_data['variant_id'], $item);
                    $exists = true;
                    break;
                }
            }
    
            if (!$exists) {
                $cart_id = $this->Admin_model->product_insert_cart($cart_data);
                $cart_data['id'] = $cart_id;
    
                if ($cart_id) {
                    $cart[] = $cart_data;
                    echo json_encode(['success' => true, 'message' => 'Cart added successfully']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to add to cart']);
                    return;
                }
            }
    
            $this->session->set_userdata('cart', $cart);
        } else {
            $cart_data = $this->input->post('cart_data');
            // print_r($cart_data);die;
            if (empty($cart_data)) {
                echo json_encode(['success' => false, 'message' => 'No cart data received']);
                return;
            }
    
            $update_status = $this->Admin_model->updateMultipleCartItems($cart_data);
            if ($update_status) {
                echo json_encode(['success' => true, 'message' => 'Cart updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update cart']);
            }
        }
    }
    
    public function get_cart_count()
     {
            $cart = $this->session->userdata('cart') ? $this->session->userdata('cart') : array();
        
            $cart_count = 0;
            $total_Price = 0;
            foreach ($cart as $item) {
            
                $cart_count += $item['quantity'];
                $total_Price += $item['month_price'] * $item['quantity'];
            }
            $data = array(
                'cart_count' => $cart_count,  
                'total_price' => $total_Price 
            );
        
            // Return the data as a JSON response
            echo json_encode($data);
    }

    public function remove_from_cart()
    {
            $variant_id = $this->input->post('variant_id'); 
            // print_r($variant_id);die;
            if ($variant_id) {
                $cart_items = $this->session->userdata('cart') ?: [];
                foreach ($cart_items as $key => $item) {
                            if ($item['variant_id'] == $variant_id) {
                                // print_r('test');die;
                                $this->Admin_model->update_cart($variant_id ,$cart_items);
                                unset($cart_items[$key]);
                                break;
                            }
                        }
            
                    // Update session data
                    $this->session->set_userdata('cart', array_values($cart_items));
                    echo json_encode([
                                'success' => true,
                                'message' => 'Item removed from cart!',
                                'total_items' => count($cart_items),
                                // 'total_price' => $this->calculate_total()
                            ]);

            }else{

                echo json_encode([
                    'success' => false,
                    'message' => 'Item does not remove from cart!',
                    'total_items' => count($cart_items),
                    // 'total_price' => $this->calculate_total()
                ]);

            }
           
    }

    public function Order_pay() 
    {
                   
                    $api = new Api($this->api_key_id, $this->api_key_secret); 
                    $this->form_validation->set_rules('fname', 'First Name', 'required');
                    $this->form_validation->set_rules('country', 'Country Name', 'required');
                    $this->form_validation->set_rules('city', 'City Name', 'required');
                    $this->form_validation->set_rules('state', 'State Name', 'required');
                    // $this->form_validation->set_rules('postcode','Postcode Name', 'required');
                    $this->form_validation->set_rules('phone', 'Phone Name', 'required');
                    $this->form_validation->set_rules('email', 'Email Name','trim|required|valid_email');
                   
                    if ($this->form_validation->run() == FALSE) {
                        // print_r('testtest');die;
                        $data['country'] = $this->Admin_model->fetchcountry();
                        $data['category'] = $this->Admin_model->fetchcategory();
                        $data['cart_items'] = $this->session->userdata('cart');  
                        $data['validation_errors'] = $this->form_validation->error_array();
                        $this->load->view('pages/Check_out', $data);

                    } else {
                        // print_r('testing');die;
                        // $id = $this->input->post('id');
                        // $customer_id_Acc = $this->input->post('customer_id_Acc');
                        // print_r('test2');die;
                        $fname = $this->input->post('fname');
                        $sname = $this->input->post('sname');
                        $companyname = $this->input->post('companyname');

                        $country = $this->input->post('country');
                        $country_types = explode(':',$country);
                        $country_id=  $country_types[0];
                        $country_name=  $country_types[1];

                        $city = $this->input->post('city');
 
                        $state = $this->input->post('state');
                        $state_types = explode(':',$state);
                        $state_id=  $state_types[0];
                        $state_name=  $state_types[1];

                        $apartment = $this->input->post('apartment');
                        $postcode = $this->input->post('postcode');
                        $phone = $this->input->post('phone');
                        $gst = $this->input->post('gst');
                        $email = $this->input->post('email');
                        $currentDate = date("Y-m-d");


                        // Other Address Details
                        $country2 = $this->input->post('country2');
                        $state2 = $this->input->post('state2');
                        $country_types = explode(':',$country2);
                        $country_id2=  $country_types[0];
                        $country_name2=  $country_types[1];
                        $city2 = $this->input->post('city2');
                        $state_types = explode(':',$state2);
                        $state_id2=  $state_types[0];
                        $state_name2=  $state_types[1];
                        $apartment2 = $this->input->post('apartment2');
                        $postcode2 = $this->input->post('postcode2');
                        $phone2 = $this->input->post('phone2');
                        $gst2 = $this->input->post('gst2');
                        $email2 = $this->input->post('email2');
                        $currentDate2 = date("Y-m-d");




                        // Create Order Number
                        $last_cartId = $this->Admin_model->get_last_order_no();
                        $unique_id = $last_cartId + 1;
                        $currentYear = date('Y');
                        // $currentDates = date('Ymd');
                        $Create_custNumber = "CST/CUST/" . $currentYear ."/". str_pad($unique_id, 3, '0', STR_PAD_LEFT);

                        $carts = $this->session->userdata('cart') ?: [];
                        // echo "<pre>";
                        // print_r($carts);die;

                       
                     
                        $ids = []; 
                        $variant_ids = []; 
                        $quantity =[];
                        foreach ($carts as $item) {
                            if (isset($item['id'])) { 
                                $ids[] = $item['id']; 
                            }

                            if (isset($item['variant_id'])) { 
                                $variant_ids[] = $item['variant_id']; 
                            }

                            if (isset($item['quantity'])) { 
                                $quantity[] = $item['quantity']; 
                            }
                        }
                        $product_id =  implode(',', $ids);
                        $variant_id =  implode(',', $variant_ids);
                        $quantity =  implode(',', $quantity);
                        // print_r($quantity);die;

                        // Customer Account Data
                        $customer_id = $this->session->userdata('customer_id');

                        // print_r($customer_id);die;
                        $cart = $this->session->userdata('cart') ?: [];
                        // $cart_count = 0;
                        $total_Prices = 0;
                        foreach ($cart as $item) {
                            // $cart_count += $item['quantity'];
                            $total_Prices += $item['total_price'];
                        }
    
                        $gst_p = '18%';
                        $gst = '18';
                        $total_gst = $total_Prices * ($gst / 100);
                        $total__with_gst = ($total_Prices + $total_gst);

                        $total__with_gsts = htmlspecialchars(number_format($total__with_gst, 2, '.',''));
                        $razorpayAmounts = $total__with_gsts * 100;

                        $razorpayAmount = (int) round($razorpayAmounts);
                        
                        $order = $api->order->create([
                            'receipt'         => $Create_custNumber,
                            'amount'          => $razorpayAmount,
                            'currency'        => 'INR',
                            'payment_capture' => 1, 
                        ]);

                        $amounts= $order['amount'] / 100;
                        // $data['key_id'] = $this->api_key_id;

                        $data = array(
                            'customer_id_Acc' => $customer_id,
                            'product_id' => $product_id,
                            'variant_id' => $variant_id,
                            'quantity' => $quantity,
                            'fname' => $fname,
                            'sname' => $sname,
                            'companyname' => $companyname,

                            'country_id' =>$country_id,
                            'country_name' =>$country_name,
                            'city' => $city,
                            'state_id' => $state_id,
                            'state_name' => $state_name,
                            'apartment' => $apartment,
                            'postcode' => $postcode,
                            'phone' => $phone,
                            'gst' => $gst,
                            'email' => $email,
                            'total_Prices' => $total_Prices,
                            'total_gst' => $total_gst,
                            'total_with_gst' => $total__with_gst,
                            'new_status' => '1',
                            'currentdate'=> $currentDate,
                            'order_id' => $order['id'],
                            'amount_due' => $order['amount_due'],
                            'amount_paid' => $order['amount_paid'],
                            'currency' => $order['currency'],
                            'razorpay_status' => $order['status'],
                            'customer_number' => $order['receipt'],
                            'created_at' => $order['created_at'],
                            'razorpay_amount' => $amounts, 
                            'key_id' => $this->api_key_id,

                            'country_id2' => $country_id2,
                            'country_name2' => $country_name2,
                            'city2' => $city2,
                            'state_id2' => $state_id2,
                            'state_name2' => $state_name2,
                            'apartment2' => $apartment2,
                            'postcode2' => $postcode2,
                            'phone2' => $phone2,
                            'gst2' => $gst2,
                            'email2' => $email2,
                            'currentDate2' => $currentDate2
                        );
                        // echo "<pre>";
                        // print_r($data);die;

                        if ($data) {
                            $insert_id = $this->Admin_model->orders_data($data);
                            $data['orderData'] = $data;

                            $data_ID =array(
                            'client_order_id' => $insert_id
                            );

                            $data['customer_Data'] = $data_ID;
                             $data['category'] = $this->Admin_model->fetchcategory();
                            // print_r( $data['customer_Data']);die;
                            $this->load->view('pages/razorpay_form', $data);

                        }
                      
                    }
                 
        }
        
    
     public function verify_payment() 
     {
            header('Content-Type: application/json');
            
            try {
              
                $razorpay_order_id = $this->input->post('razorpay_order_id');
                $razorpay_payment_id = $this->input->post('razorpay_payment_id');
                $razorpay_signature = $this->input->post('razorpay_signature');

                // Check if all required fields are present
                if (empty($razorpay_order_id) || empty($razorpay_payment_id) || empty($razorpay_signature)) {
                    throw new Exception('Missing required parameters: razorpay_order_id, razorpay_payment_id, or razorpay_signature');
                }

                // Create an API instance for Razorpay verification
                $api = new Api($this->api_key_id, $this->api_key_secret);

                // Prepare the attributes for verification
                // $attributes = [
                //     'razorpay_order_id' => $razorpay_order_id,
                //     'razorpay_payment_id' => $razorpay_payment_id,
                //     'razorpay_signature' => $razorpay_signature
                // ];
                // Verify the payment signature
                // $isVerified = $api->utility->verifyPaymentSignature($attributes);
                
                  // Create Order Number
                $last_cartId = $this->Admin_model->get_last_paymentreceipt_no();
                $unique_id = $last_cartId + 1;
                $currentYear = date('Y');
                // $currentDates = date('Ymd');
                $Create_orderNumber = "CST/ORD/" . $currentYear ."/". str_pad($unique_id, 3, '0', STR_PAD_LEFT);

                
                // Extract customer session details
                $customer_id = $this->session->userdata('customer_id');
                $customer_email = $this->session->userdata('Customer_email');
                $first_name = $this->session->userdata('Customer_first_name');
                $last_name = $this->session->userdata('Customer_last_name');

                $client_order_id = $this->input->post('client_order_id');
                $customer_number = $this->input->post('customer_number');
                $product_id = $this->input->post('product_id');
                $variant_id = $this->input->post('variant_id');
                $quantity = $this->input->post('quantity');
                $fname = $this->input->post('fname');
                $sname = $this->input->post('sname');
                $companyname = $this->input->post('companyname');
                $country_id = $this->input->post('country_id');
                $country_name = $this->input->post('country_name');
                $city = $this->input->post('city');
                $state_id = $this->input->post('state_id');
                $state_name = $this->input->post('state_name');
                $apartment = $this->input->post('apartment');
                $postcode = $this->input->post('postcode');
                $phone = $this->input->post('phone');
                $gst = $this->input->post('gst');
                $email = $this->input->post('email');
                $total_with_gst = $this->input->post('total_with_gst');
                $total_Prices = $this->input->post('total_Prices');
                $total_gst = $this->input->post('total_gst');
                $razorpay_new_status = $this->input->post('razorpay_new_status');

                if ($razorpay_new_status === "1") {
                    $razorpay_new_status = 1;  
                } else {
                    $razorpay_new_status = 2; 
                }

                $razorpay_orderdate = $this->input->post('razorpay_orderdate');
                $razorpay_date = $this->input->post('razorpay_date');
                $order_number = $Create_orderNumber;
                $razorpay_orders_id = $this->input->post('razorpay_orders_id');
                $razorpay_key_id = $this->input->post('razorpay_key_id');
                $order_id = $this->input->post('razorpay_order_id');
                $razorpay_payment_id = $this->input->post('razorpay_payment_id');
                $razorpay_signature = $this->input->post('razorpay_signature');
                $razorpay_amount = $this->input->post('razorpay_amount');
                $razorpay_amount_due = $this->input->post('razorpay_amount_due');
                $razorpay_amount_paid = $this->input->post('razorpay_amount_paid');
                $razorpay_status = $this->input->post('razorpay_status');

                if ($razorpay_status === "created") {
                    $razorpay_status = 1;  
                } else {
                    $razorpay_status = 2; 
                }

                $currentDate = date("Y-m-d");
                $full_name = $fname . ' ' . $sname;
                $generated_signature = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, $this->api_key_secret);

                    if ($razorpay_signature == $generated_signature) {
                       

                        $data = array(
                            'client_order_tbl_id' => $client_order_id,
                            'customer_no' => $customer_number,
                            'product_id' => $product_id,
                            'variant_id' => $variant_id,
                            'quantity' => $quantity,

                            'customer_id_Acc' => $customer_id,
                            'customer_email_Acc' => $customer_email,
                            'first_name_Acc' => $first_name,
                            'last_name_Acc' => $last_name,

                            'fname' => $fname,
                            'sname' => $sname,
                            'companyname' => $companyname,
                            'country_id' => $country_id,
                            'country_name' => $country_name,
                            'city' => $city,
                            'state_id' => $state_id,
                            'state_name' => $state_name,
                            'apartment' => $apartment,
                            'postcode' => $postcode,
                            'phone' => $phone,
                            'gst' => $gst,
                            'email' => $email,
                            'total_with_gst' => $total_with_gst,
                            'total_Prices' => $total_Prices,
                            'total_gst' => $total_gst,
                            'razorpay_new_status' => $razorpay_new_status,
                            'razorpay_orderdate' => $razorpay_orderdate,
                            'razorpay_date' => $razorpay_date,
                            'order_number' => $order_number,
                            'razorpay_orders_id' => $razorpay_orders_id,
                            'order_id' => $order_id,
                            'razorpay_key_id' => $razorpay_key_id, 
                            'razorpay_payment_id' => $razorpay_payment_id,  
                            'razorpay_signature' => $razorpay_signature,
                            'razorpay_amount' => $razorpay_amount,
                            'razorpay_amount_due' => $razorpay_amount_due,
                            'razorpay_amount_paid' => $razorpay_amount_paid,
                            'razorpay_status' => $razorpay_status,
                            'currentdate'=> $currentDate  
                        );
                        // print_r($data);die;

                        $dataInserted = $this->Admin_model->razorpay_orders_data($data);
                        if ($dataInserted) {
                            $this->session->unset_userdata('cart');
                            $this->send_email($email, $full_name, $order_number, $razorpay_amount,$variant_id, $quantity);
            
                            echo json_encode([
                                'status' => 'success',
                                'message' => 'Payment successfully verified and order placed!'
                            ]);
                        }else {
                            echo json_encode([
                                'status' => 'error',
                                'message' => 'Payment verification failed, could not place the order!'
                            ]);
                        }
                    
                    }else{
                        echo json_encode([
                            'status' => 'error',
                            'message' => 'Payment verification failed due to invalid signature!'
                        ]);
                        
                    }
        
            } catch (Exception $e) {
                // Log the error and return the failure response
                log_message('error', 'Payment verification failed: ' . $e->getMessage());
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Payment verification failed: ' . $e->getMessage()
                ]);
            }
        }
        
    
    public function payment_Details() 
    {
            $customer_id = $this->session->userdata('customer_id');
            if (isset($customer_id)) {
                // Fetch all orders for the customer
                $Customer_allOrders = $this->Admin_model->getCustomer_Today_Order($customer_id);
              
                $data['Customer_allOrders'] = [];
                $data['orderDetails'] = 'Customer All Order Details';
                // Check if orders exist
                if (!empty($Customer_allOrders)) {
                    foreach ($Customer_allOrders as $order) {
                       
                        if (!empty($order['variant_id'])) {
                            $variant_ids = explode(',', $order['variant_id']);
                            $quantities = !empty($order['quantity']) ? explode(',', $order['quantity']) : [];
                            $product_details = $this->Admin_model->get_variant_ProductsByIds($variant_ids); 
                            $order['product_details'] = [];
                            foreach ($product_details as $index => $product) {
                                $product['quantity'] = $quantities[$index] ?? 0; 
                                $order['product_details'][] = $product;
                            }

                        } else {
                            $order['product_details'] = []; 
                        }
                        $data['Customer_allOrders'][] = $order;
                    }
                } else {
                    $data['Customer_allOrders'] = [];
                }
        
                // $this->load->view('pages/all_order_details', $data);
                $this->load->view('pages/order_details', $data);
            } else {
                echo "ID is Missing!";
            }

    }

    public function all_order() 
    {
            // print_r('test');die;
            $customer_id = $this->session->userdata('customer_id');
            if (isset($customer_id)) {
                $Customer_allOrders = $this->Admin_model->getCustomer_all_Order($customer_id);
                // echo "<pre>";
                // print_r($Customer_allOrders);die;
        
                $data['Customer_allOrders'] = [];
                $data['orderDetails'] = 'Customer All Order Details';
                $data['category'] = $this->Admin_model->fetchcategory();
        
                if (!empty($Customer_allOrders)) {
                    foreach ($Customer_allOrders as $order) {
                        if (!empty($order['variant_id'])) {

                            // $product_ids = explode(',', $order['product_id']);
                            // print_r($product_ids);die;

                            $variant_ids = explode(',', $order['variant_id']);
                            $quantities = !empty($order['quantity']) ? explode(',', $order['quantity']) : [];

                            $product_details = $this->Admin_model->get_variant_ProductsByIds($variant_ids);

                            // echo "<pre>";
                            //   print_r($product_details);die;
                              // Combine product details with corresponding quantities
                            $order['product_details'] = [];
                            foreach ($product_details as $index => $product) {
                                $product['quantity'] = $quantities[$index] ?? 0; 
                                $order['product_details'][] = $product;
                            }


                        } else {
                            $order['product_details'] = []; 
                        }
    
                        $data['Customer_allOrders'][] = $order;
                    }
                } else {
                    $data['Customer_allOrders'] = [];
                }
           
                $this->load->view('pages/all_order_details', $data);
            } else {
                echo "Customer ID is missing!";
            }
    }

    public function send_email($email, $full_name,$order_number,$razorpay_amount, $variant_id ,$quantity)
    {
          // Decode product IDs and quantities
          $quantities = explode(',', $quantity);
            
            $this->load->library('email');
            $product_Data = $this->Admin_model->get_order_productName($variant_id);

           // HTML output
            $html = '<table border="1" cellpadding="10" cellspacing="0">';
            $html .= '<tr>
              
                <th>Product Name</th>
                <th> Subscription Type </th>
                <th> Quantity </th>
                <th>Product Price</th>
            </tr>';

            // Combine product details with quantities
            foreach ($product_Data as $key => $item) {
                $quantity = $quantities[$key];
                $total = $item['total_price'];
                $p_total = $quantity * $total;
                $html .= '<tr>';
                $html .= '<td>' . $item['product_name'] . '</td>'; 
                $html .= '<td>' . $item['pricetype'] . '</td>'; 
                $html .= '<td>' . $quantity . '</td>'; 
                $html .= '<td>' . $p_total . '</td>'; 
                $html .= '</tr>';
            }

            $html .= '</table>';
           $data_product = $html;

            // Email ke settings initialize karein
            $this->email->initialize(array(
                'protocol'  => 'smtp',
                'smtp_host' => 'smtp.gmail.com',
                'smtp_port' => 587,
                'smtp_user' => 'futurifyai@gmail.com', 
                'smtp_pass' => 'scdg jmoq oeex myqi',   
                'smtp_crypto' => 'tls',               
                'mailtype'  => 'html',                
                'charset'   => 'utf-8',
                'newline'   => "\r\n",
            ));


                $recipient_email = $email;
                $subject = 'Welcome to Clicknbuy';       
                $user_name = $fname;                   
                // $product_name = 'AI Toolkit';             
                $order_number = $order_number;              
                $order_amount = $razorpay_amount; 

                // Message body
                $message_body = "
                    <h1>Hello, $user_name!</h1>
                    <p>Thank you for Your Ordering.</p>
                    <p> <strong>Order Number:</strong> $order_number </p>
                     <p> <strong>Total Price:</strong> $order_amount </p>
                     <p> $data_product </p>
                    <p>Feel free to reach out to us for any assistance.</p>
                ";

                // print_r($message_body);die;
            // Email ke details set karein
            $this->email->from('futurifyai@gmail.com', 'clicknbuy');
            $this->email->to($email);              
            $this->email->subject($subject);    
            $this->email->message($message_body);
            $this->email->send();

            // Email send karein
            // if ($this->email->send()) {
            //     echo json_encode([
            //         'status' => 'success',
            //         'message' => 'Email Send Successfully!'
            //     ]);
            // } else {
            //     echo json_encode([
            //         'status' => 'error',
            //         'message' => 'Email Send Failed!'
            //     ]);
            //     echo $this->email->print_debugger(); // Debugging ke liye
            // }
    }




        public function cartMembership(){
            // print_r('test');die;

            $this->load->view('pages/membership_order_details', $data);
        }


}




