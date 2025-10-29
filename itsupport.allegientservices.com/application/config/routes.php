<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/

   
// <-------------------------------Start Admin routes ---------------------------------->
    // <--------- Login systam routes------------------>
    $route['admin'] = 'LoginController';
    $route['forget'] = 'LoginController/forget';
    $route['logout'] = 'LoginController/logout'; 
    $route['forget_Admin/(:num)'] = 'LoginController/forget_admin/$1'; 
    $route['create_psd_page/(:num)'] = 'LoginController/create_psd_page/$1'; 
    

    // <--------------------- Routes Admin --------------------------------------------->
    $route['BaseController'] = 'BaseController';
    $route['myProfile'] = 'BaseController/myProfile';
    $route['portal'] = 'BaseController/portal';


    $route['product'] = 'BaseController/product';
    $route['productList'] = 'BaseController/productList';
    $route['variantlist'] = 'BaseController/variantlist';
    $route['variant'] = 'BaseController/variant';
    $route['product_update'] = 'BaseController/product_update';
    $route['product_delete_page'] = 'BaseController/product_delete_page';


    $route['categoryList'] = 'BaseController/categoryList';
    $route['category_update'] = 'BaseController/category_update';
    $route['update_category'] = 'BaseController/update_category';
    $route['cat_delete_page'] = 'BaseController/cat_delete_page';

    // Baneer /Query /Vendor
    $route['bannerList'] = 'BaseController/bannerList';
     $route['queryList'] = 'BaseController/queryList';
     $route['vendor-save'] = 'BaseController/save_vendor';
 
    $route['orderlist'] = 'BaseController/orderlist';
    $route['orderDetails'] = 'BaseController/orderDetails';
    $route['allcustomers'] = 'BaseController/allcustomers';
    $route['overview'] = 'BaseController/overview';
    $route['userList'] = 'BaseController/userList';
    
 
    $route['order_view'] = 'BaseController/order_view';
    $route['order_details'] = 'BaseController/order_details';

    $route['security'] = 'BaseController/security';
    $route['addressBilling'] = 'BaseController/addressBilling';
    $route['notifications'] = 'BaseController/notifications';
    $route['manageReviews'] = 'BaseController/manageReviews';
    $route['referrals'] = 'BaseController/referrals';
    $route['storeDetails'] = 'BaseController/storeDetails';
    $route['payments'] = 'BaseController/payments';
    // $route['checkout'] = 'BaseController/checkout';
    $route['shippingdelivery'] = 'BaseController/shippingdelivery';
    //route for review
    $route['review_update'] = 'BaseController/review_update';
    $route['review_delete'] = 'BaseController/review_delete';
    
    $route['migration'] = 'Ui_Controller/migration';
    $route['aiservices'] = 'Ui_Controller/aiservices';
    $route['dataleakage'] = 'Ui_Controller/dataleakage';


    $route['company'] = 'BaseController/company';
    $route['servicess'] = 'BaseController/service_page';

    $route['banner-save'] = 'BaseController/save_banner';
   
    $route['blog'] = 'BaseController/blog';
    $route['blog-save'] = 'BaseController/blog_save';

    $route['memberships'] = 'BaseController/memberships';

    $route['gallerys'] = 'BaseController/gallerys';
    $route['slider'] = 'BaseController/slider';
    $route['user'] = 'BaseController/user'; 
    $route['testimonial'] = 'BaseController/testimonial'; 
    $route['AdminUser'] = 'BaseController/AdminUser';
    $route['adminForm'] = 'BaseController/adminForm';
    $route['addnewCategory'] = 'BaseController/addnewCategory';
     $route['Admin_otp_page'] = 'BaseController/Admin_otp_page';

    // $route['export'] = 'BaseController/export_to_excel';


