<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
      ?>
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/header.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
   <style>
    .margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  }
  .bottom-growth-tabs .bottom-tab-links.active {
            background-color: #0155AD;
            color: white !important;
        }
        .nav-tabs .nav-link {
            color:#333 !important;
        }
   </style>
    <section class="margin-top overflow-hidden " style="background: url('<?php echo base_url('');?>theme-file/assets/inner-bg-img.png'); background-color: blue;">
        <div class=" container-fluid d-flex justify-content-center align-items-center position-relative p-5" >
            <div class="container-fluid  d-flex justify-content-center align-items-center flex-column"> 
                <!-- Cards positioned inside image -->
                <div class="row d-flex justify-content-center align-items-center">
                    <div class="col-lg-6 ">
                        <div class="card border-0 bg-transparent">
                            <div class="card-body">
                                <h5 class="card-title">AI Solutions for Business</h5>
                                <p class="card-text fs-2 fw-semibold">Accelerate Your Business Growth with Clicknbuy AI Solutions</p>
                            </div>
                            <ul class="list-group list-group-flush bg-transparent">
                                <li class="list-group-item border-0 bg-transparent text-dark"><i class="fa-solid fa-check" style="color: #74C0FC;"></i> Improved Communication and Collaboration</li>
                                <li class="list-group-item border-0 bg-transparent text-dark"><i class="fa-solid fa-check" style="color: #74C0FC;"></i> Optimized Workflow and Task Automation</li>
                                <li class="list-group-item border-0 bg-transparent text-dark"><i class="fa-solid fa-check" style="color: #74C0FC;"></i> Boosting Creativity and Innovation</li>
                                <li class="list-group-item border-0 bg-transparent text-dark"><i class="fa-solid fa-check" style="color: #74C0FC;"></i> Advanced-Data Analysis and Reporting</li>
                            </ul>
                            <div class="card-body">
                                <a href="#" class="card-link btn btn-primary rounded-0">Explore AI Solutions</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <img src="<?php echo base_url('');?>theme-file/assets/ai-services-head.svg" alt="Ai Service" class="w-100" title="Ai Service" loading="lazy">
                    </div>
                </div>
        
               
                
            </div>
        </div>
    </section>
    
 
 
    
    <section class="business-growth mt-5">
    <div class="container">
        <div class="top-business-growth text-center">
            <h3>Powerful AI Solutions for Business Growth</h3>
            <p>Our handpicked selection includes top AI services from industry giants such as Microsoft, Amazon, Acronis, and others, each made to help you get more work done, faster.</p>
        </div>

        <!-- Accordion for smaller screens (up to `md`) -->
        <div class="accordion d-md-none" id="accordionAI">
            <!-- Microsoft AI Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingHome">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHome" aria-expanded="true" aria-controls="collapseHome">
                        Microsoft AI
                    </button>
                </h2>
                <div id="collapseHome" class="accordion-collapse collapse show" aria-labelledby="headingHome" data-bs-parent="#accordionAI">
                    <div class="accordion-body">
                        <div class="container d-flex flex-column mt-2 gap-3">
                            <h5 class="text-center mb-5 mt-3">Boost your productivity, spark creativity, and stay in touch with everything important in your life.</h5>
                            <div class="row microsoft-ai">
                                <!-- Add Microsoft AI Services -->
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;">
                                        <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image" class="w-100" loading="lazy" title="ram">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Microsoft Copilot for Service</h5>
                                        A tool that uses AI to help customer service agents give better support. It quickly gives agents information and answers, making it easier to handle customer questions.
                                    </div>
                                </div>
                                <!-- Add other Microsoft AI services... -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Amazon AI Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingProfile">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseProfile" aria-expanded="false" aria-controls="collapseProfile">
                        Amazon AI
                    </button>
                </h2>
                <div id="collapseProfile" class="accordion-collapse collapse" aria-labelledby="headingProfile" data-bs-parent="#accordionAI">
                    <div class="accordion-body">
                        <div class="container d-flex flex-column mt-2">
                            <h5 class="text-center mb-5 mt-3">AWS's pre-trained AI services are like a magic wand, adding instant smarts to your applications and workflows.</h5>
                            <div class="row microsoft-ai">
                                <!-- Add Amazon AI Services -->
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;">
                                        <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image" class="w-100" loading="lazy" title="ram">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Computer Vision Services</h5>
                                        A trio of computer vision services: Amazon Rekognition for detailed image and video analysis, AWS Lookout for Vision for industrial image anomaly detection, and AWS Panorama to enhance on-premises cameras with AI vision capabilities.
                                    </div>
                                </div>
                                <!-- Add other Amazon AI services... -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acronis for AI Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingContact">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseContact" aria-expanded="false" aria-controls="collapseContact">
                        Acronis for AI
                    </button>
                </h2>
                <div id="collapseContact" class="accordion-collapse collapse" aria-labelledby="headingContact" data-bs-parent="#accordionAI">
                    <div class="accordion-body">
                        <div class="container d-flex flex-column mt-2">
                            <h5 class="text-center mb-5 mt-3">Experience the future of cyber protection with Acronis' AI-driven, comprehensive, and proactive security for your digital world.</h5>
                            <div class="row microsoft-ai">
                                <!-- Add Acronis for AI Services -->
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;">
                                        <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image" class="w-100" loading="lazy" title="ram">
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">AI-Based Cybersecurity Enhancement</h5>
                                        Innovative AI capabilities to proactively identify and neutralize potential cyber threats, including protection against ransomware attacks.
                                    </div>
                                </div>
                                <!-- Add other Acronis AI services... -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- GPU for AI Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingAbout">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAbout" aria-expanded="false" aria-controls="collapseAbout">
                        GPU for AI
                    </button>
                </h2>
                <div id="collapseAbout" class="accordion-collapse collapse" aria-labelledby="headingAbout" data-bs-parent="#accordionAI">
                    <div class="accordion-body">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-8 d-flex flex-column justify-content-center">
                                    <p class="fs-5">Step into the future with NVIDIA Cloud GPUs – where your AI and deep learning projects come to life with ease and power! Contact us to learn more about NVIDIA Cloud GPU services and how they can benefit your projects.</p>
                                    <div class="btn btn-primary rounded-0 w-25">Contact us</div>
                                </div>
                                <div class="col-lg-4">
                                    <img src="<?php echo base_url('');?>theme-file/assets/ai-cloud-img.png" alt="NVIDIA Cloud GPU" loading="lazy" title="NVIDIA Cloud"> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Akamai for AI Accordion -->
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingServices">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseServices" aria-expanded="false" aria-controls="collapseServices">
                        Akamai for AI
                    </button>
                </h2>
                <div id="collapseServices" class="accordion-collapse collapse" aria-labelledby="headingServices" data-bs-parent="#accordionAI">
                    <div class="accordion-body">
                        <div class="container">
                            <div class="row mt-2">
                                <div class="col-lg-8 d-flex flex-column justify-content-center">
                                    <p class="fs-5">Explore AI-driven security and performance with Akamai Connected Cloud. Use its machine learning expertise for robust web, API, and user account protection. Contact us to learn more about Akamai AI services and how they can benefit you.</p>
                                    <div class="btn btn-primary rounded-0 w-25">Contact us</div>
                                </div>
                                <div class="col-lg-4 text-center">
                                    <img src="<?php echo base_url('');?>theme-file/assets/aiAkamai-cloud.png" alt="Akamai AI" class="w-75" loading="lazy"  title="Akamai">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab navigation for larger screens (md and above) -->
        <ul class="nav nav-tabs w-100 d-none d-md-flex justify-content-between bottom-growth-tabs" id="myTab" role="tablist">
            <li class="nav-item text-center fs-4" role="presentation" style="width:20%; background: #D8EBFF !important;">
                <a class="nav-link bottom-tab-links active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Microsoft AI</a>
            </li>
            <li class="nav-item text-center fs-4" role="presentation"  style="width:20%; background: #D8EBFF !important;">
                <a class="nav-link bottom-tab-links" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false">Amazon AI</a>
            </li>
            <li class="nav-item text-center fs-4" role="presentation"  style="width:20%; background: #D8EBFF !important;">
                <a class="nav-link bottom-tab-links" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">Acronis for AI</a>
            </li>
            <li class="nav-item text-center fs-4" role="presentation"  style="width:20%; background: #D8EBFF !important;">
                <a class="nav-link bottom-tab-links" id="about-tab" data-bs-toggle="tab" href="#about" role="tab" aria-controls="about" aria-selected="false">GPU for AI</a>
            </li>
            <li class="nav-item text-center fs-4" role="presentation"  style="width:20%; background: #D8EBFF !important;">
                <a class="nav-link bottom-tab-links" id="services-tab" data-bs-toggle="tab" href="#services" role="tab" aria-controls="services" aria-selected="false">Akamai for AI</a>
            </li>
        </ul>

        <!-- Tab content for larger screens -->
        <div class="tab-content d-none d-md-block  " id="myTabContent">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                      <div class="container d-flex flex-column mt-2 gap-3">
                        <h5 class="text-center mb-5 mt-3">Boost your productivity, spark creativity, and stay in touch with everything important in your life.</h5>

                        <div class="row microsoft-ai">
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image path" class="w-100" loading="lazy" title="ram"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Microsoft Copilot for Service</h5>
                                    A tool that uses AI to help customer service agents give better support. It quickly gives agents information and answers, making it easier to handle customer questions.
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/control-panel.svg" alt="image path" class="w-100" loading="lazy" title="control Panel"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Microsoft Copilot for Azure</h5>
                                    Offers personalized solutions for your cloud and edge operations with an AI assistant. It helps manage your environment effectively and intuitively, right from the Azure platform.
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/Instant.svg" alt="image path" class="w-100" loading="lazy" title="Instant"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Azure AI Studio:</h5>
                                    Azure AI Studio provides advanced models and a flexible platform for creating and customizing AI solutions. It is designed to help users easily develop AI applications and streamlines the process from concept to deployment.
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/core-security.svg" alt="image path" class="w-100" loading="lazy" title="Core Security"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Copilot for Microsoft 365</h5>
                                    An AI assistant that integrates with Microsoft 365 apps to enhance productivity and creativity. It helps with tasks like summarizing emails, creating presentations, and analyzing data.
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/ddos-protection.svg" alt="image path" class="w-100" loading="lazy" title="Protection"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Microsoft Copilot for Security</h5>
                                    AI-driven cybersecurity tool helps security teams quickly respond to threats and manage risks. It integrates with various Microsoft security products to provide AI-powered guidance and insights.
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                    <img src="<?php echo base_url('');?>theme-file/assets/remote-dark.svg" alt="image path" class="w-100" loading="lazy" title="remote dark"> <!-- Make image responsive -->
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-semibold">Copilot in Power Automate</h5>
                                    Using AI and low-code solutions, it allows for easy automation of tasks, improving productivity and focusing on key activities.
                                </div>
                            </div>
                           
                            
                         
                        </div>
                        
                      </div>
                    </div>


                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                        <div class="container d-flex flex-column mt-2 ">
                            <h5 class="text-center mb-5 mt-3">AWS's pre-trained AI services are like a magic wand, adding instant smarts to your applications and workflows.</h5>
    
                            <div class="row microsoft-ai">
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image path" class="w-100" loading="lazy" title="ram"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Computer Vision Services</h5>
                                        A trio of computer vision services are great for your diverse visual data processing needs: Amazon Rekognition for detailed image and video analysis, AWS Lookout for Vision for industrial image anomaly detection, and AWS Panorama to enhance on-premises cameras with AI vision capabilities.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/control-panel.svg" alt="image path" class="w-100" loading="lazy" title="Control panel"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Automated Data Extraction and Analysis</h5>
                                        Powerful AI services for data handling: Amazon Textract for fast extraction of text and data from documents, Amazon Comprehend for gaining insights, and Amazon A2I for adding humans to the review process of sensitive data.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/Instant.svg" alt="image path" class="w-100" loading="lazy" title="Instant"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">AI Language</h5>
                                        Amazon's Language AI suite includes Amazon Lex for building chatbots and virtual agents to enhance customer service, Amazon Transcribe for adding automatic speech recognition to applications, and Amazon Polly for converting text into lifelike speech.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/core-security.svg" alt="image path" class="w-100" loading="lazy" title="Core Security"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Business Metrics</h5>
                                        Amazon's business analytics tools, such as Amazon Forecast, Fraud Detector and Metrics, provide powerful solutions for forecasting, fraud detection, and anomaly identification to help businesses make informed decisions.

                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/ddos-protection.svg" alt="image path" class="w-100" loading="lazy" title="protection"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Code DevOps</h5>
                                        Various tools for optimizing coding and DevOps processes: Amazon DevOps Guru for enhancing application availability and operational performance, Amazon CodeGuru Reviewer for automated code reviews to detect bugs and vulnerabilities, and Amazon CodeGuru Profiler for eliminating inefficient code and reducing compute costs.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/remote-dark.svg" alt="image path" class="w-100" loading="lazy" title="Remote Dark"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Healthcare AI</h5>
                                        Amazon HealthLake and Amazon Comprehend Medical enhance healthcare providers' ability to access and understand patient data.
                                    </div>
                                </div>
                               
                                
                             
                            </div>
                            
                          </div>
                    </div>
                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                        <div class="container d-flex flex-column mt-2 gap-3">
                            <h5 class="text-center mb-5 mt-3">Experience the future of cyber protection with Acronis' AI-driven, comprehensive, and proactive security for your digital world.</h5>
    
                            <div class="row microsoft-ai">
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image path" class="w-100" loading="lazy" title="ram"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">AI-Based Cybersecurity Enhancement</h5>
                                        Innovative AI capabilities to proactively identify and neutralize potential cyber threats, including protection against ransomware attacks.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/control-panel.svg" alt="image path" class="w-100" loading="lazy" title="Control Panel"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Identity Protection</h5>
                                        Powered by Iris Identity Protection, this service uses AI to safeguard personal and financial information from cyber threats and identity theft.
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                                    <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                                        <img src="<?php echo base_url('');?>theme-file/assets/Instant.svg" alt="image path" class="w-100" loading="lazy" title="Instant"> <!-- Make image responsive -->
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h5 class="fw-semibold">Cyber Insurance</h5>
                                      It uses AI elements to evaluate risks and provide financial coverage in the event of cyber incidents.
                                    </div>
                                </div>
                         
                               
                                
                             
                            </div>
                            
                          </div>
                    </div>
                    <div class="tab-pane fade" id="about" role="tabpanel" aria-labelledby="about-tab">
                       <div class="container">
                        <div class="row">
                            <div class="col-lg-8 d-flex flex-column justify-content-center">
                                <p class="fs-5">Step into the future with NVIDIA Cloud GPUs – where your AI and deep learning projects come to life with ease and power! Contact us to learn more about NVIDIA Cloud GPU services and how they can benefit your projects.</p>
                                <div class="btn btn-primary rounded-0 w-25 ">Contact us</div>
                            </div>
                            <div class="col-lg-4">
                                <img src="<?php echo base_url('');?>theme-file/assets/ai-cloud-img.png" alt="ai cloud" loading="lazy" title="Ai Cloud">
                            </div>
                        </div>
                       </div>
                    </div>
                    <div class="tab-pane fade" id="services" role="tabpanel" aria-labelledby="services-tab">
                        <div class="container">
                            <div class="row mt-2">
                                <div class="col-lg-8 d-flex flex-column justify-content-center">
                                    <p class="fs-5">Explore AI-driven security and performance with Akamai Connected Cloud. Use its machine learning expertise for robust web, API, and user account protection. Contact us to learn more about Akamai AI services and how they can benefit you.</p>
                                    <div class="btn btn-primary rounded-0 w-25 ">Contact us</div>
                                </div>
                                <div class="col-lg-4 text-center">
                                    <img src="<?php echo base_url('');?>theme-file/assets/aiAkamai-cloud.png" alt="aiAkamai" class="w-75" loading="lazy" title="Akamai">
                                </div>
                            </div>
                           </div>
                    </div>
                </div>
    </div>
