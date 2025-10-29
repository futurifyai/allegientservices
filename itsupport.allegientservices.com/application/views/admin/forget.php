<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr"
      data-theme="theme-default"
      data-assets-path="<?= base_url('new-crm-assets/assets/'); ?>"
      data-template="vertical-menu-template"
      data-style="light">
 
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Login Cover</title>
 
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('new-crm-assets/assets/img/favicon/favicon.ico'); ?>" />
   

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/boxicons.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/fontawesome.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/flag-icons.css') ?>" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/rtl/core.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/rtl/theme-default.css'); ?>" />
 
    <!-- Page CSS -->
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/pages/page-auth.css'); ?>" />
 
    <!-- Helpers -->
    <script src="<?= base_url('new-crm-assets/assets/vendor/js/helpers.js'); ?>"></script>
    <script src="<?= base_url('new-crm-assets/assets/js/config.js'); ?>"></script>


    <script>
                // Get the password input and the toggle icon
        const togglePassword = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password');

        // Toggle password visibility
        togglePassword.addEventListener('click', function () {
            // Check if the password field is of type password or text
            if (passwordField.type === 'password') {
                passwordField.type = 'text'; // Show password
                togglePassword.innerHTML = '<i class="bx bx-show"></i>'; // Change icon to eye open
            } else {
                passwordField.type = 'password'; // Hide password
                togglePassword.innerHTML = '<i class="bx bx-hide"></i>'; // Change icon to eye closed
            }
        });

    </script>
</head>
 
<body>

 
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
 
                    <h4 class="mb-1">Forgot Password? 🔒</h4>
                    <p class="mb-6">Enter your email and we'll send you instructions to reset your password</p>
                 
                    <form action="#" id="forget_Psd_Form" enctype="multipart/form-data" class="mb-6">
                        <div class="mb-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" autofocus>
                            <span id="emailError" class="text-danger"></span>
                        </div>

                        <span id="messageError" class="text-danger"></span>
                        <button type="submit" id="forget_psd" class="btn btn-primary d-grid w-100">Forgot Password</button>
                    </form>

                    <div class="text-center">
                        <a href="<?php echo base_url('admin')?>" class="d-flex justify-content-center">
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
 

</body>
</html>
   
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
        $("#forget_psd").click(function(e) {
            e.preventDefault();
            $('#emailError, #messageError').html('');
            var formdata = new FormData($("#forget_Psd_Form")[0]);

            $.ajax({
                url: '<?= base_url('LoginController/forget_Psd'); ?>',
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

                    } else if (response.status === 'success') {
                        // $('#forget_Psd_Form')[0].reset();
                        // toastr.success(response.message);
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