// <-------------------- Start Routes frentend -------------------->
$route['default_controller'] = 'Ui_Controller';
$route['login'] = 'Ui_Controller/login';
$route['signup'] = 'Ui_Controller/signup';
$route['customers/(:num)'] = 'Ui_Controller/customers/$1'; 
$route['dashboard'] = 'Ui_Controller/dashboard';
$route['user'] = 'Ui_Controller/user';
$route['commanrequest'] = 'Ui_Controller/commanrequest';
$route['commanrequest_view/(:num)'] = 'Ui_Controller/commanrequest_view/$1';
$route['review_queue/(:num)'] = 'Ui_Controller/review_queue/$1';
$route['computers'] = 'Ui_Controller/computers';
$route['logicaccount'] = 'Ui_Controller/logicaccount';
$route['request_report'] = 'Ui_Controller/request_report';
$route['service'] = 'Ui_Controller/service';
$route['verify_otp'] = 'Ui_Controller/verify_otp';
$route['cust_forget'] = 'Ui_Controller/cust_forget';

// $route['create_password'] = 'Ui_Controller/create_password';
$route['create_password/(:num)'] = 'Ui_Controller/create_password/$1'; 

$route['forget_otp_send'] = 'Ui_Controller/forget_otp_Send';
$route['cust_history'] = 'Ui_Controller/cust_history';





$route['queuenew'] = 'BaseController/queuenew';
$route['Assigned'] = 'BaseController/Assigned';
$route['Unassigned'] = 'BaseController/Unassigned';

$route['closeData'] = 'BaseController/closeData';




















$route['collection'] = 'Ui_Controller/collection';
$route['Cat_Product'] = 'Ui_Controller/Cat_Product';
// $route['Single_Product'] = 'Ui_Controller/Single_Product';
// $route['Single_Product/(:num)'] = 'Ui_Controller/Single_Product/$1';
$route['Single_Product/(:num)/(:num)'] = 'Ui_Controller/Single_Product/$1/$2';

$route['Product_variant/(:num)'] = 'Ui_Controller/Product_variant/$1';


$route['service_detail/(:num)'] = 'Ui_Controller/service_detail/$1';

$route['blogs'] = 'Ui_Controller/blogs';
$route['blog_detail/(:num)'] = 'Ui_Controller/blog_detail/$1';

$route['about'] = 'Ui_Controller/about';
$route['slider_detail/(:num)'] = 'Ui_Controller/slider_detail/$1';

$route['gallery'] = 'Ui_Controller/gallery';
$route['membership'] = 'Ui_Controller/membership';

$route['contact'] = 'Ui_Controller/contact'; 
$route['templete'] = 'Ui_Controller/templete'; 


$route['faq'] = 'Ui_Controller/faq'; 
$route['features'] = 'Ui_Controller/features'; 
$route['team'] = 'Ui_Controller/team'; 
$route['testimonials'] = 'Ui_Controller/testimonials'; 
$route['error_page'] = 'Ui_Controller/error_page'; 

// $route['security'] = 'Ui_Controller/security';
$route['privacy-policy'] = 'Ui_Controller/privacyPolicy';
$route['terms_of_service'] = 'Ui_Controller/termsServices';
// $route['404_override'] = '';
$route['404_override'] = 'ErrorController/error_404';

$route['contactForm'] = 'Ui_Controller/saveContact';

$route['translate_uri_dashes'] = false;

 $route['checkOut'] = 'Ui_Controller/check_Out';
 
 $route['success'] = 'CartController/success';
$route['failed'] = 'CartController/failed';

$route['refund_policy'] = 'Ui_Controller/refund_policy';


$route['selfhosted'] = 'Ui_Controller/selfhosted';
$route['cloudhosted'] = 'Ui_Controller/cloudhosted';
$route['professionalservice'] = 'Ui_Controller/professionalservice';
$route['hostingservice'] = 'Ui_Controller/hostingservice';
$route['commercialsupport'] = 'Ui_Controller/commercialsupport';
$route['communityforum'] = 'Ui_Controller/communityforum';





// it routes
$route['GetStarted'] = 'BaseController/GetStarted';
$route['Queues'] = 'BaseController/Queues';







