
<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
      $base = realpath(__DIR__);
      $componentPath =$base.'/../component/header.php';;
      if (file_exists($componentPath)) {
          include_once $componentPath;
      } else {
          echo 'Error: header.php file not found.';
      }
   ?>

   <style>
    .custom-modal-size {
        max-width: 70%;
         
    }
    @media (min-width: 992px) {
    .custom-margin-top {
        margin-top:-1rem;
    }
}


   </style>
   
   
    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
          
          
           <div class="row">
                <div class="col-12 mx-auto">
                <div class="card-body py-3 px-4">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-1" style="--bs-breadcrumb-divider: '/'; color: #6B778C;">
                            <li class="breadcrumb-item">
                                <a href="#" style="color: #0052CC; text-decoration: none;">Help Center</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page" style="color: #696cff;">
                                Allegient Unified Technology
                            </li>
                        </ol>
                    </nav>
 
                    <!-- Heading -->
                    <h4 class="mb-1 text-dark">Allegient Unified Technology</h4>
 
                    <!-- Paragraph -->
                    <p class="mb-0">Welcome! You can raise a request for Allegient Unified Technology using the options
                        provided.</p>
                </div>
            </div>                
            </div>           
      </div>
    </div>




    <div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner">
              <div class="accordion" id="accordionExample">
                  <div class="card accordion-item">

                    <a href="<?= base_url('commanrequest'); ?>">
                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">
                          <button class="accordion-button collapsed text-primary fs-5">
                              Common Requests
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                              Get IT help, Request a new account, Report a system problem, Report broken hardware
                          </div>
                      </h2>
                      </a>


                  </div>
                  
              </div>
              
          </div>
      </div>
    </div>

    

    <!--<div class="container-xxl" style="margin-top:-2rem;">-->
    <!--  <div class="authentication-wrapper authentication-basic container-p-y">-->
    <!--      <div class="authentication-inner">-->
    <!--          <div class="accordion" id="accordionExample">-->
    <!--              <div class="card accordion-item">-->
    <!--                <a href="<?= base_url('computers'); ?>">-->
    <!--                  <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingTwo">-->
    <!--                      <button type="button" class="accordion-button collapsed text-primary fs-5">-->
    <!--                          Computers -->
    <!--                      </button>-->
    <!--                      <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">-->
    <!--                      Get IT help, Request a new software, Report a system problem, Report broken hardware-->
    <!--                      </div>-->
    <!--                  </h2>-->
    <!--                </a>-->
    <!--              </div>-->
                  
    <!--          </div>-->
              
    <!--      </div>-->
    <!--  </div>-->
    <!--</div>-->



    <!--<div class="container-xxl" style="margin-top:-2rem;">-->
    <!--  <div class="authentication-wrapper authentication-basic container-p-y">-->
    <!--      <div class="authentication-inner">-->
    <!--          <div class="accordion" id="accordionExample">-->
    <!--              <div class="card accordion-item">-->
    <!--                <a href="<?= base_url('logicaccount'); ?>">-->
    <!--                  <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">-->
    <!--                      <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">-->
    <!--                          Logins and Accounts-->
    <!--                      </button>-->
    <!--                      <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">-->
    <!--                      Request admin access, Request a new account, Onboard new employees-->
    <!--                      </div>-->
    <!--                  </h2>-->
    <!--                </a>-->
    <!--              </div>-->
                  
    <!--          </div>-->
              
    <!--      </div>-->
    <!--  </div>-->
    <!--</div>-->

    
    <!--<div class="container-xxl" style="margin-top:-2rem;">-->
    <!--  <div class="authentication-wrapper authentication-basic container-p-y">-->
    <!--      <div class="authentication-inner">-->
    <!--          <div class="accordion" id="accordionExample">-->
    <!--              <div class="card accordion-item">-->
    <!--                <a href="<?= base_url('request_report'); ?>">-->
    <!--                  <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">-->
    <!--                      <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">-->
    <!--                          Applications-->
    <!--                      </button>-->
    <!--                      <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">-->
    <!--                      Request a new software, Report a system problem-->
    <!--                      </div>-->
    <!--                  </h2>-->
    <!--                </a>-->

    <!--              </div>-->
                  
    <!--          </div>-->
              
    <!--      </div>-->
    <!--  </div>-->
    <!--</div>-->


    <!--<div class="container-xxl" style="margin-top:-2rem;">-->
    <!--  <div class="authentication-wrapper authentication-basic container-p-y">-->
    <!--      <div class="authentication-inner">-->
    <!--          <div class="accordion" id="accordionExample">-->
    <!--              <div class="card accordion-item">-->
    <!--                <a href="<?= base_url('service'); ?>">-->
    <!--                  <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">-->
    <!--                      <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">-->
    <!--                        Servers and Infrastucture-->
    <!--                      </button>-->
    <!--                      <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">-->
    <!--                        Report a system problem, Report broken hardware-->
    <!--                      </div>-->
    <!--                  </h2>-->
    <!--                </a>-->

    <!--              </div>-->
                  
    <!--          </div>-->
              
    <!--      </div>-->
    <!--  </div>-->
    <!--</div>-->


  <?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>







