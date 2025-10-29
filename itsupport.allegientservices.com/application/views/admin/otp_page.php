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
 
                    <form  action="#" enctype="multipart/form-data" class="mb-6">
                    <div class="mb-3">
                        
                        
                        <p class="mb-2">Type your 6 digit otp</p>
                        <div class="d-flex justify-content-between">
                            <?php for ($i = 0; $i < 6; $i++): ?>
                                <input type="tel" name="otp[]" maxlength="1" class="form-control text-center me-1 otp-box" style="width: 45px; height: 50px;" required>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <button type="submit" id="Otp_admin" class="btn btn-primary d-grid w-100"> Verify OTP </button>
 
                </form>
                
                <form action="#" id="forget_Psd_Form" enctype="multipart/form-data" class="mb-6">
                    <div class="text-center d-flex mt-3 gap-2">
                         <input type="hidden" class="form-control" id="admin_id" name="admin_id" value ="<?= $admin_id; ?>">
                            <span class = "mt-3">didn't get the code ? </span> 
                            <button type="submit" id="forget_psd" class="btn btn-primary d-grid w-20"> Resend </button>
                    </div>
                </form>
                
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

        $("#Otp_admin").click(function(e) {
                e.preventDefault();
                // alert('test1')
            // Collect 6-digit OTP into one string
            let otp = '';
            $('input[name="otp[]"]').each(function() {
                otp += $(this).val();
            });

            if (otp.length !== 6 || !/^\d{6}$/.test(otp)) {
                toastr.error("Please enter a valid 6-digit OTP.");
                return;
            }
            // Send AJAX request
            $.ajax({
                url: '<?= base_url('LoginController/verify_otp_Admin'); ?>',
                type: 'POST',
                data: { otp: otp },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // toastr.success(response.message);
                        window.location.href = response.redirect_url;
                    } else {
                        toastr.error(response.message || 'Invalid OTP.');
                    }
                },
                error: function(jqXHR, textStatus) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });
        
        // Resend Otp
        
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
                
                // success: function(response) {
                //     if (response.status === 'error') {
                //         if (response.errors.email) {
                //             $('#emailError').html(response.errors.email);
                //         }

                //     } else if (response.status === 'success') {
                //         // $('#forget_Psd_Form')[0].reset();
                //         // toastr.success(response.message);
                //         window.location.href = response.redirect_url;
                //     }
                // },
                // error: function(jqXHR, textStatus, errorThrown) {
                //     toastr.error('An error occurred: ' + textStatus);
                // }
                
                success: function(response) {
                    if (response.status === 'success') {
                        // toastr.success(response.message);
                        window.location.href = response.redirect_url;
                    } else {
                        toastr.error(response.message || 'Invalid OTP.');
                    }
                },
                error: function(jqXHR, textStatus) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });

    


    });
</script>
