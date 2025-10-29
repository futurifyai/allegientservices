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
 
                    <h4 class="mb-1">Forgot Password? 🔒</h4>
                    <p class="mb-6">Enter your email and we'll send you instructions to reset your password</p>
                 
                    <form action="#" id="forgetPasswordForm" enctype="multipart/form-data" class="mb-6">
                        <div class="mb-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" autofocus>
                            <span id="emailError" class="text-danger"></span>
                        </div>

                        <!-- <div class="mb-6">
                            <label for="password" class="form-label">Create New Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Create New Password">
                            <span class="text-danger" id="passwordError"></span>
                        </div>

                        <div class="mb-6">
                            <label for="cpassword" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Confirm Password">
                            <span class="text-danger" id="cpasswordError"></span>
                        </div> -->

                        <span id="messageError" class="text-danger"></span>
                        <button type="submit" id="forget_password" class="btn btn-primary d-grid w-100">Forgot Password</button>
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


        // $("#forget_password").click(function(e) {
        //     e.preventDefault();

        //     // Clear previous error messages
        //     $('#emailError, #passwordError, #cpassword_error, #messageError').html('');

        //     var formdata = new FormData($("#forgetPasswordForm")[0]);

        //     $.ajax({
        //         url: '<?= base_url('Ui_Controller/forget_Password'); ?>',
        //         method: 'POST',
        //         contentType: false,
        //         processData: false,
        //         dataType: 'json',
        //         data: formdata,
        //         success: function(response) {
        //             if (response.status === 'error') {
        //                 if (response.errors.email) {
        //                     // $('#emailError').html(response.errors.email);
        //                     $('#messageError').html(response.errors.email);
        //                 }
        //                 if (response.errors.password) {
        //                     $('#passwordError').html(response.errors.password);
        //                 }
        //                 if (response.errors.cpassword) {
        //                     $('#cpassword_error').html(response.errors.cpassword);
        //                 }
        //             } else if (response.status === 'success') {
        //                 $('#addform')[0].reset();
        //                 toastr.success(response.message);
        //                 window.location.href = response.redirect_url;  
                       
                       
        //             }
        //         },
        //         error: function(jqXHR, textStatus, errorThrown) {
        //             toastr.error('An error occurred: ' + textStatus);
        //         }
        //     });
        // });

        $("#forget_password").click(function(e) {
            e.preventDefault();

            // Clear previous error messages
            $('#emailError, #passwordError, #cpasswordError, #messageError').html('');

            var formdata = new FormData($("#forgetPasswordForm")[0]);

            $.ajax({
                url: '<?= base_url('Ui_Controller/forget_Password'); ?>',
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
                        if (response.errors.cpassword) {
                            $('#cpasswordError').html(response.errors.cpassword);
                        }
                    } else if (response.status === 'success') {
                        $('#forgetPasswordForm')[0].reset();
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
