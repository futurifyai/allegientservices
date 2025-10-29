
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
 

          <form  action="#" id="addform" enctype="multipart/form-data" class="mb-6">
            <div class="mb-6">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" autofocus>
              <span id="usernameError" class="text-danger" ></span>
            </div>
            

            <div class="mb-6">
              <label for="email" class="form-label">Email</label>
              <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email">
              <span class="text-danger" id="emailError"></span>
            </div>

            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="password">Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
              <span class="text-danger" id="passwordError"></span>
            </div>


            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="cpassword"> Confirm Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="cpassword" class="form-control" name="cpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
              <span class="text-danger" id="cpassword_error"></span>
            </div>

            <div class="my-8">
              <div class="form-check mb-0 ms-2">
                <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms">
                <label class="form-check-label" for="terms-conditions">
                  I agree to
                  <a href="javascript:void(0);">privacy policy & terms</a>
                </label>
              </div>
            </div>

            <button type="submit" id="addbtn" class="btn btn-primary d-grid w-100"> Sign up </button>

          </form>





 
          <p class="text-center">
            <span>Already have an account?</span>
            <a href="<?php echo base_url('login')?>">
              <span>Sign in instead</span>
            </a>
          </p>
 
          <div class="divider my-6">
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
          </div>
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

              $("#addbtn").click(function(e) {
                  e.preventDefault();
                  
               
                  //  alert('description');
                  var formdata = new FormData($("#addform")[0]); 

                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_signIN'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        
                        if (response.status === 'error') {
                          if (response.errors.username) {
                            $('#usernameError').html(response.errors.username);
                          }
                          if (response.errors.email) {
                              $('#emailError').html(response.errors.email);
                          }
                          if (response.errors.password) {
                              $('#passwordError').html(response.errors.password);
                          }
                          
                          if (response.errors.cpassword) {
                              $('#cpassword_error').html(response.errors.cpassword);
                          }

                          // if (response.errors.login) {
                          //     $('#generalError').html(response.errors.login);
                          // }

                        } else if (response.status === 'success') {
                            $('#addform')[0].reset();
                            toastr.success('Sign Up successfully');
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
