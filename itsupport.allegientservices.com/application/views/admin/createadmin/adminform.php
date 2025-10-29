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


<div class="container mt-5">
    <!-- Back to Dashboard Button -->
    <div class="d-flex justify-content-end mb-3">

    </div>
 

    <?php $success = $this->session->flashdata('success');
        if ($success): ?>
            <div class="alert alert-success" id="error-message"><?= $success; ?></div>
        <?php endif; ?>

    <?php $error = $this->session->flashdata('error');
        if ($error): ?>
            <div class="alert alert-danger" id="error-message"><?= $error; ?></div>
    <?php endif; ?>

    
 
    <!-- User Form Card -->
    <div class="card shadow">
        <div class="card-header  text-white">
            <h4 class="mb-0">Create New Admin User</h4>
        </div>
        <div class="card-body bg-light">
            <form action="<?= base_url('BaseController/admin_save'); ?>" method="post" enctype="multipart/form-data">
 
                <!-- Image & Name -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        <span id="image_error" class="text-danger small"></span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="admin_name" class="form-label">Name <span class="text-danger">*</span></label>
                        <input type="text" name="admin_name" id="admin_name" class="form-control"
                            placeholder="Enter Admin Name">
                        <span class="text-danger small"><?= form_error('admin_name'); ?></span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="admin_type" class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="admin_type" id="admin_type" class="form-control">
                            <option value="">Select Type</option>
                            <?php  $type = $this->session->userdata('user_type');
                            if ($type == "superadmin") { ?>
                                <option value="admin">Admin</option>
                            <?php } ?>
                           
                                <option value="user">User</option>
                        </select>
                        <span class="text-danger small"><?= form_error('admin_type'); ?></span>
                    </div>


                </div>
 
                <!-- Email & Phone -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="admin_email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="text" name="admin_email" id="admin_email" class="form-control"
                            placeholder="Enter Admin Email">
                        <span class="text-danger small"><?= form_error('admin_email'); ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="admin_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                        <input type="text" name="admin_phone" id="admin_phone" class="form-control"
                            placeholder="Enter Admin Phone">
                        <span class="text-danger small"><?= form_error('admin_phone'); ?></span>
                    </div>
                </div>
 
                <!-- Password & Confirm Password -->
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="admin_password" class="form-label">Password <span
                                class="text-danger">*</span></label>
                        <input type="text" name="admin_password" id="admin_password" class="form-control"
                            placeholder="Enter Password">
                        <span class="text-danger small"><?= form_error('admin_password'); ?></span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="admin_confirm_password" class="form-label">Confirm Password <span
                                class="text-danger">*</span></label>
                        <input type="text" name="admin_confirm_password" id="admin_confirm_password"
                            class="form-control" placeholder="Confirm Password">
                        <span class="text-danger small"><?= form_error('admin_confirm_password'); ?></span>
                    </div>
                </div>
 
                <!-- Submit Button -->
                <div class="d-flex justify-content-end mt-3 gap-3">
                    <button type="submit" class="btn btn-primary px-4">Create Admin User</button>

                    <button class="btn btn-primary px-4"> <a class = "text-white" href="<?= base_url('BaseController'); ?>"> Back Dashboard</a></button>
                </div>

                
 
            </form>
        </div>
    </div>
</div>

        <?php $this->load->view('admin/common/footer');?>


    <script>

    $(document).ready(function() {
        
    $('form').submit(function (e) {
        let isValid = true;

        // Clear previous error messages
        $('.text-danger.small').html('');

        let image = $('#image').val();
        let name = $('#admin_name').val().trim();
        let type = $('#admin_type').val();
        let email = $('#admin_email').val().trim();
        let phone = $('#admin_phone').val().trim();
        let password = $('#admin_password').val();
        let confirmPassword = $('#admin_confirm_password').val();

        // Email regex
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        // Phone: only digits, 10-15 digits
        const phonePattern = /^\d{10}$/;

        // Image validation
        // if (image === '') {
        //     $('#image_error').html('Please upload an image.');
        //     isValid = false;
        // }

        // Name
        if (name.length < 2) {
            $('#admin_name').next('.text-danger').html('Name must be at least 2 characters.');
            isValid = false;
        }

        // Admin Type
        if (type === '') {
            $('#admin_type').next('.text-danger').html('Please select a type.');
            isValid = false;
        }

        // Email
        if (!emailPattern.test(email)) {
            $('#admin_email').next('.text-danger').html('Enter a valid email address.');
            isValid = false;
        }

        // Phone
        if (!/^\d+$/.test(phone)) {
            $('#admin_phone').next('.text-danger').html('Only digits are allowed.');
            isValid = false;
        } else if (phone.length < 10) {
            $('#admin_phone').next('.text-danger').html('Phone number must be at least 10 digits.');
            isValid = false;
        } else if (phone.length > 10) {
            $('#admin_phone').next('.text-danger').html('Phone number must not exceed 10 digits.');
            isValid = false;
        }

        // Password
        if (password.length < 8) {
            $('#admin_password').next('.text-danger').html('Password must be at least 8 characters.');
            isValid = false;
        }

        // Confirm Password
        if (confirmPassword !== password) {
            $('#admin_confirm_password').next('.text-danger').html('Passwords do not match.');
            isValid = false;
        }

        // Stop form submission if validation fails
        if (!isValid) {
            e.preventDefault();
        }
    });

    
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
  