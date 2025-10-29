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
 
      <div class="container-xxl flex-grow-1 container-p-y">
      <div class="d-flex flex-lg-row justify-content-lg-between flex-sm-column flex-column">
            <div class="row  mb-6 bg-white flex-column col-xl-8 col-sm-12 col-12">
                  <h5 class="mt-2"> <?=$clientData['querykey']; ?></h5>
                    <div class="col-sm-12 col-xl-12">
                      <div class="card">
                          <div class="card-body">
                              <div class="d-flex align-items-start justify-content-between">
                                  <div class="content-left">
                                  <div class="avatar-wrapper d-flex align-items-center">
                                      <div class="avatar me-3">
                                          <?php
                                              // $Customer_name = $this->session->userdata('Customer_fname');
                                              // print_r($customerData);die;
                                          
                                              $Customer_name = $customerData['fname'];
                                              $name = substr($Customer_name, 0, 2);

                                              $timestamp = $clientData['datetime'];
                                              $date = new DateTime($timestamp);
                                              $currentDate = new DateTime();
                                              $diff = $currentDate->diff($date);

                                          ?>
                                          <!-- Avatar with Initials -->
                                          <span class="avatar-initial rounded-circle bg-label-danger">
                                              <?=$name; ?>
                                          </span>
                                      </div>
 
                                        <div class="ms-2">
                                            <!-- Customer Name and Timestamp -->
                                            <span class="text-dark fw-bold d-block"><?= $Customer_name; ?></span>
                                            <span class="text-muted d-block">
                                                <?php
                                                    if ($diff->days == 0) {
                                                        echo "Today " . $date->format('g:i A');
                                                    } else {
                                                        // echo $date->format('Y-m-d H:i:s');  
                                                        echo "<small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                                    }
                                                ?>
                                            </span>
                                        </div>
                                      </div>
 
                                      <div class="d-flex align-items-center my-1">
                                          <p class="mb-0 me-2 font-bold text-dark mt-6">Description</p>
                                      </div>
 
                                      <!-- Description Text -->
                                      <small class="mb-0" id="description-text"><?=$clientData['description']; ?></small>
 
                                  </div>
                                  <div>
                                      <h6 class="text-primary" id="toggle-details" style="cursor: pointer;">Hide</h6>
                                  </div>
                              </div>
                          </div>
                      </div>
                    </div>
 
                <script>
                    // JavaScript to toggle visibility of description
                    const toggleDetails = document.getElementById('toggle-details');
                    const descriptionText = document.getElementById('description-text');
 
                    toggleDetails.addEventListener('click', function() {
                        if (descriptionText.style.display === "none") {
                            descriptionText.style.display = "block";
                            toggleDetails.textContent = "Hide"; 
                        } else {
                            descriptionText.style.display = "none";
                            toggleDetails.textContent = "Show details"; 
                        }
                    });
                </script>
 
                 <!-- Activity Card -->
                 <div class="col-12 col-md-6 col-xl-6">
                  <h5 class="mt-3 mb-4">Activity</h5>
                  <div class="card shadow-sm border-0">
                      <div class="card-body">
                          <div class="d-flex align-items-center mb-3">
                              <!-- Avatar Section -->
                              <div class="avatar-wrapper me-3">
                                  <div class="avatar ">
                                      <span class="avatar-initial rounded-circle bg-label-danger">
                                          <?=$name; ?>
                                      </span>
                                  </div>
                              </div>
                             
                              <!-- Timestamp -->
                              <p class="mb-0"> <span><strong><?= $Customer_name; ?></strong></span>
                                  <?php
                                      $timestamp = $clientData['datetime'];
                                      $date = new DateTime($timestamp);
                                      $currentDate = new DateTime();
                                      $diff = $currentDate->diff($date);
 
                                      if ($diff->days == 0) {
                                          // echo "Today " . $date->format('g:i A');
                                          echo "<small class='text-muted'>Today " . $date->format('g:i A') . "</small>";
                                      } else {
                                          // echo $date->format('Y-m-d H:i:s'); 
                                          echo "<small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>"; 
                                      }
                                  ?>
                              </p>
                          </div>
 
                          <!-- Image Section -->
                          <div class="bg-label-primary rounded-3 text-center mb-4">
                              <img class="img-fluid" src="<?= base_url('uploads/' . $clientData['file']); ?>" alt="Activity Image" style="max-width: 100%; height: auto;">
                          </div>
 
                          <!-- Optional Summary Section (commented out) -->
                          <!-- <p class="text-muted"><?= $clientData['summary']; ?></p> -->
                      </div>
                  </div>
                </div>
 
                     
                   <!-- Description Form Card -->
                   <div class="col-12 col-md-6 col-xxl-8 mt-4">
                    <!-- Loop through the messages -->
                      <?php foreach ($messages as $msg): ?>
                        <div class="d-flex align-items-start mb-4">
                            <!-- Avatar Section -->
                            <div class="avatar-wrapper me-3">
                                  <div class="avatar ">
                                      <span class="avatar-initial rounded-circle bg-label-danger">
                                          <?=$name; ?>
                                      </span>
                                  </div>
                              </div>
 
                              <!-- Message and Timestamp -->
                              <div>
                                <strong><?= $Customer_name; ?></strong>
                                  <?php
                                      $timestamp = $msg['datetime'];
                                      $date = new DateTime($timestamp);
                                      $currentDate = new DateTime();
                                      $diff = $currentDate->diff($date);
                  
                                      if ($diff->days == 0) {
                                          echo "<small class='text-muted'>Today " . $date->format('g:i A') . "</small>";
                                      } else {
                                          // echo "<small class='text-muted'>" . $date->format('Y-m-d H:i:s') . "</small>";
                                          echo "<small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                      }
                                  ?>
                                  <p class="mb-1"><?= $msg['message']; ?></p>
                              </div>
                          </div>
                      <?php endforeach; ?>
   
                        <!-- Comment Form -->
                        <form action="#" id="commantform" enctype="multipart/form-data">
                            <input type="hidden" id="query_id" name="query_id" value="<?=$clientData['id']; ?>">
                          
                            <div class="card mb-4">
                                <div class="card-body">
                                    <!-- Textarea for Comment -->
                                    <div class="form-group">
                                        <textarea id="summary" name="summary" class="form-control" rows="4" placeholder="Add a comment"></textarea>
                                    </div>
                                </div>
                            </div>
                    
                            <!-- Submit Button -->
                            <button id="saveButton" class="btn btn-primary mb-2">Send</button>
                        </form>
                    </div>
 
           </div>
           
            <div class="row col-sm-12 col-lg-4 col-sm-12 col-12">
                    <div class="card">
                      <div class="card-body">
                          <div class="d-flex align-items-start justify-content-between">
                          <div class="content-left">
                              <span class="text-heading">Status</span>
                              <div class="d-flex align-items-center my-1">
                                <p class="mb-0 me-2 text-primary mt-1 cursor-pointer font-bold"> <?= $clientData['status']; ?></p>
                              </div>
                              <div class="mb-0 mt-6"><svg width="24" height="24" viewBox="0 0 24 24" role="presentation"><path fill="currentcolor" fill-rule="evenodd" d="M6.49 17.67a2 2 0 0 0 2.83 0l-2.83-2.83a2 2 0 0 0 0 2.83m4.89-12.19-.72.73c-.78.78-2.21 1.81-3.21 2.31l-3.02 1.51c-.49.25-.58.77-.19 1.17l8.56 8.56c.4.4.92.31 1.17-.19l1.51-3.02c.49-.99 1.53-2.42 2.31-3.21l.73-.73a5.05 5.05 0 0 0 .64-6.36 1.01 1.01 0 1 0-1.35-1.49q-.04.04-.07.08A5.04 5.04 0 0 0 14.95 4a5.04 5.04 0 0 0-3.57 1.48"></path></svg> &nbsp;<span class=" text-gray font-bold">Notification On </span></div>
                              <div class="mb-0 mt-2"><svg width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M16.5868532,15.00034 L15.2932,13.70725 C14.9022,13.31725 14.9022,12.68425 15.2932,12.29325 C15.6842,11.90225 16.3162,11.90225 16.7072,12.29325 L19.7122,15.29625 C19.8992,15.48325 20.0052,15.73725 20.0052,16.00325 C20.0052,16.26925 19.8992,16.52425 19.7122,16.71125 L16.7072,19.71225 C16.5122,19.90625 16.2562,20.00425 16.0002,20.00425 C15.7442,20.00425 15.4872,19.90625 15.2922,19.71125 C14.9022,19.31925 14.9022,18.68725 15.2932,18.29625 L16.5913706,17.00034 L5.0001,17.00034 C4.44781525,17.00034 4.0001,16.5526247 4.0001,16.00034 C4.0001,15.4480553 4.44781525,15.00034 5.0001,15.00034 L16.5868532,15.00034 Z M7.41834681,7.00034 L19.0001,7.00034 C19.5523847,7.00034 20.0001,7.44805525 20.0001,8.00034 C20.0001,8.55262475 19.5523847,9.00034 19.0001,9.00034 L7.41382936,9.00034 L8.712,10.29625 C9.103,10.68725 9.103,11.31925 8.713,11.71125 C8.518,11.90625 8.261,12.00425 8.005,12.00425 C7.749,12.00425 7.493,11.90625 7.298,11.71225 L4.293,8.71125 C4.106,8.52425 4,8.26925 4,8.00325 C4,7.73725 4.106,7.48325 4.293,7.29625 L7.298,4.29325 C7.689,3.90225 8.321,3.90225 8.712,4.29325 C9.103,4.68425 9.103,5.31725 8.712,5.70725 L7.41834681,7.00034 Z"></path></svg>&nbsp; &nbsp;<span class="text-gray">Escalate </span></div>
                              <div class="mb-0 mt-2"><svg width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M16.5868532,15.00034 L15.2932,13.70725 C14.9022,13.31725 14.9022,12.68425 15.2932,12.29325 C15.6842,11.90225 16.3162,11.90225 16.7072,12.29325 L19.7122,15.29625 C19.8992,15.48325 20.0052,15.73725 20.0052,16.00325 C20.0052,16.26925 19.8992,16.52425 19.7122,16.71125 L16.7072,19.71225 C16.5122,19.90625 16.2562,20.00425 16.0002,20.00425 C15.7442,20.00425 15.4872,19.90625 15.2922,19.71125 C14.9022,19.31925 14.9022,18.68725 15.2932,18.29625 L16.5913706,17.00034 L5.0001,17.00034 C4.44781525,17.00034 4.0001,16.5526247 4.0001,16.00034 C4.0001,15.4480553 4.44781525,15.00034 5.0001,15.00034 L16.5868532,15.00034 Z M7.41834681,7.00034 L19.0001,7.00034 C19.5523847,7.00034 20.0001,7.44805525 20.0001,8.00034 C20.0001,8.55262475 19.5523847,9.00034 19.0001,9.00034 L7.41382936,9.00034 L8.712,10.29625 C9.103,10.68725 9.103,11.31925 8.713,11.71125 C8.518,11.90625 8.261,12.00425 8.005,12.00425 C7.749,12.00425 7.493,11.90625 7.298,11.71225 L4.293,8.71125 C4.106,8.52425 4,8.26925 4,8.00325 C4,7.73725 4.106,7.48325 4.293,7.29625 L7.298,4.29325 C7.689,3.90225 8.321,3.90225 8.712,4.29325 C9.103,4.68425 9.103,5.31725 8.712,5.70725 L7.41834681,7.00034 Z"></path></svg>&nbsp; &nbsp;<span class="text-gray">Resolve this issue </span></div>
                              <div class="mb-0 mt-2"><svg width="24" height="24" viewBox="0 0 24 24"><path fill="currentColor" fill-rule="evenodd" d="M16.5868532,15.00034 L15.2932,13.70725 C14.9022,13.31725 14.9022,12.68425 15.2932,12.29325 C15.6842,11.90225 16.3162,11.90225 16.7072,12.29325 L19.7122,15.29625 C19.8992,15.48325 20.0052,15.73725 20.0052,16.00325 C20.0052,16.26925 19.8992,16.52425 19.7122,16.71125 L16.7072,19.71225 C16.5122,19.90625 16.2562,20.00425 16.0002,20.00425 C15.7442,20.00425 15.4872,19.90625 15.2922,19.71125 C14.9022,19.31925 14.9022,18.68725 15.2932,18.29625 L16.5913706,17.00034 L5.0001,17.00034 C4.44781525,17.00034 4.0001,16.5526247 4.0001,16.00034 C4.0001,15.4480553 4.44781525,15.00034 5.0001,15.00034 L16.5868532,15.00034 Z M7.41834681,7.00034 L19.0001,7.00034 C19.5523847,7.00034 20.0001,7.44805525 20.0001,8.00034 C20.0001,8.55262475 19.5523847,9.00034 19.0001,9.00034 L7.41382936,9.00034 L8.712,10.29625 C9.103,10.68725 9.103,11.31925 8.713,11.71125 C8.518,11.90625 8.261,12.00425 8.005,12.00425 C7.749,12.00425 7.493,11.90625 7.298,11.71225 L4.293,8.71125 C4.106,8.52425 4,8.26925 4,8.00325 C4,7.73725 4.106,7.48325 4.293,7.29625 L7.298,4.29325 C7.689,3.90225 8.321,3.90225 8.712,4.29325 C9.103,4.68425 9.103,5.31725 8.712,5.70725 L7.41834681,7.00034 Z"></path></svg>&nbsp; &nbsp;<span class="text-gray">Cancel request </span></div>
                              <h6 class="mb-0  font-bold mt-4" style="margin-left:4px;">Request type</h6>
                              <div class="d-flex flex-row align-items-center  mx-auto">
                           
                                        <div class="report-list-icon shadow-xs me-4">
                                            <img src="http://localhost/public_html/new-crm-assets\assets\img\pages\headphone.svg" width="28" height="28" alt="Headphone">
                                        </div>
                                       
                                        <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                                       
                                            <button class="btn me-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="true" aria-controls="collapseExample">
                                                <div class="d-flex flex-column align-items-start">
                                                    <span class="text-primary"> <?=$clientData['service_type']; ?> </span>
                                                </div>
                                            </button>
                                        </div>
                                    </div>
                          </div>
                          <div class="avatar">
                              <span class="avatar-initial rounded bg-label-danger">
                              <i class="bx bx-user-plus bx-lg"></i>
                              </span>
                          </div>
                          </div>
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
              $("#saveButton").click(function(e) {
                  e.preventDefault();
                  // var desc_problem = $('#summary').html();
                  var formdata = new FormData($("#commantform")[0]);
               
                  //  alert('desc_problem');
                  $.ajax({
                      url: "<?= base_url('Ui_Controller/save_comment'); ?>",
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
 
                        } else if (response.status === 'success') {
                          // alert('test');
                            // $('#reportform')[0].reset();
                            toastr.success('Message Send Successfully');
                            window.location.reload();
                        }
 
                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: test' + textStatus);
                      }
                  });
              });
 
 
 
    });
</script>