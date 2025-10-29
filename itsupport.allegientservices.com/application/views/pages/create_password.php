<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath;
      ?>

 
<div class="container-xxl d-flex align-items-center justify-content-center min-vh-100">
    <div class="authentication-wrapper authentication-basic container-p-y col-lg-4 col-m d-4 col-sm-12 col-12 mx-auto">
        <div class="authentication-inner">
            <!-- Login -->
            <div class="card px-sm-6 px-0">
                <div class="card-body">
 
                    <div class="app-brand justify-content-center mb-4">
                        <a href="javascript:void(0);" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo mb-3">
                                <img src="<?= base_url('new-crm-assets/assets/img/pages/Allegient.png'); ?>" alt=""
                                    style="max-height: 50px;">
                                <span>
                        </a>
                    </div>
 
                    <h4 class="mb-1">Create Password? 🔒</h4>
                    <p class="mb-6">Enter your email and we'll send you instructions to reset your password</p>
                 
                    <form action="#" id="createPasswordForm" enctype="multipart/form-data" class="mb-6">
                        <div class="mb-6">
                          
                            <input type="hidden" class="form-control" id="cust_id" name="cust_id" value = "<?=$cust_id?>">
                           
                        </div>

                        <div class="mb-6 form-password-toggle">
                            <label for="password" class="form-label">Create New Password</label>
                              <div class="input-group input-group-merge">
                                 <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            <!--<input type="password" class="form-control" id="password" name="password" placeholder="Create New Password">-->
                            <span class="text-danger" id="passwordError"></span>
                        </div>

                        <div class="mb-6 form-password-toggle">
                            <label for="cpassword" class="form-label">Confirm Password</label>
                            <div class="input-group input-group-merge">
                             <input type="password" id="cpassword" class="form-control" name="cpassword" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            <!--<input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm Password">-->
                            <span class="text-danger" id="cpasswordError"></span>
                        </div>

                        <span id="messageError" class="text-danger"></span>
                        <button type="submit" id="create_password" class="btn btn-primary d-grid w-100"> Save </button>
                    </form>

                    <div class="text-center">
                        <a href="<?php echo base_url('login')?>" class="d-flex justify-content-center">
                            <i class="icon-base bx bx-chevron-left me-1"></i>
                            Back to login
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



<script>
    document.querySelectorAll('.otp-box').forEach((input, index, inputs) => {
        input.addEventListener('input', () => {
            if (input.value.length === 1 && index < inputs.length - 1) {
                inputs[index + 1].focus();
            }
        });
 
        input.addEventListener('keydown', (e) => {
            if (e.key === "Backspace" && !input.value && index > 0) {
                inputs[index - 1].focus();
            }
        });
    });
</script>

<!-- Your custom script -->
<script>
  
 $(document).ready(function() {
        $("#create_password").click(function(e) {
            e.preventDefault();
            
             let password = $('#password').val();
            // Clear previous error messages
            $('#passwordError, #cpasswordError, #messageError').html('');
            
            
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


            var formdata = new FormData($("#createPasswordForm")[0]);

            $.ajax({
                url: '<?= base_url('Ui_Controller/create_Password_Save'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formdata,
                success: function(response) {
                    if (response.status === 'error') {
                        // if (response.errors.email) {
                        //     $('#emailError').html(response.errors.email);
                        // }
                        if (response.errors.password) {
                            $('#passwordError').html(response.errors.password);
                        }
                        if (response.errors.cpassword) {
                            $('#cpasswordError').html(response.errors.cpassword);
                        }
                    } else if (response.status === 'success') {
                        $('#createPasswordForm')[0].reset();
                        toastr.success(response.message);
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
