
<style>
    .navbar-custom {
  height: 90px;
  background-color: #696cff !important; /* fallback color */
  background-image: url('<?php echo base_url("new-crm-assets/assets/img/pages/bgimage.png"); ?>');
  background-size: cover;
  background-position: center;
  border-radius: initial;
}

</style>

<body class="d-flex flex-column min-vh-100">
   
    
<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center navbar-custom" id="layout-navbar" style ="width:100vw !important"> 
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
              
              
              
              
              <!--<div class="navbar-nav align-items-center">-->
              <!--  <div class="nav-item navbar-search-wrapper mb-0">-->
                 
              <!--      <a href="<?= base_url('cust_history'); ?>">-->
              <!--          <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#"> Customer History</button>-->
              <!--      </a>-->
              <!--  </div>-->
              <!--</div>-->
              
              
              
              
              
              
              
              <!-- /Search -->
            
              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                    <!-- <img src="<?= base_url('new-crm-assets/assets/img/avatars/1.png'); ?>" alt="dummy" class="w-px-40 h-auto rounded-circle"> -->
                     <!-- <img src="<?= base_url('') . 'uploads/' . $user['image']; ?>" alt="<?= $user['fname'];?>" class="w-px-40 h-auto rounded-circle"> -->

                     <?php
                                $imagePath = base_url('uploads/' . $user['image']);
                                $image = $user['image'];
                                $hasImage = !empty($user['image']) && file_exists(FCPATH . 'uploads/' . $user['image']);
                                $initials = strtoupper(substr($user['fname'], 0, 2));
                                ?>

                            <?php if(!empty($image)){ ?>
                            <img src="<?= $imagePath ?>" alt="<?= $user['fname']; ?>" class="w-px-40 h-auto rounded-circle">
                        <?php }else{ ?>
                            <div class="w-px-40 h-px-40 rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="font-weight:bold;">
                                <?= $initials ?> 
                            </div>
                        <?php } ?>

                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                            <!-- <img src="<?= base_url('new-crm-assets/assets/img/avatars/1.png'); ?>" alt="dummy" class="w-px-40 h-auto rounded-circle"> -->
                             <!-- <img src="<?= base_url('') . 'uploads/' . $user['image']; ?>" alt="<?= $user['fname']; ?>" class="w-px-40 h-auto rounded-circle"> -->

                           
                            <?php if(!empty($image)){ ?>
                            <img src="<?= $imagePath ?>" alt="<?= $user['fname']; ?>" class="w-px-40 h-auto rounded-circle">
                        <?php }else{ ?>
                            <div class="w-px-40 h-px-40 rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="font-weight:bold;">
                                <?= $initials ?>
                            </div>
                        <?php } ?>

                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="mb-0"><?= $user['fname']; ?></h6>
                            <small class="text-muted">User</small>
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
                        <a class="dropdown-item" href="<?= base_url('cust_history'); ?>">
                            <i class="bx bx-user bx-md me-3"></i><span> Support History</span>
                        </a>
                        
                    </li>


                    <!-- <li>
                      <a class="dropdown-item" href="#">
                        <i class="bx bx-cog bx-md me-3"></i><span>Settings</span>
                      </a>
                    </li> -->

                    <!-- <li>
                      <a class="dropdown-item" href="#">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 bx bx-credit-card bx-md me-3"></i><span class="flex-grow-1 align-middle">Billing Plan</span>
                          <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                        </span>
                      </a>
                    </li> -->
                   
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

 

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
                  //  alert('Are You Sure Logout! Click OK');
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




