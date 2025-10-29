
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

 
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
 
      <!-- Register Card -->
      <div class="card px-sm-6 px-0">
        <div class="card-body">
          <!-- Logo -->
          <div class="app-brand justify-content-center mb-6">
           
          </div>

          <!-- /Logo -->
          <!-- <h4 class="mb-1">Adventure starts here 🚀</h4>
          <p class="mb-6">Make your app management easy and fun!</p> -->

          <h4 class="mb-1">Basic Details of Company here 🚀</h4>
          <p class="mb-6">Make your app management easy and fun!</p>


          <form  action="#" id="companyForm" enctype="multipart/form-data" class="mb-6">
            <div class="mb-6">
            <input type="hidden" class="form-control" id="id" name="id" value ="<?= $user['id']; ?>">
              <label for="cName" class="form-label">Company Name</label>
              <input type="text" class="form-control" id="cName" name="cName" placeholder="Enter your Company Name" autofocus>
              <span id="cnameError" class="text-danger" ></span>
            </div>

            <div class="mb-6">
              <label for="cContact" class="form-label">Company Contact</label>
              <input type="text" class="form-control" id="cContact" name="cContact" placeholder="Enter your Company Contact" autofocus>
              <span id="ccontactError" class="text-danger" ></span>
            </div>

            <div class="mb-6">
              <label for="cEmail" class="form-label">Company Email</label>
              <input type="text" class="form-control" id="cEmail" name="cEmail" placeholder="Enter your Company Email" autofocus>
              <span id="emailError" class="text-danger" ></span>
            </div>
            

            <div class="mb-6">
              <label for="country" class="form-label"> Country</label>
              <input type="text" class="form-control" id="country" name="country" placeholder="Enter your email">
              <span class="text-danger" id="countryError"></span>
            </div>

            <div class="mb-6">
              <label for="state" class="form-label"> State </label>
              <input type="text" class="form-control" id="state" name="state" placeholder="Enter your username">
              <span id="usernameError" class="text-danger" ></span>
            </div>

            <div class="mb-6">
              <label for="city" class="form-label"> City </label>
              <input type="text" class="form-control" id="city" name="city" placeholder="Enter your username">
              <span id="cityError" class="text-danger" ></span>
            </div>


            <button id="companybtn" class="btn btn-primary d-grid w-100"> Save </button>

          </form>





 
          <p class="text-center">
            <span>Already have an account?</span>
            <a href="<?php echo base_url('login')?>">
              <span>Sign in instead</span>
            </a>
          </p>
 
          <!-- <div class="divider my-6">
            <div class="divider-text">or</div>
          </div>
 
          <div class="d-flex justify-content-center">
            <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-facebook me-1_5">
              <i class='bx bxl-facebook-circle'></i>
            </a>
 
            <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-twitter me-1_5">
              <i class="tf-icons bx bxl-twitter"></i>
            </a>
 
            <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-github me-1_5">
              <i class='bx bxl-github'></i>
            </a>
 
            <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-google-plus">
              <i class="tf-icons bx bxl-google"></i>
            </a>
          </div> -->

        </div>
      </div>
      <!-- Register Card -->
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

              $("#companybtn").click(function(e) {
                  e.preventDefault();
                
                  var formdata = new FormData($("#companyForm")[0]); 
                  alert(formdata);

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_company'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        
                        if (response.status === 'error') {
                          if (response.errors.cname) {
                            $('#cnameError').html(response.errors.cname);
                          }
                          if (response.errors.cContact) {
                              $('#cContactError').html(response.errors.cContact);
                          }
                          if (response.errors.cemail) {
                              $('#cemailError').html(response.errors.cemail);
                          }
                          

                        } else if (response.status === 'success') {
                            $('#companyForm')[0].reset();
                            toastr.success('Save Data Successfully');
                            window.location.href = response.redirect_url;  
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });

    });
</script>
