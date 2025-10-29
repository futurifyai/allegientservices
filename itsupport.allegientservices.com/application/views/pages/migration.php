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
.home-gray {
    background-image: radial-gradient(circle, #264f81, #100b0b); 
}
.font34{
  font-size: 34px;
}
.font20{
  font-size: 3rem;
}
.margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  .font20{
    font-size: 2rem;
  }
  }

  .image {
  display: block;
  width: 100%;
  height: auto;
}

.overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background-image: radial-gradient(circle, #264f81, #100b0b);
  color: white; /* Ensure text is visible */
  overflow: hidden;
  height: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  transition: .5s ease;
}

.containers:hover .overlay {
  height: 100%; /* On hover, show the overlay */
}

.text {
  font-size:1rem; /* Optional: adjust text size */
  padding: 10px; /* Optional: add padding to text */
  text-align: center;
}



.accordion-button {
  font-size: 1rem; /* Adjust this to your preferred base font size */
}

/* For smaller screens (e.g., mobile devices) */
@media (max-width: 576px) {
  .accordion-button {
    font-size: 0.875rem; /* Smaller font size for mobile */
  }
}

/* For medium screens (e.g., tablets) */
@media (max-width: 768px) {
  .accordion-button {
    font-size: 1rem; /* Default or adjusted font size for tablets */
  }
}

/* For larger screens (e.g., desktops) */
@media (min-width: 1024px) {
  .accordion-button {
    font-size: 1.25rem; /* Larger font size for desktops */
  }
}


/* For smaller screens (e.g., mobile devices) */
@media (max-width: 576px) {
  .heading-button {
    font-size: 1rem; /* Smaller font size for mobile */
  }
}

/* For medium screens (e.g., tablets) */
@media (max-width: 768px) {
  .heading-button {
    font-size: 2rem; /* Default or adjusted font size for tablets */
  }
}

/* For larger screens (e.g., desktops) */
@media (min-width: 1024px) {
  .heading-button {
    font-size: 3rem; /* Larger font size for desktops */
  }
}

ul.lists-features-bottoms li{
  list-style: square;
    color: #0155AD;
 }

</style>
<section class="margin-top">
    <div class="container-fluid home-gray d-flex justify-content-between align-items-center text-white mx-auto" style="min-height: 38vh; padding: 0px 60px;">
        <div class="row  mx-auto">
            <!-- Text Section -->
            <div class="col-12 col-md-8 mb-4  mb-md-0 text-center text-md-start  mt-5"> <!-- Add text-center for small screens -->
            <h1 class="font20">Elevate Your Business with Trusted Cloud Migration Services</h1>
            <p class="fs-4" style="font-weight:300;">Achieve a seamless and successful migration to the cloud by teaming up with our specialized cloud migration consultants at AllegientLive.</p>
            <a  href="<?php echo base_url('contact')?>"><button class="btn text-light fw-semibold mt-4 py-2" style="background-color: #0154AB;">Book Free Consultation</button></a>
          </div>
            <!-- Card Section -->
          <div class="col-12 col-md-4 align-items-center">
              <div class="container">
                  <img src="<?php echo base_url(''); ?>theme-file/assets/head-img-new-box.svg" class="card-img-top d-none d-md-block" width="400" height="400" alt="head new box" style="max-width:100%;" loading="lazy" title="head img">
              </div>
          </div>
 
        </div>
    </div>
