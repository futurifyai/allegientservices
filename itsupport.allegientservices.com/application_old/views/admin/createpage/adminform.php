<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
 
<style>
.custom_width{
    max-width: 80%;
    margin: auto;
}
.form-control{
    background-color: #f7f7f7;
}
 
::placeholder {
    font-size: 12px; /* Change this value to your desired font size */
    color: #999; /* You can also change the color if needed */
}
 
input::placeholder,
textarea::placeholder {
    font-size: 12px; /* Change this value to your desired font size */
    color: #999; /* Placeholder color */
}
 
</style>


<!-- Start button header -->

<div class="page-heading">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="buttons text-end">                               
                                        <a href = "<?= base_url('BaseController'); ?>"> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                Back Dashboard
                                            </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
</div>
 <!-- End button header -->
 
 <div class="page-heading">
 
                <?php $error = $this->session->flashdata('error');
                if ($error): ?>
                    <div class="alert alert-danger" id="error-message"><?= $error; ?></div>
                <?php endif; ?>

           <section id="multiple-column-form">
                    <div class="row match-height">
                        <div class="col-12 custom_width">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">User</h4>
                                </div>
                                <div class="card-content" style="background: #f8faff;">
                                    <div class="card-body">


                                        <form action="<?= base_url('BaseController/admin_save'); ?>" id="addform"  enctype='multipart/form-data' method="post">
                                                            <div class="modal-body">

                                                           
                                                                <label for = "image"> Image <span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name ="image" id ="image" placeholder="Enter Image" class="form-control formfield">
                                                                        <!-- <p id="logoPath" class = "formfield" style ="display:none;" ></p>  -->
                                                                        <label><span id ="image_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                
                                                                <label for = "admin_name"> Name <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="admin_name" id ="admin_name" placeholder="Enter Admin Name" class="form-control formfield">
                                                                        <!-- <label><span id ="admin_name_error" class="btn-outline-danger error-message" style="display:none;"> </span></label> -->
                                                                        <span class = "error btn-outline-danger"> <?php echo form_error('admin_name'); ?></span>
                                                                </div>

                                                                <label for = "admin_email"> Email <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="admin_email" id ="admin_email" placeholder="Enter Admin Email" class="form-control formfield">
                                                                        <!-- <label><span id ="admin_email_error" class="btn-outline-danger error-message" style="display:none;"> </span></label> -->
                                                                        <span class = "error btn-outline-danger"> <?php echo form_error('admin_email'); ?></span>
                                                                </div>

                                                                <label for = "admin_phone"> Phone <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="admin_phone" id ="admin_phone" placeholder="Enter Admin Phone" class="form-control formfield">
                                                                        <!-- <label><span id ="admin_phone_error" class="btn-outline-danger error-message" style="display:none;"> </span></label> -->
                                                                        <span class = "error btn-outline-danger"> <?php echo form_error('admin_phone'); ?></span>
                                                                </div>
                                                                
                                                                
                                                                <label for = "admin_password"> Password <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="admin_password" id ="admin_password" placeholder="Enter Admin Password" class="form-control formfield">
                                                                        <!-- <label><span id ="admin_password_error" class="btn-outline-danger error-message" style="display:none;"> </span></label> -->
                                                                        <span class = "error btn-outline-danger"> <?php echo form_error('admin_password'); ?></span>
                                                                </div>


                                                                <label for = "admin_confirm_password">Confirm Password <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="admin_confirm_password" id ="admin_confirm_password" placeholder="Enter Admin Confirm Password" class="form-control formfield">
                                                                        <!-- <label><span id ="admin_confirm_password_error" class="btn-outline-danger error-message" style="display:none;"> </span></label> -->
                                                                        <span class = "error btn-outline-danger"> <?php echo form_error('admin_confirm_password'); ?></span>
                                                                </div>

                                                            </div>


                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x "></i>
                                                                    <span>Close</span>
                                                                </button>

                                                                <button class="btn btn-primary ml-1"> <span class="d-none d-sm-block"> Save </span> </button>
                                                            </div>
                                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </section>

        </div>

        <?php $this->load->view('admin/common/footer');?>


        <script>


    $(document).ready(function() {
        // Function to hide flash messages after a specified time (e.g., 3 seconds)
        setTimeout(function() {
                var errorMessage = document.getElementById('error-message');
                var successMessage = document.getElementById('success-message');
                
                if (errorMessage) {
                    errorMessage.style.display = 'none';
                }
                
                if (successMessage) {
                    successMessage.style.display = 'none';
                }
            }, 3000); // Change the time in milliseconds (3000ms = 3 seconds)

            });


   </script> 
  