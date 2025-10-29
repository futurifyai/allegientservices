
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

                      <h2 class="accordion-header col-lg-10 col-12 mx-auto  mt-4" id="headingOne">
                            <button type="button" class="accordion-button collapsed text-primary fs-5" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
                            Computers
                          </button>
                          <div class="accordion-body custom-margin-top" style="font-size:0.9rem;">
                           Get IT help, Request a new software, Report a system problem, Report broken hardware
                          </div>
                      </h2>
                          <div class="accordion-body">
                              <div class="report-list-item rounded-2 mb-4">
                                  <div class="d-flex flex-row align-items-center card col-lg-10 mx-auto col-12 p-4">
                                      <div class="report-list-icon shadow-xs me-4">
                                          <img src="<?php echo base_url('');?>new-crm-assets\assets\img\pages\headphone.svg" width="32" height="32" alt="Headphone">
                                      </div>
                                      <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                                          <button class="btn me-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="true" aria-controls="collapseExample">
                                              <div class="d-flex flex-column align-items-start">
                                                  <span class="text-primary">Get IT help</span>
                                                  <p class="mb-0">Get assistance for general IT problems and questions.</p>
                                              </div>
                                          </button>
                                      </div> 
                                  </div>
                              </div>

                              <div class="collapse" id="collapseExample">
                                  <div class="col-12 col-lg-10 mx-auto">
                                      <!-- Product Information -->
                                      <div class="card mb-6">
                                          <div class="card-body">
                                              <div class="mb-6">
                                                  <label class="form-label" for="ecommerce-product-name">Summarize the request</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>

                                              <!-- Description -->
                                              <div>
                                                  <label class="mb-1">Why do you need this?</label>
                                                  <div class="form-control p-0">
                                                      <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                          <div class="d-flex justify-content-start">
                                                              <span class="ql-formats me-0">
                                                                  <button class="ql-bold" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z"></path><path class="ql-stroke" d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z"></path></svg></button>
                                                                  <button class="ql-italic" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="13" y1="4" y2="4"></line><line class="ql-stroke" x1="5" x2="11" y1="14" y2="14"></line><line class="ql-stroke" x1="8" x2="10" y1="14" y2="4"></line></svg></button>
                                                                  <button class="ql-underline" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path><rect class="ql-fill" height="1" rx="0.5" ry="0.5" width="12" x="3" y="15"></rect></svg></button>
                                                                  <button class="ql-list" value="ordered" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="7" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="7" x2="15" y1="14" y2="14"></line><line class="ql-stroke ql-thin" x1="2.5" x2="4.5" y1="5.5" y2="5.5"></line><path class="ql-fill" d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z"></path><path class="ql-stroke ql-thin" d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156"></path><path class="ql-stroke ql-thin" d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109"></path></svg></button>
                                                                  <button class="ql-list" value="bullet" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line><line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line><line class="ql-stroke" x1="3" x2="3" y1="9" y2="9"></line><line class="ql-stroke" x1="3" x2="3" y1="14" y2="14"></line></svg></button>
                                                                  <button class="ql-link" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line><path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path><path class="ql-even ql-stroke" d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z"></path></svg></button>
                                                                  <button class="ql-image" type="button"><svg viewBox="0 0 18 18"><rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect><circle class="ql-fill" cx="6" cy="7" r="1"></circle><polyline class="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline></svg></button>
                                                              </span>
                                                          </div>
                                                      </div>
                                                      <div class="comment-editor border-0 pb-6 ql-container ql-snow" id="ecommerce-category-description"><div class="ql-editor ql-blank" data-gramm="false" contenteditable="true" data-placeholder="Product Description"><p><br></p></div><div class="ql-clipboard" contenteditable="true" tabindex="-1"></div><div class="ql-tooltip ql-hidden"><a class="ql-preview" rel="noopener noreferrer" target="_blank" href="about:blank"></a><input type="text" data-formula="e=mc^2" data-link="https://quilljs.com" data-video="Embed URL"><a class="ql-action"></a><a class="ql-remove"></a></div></div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <!-- /Product Information -->

                                      <!-- Media -->
                                      <div class="card mb-6">
                                          <div class="card-header d-flex justify-content-between align-items-center">
                                              <h5 class="mb-0 card-title">Attachment</h5>
                                          </div>
                                          <div class="card-body">
                                              <form action="https://demos.themeselection.com/upload" class="dropzone needsclick p-0 dz-clickable" id="dropzone-basic" style="">
                                                  <div class="dz-message needsclick">
                                                      <p class="h4 needsclick pt-4 mb-2">Drag and drop your image here</p>
                                                      <p class="h6 text-muted d-block fw-normal mb-2">or</p>
                                                      <span class="note needsclick btn btn-sm btn-label-primary" id="btnBrowse">Browse image</span>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>

                                      <div class="d-flex justify-content-end gap-2">
                                          <button type="button" class="btn btn-label-primary">Send</button>
                                          <button type="button" class="btn btn-label-primary">Cancel</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      
                    
                          <div class="accordion-body">
                              <div class="report-list-item rounded-2 mb-4">
                                  <div class="d-flex flex-row align-items-center card col-lg-10 mx-auto col-12 p-4">
                                      <div class="report-list-icon shadow-xs me-4">
                                          <img src="<?php echo base_url('');?>new-crm-assets\assets\img\pages\software.svg" width="32" height="32" alt="Headphone">
                                      </div>
                                      <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                                          <button class="btn me-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample1" aria-expanded="true" aria-controls="collapseExample1">
                                              <div class="d-flex flex-column align-items-start">
                                                  <span class="text-primary">Request a new software</span>
                                                  <p class="mb-0">If you need a software license, raise a request here.</p>
                                              </div>
                                          </button>
                                      </div> 
                                  </div>
                              </div>

                              <div class="collapse" id="collapseExample1">
                                  <div class="col-12 col-lg-10 mx-auto">
                                      <!-- Product Information -->
                                      <div class="card mb-6">
                                          <div class="card-body">
                                              <div class="mb-6">
                                                  <label class="form-label" for="ecommerce-product-name">Summary*</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>
                                              

                                              <!-- Description -->
                                              <div>
                                                  <label class="mb-1">Tell us why you need an account</label>
                                                  <div class="form-control p-0">
                                                      <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                          <div class="d-flex justify-content-start">
                                                              <span class="ql-formats me-0">
                                                                  <button class="ql-bold" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z"></path><path class="ql-stroke" d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z"></path></svg></button>
                                                                  <button class="ql-italic" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="13" y1="4" y2="4"></line><line class="ql-stroke" x1="5" x2="11" y1="14" y2="14"></line><line class="ql-stroke" x1="8" x2="10" y1="14" y2="4"></line></svg></button>
                                                                  <button class="ql-underline" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path><rect class="ql-fill" height="1" rx="0.5" ry="0.5" width="12" x="3" y="15"></rect></svg></button>
                                                                  <button class="ql-list" value="ordered" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="7" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="7" x2="15" y1="14" y2="14"></line><line class="ql-stroke ql-thin" x1="2.5" x2="4.5" y1="5.5" y2="5.5"></line><path class="ql-fill" d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z"></path><path class="ql-stroke ql-thin" d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156"></path><path class="ql-stroke ql-thin" d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109"></path></svg></button>
                                                                  <button class="ql-list" value="bullet" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line><line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line><line class="ql-stroke" x1="3" x2="3" y1="9" y2="9"></line><line class="ql-stroke" x1="3" x2="3" y1="14" y2="14"></line></svg></button>
                                                                  <button class="ql-link" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line><path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path><path class="ql-even ql-stroke" d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z"></path></svg></button>
                                                                  <button class="ql-image" type="button"><svg viewBox="0 0 18 18"><rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect><circle class="ql-fill" cx="6" cy="7" r="1"></circle><polyline class="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline></svg></button>
                                                              </span>
                                                          </div>
                                                      </div>
                                                      <div class="comment-editor border-0 pb-6 ql-container ql-snow" id="ecommerce-category-description"><div class="ql-editor ql-blank" data-gramm="false" contenteditable="true" data-placeholder=""><p><br></p></div><div class="ql-clipboard" contenteditable="true" tabindex="-1"></div><div class="ql-tooltip ql-hidden"><a class="ql-preview" rel="noopener noreferrer" target="_blank" href="about:blank"></a><input type="text" data-formula="e=mc^2" data-link="https://quilljs.com" data-video="Embed URL"><a class="ql-action"></a><a class="ql-remove"></a></div></div>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <!-- /Product Information -->
                                      
                                      <!-- Media -->
                                      <div class="card mb-6">
                                          <div class="card-header d-flex justify-content-between align-items-center">
                                              <h5 class="mb-0 card-title">Attachment</h5>
                                          </div>
                                          <div class="card-body">
                                              <form action="https://demos.themeselection.com/upload" class="dropzone needsclick p-0 dz-clickable" id="dropzone-basic" style="">
                                                  <div class="dz-message needsclick">
                                                      <p class="h4 needsclick pt-4 mb-2">Drag and drop your image here</p>
                                                      <p class="h6 text-muted d-block fw-normal mb-2">or</p>
                                                      <span class="note needsclick btn btn-sm btn-label-primary" id="btnBrowse">Browse image</span>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>

                                      <div class="d-flex justify-content-end gap-2">
                                          <button type="button" class="btn btn-label-primary">Send</button>
                                          <button type="button" class="btn btn-label-primary">Cancel</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      
                     
                          <div class="accordion-body">
                              <div class="report-list-item rounded-2 mb-4">
                                  <div class="d-flex flex-row align-items-center card col-lg-10 mx-auto col-12 p-4">
                                      <div class="report-list-icon shadow-xs me-4">
                                          <img src="<?php echo base_url('');?>new-crm-assets\assets\img\pages\brokenhardware.svg" width="32" height="32" alt="report">
                                      </div>
                                      <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                                          <button class="btn me-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample2" aria-expanded="true" aria-controls="collapseExample2">
                                              <div class="d-flex flex-column align-items-start">
                                                  <span class="text-primary">Report broken hardware</span>
                                                  <p class="mb-0">Report hardware that might be faulty or broken e.g. a broken computer screen or a damaged server.</p>
                                              </div>
                                          </button>
                                      </div> 
                                  </div>
                              </div>
                              <div class="collapse" id="collapseExample2">
                                  <div class="col-12 col-lg-10 mx-auto">
                                      <!-- Product Information -->
                                      <div class="card mb-6">
                                          <div class="card-body">
                                              <div class="mb-6">
                                                  <label class="form-label" for="ecommerce-product-name">Summarize the problem</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>
                                              <!-- Description -->
                                              <div>
                                                  <label class="mb-1">Describe what happened and how it occurred</label>
                                                  <div class="form-control p-0">
                                                      <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                          <div class="d-flex justify-content-start">
                                                              <span class="ql-formats me-0">
                                                                  <button class="ql-bold" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z"></path><path class="ql-stroke" d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z"></path></svg></button>
                                                                  <button class="ql-italic" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="13" y1="4" y2="4"></line><line class="ql-stroke" x1="5" x2="11" y1="14" y2="14"></line><line class="ql-stroke" x1="8" x2="10" y1="14" y2="4"></line></svg></button>
                                                                  <button class="ql-underline" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path><rect class="ql-fill" height="1" rx="0.5" ry="0.5" width="12" x="3" y="15"></rect></svg></button>
                                                                  <button class="ql-list" value="ordered" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="7" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="7" x2="15" y1="14" y2="14"></line><line class="ql-stroke ql-thin" x1="2.5" x2="4.5" y1="5.5" y2="5.5"></line><path class="ql-fill" d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z"></path><path class="ql-stroke ql-thin" d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156"></path><path class="ql-stroke ql-thin" d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109"></path></svg></button>
                                                                  <button class="ql-list" value="bullet" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line><line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line><line class="ql-stroke" x1="3" x2="3" y1="9" y2="9"></line><line class="ql-stroke" x1="3" x2="3" y1="14" y2="14"></line></svg></button>
                                                                  <button class="ql-link" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line><path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path><path class="ql-even ql-stroke" d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z"></path></svg></button>
                                                                  <button class="ql-image" type="button"><svg viewBox="0 0 18 18"><rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect><circle class="ql-fill" cx="6" cy="7" r="1"></circle><polyline class="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline></svg></button>
                                                              </span>
                                                          </div>
                                                      </div>
                                                      <div class="comment-editor border-0 pb-6 ql-container ql-snow" id="ecommerce-category-description"><div class="ql-editor ql-blank" data-gramm="false" contenteditable="true" data-placeholder=""><p><br></p></div><div class="ql-clipboard" contenteditable="true" tabindex="-1"></div><div class="ql-tooltip ql-hidden"><a class="ql-preview" rel="noopener noreferrer" target="_blank" href="about:blank"></a><input type="text" data-formula="e=mc^2" data-link="https://quilljs.com" data-video="Embed URL"><a class="ql-action"></a><a class="ql-remove"></a></div></div>
                                                  </div>
                                              </div>
                                              <div class="mb-6 mt-6">
                                                  <label class="form-label" for="ecommerce-product-name">Affected hardware</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>
                                          </div>
                                      </div>
                                      <!-- /Product Information -->
                                      <!-- Media -->
                                      <div class="card mb-6">
                                          <div class="card-header d-flex justify-content-between align-items-center">
                                              <h5 class="mb-0 card-title">Attachment</h5>
                                          </div>
                                          <div class="card-body">
                                              <form action="https://demos.themeselection.com/upload" class="dropzone needsclick p-0 dz-clickable" id="dropzone-basic">
                                                  <div class="dz-message needsclick">
                                                      <p class="h4 needsclick pt-4 mb-2">Drag and drop your image here</p>
                                                      <p class="h6 text-muted d-block fw-normal mb-2">or</p>
                                                      <span class="note needsclick btn btn-sm btn-label-primary" id="btnBrowse">Browse image</span>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>
                                      <div class="mb-6 col ecommerce-select2-dropdown">
                                                  <label class="form-label mb-1" for="status-org">How urgently does this need to be fixed? </label>
                                                  <div class="position-relative"><select id="status-org" class="select2 form-select select2-hidden-accessible" data-placeholder="Published" data-select2-id="status-org" tabindex="-1" aria-hidden="true">
                                                    <option value="" data-select2-id="12">Published</option>
                                                    <option value="Published">Published</option>
                                                    <option value="Scheduled">Scheduled</option>
                                                    <option value="Inactive">Inactive</option>
                                                  </select>
                                                  </span>
             
                                                </div>
                                      </div>
                                      <div class="mb-6 col ecommerce-select2-dropdown">
                                                  <label class="form-label mb-1" for="status-org">How big of an impact is the problem to you or the organization? </label>
                                                  <div class="position-relative"><select id="status-org" class="select2 form-select select2-hidden-accessible" data-placeholder="Published" data-select2-id="status-org" tabindex="-1" aria-hidden="true">
                                                    <option value="" data-select2-id="12">Published</option>
                                                    <option value="Published">Published</option>
                                                    <option value="Scheduled">Scheduled</option>
                                                    <option value="Inactive">Inactive</option>
                                                  </select>
                                                  </span>
             
                                                </div>
                                      </div>
                                      
                                      <div class="d-flex justify-content-end gap-2">
                                          <button type="button" class="btn btn-label-primary">Send</button>
                                          <button type="button" class="btn btn-label-primary">Cancel</button>
                                      </div>
                                  </div>
                              </div>
                          </div>
                     

                          <div class="accordion-body">
                              <div class="report-list-item rounded-2 mb-4">
                                  <div class="d-flex flex-row align-items-center card col-lg-10 mx-auto col-12 p-4">
                                      <div class="report-list-icon shadow-xs me-4">
                                          <img src="<?php echo base_url('');?>new-crm-assets\assets\img\pages\newhardware.svg" width="32" height="32" alt="Headphone">
                                      </div>
                                      <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
                                          <button class="btn me-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseExample3" aria-expanded="true" aria-controls="collapseExample3">
                                              <div class="d-flex flex-column align-items-start">
                                                  <span class="text-primary">Report a new hardware</span>
                                                  <p class="mb-0">For example, a new mouse or monitor.</p>
                                              </div>
                                          </button>
                                      </div> 
                                  </div>
                              </div>
                              
                              <div class="collapse" id="collapseExample3">
                                  <div class="col-12 col-lg-10 mx-auto">
                                      <!-- Product Information -->
                                      <div class="card mb-6">
                                          <div class="card-body">
                                              <div class="mb-6">
                                                  <label class="form-label" for="ecommerce-product-name">Summarize the problem</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>
                                              <!-- Description -->
                                              <div>
                                                  <label class="mb-1">Describe what happened and how it occurred</label>
                                                  <div class="form-control p-0">
                                                      <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                          <div class="d-flex justify-content-start">
                                                              <span class="ql-formats me-0">
                                                                  <button class="ql-bold" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z"></path><path class="ql-stroke" d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z"></path></svg></button>
                                                                  <button class="ql-italic" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="13" y1="4" y2="4"></line><line class="ql-stroke" x1="5" x2="11" y1="14" y2="14"></line><line class="ql-stroke" x1="8" x2="10" y1="14" y2="4"></line></svg></button>
                                                                  <button class="ql-underline" type="button"><svg viewBox="0 0 18 18"><path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path><rect class="ql-fill" height="1" rx="0.5" ry="0.5" width="12" x="3" y="15"></rect></svg></button>
                                                                  <button class="ql-list" value="ordered" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="7" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="7" x2="15" y1="14" y2="14"></line><line class="ql-stroke ql-thin" x1="2.5" x2="4.5" y1="5.5" y2="5.5"></line><path class="ql-fill" d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z"></path><path class="ql-stroke ql-thin" d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156"></path><path class="ql-stroke ql-thin" d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109"></path></svg></button>
                                                                  <button class="ql-list" value="bullet" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line><line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line><line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line><line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line><line class="ql-stroke" x1="3" x2="3" y1="9" y2="9"></line><line class="ql-stroke" x1="3" x2="3" y1="14" y2="14"></line></svg></button>
                                                                  <button class="ql-link" type="button"><svg viewBox="0 0 18 18"><line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line><path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path><path class="ql-even ql-stroke" d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z"></path></svg></button>
                                                                  <button class="ql-image" type="button"><svg viewBox="0 0 18 18"><rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect><circle class="ql-fill" cx="6" cy="7" r="1"></circle><polyline class="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline></svg></button>
                                                              </span>
                                                          </div>
                                                      </div>
                                                      <div class="comment-editor border-0 pb-6 ql-container ql-snow" id="ecommerce-category-description"><div class="ql-editor ql-blank" data-gramm="false" contenteditable="true" data-placeholder=""><p><br></p></div><div class="ql-clipboard" contenteditable="true" tabindex="-1"></div><div class="ql-tooltip ql-hidden"><a class="ql-preview" rel="noopener noreferrer" target="_blank" href="about:blank"></a><input type="text" data-formula="e=mc^2" data-link="https://quilljs.com" data-video="Embed URL"><a class="ql-action"></a><a class="ql-remove"></a></div></div>
                                                  </div>
                                              </div>

                                              <div class="mt-4">
                                                  <label class="form-label" for="ecommerce-product-name">Affected hardware</label>
                                                  <input type="text" class="form-control" id="ecommerce-product-name" placeholder="Product title" name="productTitle" aria-label="Product title">
                                              </div>
                                          </div>
                                      </div>
                                      <!-- /Product Information -->

                                      <!-- Media -->
                                      <div class="card mb-6">
                                          <div class="card-header d-flex justify-content-between align-items-center">
                                              <h5 class="mb-0 card-title">Attachment</h5>
                                          </div>
                                          <div class="card-body">
                                              <form action="https://demos.themeselection.com/upload" class="dropzone needsclick p-0 dz-clickable" id="dropzone-basic">
                                                  <div class="dz-message needsclick">
                                                      <p class="h4 needsclick pt-4 mb-2">Drag and drop your image here</p>
                                                      <p class="h6 text-muted d-block fw-normal mb-2">or</p>
                                                      <span class="note needsclick btn btn-sm btn-label-primary" id="btnBrowse">Browse image</span>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>
                                      <div class="mb-6 col ecommerce-select2-dropdown">
                                                  <label class="form-label mb-1" for="status-org">How urgently does this need to be fixed? </label>
                                                  <div class="position-relative"><select id="status-org" class="select2 form-select select2-hidden-accessible" data-placeholder="Published" data-select2-id="status-org" tabindex="-1" aria-hidden="true">
                                                    <option value="" data-select2-id="12">Published</option>
                                                    <option value="Published">Published</option>
                                                    <option value="Scheduled">Scheduled</option>
                                                    <option value="Inactive">Inactive</option>
                                                  </select>
                                                  </span>
             
                                                </div>
                                      </div>
                                      <div class="mb-6 col ecommerce-select2-dropdown">
                                                  <label class="form-label mb-1" for="status-org">How big of an impact is the problem to you or the organization? </label>
                                                  <div class="position-relative"><select id="status-org" class="select2 form-select select2-hidden-accessible" data-placeholder="Published" data-select2-id="status-org" tabindex="-1" aria-hidden="true">
                                                    <option value="" data-select2-id="12">Published</option>
                                                    <option value="Published">Published</option>
                                                    <option value="Scheduled">Scheduled</option>
                                                    <option value="Inactive">Inactive</option>
                                                  </select>
                                                  </span>
             
                                                </div>
                                      </div>
                                      
                                      <div class="d-flex justify-content-end gap-2">
                                          <button type="button" class="btn btn-label-primary">Send</button>
                                          <button type="button" class="btn btn-label-primary">Cancel</button>
                                      </div>
                                  </div>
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



              $("#getitbtn").click(function(e) {
                  e.preventDefault();
              
                  var description = $('#description').html(); 
                  var formdata = new FormData($("#getitform")[0]);
                  formdata.append('description', description);  
                   
                   alert('description');
                 

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_getitData'); ?>',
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
                            $('#getitform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            // window.location.href = response.redirect_url;  
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });


              $("#systembtn").click(function(e) {
                  e.preventDefault();
              
                  var desc_system = $('#desc_system').html(); 
                  var formdata = new FormData($("#systemform")[0]);
                  formdata.append('desc_system', desc_system);  
                   
                   alert('desc_system');
                 

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_system'); ?>',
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
                            // window.location.href = response.redirect_url;  
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });


              $("#problembtn").click(function(e) {
                  e.preventDefault();
              
                  var desc_problem = $('#desc_problem').html(); 
                  var formdata = new FormData($("#reportform")[0]);
                  formdata.append('desc_problem', desc_problem);  
                   
                   alert('desc_problem');
                 

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_problem'); ?>',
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
                            $('#reportform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            // window.location.href = response.redirect_url;  
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });


              $("#hardwarebtn").click(function(e) {
                  e.preventDefault();
              
                  var desc_hardware = $('#desc_hardware').html(); 
                  var formdata = new FormData($("#hardwareform")[0]);
                  formdata.append('desc_hardware', desc_hardware);  
                   
                   alert('desc_problem');
                 

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_hardware'); ?>',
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
                            $('#hardwareform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            // window.location.href = response.redirect_url;  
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