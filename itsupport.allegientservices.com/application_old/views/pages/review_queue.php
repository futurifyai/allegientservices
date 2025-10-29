
<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
      $base = realpath(__DIR__);
      $componentPath =$base.'/../component/header.php';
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


.star-rating .fa {
    color: #ccc; /* Default color (gray) for unselected stars */
    font-size: 16px;
    cursor: pointer;
    }
    .star-rating .fa.checked {
    color: #ffcc00; 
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
              <div class="accordion">
                 
                <form id="review-form" action="#" method="POST" class="bg-light p-4 mb-4" style="max-width: 35rem; margin: auto; margin-top: 1rem;    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                            <div class="form-group">
                                <label for="rating">Your Rating <span class="text-danger">*</span></label>
                            <div class="star-rating" id="star-rating">
                                <i class="fa fa-star" data-value="1"></i>
                                <i class="fa fa-star" data-value="2"></i>
                                <i class="fa fa-star" data-value="3"></i>
                                <i class="fa fa-star" data-value="4"></i>
                                <i class="fa fa-star" data-value="5"></i>
                            </div>
                            <input type="hidden" id="rating" name="rating" required>
                            </div>
                        
                            <div class="form-group">
                                <label for="review">Your Review <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="review" name="review" rows="2" required></textarea>
                            </div>
    
                            <!-- <div class="form-group row mt-2 mb-2">
                                <div class="col-md-6">
                                <label for="name">Name *</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                </div>
                                <div class="col-md-6">
                                <label for="email">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div> -->
                            </div>
                            
                            
                            <input type="hidden" class="form-control" id="query_id" name="query_id" value = "<?= $clientData['id']; ?>">
                            <!-- <input type="text" class="form-control" id="customer_id" name="customer_id" value = "<?= $clientData['customer_id']; ?>"> -->
                           
                        
                                <button type="submit" class="btn btn-warning fw-semibold  mt-2 mb-4">Add Review</button>
                        </form>
                    
                    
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

     // Handle star rating click
     $(document).ready(function () {
        $('#star-rating i').click(function () {
            const ratingValue = $(this).data('value');
            $('#rating').val(ratingValue);

            // Update star display
            $('#star-rating i').removeClass('checked');
            $(this).prevAll().addClass('checked');
            $(this).addClass('checked');
        });

        // Handle review form submission
        $('#review-form').submit(function (e) {
            e.preventDefault();

            const formData = new FormData($("#review-form")[0]);

            $.ajax({
                url: '<?= base_url('Ui_Controller/save_review'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formData,
                success: function (resp) {
                    // if (resp.success) {
                    //     $("#review-form")[0].reset();
                    //     location.reload();
                    //     toastr.success('Thanks for your review');
                    // } else {
                    //     toastr.error('Failed to save your review');
                    // }

                    if (response.status === 'error') {
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
 
                        } else if (response.status === 'success') {
                          // alert('test');
                            // $('#reportform')[0].reset();
                            toastr.success('Message Send Successfully');
                            window.location.href = response.view_url; 
                            // window.location.reload();
                        }
                },
                error: function () {
                    toastr.error('An error occurred while saving your review');
                }
            });
        });
    });
    
  
    $(document).ready(function() {
              $("#systembtn").click(function(e) {
                  e.preventDefault();
              
                  var desc_system = $('#description').html(); 
                  var formdata = new FormData($("#systemform")[0]);
                  formdata.append('description', desc_system);  
                  //  alert('desc_system');
                  $.ajax({
                      url: "<?= base_url('Ui_Controller/save_Client'); ?>",
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        if (response.status === 'error') {
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
                          if (response.errors.description) {
                              $('#descriptionError').html(response.errors.description);
                          }
                          if (response.errors.message) {
                              $('#passwordError').html(response.errors.message);
                          }
                        } else if (response.status === 'success') {
                            $('#systemform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            window.location.href = response.view_url + '/' + response.id;   
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });


             


    });
</script>

<!-- Review Link -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



</script>