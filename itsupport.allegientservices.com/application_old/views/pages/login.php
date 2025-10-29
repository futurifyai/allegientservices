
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
<!-- Login -->
<div class="card px-sm-6 px-0">
<div class="card-body">
    <div class="app-brand justify-content-center">

    </div>
   

 
            <form id="loginform" enctype="multipart/form-data" class="mb-6 fv-plugins-bootstrap5 fv-plugins-framework" novalidate="novalidate">
                <div class="mb-6 form-control-validation fv-plugins-icon-container">
                    <label for="email" class="form-label">Email or Username</label>
                    <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email or username" autofocus="">
                    <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                    <span id="emailError" class ="text-danger"> </span>
                </div>

                <div class="mb-6 form-password-toggle form-control-validation fv-plugins-icon-container">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-group input-group-merge has-validation">
                    <input type="password" id="password" class="form-control" name="password" placeholder="············" aria-describedby="password">
                    <span class="input-group-text cursor-pointer"><i class="icon-base bx bx-hide"></i></span>
                </div>
                <span id="passwordError" class ="text-danger"> </span>

                <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div>
                </div>
                <span id="messageError" class ="text-danger"> </span>
                <div class="mb-7">
                    <div class="d-flex justify-content-between">
                    <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="remember-me">
                    <label class="form-check-label" for="remember-me"> Remember Me </label>
                </div>

                <!-- <a href="auth-forgot-password-basic.html">
                    <span>Forgot Password?</span>
                </a> -->

                </div>
                </div>
                <div class="mb-6">
                <button class="btn btn-primary d-grid w-100" type="submit" id="login">Login</button>
                </div>
                <input type="hidden">
            </form>
 
            <p class="text-center">
                <span>New on our platform?</span>
                <a href="<?php echo base_url('signup'); ?>">
                <span>Create an account</span>
                </a>
            </p>


 
            <div class="divider my-6">
                <div class="divider-text">or</div>
                </div>
 
            <div class="d-flex justify-content-center">
<a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-facebook me-1_5">
<i class="icon-base bx bxl-facebook-circle icon-20px"></i>
</a>
 
              <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-twitter me-1_5">
<i class="icon-base bx bxl-twitter icon-20px"></i>
</a>
 
              <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-github me-1_5">
<i class="icon-base bx bxl-github icon-20px"></i>
</a>
 
              <a href="javascript:;" class="btn btn-sm btn-icon rounded-circle btn-text-google-plus">
<i class="icon-base bx bxl-google icon-20px"></i>
</a>
</div>
</div>
</div>
<!-- /Login -->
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

              $("#login").click(function(e) {
                  e.preventDefault(); 
                  var formdata = new FormData($("#loginform")[0]); 
                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_login'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        if (response.status === 'error') {

                           
                            if (response.errors.email) {
                                $('#emailError').html(response.errors.email);
                            }
                            if (response.errors.password) {
                                $('#passwordError').html(response.errors.password);
                            }

                            if (response.errors.message) {
                                $('#messageError').html(response.errors.message);
                            }
                           
                           
                        } else if (response.status === 'success') {
                            $('#loginform')[0].reset();
                            toastr.success('User Login Successfully');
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
