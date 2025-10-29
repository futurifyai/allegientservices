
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
   <style>
   input.text-bg-only {
    background: linear-gradient(to right, #fff3cd 0%, #fff3cd 100%) no-repeat;    background-size: 45% 70%;
    background-position: 0 55%;
}
 </style>

              <div class="modal fade" id="updatepassword" tabindex="-1" aria-labelledby="exampleModalLabel1" aria-hidden="true">
                  
                  
                        <div class="modal-dialog"> 
                          <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel1">Update Password</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                            <div class="modal-body">
                                <form class="pt-0" action="#" id="passwordform" enctype="multipart/form-data">
                                <span id="messageError" class="text-danger"> </span>
                                    <div class="mb-6">
                                        <input type="hidden" name="id" id="id" value="<?= $user['id']; ?>">
                                        <label for="currentpassword" class="form-label"> Current Password</label>
                                        <input type="text" class="form-control" id="currentpassword" name="currentpassword" placeholder="Enter Your Current Password">
                                        <span id="currentpasswordError" class="text-danger"></span>
                                    </div>
                            
                                    <div class="mb-6">
                                        <label for="newpassword" class="form-label"> New Password</label>
                                        <input type="text" class="form-control" id="newpassword" name="newpassword" placeholder="Enter Your New Password">
                                        <span id="newpasswordError" class="text-danger" ></span>
                                    </div>
                                    
                                    <div class="mb-6">
                                        <label for="cpassword" class="form-label"> Confirm Password </label>
                                        <input type="text" class="form-control" id="cpassword" name="cpassword" placeholder="Enter Your Confirm Password">
                                        <span class="text-danger" id="cpasswordError"></span>
                                    </div>

                                    <div class="mb-3">
                                        <button id="changepassword" class="btn btn-warning" style="font-weight:600;"> Update Password </button>
                                        
                                    </div>
                                </form>
                            </div>
                   
                          </div>
                        </div>
              </div>



    <div class="container-xxl mt-6">
        <div class="authentication-wrapper authentication-basic container-p-y col-lg-4 col-md-4 col-sm-12 col-12 mx-auto">
            <div class="authentication-inner">
        
            <!-- Register Card -->
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center mb-6">
                
                </div>
                
                <form class="pt-0" action="#" id="userform" enctype="multipart/form-data">

                    <div class="mb-6">
                        <label for="email" class="form-label"> Customer Email</label>
                        <input type="text" class="form-control text-bg-only" id="email" name="email" value="<?= $user['email']; ?>" readonly>
                        <span class="text-danger" id="emailError"></span>
                    </div>

                    <div class="mb-6"> 
                        <label for="username" class="form-label"> Customer Name</label>
                        <input type="hidden" id="id" name="id" value="<?= $user['id']; ?>">
                        <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" value="<?= $user['fname']; ?>">
                        <span id="usernameError" class="text-danger"></span>
                    </div>

                    <div class="mb-6"> 
                        <label for="cName" class="form-label"> Company Name </label>
                        <input type="text" class="form-control" id="cName" name="cName" placeholder="Enter your username" value="<?= $user['company_name']; ?>">
                        <span id="usernameError" class="text-danger"></span>
                    </div>

                    <div class="mb-6"> 
                        <label for="cContact" class="form-label"> Company Contact </label>
                        <input type="text" class="form-control" id="cContact" name="cContact" placeholder="Enter your username" value="<?= $user['company_contact']; ?>">
                        <span id="usernameError" class="text-danger"></span>
                    </div>

                    <div class="mb-6"> 
                        <label for="cEmail" class="form-label"> Company Email </label>
                        <input type="text" class="form-control" id="cEmail" name="cEmail" placeholder="Enter your username" value="<?= $user['company_email']; ?>">
                        <span id="usernameError" class="text-danger"></span>
                    </div>

                    <div class="mb-6 form-password-toggle text-center">
                        <label class="form-label" for="password">
                            <button id="userupdate" class="btn btn-warning" style="font-weight:600;">Update</button>
                        </label>
                        <span class="text-danger" id="passwordError"></span>
                    </div>

                    
                </form>
                    <div class="mb-3 d-flex justify-content-between">
                         <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updatepassword" data-bs-whatever="@mdo"> Update Password</button>
                         <a href="<?=base_url('/dashboard'); ?>"> <button class="btn btn-primary" style="font-weight:600;"> Back To Home </button></a>
                    </div>

                </div>
                </div>
            </div>
            <!-- Register Card -->
          
            </div>
        </div>
    </div>

<!--<div class="container-xxl">-->
<!--  <div class="authentication-wrapper authentication-basic container-p-y col-lg-4 col-md-4 col-sm-12 col-12 mx-auto">-->
<!--    <div class="authentication-inner">-->
 
      <!-- Register Card -->
<!--      <div class="card px-sm-6 px-0">-->
<!--        <div class="card-body">-->
          <!-- Logo -->
<!--          <div class="app-brand justify-content-center mb-6">-->
<!--          <a href="<?=base_url('/dashboard'); ?>"> <button class="btn btn-warning" style="font-weight:600;">Back Dashboard </button></a>-->
<!--          </div>-->

<!--          </div>-->
<!--        </div>-->
<!--      </div>-->
      <!-- Register Card -->
<!--    </div>-->
<!--  </div>-->
<!--</div>-->
 

               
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
        $("#changepassword").click(function(e) {
            e.preventDefault();
            var formdata = new FormData($("#passwordform")[0]); 

            $.ajax({
                url: '<?= base_url('Ui_Controller/changepassword'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formdata,
                success: function(response) {
                
                if (response.status === 'error') {
                    if (response.errors.currentpassword) {
                    $('#currentpasswordError').html(response.errors.currentpassword);
                    }
                    if (response.errors.newpassword) {
                        $('#newpasswordError').html(response.errors.newpassword);
                    }
                    if (response.errors.cpassword) {
                        $('#cpasswordError').html(response.errors.cpassword);
                    }
                    if (response.errors.message) {
                        $('#messageError').html(response.errors.message);
                    }

                  
                } else if (response.status === 'success') {
                    $('#passwordform')[0].reset();
                    $('#exampleModalLabel1').modal('hide');
                    toastr.success('Password Change Successfully');
                    window.location.href = response.redirect_url;  
                }

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });

        $("#userupdate").click(function(e) {
            e.preventDefault();
            var formdata = new FormData($("#userform")[0]); 
            $.ajax({
                url: '<?= base_url('Ui_Controller/Userupdate'); ?>',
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
                   

                  
                } else if (response.status === 'success') {
                    $('#userform')[0].reset();
                    toastr.success('User Profile Update Successfully');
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
