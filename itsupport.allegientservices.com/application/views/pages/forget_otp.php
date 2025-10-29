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
 
                    <form  action="#" id="verifyOtpForm" enctype="multipart/form-data" class="mb-6">
                    <div class="mb-3">
                        <p class="mb-2">Type your 6 digit otp</p>
                        <div class="d-flex justify-content-between">
                            <?php for ($i = 0; $i < 6; $i++): ?>
                                <input type="tel" name="otp[]" maxlength="1" class="form-control text-center me-1 otp-box" style="width: 45px; height: 50px;" required>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <button type="submit" id="verifyOtp" class="btn btn-primary d-grid w-100"> Verify OTP </button>
 
                    <div class="text-center">
                        Didn't get the code? <a href="javascript:void(0);">Resend</a>
                    </div>
                </form>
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


        // $("#verifyOtp").click(function(e) {
        //     e.preventDefault();

        //     // Clear previous error messages
        //     $('#usernameError, #emailError, #passwordError, #cpassword_error, #messageError').html('');

        //     var formdata = new FormData($("#verifyOtpForm")[0]);

        //     $.ajax({
        //         url: '<?= base_url('Ui_Controller/verify_otp_and_register'); ?>',
        //         method: 'POST',
        //         contentType: false,
        //         processData: false,
        //         dataType: 'json',
        //         data: formdata,
        //         success: function(response) {
        //             if (response.status === 'error') {
        //                 if (response.errors.username) {
        //                     $('#usernameError').html(response.errors.username);
        //                 }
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
        //                 window.location.href = response.redirect_url;  // Show success toast
        //                 // Optionally redirect or open OTP input modal here
        //                 // Example: $('#otpModal').modal('show');
        //             }
        //         },
        //         error: function(jqXHR, textStatus, errorThrown) {
        //             toastr.error('An error occurred: ' + textStatus);
        //         }
        //     });
        // });



        
        $("#verifyOtpForm").submit(function(e) {
            e.preventDefault();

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
            url: '<?= base_url('Ui_Controller/forget_otp_Verify'); ?>',
            type: 'POST',
            data: { otp: otp },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success(response.message);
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
