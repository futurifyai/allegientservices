<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
<div class="content-wrapper">

        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">
            
            
<!-- Accordion -->
<h4>Get Started</h4>
<div class="row g-6">
  <div class="col-md">
    <p class="text-primary fw-medium">Get to know your service project</p>
    <div class="accordion mt-4" id="accordionExample">
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingOne">
          <button type="button" class="accordion-button collapsed"  style="padding:2rem;"   data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="false" aria-controls="accordionOne">
           <span class="badge badge-center rounded-pill bg-primary">1</span> &nbsp; Channels are where your customers can contact you
          </button>
        </h2>

        <div id="accordionOne" class="accordion-collapse collapse" data-bs-parent="#accordionExample" style="">
          <div class="accordion-body">
            <div class="card-body pt-6">
              <ul class="p-0 m-0">
              <li class="d-flex align-items-center mb-7">
                <div class="avatar flex-shrink-0 me-3">
                  <i class="fis fi fi-in rounded-circle fs-2"></i>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">Portal <span>
                        <svg width="24" height="24" viewBox="0 0 24 24" role="presentation">
                      <g fill-rule="evenodd"><circle cx="12" cy="12" r="10" fill="currentcolor">
                          
                      </circle>
                      <circle cx="12" cy="18" r="1" fill="inherit"></circle><path fill="inherit" d="M15.89 9.05a3.98 3.98 0 0 0-2.957-2.942C10.321 5.514 8.017 7.446 8 9.95l.005.147a.99.99 0 0 0 .982.904c.552 0 1-.447 1.002-.998a2.004 2.004 0 0 1 4.007-.002c0 1.102-.898 2-2.003 2H12a1 1 0 0 0-1 .987v2.014a1.001 1.001 0 0 0 2.004 0v-.782c0-.217.145-.399.35-.472A3.99 3.99 0 0 0 15.89 9.05"></path></g>
                    </svg>
                    </span></h6>
                    <small class="d-block">
                      <a href="<?= $portal['portalurl']?>" id="portal-link" target="_blank"><?= $portal['portalurl']; ?>
                      </a>&nbsp;&nbsp;
                      <i class="fa-solid fa-copy fs-5" id="copy-icon" style="cursor: pointer;"></i>
                    </small>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <!-- <a href="<?php echo base_url('portal'); ?>" class="btn" style="background-color: rgba(105, 108, 255, .16) !important;">Customize portal</a> -->

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewCCModal"> Portal </button>
                  </div>
                </div>
              </li>


              </ul>
            </div>
          </div>
        </div>
      </div>
      <div class="card accordion-item">
        <h2 class="accordion-header" id="headingTwo">
          <button type="button" class="accordion-button collapsed" style="padding:2rem;" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
           <span class="badge badge-center rounded-pill bg-primary">2</span> &nbsp; Request types collect and categorize information from customers
          </button>
        </h2>
        <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample" style="">
          <div class="accordion-body">
          <div class="card">
          <div class="table-responsive text-nowrap">
            <table class="table table-borderless">
                <thead style="border-bottom: 1px solid darkgray;">
                  <tr>
                    <th>Request type</th>
                    <th>Description</th>
                  </tr>
                </thead>
                <tbody>
                  <tr style="font-size:0.9rem;">
                    <td><i class="fas fa-headphones fa-md text-primary me-4"></i>IT help</td>
                    <td>Get general tech support, like help with the Wi-Fi or printing.</td>
                  </tr>
                  <tr style="font-size:0.9rem;">
                    <td><i class="fas fa-laptop-code fa-md text-primary me-4"></i>Computer support</td>
                    <td>If you have problems with your laptop, let us know here.</td>
                  </tr>
                  <tr style="font-size:0.9rem;">
                    <td><i class="fas fa-dollar-sign fa-circle fa-md text-primary me-4"></i>Purchase under $100</td>
                    <td>Order something small, like a keyboard. If it's under $100, you don't need approval.</td>
                  </tr>
                  <tr style="font-size:0.9rem;">
                    <td><i class="fas fa-user-circle fa-md text-primary me-4"></i>Employee exit</td>
                    <td>Moving on to better things? Start your transition here.</td>
                  </tr>
                </tbody>
            </table>
          </div>
 </div>
 <div class="user-progress d-flex align-items-center gap-1 mt-2 justify-content-end">
    <a href="javascript:void(0)" class="btn" style="background-color: rgba(105, 108, 255, .16) !important;">View all requests type</a>