</section>

    <section class="ai-partners ">
        <div class="container">
            <div class="row mt-4">
                <div class="col-lg-7">
                    <h4>Our Esteemed AI Partners</h4>
                    <p>Discover our collaborations with industry leaders, each contributing to our commitment to deliver cutting-edge AI solutions.</p>
                </div>
                <div class="col-lg-5">
                    <div class="row d-flex flex-wrap">
                        <div class="col-lg-6 text-center mb-3 px-3 ">
                            <img src="<?php echo base_url('');?>theme-file/assets/microsoft-logo.png" alt="microsoft" class="img-fluid w-50" loading="lazy" title="Microsoft">
                        </div>
                        <div class="col-lg-6 text-center mb-3 px-3">
                            <img src="<?php echo base_url('');?>theme-file/assets/amazonweb-services-new.png" alt="amazonweb" class="img-fluid w-50" loading="lazy" title="Amazonweb">
                        </div>
                        <div class="col-lg-6 text-center mb-3 px-3">
                            <img src="<?php echo base_url('');?>theme-file/assets/akamai-logo.svg" alt="akamai" class="img-fluid w-50" loading="lazy" title="Akamai">
                        </div>
                        <div class="col-lg-6 text-center mb-3 px-3">
                            <img src="<?php echo base_url('');?>theme-file/assets/acronislogo-home.png" alt="acronislogo" class="img-fluid w-50" loading="lazy" title="Acronislogo">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
    
    <section class="transform-business">
        <div class="container-fluid" style="background: #E8F3FF;">
            <div class="container p-5">
                <h4 class="text-center " >Transform Your Business with Artificial Intelligence Services</h4>
                <p  class="text-center mb-5 mt-4">Leverage the transformative power of AI solutions to catalyze growth and secure a future-proof position in your industry.</p>
                <div class="row microsoft-ai">
                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/ram.svg" alt="image path" class="w-100" loading="lazy" title="ram"> <!-- Make image responsive -->
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold">Boosted Efficiency</h5>
                            Watch AI take over routine tasks, gifting you time for big ideas.
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/control-panel.svg" alt="image path" class="w-100" loading="lazy" title="control panel"> <!-- Make image responsive -->
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold">Data-Driven Decisions</h5>
                            Let data-driven AI insights guide your every strategic move.
                        </div>
                    </div>
                    

                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/Instant.svg" alt="image path" class="w-100" loading="lazy" title="Instant"> <!-- Make image responsive -->
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold">Enhanced Security</h5>
                            Get proactive threat detection, risk management, and complete cyberthreat protection.
                        </div>
                    </div>
                  

                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/core-security.svg" alt="image path" class="w-100" loading="lazy" title="security"> <!-- Make image responsive -->
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold">  Better Customer Experience</h5>
                            Experience customer joy with AI's personalized, instant service touch.
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/ddos-protection.svg" alt="image path" class="w-100" loading="lazy" title="protection"> <!-- Make image responsive -->
                        </div>
                       

                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold"> Agile Cloud Management</h5>
                            Embrace the simplicity of managing cloud operations with smart AI tools.
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6 mb-3 d-flex align-items-start">
                        <div class="flex-shrink-0" style="width: 45px;"> <!-- Smaller image container -->
                            <img src="<?php echo base_url('');?>theme-file/assets/remote-dark.svg" alt="image path" class="w-100"> <!-- Make image responsive -->
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="fw-semibold">Accelerated Innovation</h5>
                            Let AI assist you in innovative application and code development.
                        </div>
                    </div>

                  
                    
                 
                </div>
            </div>
        </div>
    </section>
    <section class="data-solution position-relative">
        <div class="bg-light-blue py-5 position-relative" style="background: #0155AD; position: relative;">
            <!-- Add the background image at the bottom left -->
            <!-- <img src="<?php echo base_url('');?>theme-file/assets/lineimg.png" alt="Line Image" class="position-absolute top-100 bottom-0 start-0 w-100" > -->
    
            <div class="container">
                <div class="row justify-content-center align-items-center">
                    <div class="col-12 text-center position-relative z-index-1">
                        <div class="row justify-content-center align-items-center py-3">
                            <div class="col-12">
                                <div class="fs-3 font-weight-bold text-white">Ready to revolutionize your business with AI solutions?</div>
                                <div class="fs-6 text-white pt-4 d-none d-lg-block">Unlock the full potential of AI to optimize your operations, automate intricate tasks, and drive unparalleled efficiency. Begin your transformation now!</div>
    
                                <div class="text-center mt-4">
                                    <a href="#call_back_footer" class="btn btn-light btn-lg me-2 mb-2" data-bs-toggle="modal" data-bs-target="#call_back_footer" onclick="showRequestForm('AI-Services, Akamai AI')">Book a Free Consultation</a>
                                    <a href="#solutions" class="btn btn-light btn-lg mb-2">Explore AI Solutions</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <section class="mt-4">