</section>
<section class="container-fluid " style="background:#fff;box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;">
        <div class="row p-4">
            <div class="col-lg-6">
                <div class="container-fluid p-4">
                   <div class="row text-start p-3">
                    <h2 style="color:#232f3e">Begin Your Cloud Journey Now</h2>
                    <p style="color:#606060; font-size:1.1rem;">When it comes to cloud migration - businesses can face distinctive challenges:</p>
                   </div>   
                    <div class="row p-3">
                    <ul class="col-12 text-start p-3 lists-features-bottoms" >
                        <li><span style="color: rgb(33, 37, 41);">Data security and cloud optimization</span></li>
                        <li><span style="color: rgb(33, 37, 41);">Selecting the appropriate migration strategy</span></li>
                        <li><span style="color: rgb(33, 37, 41);">Ensuring workload compatibility</span></li>
                        <li><span style="color: rgb(33, 37, 41);">Minimizing disruptions to critical operations</span></li>
                      </ul>
                      Overcoming these challenges requires a strategic approach and expert guidance. At AllegientLive, we have been leading the way in cloud solutions for the last 14 years. We can simplify cloud migration for your business to help you leverage the most out of your move to the cloud.<br/><br/>
                      Our specialized cloud consultants have extensive experience in creating effective cloud migration strategies, ensuring a seamless and secure transition. We understand the uniqueness of each organization, hence we offer customized cloud migration solutions aligned with specific business goals.<br/><br/>
                      To get started, you can request a free consultation with our experts today.
                    </div>
                    <a href="<?= base_url('contact'); ?>"> <button class="btn text-light fw-semibold" style="background-color: #0154AB;"> Request a free consultation </button> </a> 
             </div>
          </div>
            <div class="col-lg-6 mt-4  p-2">
                            <div class="col-12 col-md-7 sm-mb-4 mb-4 md-mb-0 lg-mb-0 mx-auto">
                                <div class="container mt-4">
                                 <img src="<?php echo base_url('');?>theme-file/assets/cloud-migration-img.png" class="card-img-top" width="500" height="400" alt="..." style="max-width:100%; height:auto;border: 7px solid #fff;
    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;" loading="lazy" title="cloud migration">
                                </div>
                            </div>
                            
            </div>  
        </div>
</section>
<section>
            <!-- Text Section -->
<section style="background-color: #151618;">
                <div class="container-fluid" style="padding: 30px;">
                <h1 class="text-center mb-4 text-light">Steps to Simplify Your Cloud Migration</h1>
                    <div class="row">
                        <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
                            <div class="d-flex justify-content-center align-items-center containers" style="border: 1px solid #515e68; min-height: 170px; position: relative;">
                                <div class="text-center text-light image">
                                    <img src="<?php echo base_url('');?>theme-file/assets/archive-white.svg" alt="service" width="40" height="40" loading="lazy" title="archive">
                                    <p class="mt-3" style="font-size:18px; font-weight:400; line-height:20px;">Planning and Execution</p> 
                                </div>
                                <div class="overlay">
                                    <div class="text">Effortlessly migrate to the cloud with AllegientLive's expert guidance. Our specialized consultants will create a seamless migration roadmap, ensuring a smooth and disruption-free transition for your team.</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
                            <div class="d-flex justify-content-center align-items-center containers" style="border: 1px solid #515e68; min-height: 170px; position: relative;">
                                <div class="text-center text-light image">
                                    <img src="<?php echo base_url('');?>theme-file/assets/adviser-white.svg" alt="service" width="40" height="40" loading="lazy" title="Adviser White">
                                    <p class="mt-3" style="font-size:18px; font-weight:400; line-height:20px;">Evaluation of Migration Options and Strategies</p> 
                                </div>
                                <div class="overlay">
                                    <div class="text">Customize your cloud migration strategy with AllegientLive's support. Our experts will assess your workloads and infrastructure to recommend the perfect migration approach, aligning with your business goals</div>
                                </div>
                            </div>
                        </div>
                       
                        <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
                            <div class="d-flex justify-content-center align-items-center containers" style="border: 1px solid #515e68; min-height: 170px; position: relative;">
                                <div class="text-center text-light image">
                                    <img src="<?php echo base_url('');?>theme-file/assets/check-white.svg" alt="service" width="40" height="40" loading="lazy" title="Check White">
                                    <p class="mt-3" style="font-size:18px; font-weight:400; line-height:20px;">Data Migration and Application Deployment</p> 
                                </div>
                                <div class="overlay">
                                    <div class="text">AllegientLive’s team of certified professionals handle the migration process, ensuring data integrity and seamless application deployment to the cloud, allowing you to experience enhanced performance and accessibility.</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
                            <div class="d-flex justify-content-center align-items-center containers" style="border: 1px solid #515e68; min-height: 170px; position: relative;">
                                <div class="text-center text-light image">
                                    <img src="<?php echo base_url('');?>theme-file/assets/shield-white.svg" alt="service" width="40" height="40" loading="lazy" title="Shield White">
                                    <p class="mt-3" style="font-size:18px; font-weight:400; line-height:20px;">RTO & RPO Considerations</p> 
                                </div>
                                <div class="overlay">
                                    <div class="text">Minimize downtime and dataloss and ensure business continuity with AllegientLive's focus on Recovery Time Objective (RTO) and Recovery Point Objective (RPO) in cloud migration.</div>
                                </div>
                            </div>
                        </div>
                  </div>
                </div>
