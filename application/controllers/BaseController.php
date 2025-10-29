<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BaseController extends CI_Controller
{
     public function __construct()
	{
		parent::__construct();
		$this->load->model('Admin_model');
	}
	
    public function index()
    {
        $data['title'] = 'Allegient Unified Technology - Complete IT Infrastructure Services';
        $data['keywords'] = 'best IT companies, Delhi, India, Allegient, Unified Technology, IT infrastructure services, advanced solutions, consulting services';
        $data['description'] = 'Allegient Unified Technology is a leading IT infrastructure services company providing advanced solutions and consulting services.';
        $data['canonical'] = 'https://www.allegientservices.com';
        $data['menu'] = '';
        $data['customer'] = $this->Admin_model->fetchdata();

        $this->load->view('pages/index', $data);
    }
    // Start Customers
     public function customers()
    {
        // print_r('custmers');die;
        $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
        $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
        $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/customers';
        $data['menu'] = '';
        $data['customer'] = $this->Admin_model->fetchdata();
        $this->load->view('pages/customer', $data);
    }
    
    public function sco()
    {
        // print_r('custmers');die;
        $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
        $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
        $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/customers';
        $data['menu'] = '';
        $data['customer'] = $this->Admin_model->fetchdata();
        $this->load->view('pages/sco', $data);
    }
    
    
    
    
    //  public function sco_save() {
       
    //     // Set form validation rules
    //     $this->form_validation->set_rules('fname', 'First Name', 'required');
    //     // $this->form_validation->set_rules('lname', 'Last Name', 'required');
    //     $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    //     $this->form_validation->set_rules('phone', 'Phone', 'required|regex_match[/^\+?[1-9]\d{1,14}$/]');
    //     $this->form_validation->set_rules('cname', 'Company Name', 'required');
    
    //     if ($this->form_validation->run() == FALSE) {
    //           print_r('test1');die;
    //         $this->load->view('pages/sco');
    //     } else {
    //          print_r('test2');die;
    //         $fname = $this->input->post('fname');
    //         $lname = $this->input->post('lname');
    //         $email = $this->input->post('email');
    //         $phone = $this->input->post('phone');
    //         $cname = $this->input->post('cname');
    //         $country = $this->input->post('country');
    //         // print_r($description);die;

    
    //             $data = array(
    //                 'fname' => $fname,
    //                 'lname' => $lname,
    //                 'email' => $email,
    //                 'phone' => $phone,
    //                 'country' => $country,
    //                 'message' => $cname
    //             );

    //             print_r($data);die;
    //             $this->Admin_model->customer_save($data);
    
    //             echo json_encode(['success' => true, 'message' => 'Data Send successfully', 'msg' => 'Customer Failed']);
            
    //     }
    // }
    
    
    
    public function about()
    {
        $data['title'] = 'About Allegient Unified Technology - IT Infrastructure Solutions and Services';
        $data['keywords'] = 'Allegient Unified Technology, IT infrastructure solutions, services, consulting';
        $data['description'] = 'Learn about Allegient Unified Technology, a top IT infrastructure services and consulting company providing innovative solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/about';
        $data['menu'] = '';

        $this->load->view('pages/about', $data);
    }

    public function adobe()
    {
        $data['title'] = 'Adobe Solutions - Allegient Unified Technology';
        $data['keywords'] = 'Adobe solutions, digital marketing, creative cloud, document management';
        $data['description'] = 'Explore Adobe solutions offered by Allegient Unified Technology for digital marketing, creative cloud, and document management.';
        $data['canonical'] = 'https://www.allegientservices.com/adobe';
        $data['menu'] = '';

        $this->load->view('pages/adobe', $data);
    }

    public function applyforjob()
    {
        $data['title'] = 'Apply for a Job - Allegient Unified Technology Careers';
        $data['keywords'] = 'job application, careers, job opportunities, Allegient Unified Technology jobs';
        $data['description'] = 'Apply for a job at Allegient Unified Technology and explore exciting career opportunities in the IT industry.';
        $data['canonical'] = 'https://www.allegientservices.com/apply-for-job';
        $data['menu'] = '';

        $this->load->view('pages/apply-for-job', $data);
    }

    public function appointment()
    {
        $data['title'] = 'Schedule an Appointment - Allegient Unified Technology';
        $data['keywords'] = 'appointment scheduling, consultation, Allegient Unified Technology services';
        $data['description'] = 'Schedule an appointment with Allegient Unified Technology for expert consultation and IT infrastructure services.';
        $data['canonical'] = 'https://www.allegientservices.com/appointment';
        $data['menu'] = '';

        $this->load->view('pages/appointment', $data);
    }

    public function audiovisual()
    {
        $data['title'] = 'Audio Visual Solutions - Allegient Unified Technology';
        $data['keywords'] = 'audio visual solutions, conferencing, collaboration, AV equipment';
        $data['description'] = 'Explore audio visual solutions offered by Allegient Unified Technology for conferencing, collaboration, and AV equipment.';
        $data['canonical'] = 'https://www.allegientservices.com/audio-visual';
        $data['menu'] = '';

        $this->load->view('pages/audio-visual', $data);
    }

    public function autocad()
    {
        $data['title'] = 'AutoCAD Solutions - Allegient Unified Technology';
        $data['keywords'] = 'AutoCAD solutions, drafting, design, engineering';
        $data['description'] = 'Discover AutoCAD solutions provided by Allegient Unified Technology for drafting, design, and engineering purposes.';
        $data['canonical'] = 'https://www.allegientservices.com/autocad';
        $data['menu'] = '';

        $this->load->view('pages/autocad', $data);
    }

    public function azurecloud()
    {
        $data['title'] = 'Azure Cloud Services - Allegient Unified Technology';
        $data['keywords'] = 'Azure cloud services, cloud computing, infrastructure as a service, IaaS';
        $data['description'] = 'Explore Azure cloud services provided by Allegient Unified Technology for cloud computing and infrastructure as a service (IaaS).';
        $data['canonical'] = 'https://www.allegientservices.com/azure-cloud';
        $data['menu'] = '';

        $this->load->view('pages/azure-cloud', $data);
    }

    public function backupapplication()
    {
        $data['title'] = 'Backup Application Solutions - Allegient Unified Technology';
        $data['keywords'] = 'backup application, data protection, disaster recovery, backup solutions';
        $data['description'] = 'Discover backup application solutions offered by Allegient Unified Technology for data protection, disaster recovery, and backup solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/backup-application';
        $data['menu'] = '';

        $this->load->view('pages/backup-application', $data);
    }

    public function brandidentity()
    {
        $data['title'] = 'Brand Identity Solutions - Allegient Unified Technology';
        $data['keywords'] = 'brand identity solutions, branding, logo design, corporate identity';
        $data['description'] = 'Explore brand identity solutions provided by Allegient Unified Technology for branding, logo design, and corporate identity.';
        $data['canonical'] = 'https://www.allegientservices.com/brand-identity';
        $data['menu'] = '';

        $this->load->view('pages/brand-identity', $data);
    }

    public function businessintelligence()
    {
        $data['title'] = 'Business Intelligence Solutions - Allegient Unified Technology';
        $data['keywords'] = 'business intelligence solutions, data analytics, reporting, data visualization';
        $data['description'] = 'Discover business intelligence solutions offered by Allegient Unified Technology for data analytics, reporting, and data visualization.';
        $data['canonical'] = 'https://www.allegientservices.com/business-intelligence';
        $data['menu'] = '';

        $this->load->view('pages/business-intelligence', $data);
    }

    public function cloudservices()
    {
        $data['title'] = 'Cloud Services - Allegient Unified Technology';
        $data['keywords'] = 'cloud services, cloud computing, cloud migration, cloud solutions';
        $data['description'] = 'Explore cloud services provided by Allegient Unified Technology for cloud computing, cloud migration, and cloud solutions.';
        $data['canonical'] = 'https://www.allegientservices.com/cloud-services';
        $data['menu'] = '';

        $this->load->view('pages/cloud-services', $data);
    }

    public function communicationcollaboration()
    {
        $data['title'] = 'Communication and Collaboration Solutions - Allegient Unified Technology';
        $data['keywords'] = 'communication solutions, collaboration tools, unified communications, video conferencing';
        $data['description'] = 'Explore communication and collaboration solutions provided by Allegient Unified Technology, including unified communications and video conferencing tools.';
        $data['canonical'] = 'https://www.allegientservices.com/communication-collaboration';
        $data['menu'] = '';

        $this->load->view('pages/communication-collaboration', $data);
    }

    public function contact()
    {
        $data['title'] = 'Contact Us - Allegient Unified Technology';
        $data['keywords'] = 'contact Allegient, get in touch, customer support, inquiries';
        $data['description'] = 'Contact Allegient Unified Technology for any inquiries, customer support, or to get in touch with our team.';
        $data['canonical'] = 'https://www.allegientservices.com/contact';
        $data['menu'] = '';

        $this->load->view('pages/contact', $data);
    }

    public function cybersecurityintegratorconsulting()
    {
        $data['title'] = 'Cybersecurity Integrator Consulting - Allegient Unified Technology';
        $data['keywords'] = 'cybersecurity consulting, IT security, network security, data protection';
        $data['description'] = 'Explore cybersecurity integrator consulting services provided by Allegient Unified Technology for IT security, network security, and data protection.';
        $data['canonical'] = 'https://www.allegientservices.com/cyber-security-integrator-consulting';
        $data['menu'] = '';

        $this->load->view('pages/cyber-security-integrator-consulting', $data);
    }

    public function datacentertransformation()
    {
        $data['title'] = 'Data Center Transformation - Allegient Unified Technology';
        $data['keywords'] = 'data center transformation, modernization, infrastructure optimization, cloud migration';
        $data['description'] = 'Discover data center transformation services offered by Allegient Unified Technology for modernizing infrastructure, optimizing resources, and facilitating cloud migration.';
        $data['canonical'] = 'https://www.allegientservices.com/data-center-transformation';
        $data['menu'] = '';

        $this->load->view('pages/data-center-transformation', $data);
    }

    public function digitalworkplace()
    {
        $data['title'] = 'Digital Workplace Solutions - Allegient Unified Technology';
        $data['keywords'] = 'digital workplace, remote work solutions, collaboration tools, productivity';
        $data['description'] = 'Explore digital workplace solutions provided by Allegient Unified Technology for enabling remote work, enhancing collaboration, and improving productivity.';
        $data['canonical'] = 'https://www.allegientservices.com/digital-workplace';
        $data['menu'] = '';

        $this->load->view('pages/digital-workplace', $data);
    }

    public function easeusbackupsolution()
    {
        $data['title'] = 'EaseUS Backup Solution - Allegient Unified Technology';
        $data['keywords'] = 'EaseUS backup, data backup software, disaster recovery, data protection';
        $data['description'] = 'Discover the EaseUS backup solution offered by Allegient Unified Technology for data backup, disaster recovery, and data protection.';
        $data['canonical'] = 'https://www.allegientservices.com/easeus-backup-solution';
        $data['menu'] = '';

        $this->load->view('pages/easeus-backup-solution', $data);
    }

    public function faq()
    {
        $data['title'] = 'Frequently Asked Questions - Allegient Unified Technology';
        $data['keywords'] = 'FAQ, common questions, customer inquiries, help center';
        $data['description'] = 'Find answers to frequently asked questions (FAQ) about Allegient Unified Technology and our services.';
        $data['canonical'] = 'https://www.allegientservices.com/faq';
        $data['menu'] = '';

        $this->load->view('pages/faq', $data);
    }

    public function hybridcloud()
    {
        $data['title'] = 'Hybrid Cloud Solutions - Allegient Unified Technology';
        $data['keywords'] = 'hybrid cloud, cloud integration, on-premises, public cloud';
        $data['description'] = 'Explore hybrid cloud solutions provided by Allegient Unified Technology for seamless integration between on-premises infrastructure and public cloud services.';
        $data['canonical'] = 'https://www.allegientservices.com/hybrid-cloud';
        $data['menu'] = '';

        $this->load->view('pages/hybrid-cloud', $data);
    }

    public function lifeatalligient()
    {
        $data['title'] = 'Life at Allegient - Allegient Unified Technology';
        $data['keywords'] = 'careers at Allegient, job opportunities, company culture, work-life balance';
        $data['description'] = 'Discover life at Allegient Unified Technology, explore job opportunities, and learn about our company culture and commitment to work-life balance.';
        $data['canonical'] = 'https://www.allegientservices.com/life-at-alligient';
        $data['menu'] = '';

        $this->load->view('pages/life-at-alligient', $data);
    }

    public function microsoft365()
    {
        $data['title'] = 'Microsoft 365 Solutions - Allegient Unified Technology';
        $data['keywords'] = 'Microsoft 365, Office 365, productivity suite, cloud-based applications';
        $data['description'] = 'Explore Microsoft 365 solutions offered by Allegient Unified Technology, including cloud-based productivity applications and collaboration tools.';
        $data['canonical'] = 'https://www.allegientservices.com/microsoft365';
        $data['menu'] = '';

        $this->load->view('pages/microsoft365', $data);
    }

    public function mobility()
    {
        $data['title'] = 'Mobility Solutions - Allegient Unified Technology';
        $data['keywords'] = 'mobility services, mobile applications, workforce mobility, enterprise mobility';
        $data['description'] = 'Discover mobility solutions provided by Allegient Unified Technology for enabling workforce mobility and developing mobile applications.';
        $data['canonical'] = 'https://www.allegientservices.com/mobility';
        $data['menu'] = '';

        $this->load->view('pages/mobility', $data);
    }

    public function networktransformation()
    {
        $data['title'] = 'Network Transformation - Allegient Unified Technology';
        $data['keywords'] = 'network transformation, network modernization, SD-WAN, network optimization';
        $data['description'] = 'Explore network transformation services offered by Allegient Unified Technology for modernizing networks, implementing SD-WAN, and optimizing network performance.';
        $data['canonical'] = 'https://www.allegientservices.com/network-transformation';
        $data['menu'] = '';

        $this->load->view('pages/network-transformation', $data);
    }

    public function pricing()
    {
        $data['title'] = 'Pricing - Allegient Unified Technology';
        $data['keywords'] = 'pricing, cost, services pricing';
        $data['description'] = 'Check out the pricing details for services provided by Allegient Unified Technology.';
        $data['canonical'] = 'https://www.allegientservices.com/pricing';
        $data['menu'] = '';

        $this->load->view('pages/pricing', $data);
    }

    public function retrospactbackupsolution()
    {
        $data['title'] = 'Retrospact Backup Solution - Allegient Unified Technology';
        $data['keywords'] = 'retrospact backup solution, data backup, backup software';
        $data['description'] = 'Learn about the Retrospact Backup Solution offered by Allegient Unified Technology for reliable data backup and recovery.';
        $data['canonical'] = 'https://www.allegientservices.com/retrospact-backup-solution';
        $data['menu'] = '';

        $this->load->view('pages/retrospact-backup-solution', $data);
    }

    public function security()
    {
        $data['title'] = 'Security - Allegient Unified Technology';
        $data['keywords'] = 'security, cybersecurity, data protection';
        $data['description'] = 'Discover the comprehensive security solutions provided by Allegient Unified Technology for safeguarding your valuable data.';
        $data['canonical'] = 'https://www.allegientservices.com/security';
        $data['menu'] = '';

        $this->load->view('pages/security', $data);
    }

    public function seooptimization()
    {
        $data['title'] = 'SEO Optimization - Allegient Unified Technology';
        $data['keywords'] = 'SEO optimization, search engine optimization, website ranking';
        $data['description'] = 'Enhance your websites visibility and ranking with the SEO optimization services offered by Allegient Unified Technology.';
        $data['canonical'] = 'https://www.allegientservices.com/seo-optimization';
        $data['menu'] = '';

        $this->load->view('pages/seo-optimization', $data);
    }
    public function privacyPolicy()
    {
        $data['title'] = 'privacy-policy - Allegient Unified Technology';
        $data['keywords'] = 'privacy-policy, search engine optimization, website ranking';
        $data['description'] = 'Enhance your websites visibility and ranking with the SEO optimization services offered by Allegient Unified Technology.';
        $data['canonical'] = 'https://www.allegientservices.com/privacy-policy';
        $data['menu'] = '';

        $this->load->view('pages/privacy-policy', $data);
    }

public function service()
{
    // Define metadata for SEO
    $data['title'] = 'Services - Allegient Unified Technology';
    $data['keywords'] = 'SEO optimization, search engine optimization, website ranking, technology services, IT solutions, business services';
    $data['description'] = 'Explore the wide range of services provided by Allegient Unified Technology to meet your business technology needs.';
    $data['canonical'] = 'https://www.allegientservices.com/service';

    // Other data for your view
    $data['menu'] = '';

    // Load and render the view
    $this->load->view('pages/service', $data);
}

    public function virtualdesktopinfrastructure()
    {
        $data['title'] = 'Virtual Desktop Infrastructure - Allegient Unified Technology';
        $data['keywords'] = 'virtual desktop infrastructure, VDI, desktop virtualization';
        $data['description'] = 'Learn about Virtual Desktop Infrastructure (VDI) solutions offered by Allegient Unified Technology for efficient desktop virtualization.';
        $data['canonical'] = 'https://www.allegientservices.com/virtual-desktop-infrastructure';
        $data['menu'] = '';

        $this->load->view('pages/virtual-desktop-infrastructure', $data);
    }
    
      public function Refund()
    {
        $data['title'] = 'Refund and Cancellation - Allegient Unified Technology';
        $data['keywords'] = 'Refund and Cancellation, search engine optimization, website ranking';
        $data['description'] = 'Enhance your websites visibility and ranking with the SEO optimization services offered by Allegient Unified Technology.';
        $data['canonical'] = 'https://www.allegientservices.com/Refund';
        $data['menu'] = '';
 
        $this->load->view('pages/Refund', $data);
    }
}