</div>

        </div>
      </div>
    </div>
    <div class="card accordion-item">
        <h2 class="accordion-header" id="headingThree">
          <button type="button" class="accordion-button collapsed" style="padding:2rem;" data-bs-toggle="collapse" data-bs-target="#accordionThree" aria-expanded="false" aria-controls="accordionThree">
           <span class="badge badge-center rounded-pill bg-primary">3</span> &nbsp; Queues and the board display everything your team needs to respond to
          </button>
        </h2>
        <div id="accordionThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
          <div class="accordion-body">
          <div class="card-body pt-6">
              <ul class="p-0 m-0">
                <li class="d-flex align-items-center mb-7">
                  <div class="avatar flex-shrink-0 me-3">
                  <i class="fis fi fi-in rounded-circle fs-2"></i>
                  </div>
                  <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div class="me-2">
                      <h6 class="mb-0">Queues</h6>
                        <small>A view of your issues in a list. Each queue can be filtered to display only certain issues. Create as many queues as you need.</small>
                    </div>
                    <div class="user-progress d-flex align-items-center gap-1">
                      <a href="javascript:void(0)" class="btn" style="background-color: rgba(105, 108, 255, .16) !important;">View queue</a>
                    </div>
                  </div>
                </li>
                <li class="d-flex align-items-center mb-7">
                  <div class="avatar flex-shrink-0 me-3">
                  <i class="fis fi fi-in rounded-circle fs-2"></i>
                  </div>
                  <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="d-flex align-items-center">
                        <div class="me-2">
                          <h6 class="mb-0">Boards</h6>
                          <small>See all your issues at once based on status.</small>
                        </div>
                      </div>
                    <div class="user-progress d-flex align-items-center gap-1">
                      <a href="javascript:void(0)" class="btn" style="background-color: rgba(105, 108, 255, .16) !important;">View board</a>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
  </div>
</div>
<!--/ Accordion -->

<!--/ Advance Styling Options -->

          </div>
          <!-- / Content -->

          <div class="content-backdrop fade"></div>
        </div>

         <!-- Start Portal form Modal -->
      <div class="modal fade" id="addNewCCModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
          <div class="modal-content">
            <div class="modal-body">
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              <div class="text-center mb-6">
                <h4 class="mb-2"> Update Portal </h4>
              </div>
              <form class="row g-6" id="portalform" enctype="multipart/form-data">
              
                <div class="col-12">
                  <label class="form-label w-100" for="modalAddCard"> Portal URL</label>
                  <input type="hidden" id="id" name ="id"  class="form-control credit-card-mask formfield" value ="<?= $portal['id'];?>">
                  <div class="input-group input-group-merge">
                 
                  <input type="text" id="portalurl" name ="portalurl" class="form-control credit-card-mask formfield" value ="<?= $portal['portalurl'];?>"/>

                
                  </div>
                </div>

                <div class="col-12 ">
                <p class="fw-semibold">Service project information</p>
                  <label class="form-label" for="portalname">Portal Name*</label>
                 <input type="text" id="portalname" name= "portalname" class="form-control" placeholder="Demo service project" value ="<?= $portal['portalname'];?>" />
                </div>

                <div class="col-md-12">
                    <label class="form-label" for="portaltext">Introduction text</label>
                    <label class="mb-1">Describe what happened and how it occurred</label>
                    <input type="text" id="description" name= "description" class="form-control" placeholder="Welcome to Demo service project's portal! " value ="<?= $portal['portaltext'];?>" />                   
                                             
                </div>


                <div class="col-12 ">
                  <label class="form-label" for="image">Blog image </label>
                  <input class="form-control" type="file" id="image" name="image">
                  <img src="<?= base_url('') . 'uploads/' . $portal['file']; ?>" alt="image" class="img-fluid" style="max-width: 100px;">
                </div>
    
                <div class="col-12 text-center">
                  <button type="submit" id="portalbtn" class="btn btn-primary me-3"> Update </button>
                  <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    <!--/ End Portal Modal -->
   

<?php $this->load->view('admin/common/footer');?>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Your custom script -->
<script>
    
    $(document).ready(function() {
              $("#portalbtn").click(function(e) {
                  e.preventDefault();
                  var formdata = new FormData($("#portalform")[0]);  

                  $.ajax({
                      url: '<?= base_url('BaseController/save_portal'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        
                        if (response.status === 'error') {
                          toastr.success('Portal Update Successfully');
                          
                        } else if (response.status === 'success') {
                            $('#portalform')[0].reset();
                            $('#modal')[0].model('hide');
                            
                            toastr.success('Portal Update Successfully');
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


<script>
                  // Select the copy icon and email link
                  const copyIcon = document.getElementById('copy-icon');
                  const emailLink = document.getElementById('email-link');

                  // Event listener for copy icon click
                  copyIcon.addEventListener('click', function() {
                    // Create a temporary input element to hold the email link
                    const tempInput = document.createElement('input');
                    tempInput.value = emailLink.textContent.trim(); // Get the email address
                    document.body.appendChild(tempInput);
                    
                    // Select the content of the input
                    tempInput.select();
                    tempInput.setSelectionRange(0, 99999); // For mobile devices

                    // Execute the copy command
                    document.execCommand('copy');

                    // Remove the temporary input
                    document.body.removeChild(tempInput);

                    // Optionally, alert the user
                    alert('Email address copied to clipboard!');
                  });
                </script>

                <!-- copy to clipboard -->
              <script>
                // Select the copy icon and portal link
                const copyIcons = document.getElementById('copy-icon');
                const portalLink = document.getElementById('portal-link');

                // Event listener for copy icon click
                copyIcons.addEventListener('click', function() {
                  // Create a temporary input element to hold the URL
                  const tempInput = document.createElement('input');
                  tempInput.value = portalLink.textContent.trim(); // Get the portal URL
                  document.body.appendChild(tempInput);
                  
                  // Select the content of the input
                  tempInput.select();
                  tempInput.setSelectionRange(0, 99999); // For mobile devices

                  // Execute the copy command
                  document.execCommand('copy');

                  // Remove the temporary input
                  document.body.removeChild(tempInput);

                  // Optionally, alert the user
                  alert('Portal URL copied to clipboard!');
                });
              </script>

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



</script>