<div class="container d-flex flex-column justify-content-center" style="min-height: 38vh;">
<div class="container mx-auto" style="position: relative;z-index: 1;">
<p class="text-center text-dark h1">
                Trusted by 500+ Companies
</p>
<div class="mx-auto mt-4 text-center mb-4" style="max-width: 100%; width: 75%; padding-left: 15px; padding-right: 15px; font-size:1.2rem; display: flex; justify-content: center; align-items: center; gap: 15px; font-weight:600; color: #7a7373;">
                More than 10,000+ teams are using Software
</div>
<div class="row justify-content-center mb-4">
<div class="col-xl-10">
<div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4 justify-content-center">
<!-- Using img-fluid for responsive images -->
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".2s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-1.png" class="lazyloaded img-fluid" alt="brand_inner_1" src="https://clicknbuy.ai/theme-file/assets/brand-inner-1.png" loading="lazy" title="Brand Inner">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-2.png" class="lazyloaded img-fluid" alt="brand_inner_2" src="https://clicknbuy.ai/theme-file/assets/brand-inner-2.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".6s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-3.png" class="lazyloaded img-fluid" alt="brand_inner_3" src="https://clicknbuy.ai/theme-file/assets/brand-inner-3.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".8s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-4.png" class="lazyloaded img-fluid" alt="brand_inner_4" src="https://clicknbuy.ai/theme-file/assets/brand-inner-4.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".9s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-5.png" class="lazyloaded img-fluid" alt="brand_inner_5" src="https://clicknbuy.ai/theme-file/assets/brand-inner-5.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-6.png" class="lazyloaded img-fluid" alt="brand_inner_6" src="https://clicknbuy.ai/theme-file/assets/brand-inner-6.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.1s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-7.png" class="lazyloaded img-fluid" alt="brand_inner_7" src="https://clicknbuy.ai/theme-file/assets/brand-inner-7.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.2s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-8.png" class="lazyloaded img-fluid" alt="brand_inner_8" src="https://clicknbuy.ai/theme-file/assets/brand-inner-8.png" loading="lazy" title="Brand Innder">
</div>
</div>
<div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.3s">
<div class="ab-brand-item mb-25 text-center">
<img data-src="https://clicknbuy.ai/theme-file/assets/brand-inner-9.png" class="lazyloaded img-fluid" alt="brand_inner_9" src="https://clicknbuy.ai/theme-file/assets/brand-inner-9.png" loading="lazy" title="Brand Innder">
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>

    

    

    
    
    <section class="faq-solution py-5" style="background-color: #f6f6f6 !important;">
        <div class="container">
            <!-- Section Heading -->
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <h3 class="fs-3 font-weight-bold text-primary mb-4">FAQs</h3>
                </div>
            </div>
    
            <!-- Accordion -->
            <div class="col-12 col-lg-8 mx-auto">
                <div class="accordion" id="faqAccordion">
                    <!-- Accordion Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                What are artificial intelligence services?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Artificial intelligence services refer to various offerings that utilize AI algorithms and models to perform tasks traditionally requiring human intelligence. These services include machine learning, natural language processing, computer vision, and predictive analytics. They are available through various platforms, both as cloud-based AI solutions and on-premise software.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                What are the uses of AI in services?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                AI in services is used to enhance customer experience, automate processes, optimize logistics, improve decision-making through data analytics, drive innovation, and offer personalized solutions.<br><br>
                                In the IT industry, AI services are leveraged to automate code generation, optimize software development processes, enhance debugging efficiency, and personalize user experiences in applications. <br><br>
                                In industries like healthcare, finance, and retail, artificial intelligence services assist in diagnosing diseases, detecting fraud, and recommending products to customers, respectively.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Does Amazon provide AI services?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Yes, Amazon offers a suite of artificial intelligence services through AWS (Amazon Web Services), which includes pre-trained AI functionalities for language, vision, recommendations, and forecasting, as well as platforms for machine learning like SageMaker, allowing developers to build, train, and deploy AI models at scale.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Why is Amazon using AI?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Amazon integrates AI services to enhance operational efficiency and personalize the shopping experience. AI solutions are integral in their recommendation engines, supply chain management, customer service bots, and cloud computing services, showcasing the diverse applications of artificial intelligence services.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                What is Microsoft's new AI called?
                            </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Microsoft offers various AI tools and platforms. For the most recent AI developments and offerings, please refer to the latest announcements from Microsoft as they frequently update their AI capabilities. You can also contact our sales team at <a href="mailto:hello@clicknbuy.ai">hello@clicknbuy.ai</a>.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                What is generative AI Microsoft?
                            </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Generative AI in Microsoft encompasses AI solutions that can create new content, including text, images, and code. Services like Azure OpenAI, which offers access to models such as ChatGPT in PowerApps, and GitHub Copilot for coding assistance, are prime examples of Microsoft’s artificial intelligence services.
                            </div>
                        </div>
                    </div>
    
                    <!-- Accordion Item 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                What are GPUs in AI?
                            </button>
                        </h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                GPUs, or Graphics Processing Units, are specialized hardware accelerators for computing, crucial in artificial intelligence for their ability to handle parallel tasks and large-scale computations efficiently. They are particularly effective for training and running complex machine learning and deep learning models, significantly reducing processing time and increasing performance.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>