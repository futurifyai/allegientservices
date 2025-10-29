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
$route['default_controller'] = 'BaseController';
$route['index'] = 'BaseController/index';
$route['customers'] = 'BaseController/customers';

$route['microsoft-Office365'] = 'BaseController/sco';
$route['thank-page'] = 'AdminController/thank_page';

$route['about'] = 'BaseController/about';
$route['adobe'] = 'BaseController/adobe';
$route['apply-for-job'] = 'BaseController/applyforjob';
$route['appointment'] = 'BaseController/appointment';
$route['audiovisual'] = 'BaseController/audiovisual';
$route['autocad'] = 'BaseController/autocad';
$route['azure-cloud'] = 'BaseController/azurecloud';
$route['services'] = 'BaseController/services';
$route['backup-application'] = 'BaseController/backupapplication';
$route['brand-identity'] = 'BaseController/brandidentity';
$route['business-intelligence'] = 'BaseController/businessintelligence';
$route['cloud-services'] = 'BaseController/cloudservices';
$route['communication-collaboration'] = 'BaseController/communicationcollaboration';
$route['contact'] = 'BaseController/contact';
$route['cyber-security-integrator-consulting'] = 'BaseController/cybersecurityintegratorconsulting';
$route['data-center-transformation'] = 'BaseController/datacentertransformation';
$route['digital-workplace'] = 'BaseController/digitalworkplace';
$route['easeus-backup-solution'] = 'BaseController/easeusbackupsolution';
$route['faq'] = 'BaseController/faq';
$route['hybrid-cloud'] = 'BaseController/hybridcloud';
$route['life-at-alligient'] = 'BaseController/lifeatalligient';
$route['microsoft365'] = 'BaseController/microsoft365';
$route['mobility'] = 'BaseController/mobility';
$route['network-transformation'] = 'BaseController/networktransformation';
$route['pricing'] = 'BaseController/pricing';
$route['retrospact-backup-solution'] = 'BaseController/retrospactbackupsolution';
$route['security'] = 'BaseController/security';
$route['service'] = 'BaseController/service';
$route['seo-optimization'] = 'BaseController/seooptimization';
$route['virtual-desktop-infrastructure'] = 'BaseController/virtualdesktopinfrastructure';
$route['privacy-policy'] = 'BaseController/privacyPolicy';
$route['Refund'] = 'BaseController/Refund';
// admin controllers AdminController
// $route['admins'] = 'AdminController/index';
$route['admin'] = 'LoginController/index';
$route['users'] = 'LoginController/userlogin';
$route['logout'] = 'LoginController/logout'; 
// customers add
$route['customer'] = 'AdminController/save_customer'; 
$route['fetch-cust'] = 'AdminController/fetch_customer'; 
$route['delete-cust'] = 'AdminController/delete_customer'; 
$route['fetch-customer'] = 'AdminController/fetch_update';
$route['update-customer'] = 'AdminController/customer_update';

$route['saveContact'] = 'AdminController/save_Contact';

$route['404_override'] = '';
$route['translate_uri_dashes'] = false;