</section>
<section class="container-fluid " style="background:#fff;box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;">

        <div class="row p-4">
        <h1 class="text-center  text-dark mt-4">Why choose Cloud Migration services from AllegientLive?</h1>
            <div class="col-lg-6">
                <div class="container-fluid p-4"> 
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/support-services-home.svg" alt="service" width="60" height="60" loading="lazy" title="Support Services">
                      </div>
                      <div class="col-10">
                          <h3 style="color:#232f3e; font-size:20px;"><span style="font-weight:500">Scalability and Flexibility</span></h5>
                          <p style="color:#323F7C">Scalability and Flexibility Embrace cloud migration with Allegient to scale your infrastructure up or down based on fluctuating demands. Enjoy the flexibility of on-demand resources, allowing your business to adapt swiftly to changing market needs.</p>
                      </div>
                    </div>
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/knowledgebase-2.svg" alt="knowledgebase" width="60" height="60" loading="lazy" title="Knowledgebase">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Enhanced Performance</span></h5>
                          <p style="color:#323F7C;">Experience unparalleled performance with AllegientLive's high-performance cloud infrastructure. Our cutting-edge technologies and robust network ensure seamless data access and faster application response times.</p>
                      </div>
                    </div>
                  <div class="row text-start p-3 ">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/remote-dark.svg" alt="support-services" width="60" height="60" loading="lazy" title="remote dark"> 
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Business Continuity</span></h5>
                          <p style="color:#323F7C">Ensure uninterrupted operations with AllegientLive's focus on disaster recovery and business continuity planning. Rely on our resilient cloud infrastructure to keep your business running even during unforeseen events.</p>
                      </div>
                    </div>
             </div>
          </div>
          <div class="col-lg-6">
                <div class="container-fluid p-4">   
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/profit.svg" alt="service" width="60" height="60" loading="lazy" title="Profit">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Priority Support</span></h5>
                          <p style="color:#323F7C">Experience expedited query resolution and dedicated assistance from our support team, ensuring your needs are met promptly and efficiently.</p>
                      </div>
                    </div>
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/dedicated-control-panel.svg" alt="knowledgebase" width="60" height="60" loading="lazy" title="dedicated control">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Early Access to New Products</span></h5>
                          <p style="color:#323F7C">Be at the forefront of innovation with exclusive access to our latest products and services before they are made available to the general public</p>
                      </div>
                    </div>
                  <div class="row text-start p-3 ">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?php echo base_url('');?>theme-file/assets/quick-scale1.svg" alt="support-services" width="60" height="60" loading="lazy" title="Quick Scale">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Access to Exclusive Reports and Resources</span></h5>
                          <p style="color:#323F7C">Gain insider knowledge and industry insights with privileged access to a wealth of reports, GTM resources, and expert content tailored for Prime Members</p>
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
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-1.png" class="lazyloaded img-fluid" alt="brand_inner_1" src="<?php echo base_url('');?>theme-file/assets/brand-inner-1.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-2.png" class="lazyloaded img-fluid" alt="brand_inner_2" src="<?php echo base_url('');?>theme-file/assets/brand-inner-2.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".6s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-3.png" class="lazyloaded img-fluid" alt="brand_inner_3" src="<?php echo base_url('');?>theme-file/assets/brand-inner-3.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".8s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-4.png" class="lazyloaded img-fluid" alt="brand_inner_4" src="<?php echo base_url('');?>theme-file/assets/brand-inner-4.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".9s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-5.png" class="lazyloaded img-fluid" alt="brand_inner_5" src="<?php echo base_url('');?>theme-file/assets/brand-inner-5.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-6.png" class="lazyloaded img-fluid" alt="brand_inner_6" src="<?php echo base_url('');?>theme-file/assets/brand-inner-6.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.1s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-7.png" class="lazyloaded img-fluid" alt="brand_inner_7" src="<?php echo base_url('');?>theme-file/assets/brand-inner-7.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.2s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-8.png" class="lazyloaded img-fluid" alt="brand_inner_8" src="<?php echo base_url('');?>theme-file/assets/brand-inner-8.png" loading="lazy" title="Brand Inner" >
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.3s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-9.png" class="lazyloaded img-fluid" alt="brand_inner_9" src="<?php echo base_url('');?>theme-file/assets/brand-inner-9.png" loading="lazy" title="Brand Inner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> 
<section class="faq">
  <div class="accordion container p-0 mb-4" id="accordionPanelsStayOpenExample" style="margin-top:5rem;">
       <h1 class="text-center text-dark mb-4">FAQ’S</h1>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingOne">
              <button class="accordion-button fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
               What is cloud migration, and why should my business consider it?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
              <div class="accordion-body">
                Cloud migration is the process of transferring data, applications, and workloads from on-premises infrastructure to cloud-based platforms. It enables businesses to leverage the scalability, cost-efficiency, and performance benefits of the cloud, enhancing agility and competitiveness.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
               Is cloud migration suitable for small businesses as well?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
              <div class="accordion-body">
               Absolutely! Cloud migration is beneficial for businesses of all sizes. For small businesses, cloud adoption can lead to cost savings, improved collaboration, and access to advanced technologies, enabling them to compete on a level playing field with larger enterprises.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingThree">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                What factors should I consider before migrating to the cloud?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
              <div class="accordion-body">
                Before migrating to the cloud, consider factors like data security requirements, workload compatibility, cost analysis, and potential disruptions during migration. Partnering with AllegientLive can help you assess these factors and plan a successful migration.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingFour">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                How long does a typical cloud migration process take?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingFour">
              <div class="accordion-body">
               The duration of cloud migration varies based on the complexity of your infrastructure and data. While simple migrations can take a few weeks, more intricate projects may require several months. AllegientLive's experts ensure a well-defined timeline, minimizing downtime and disruptions.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingFive">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFive" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
               Is my data safe in the cloud?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseFive" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingFive">
              <div class="accordion-body">
                Yes, AllegientLive prioritizes data security and deploys robust measures to safeguard your data in the cloud. Our partnerships with leading cloud providers ensure compliance with industry standards and best practices.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingSix">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseSix" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
               Can I migrate my legacy applications to the cloud?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseSix" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-collapseSix">
              <div class="accordion-body">
                Yes, AllegientLive's experienced team can assist in migrating legacy applications to the cloud. We analyze compatibility and make necessary adjustments to ensure a seamless and secure transition.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingSeven">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-headingSeven" aria-expanded="false" aria-controls="panelsStayOpen-headingSeven">
               How will cloud migration impact my business operations?
              </button>
            </h2>
            <div id="panelsStayOpen-headingSeven" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingSeven">
              <div class="accordion-body">
               Cloud migration aims to minimize disruptions to your business operations. AlleginetLive's meticulous planning and execution strategies ensure a smooth transition, allowing you to maintain business continuity throughout the migration process.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingEight">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-headingEight" aria-expanded="false" aria-controls="panelsStayOpen-headingEight">
               What post-migration support does AllegientLive provide?
              </button>
            </h2>
            <div id="panelsStayOpen-headingEight" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingEight">
              <div class="accordion-body">
                AllegientLive offers comprehensive post-migration support, including 24/7 monitoring, performance optimization, and proactive issue resolution. Our team remains available to address any concerns and assist with ongoing cloud management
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