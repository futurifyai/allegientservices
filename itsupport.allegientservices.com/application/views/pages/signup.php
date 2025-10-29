
<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
   ?>

 
<div class="container-xxl  d-flex align-items-center justify-content-center min-vh-100">
  <div class="authentication-wrapper authentication-basic container-p-y col-lg-4 col-md-4 col-sm-12 col-12 mx-auto">
    <div class="authentication-inner">
 
      <!-- Register Card -->
      <div class="card px-sm-6 px-0">
        <div class="card-body">
        <div class="app-brand justify-content-center">
            <a href="#" class="app-brand-link gap-2">
              <span class="app-brand-logo demo mb-2">

               <img src="<?= base_url('new-crm-assets/assets/img/pages/Allegient.png'); ?>" alt="" style="max-height: 50px;">
  
               </span>
            
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-1 mt-2">Welcome to Allegient! 👋</h4>
          <p class="mb-6">Make your app management easy and fun!</p>

         
          <form  action="#" id="addform" enctype="multipart/form-data" class="mb-6">
              
            <div class="mb-6">
              <label for="comp_name" class="form-label">Company Name</label>
              <input type="text" class="form-control" id="comp_name" name="comp_name" placeholder="Enter your Company Name">
              <span id="comp_nameError" class="text-danger" ></span>
            </div>
              
            <div class="mb-6">
              <label for="username" class="form-label">Username</label>
              <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username">
              <span id="usernameError" class="text-danger" ></span>
            </div>
            

            <div class="mb-6">
              <label for="email" class="form-label">Email</label>
              <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email">
              <span class="text-danger" id="emailError"></span>
              <span id="messageError" class="text-danger"></span>
            </div>
            
            <div class="mb-6">
              <label for="phone" class="form-label">Phone</label>
              <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter your Phone">
              <span id="phoneError" class="text-danger" ></span>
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
 
          <!--<div class="divider my-6">-->
          <!--  <div class="divider-text">or</div>-->
          <!--</div>-->
 
          <!--<div class="d-flex justify-content-center">-->
          <!--  <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-facebook me-1_5">-->
          <!--    <i class='bx bxl-facebook-circle'></i>-->
          <!--  </a>-->
 
          <!--  <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-twitter me-1_5">-->
          <!--    <i class="tf-icons bx bxl-twitter"></i>-->
          <!--  </a>-->
 
          <!--  <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-github me-1_5">-->
          <!--    <i class='bx bxl-github'></i>-->
          <!--  </a>-->
 
          <!--  <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-google-plus">-->
          <!--    <i class="tf-icons bx bxl-google"></i>-->
          <!--  </a>-->
          <!--</div>-->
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
        
            // Clear previous error messages
            $('#usernameError,#comp_nameError, #emailError,#phoneError, #passwordError, #cpassword_error, #messageError').html('');
            
           let compName = $('#comp_name').val().trim();
            let username = $('#username').val().trim();
            let email = $('#email').val().trim();
            let phone = $('#phone').val().trim();
            let password = $('#password').val();
            let cpassword = $('#cpassword').val();
            let isValid = true;
            
            // Validation patterns
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phonePattern = /^[0-9]{10}$/;
           
    
            // Company Name
            if (compName === '') {
                $('#comp_nameError').html('Company name is required.');
                isValid = false;
            } else if (compName.length < 2) {
                $('#comp_nameError').html('Company Name must be at least 2 characters.');
                isValid = false;
            }
            
            // Username
            if (username === '') {
                $('#usernameError').html('Username is required.');
                isValid = false;
            } else if (username.length < 2) {
                $('#usernameError').html('Username must be at least 2 characters.');
                isValid = false;
            }
            
            // Email
            if (email === '') {
                $('#emailError').html('Email is required.');
                isValid = false;
            } else if (!emailPattern.test(email)) {
                $('#emailError').html('Please enter a valid email address.');
                isValid = false;
            }
            
            // Phone
            if (phone === '') {
                $('#phoneError').html('Phone number is required.');
                isValid = false;
            
            } else if (/[^0-9]/.test(phone)) {
                // If contains anything other than digits
                $('#phoneError').html('Only digits are allowed. No letters or special characters.');
                isValid = false;
            
            } else if (phone.length > 10) {
                $('#phoneError').html('Phone number must be at least 10 digits.');
                isValid = false;
            
            }else if (phone.length < 10) {
                $('#phoneError').html('Phone number must be at least 10 digits.');
                isValid = false;
            
            }

            
           // Password
            if (password === '') {
                $('#passwordError').html('Password is required.');
                isValid = false;
            } else if (password.length < 8) {
                $('#passwordError').html('Password must be at least 8 characters.');
                isValid = false;
            } else if (!/[A-Z]/.test(password)) {
                $('#passwordError').html('Password must include at least one uppercase letter.');
                isValid = false;
            } else if (!/[a-z]/.test(password)) {
                $('#passwordError').html('Password must include at least one lowercase letter.');
                isValid = false;
            } else if (!/[0-9]/.test(password)) {
                $('#passwordError').html('Password must include at least one number.');
                isValid = false;
            } else if (!/[@$!%*?&]/.test(password)) {
                $('#passwordError').html('Password must include at least one special character (@$!%*?&).');
                isValid = false;
            }

            
            // Confirm Password
            if (cpassword === '') {
                $('#cpassword_error').html('Please confirm your password.');
                isValid = false;
            } else if (cpassword !== password) {
                $('#cpassword_error').html('Passwords do not match.');
                isValid = false;
            }
            
            // Terms and Conditions
            if (!$('#terms-conditions').is(':checked')) {
                toastr.error('You must agree to the terms and conditions.');
                isValid = false;
            }
            
            if (!isValid) {
                return; // Stop form submission if any validation fails
            }

                   
            var formdata = new FormData($("#addform")[0]);
        
            $.ajax({
                url: '<?= base_url('Ui_Controller/send_otp'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formdata,
                success: function(response) {
                    if (response.status === 'error') {
                        if (response.errors.comp_name) {
                            $('#comp_nameError').html(response.errors.comp_name);
                        }
                        
                        if (response.errors.username) {
                            $('#usernameError').html(response.errors.username);
                        }
                        if (response.errors.email) {
                            // $('#emailError').html(response.errors.email);
                            $('#messageError').html(response.errors.email);
                        }
                        
                        if (response.errors.phone) {
                            $('#phoneError').html(response.errors.phone);
                        }
                        
                        if (response.errors.password) {
                            $('#passwordError').html(response.errors.password);
                        }
                        if (response.errors.cpassword) {
                            $('#cpassword_error').html(response.errors.cpassword);
                        }
                    } else if (response.status === 'success') {
                        $('#addform')[0].reset();
                        toastr.success(response.message);
                        window.location.href = response.redirect_url;  // Show success toast
                        // Optionally redirect or open OTP input modal here
                        // Example: $('#otpModal').modal('show');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
        });
    });


    });
</script>
