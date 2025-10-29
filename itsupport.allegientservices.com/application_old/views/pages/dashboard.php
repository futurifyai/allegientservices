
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


      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar"> 
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0   d-xl-none ">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="bx bx-menu bx-md"></i>
              </a>
            </div>
            

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                  <!-- <a class="nav-item nav-link search-toggler px-0" href="javascript:void(0);">
                    <i class="bx bx-search bx-md"></i>
                    <span class="d-none d-md-inline-block text-muted fw-normal ms-4">Search (Ctrl+/)</span>
                  </a> -->
                </div>
              </div>
              <!-- /Search -->
            
              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                    <img src="<?= base_url('new-crm-assets/assets/img/avatars/1.png'); ?>" alt="" class="w-px-40 h-auto rounded-circle">
                     <!-- <img src="<?= base_url('') . 'uploads/' . $profile['image']; ?>" alt="logo" class="w-px-40 h-auto rounded-circle"> -->

                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="pages-account-settings-account.html">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                            <img src="<?= base_url('new-crm-assets/assets/img/avatars/1.png'); ?>" alt="" class="w-px-40 h-auto rounded-circle">
                             <!-- <img src="<?= base_url('') . 'uploads/' . $profile['image']; ?>" alt="logo" class="w-px-40 h-auto rounded-circle"> -->

                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="mb-0">Mahendra Pal</h6>
                            <small class="text-muted">Admin</small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>


                    <li>
                        <a class="dropdown-item" href="<?= base_url('user'); ?>">
                            <i class="bx bx-user bx-md me-3"></i><span>My Profile</span>
                        </a>
                    </li>


                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="bx bx-cog bx-md me-3"></i><span>Settings</span>
                      </a>
                    </li>

                    <li>
                      <a class="dropdown-item" href="#">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card bx-md me-3"></i><span class="flex-grow-1 align-middle">Billing Plan</span>
                          <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                        </span>
                      </a>
                    </li>
                   
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>

                    <li>
                      <a class="dropdown-item" id="Signout">
                        <i class="bx bx-power-off bx-md me-3"></i><span>Log Out</span>
                      </a>
                    </li>

                  </ul>
                </li>
                <!--/ User -->
                

              </ul>
            </div>

            
            <!-- Search Small Screens -->
            <div class="navbar-search-wrapper search-input-wrapper  d-none">
              <input type="text" class="form-control search-input container-xxl border-0" placeholder="Search..." aria-label="Search...">
              <i class="bx bx-x bx-md search-toggler cursor-pointer"></i>
            </div>

        </nav> <br><br><br><br>
      <!-- / Navbar -->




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

    

    <div class="container-xxl" style="margin-top:-2rem;">
      <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner">
              <div class="accordion" id="accordionExample">
                  <div class="card accordion-item">
                    <a href="<?= base_url('computers'); ?>">
                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingTwo">
                          <button type="button" class="accordion-button collapsed text-primary fs-5">
                              Computers
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                          Get IT help, Request a new software, Report a system problem, Report broken hardware
                          </div>
                      </h2>
                    </a>
                  </div>
                  
              </div>
              
          </div>
      </div>
    </div>



    <div class="container-xxl" style="margin-top:-2rem;">
      <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner">
              <div class="accordion" id="accordionExample">
                  <div class="card accordion-item">
                    <a href="<?= base_url('logicaccount'); ?>">
                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">
                          <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
                              Logins and Accounts
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                          Request admin access, Request a new account, Onboard new employees
                          </div>
                      </h2>
                    </a>
                  </div>
                  
              </div>
              
          </div>
      </div>
    </div>

    
    <div class="container-xxl" style="margin-top:-2rem;">
      <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner">
              <div class="accordion" id="accordionExample">
                  <div class="card accordion-item">
                    <a href="<?= base_url('request_report'); ?>">
                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">
                          <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
                              Applications
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                          Request a new software, Report a system problem
                          </div>
                      </h2>
                    </a>

                  </div>
                  
              </div>
              
          </div>
      </div>
    </div>


    <div class="container-xxl" style="margin-top:-2rem;">
      <div class="authentication-wrapper authentication-basic container-p-y">
          <div class="authentication-inner">
              <div class="accordion" id="accordionExample">
                  <div class="card accordion-item">
                    <a href="<?= base_url('service'); ?>">
                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">
                          <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
                            Servers and Infrastucture
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                            Report a system problem, Report broken hardware
                          </div>
                      </h2>
                    </a>

                  </div>
                  
              </div>
              
          </div>
      </div>
    </div>


 




























  <?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Your custom script -->
<script>
    
  
    $(document).ready(function() {
              $("#Signout").click(function(e) {
                  e.preventDefault(); 
                  $.ajax({
                      url: '<?= base_url('Ui_Controller/signout'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      success: function(response) {
                      alert('Logout');
                        $('.text-danger').html('');
                        if (response.status === 'error') {
                            $.each(response.errors, function(key, value) {
                                $('#' + key + '_error').html(value);
                            });
                        } else if (response.status === 'success') {
                            toastr.success('Logout successfully');
                            window.location.href = response.redirect_urls;
                           
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });

    });
</script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



</script>