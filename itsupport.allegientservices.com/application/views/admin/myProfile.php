<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
<style>
   input.text-bg-only {
    background: linear-gradient(to right, #fff3cd 0%, #fff3cd 100%) no-repeat;    background-size: 45% 70%;
    background-position: 0 55%;
}
 </style>

  <!-- Content wrapper -->
  <div class="content-wrapper">
 
<!-- Content -->

    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                        <h5 class="card-title mb-sm-0 me-2"></h5>

                        <div class="action-btns">
                           
                        </div>

                        <div class="action-btns">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#adduser"> Change Password </button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#updateprofile"> Update Profile </button>
                        </div>
                    </div>

                     <div class="card-body">
                    <div class="row">
                         <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4"> Profile </h5>
                                <form class="pt-0" id="updateaddform" enctype='multipart/form-data'>
                                    <div class="row g-6">

                                    <div class="col-md-6">
                                            <label class="form-label" for="image"> Image </label>
                                            <p> <img src="<?= base_url('') . 'uploads/' . $profile['image']; ?>" class="img-fluid" alt=" image" style="max-width: 80px;">
                                        </p>

                                    </div>

                                    <div class="col-md-6">
                                            <label class="form-label" for="category"> Email </label>
                                            <p> <?=$profile['email'];?> </p>
                                    </div>

                                    <div class="col-md-6">
                                            <label class="form-label" for="categorytype"> Name </label>
                                            <p> <?= $profile['name']; ?></p>

                                    </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="categorytitle"> Phone </label>
                                           <p> <?= $profile['phone']; ?></p>
                                        </div>
                                    </div>
                                </form>
                        </div>
                    </div>

                 
                </div>
            </div>
        </div>

    </div>
  <!-- / Content -->

  <!-- Add New User form Modal -->
  <div class="modal fade" id="adduser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2"> Change Password </h4>
          </div>
          <form class="row g-6" id="change_Passwprd"  enctype="multipart/form-data">
            <span id="messageError" class="text-danger"></span>
          <div class="col-12">
              <input type="hidden" name="id" id="id" value="<?= $profile['id']; ?>">
              <label class="form-label" for="email"> Email : </label>
              <input type="text" name ="email" id ="email" class ="form-control text-bg-only" value ="<?=$profile['email'];?>" readonly>
            </div>

          <div class="col-12">
              <label class="form-label" for="current_password"> Current password : <span class="text-danger fs-5">*</span> </label>
              <input type="text" name ="current_password" id ="current_password" class ="form-control" placeholder ="Enter Current Password">
              <span id="currentpasswordError" class="text-danger"></span>
          </div>

          <div class="col-12">
              <label class="form-label" for="new_password"> New password : <span class="text-danger fs-5">*</span> </label>
              <input type="text" name ="new_password" id ="new_password" class ="form-control" placeholder ="Enter New Password">
              <span id="newpasswordError" class="text-danger" ></span>
          </div>

          <div class="col-12">
              <label class="form-label" for="cpassword"> Confirm Password : <span class="text-danger fs-5">*</span> </label>
              <input type="text" name ="cpassword" id ="cpassword" class ="form-control" placeholder ="Enter Confirm Password">
              <span class="text-danger" id="cpasswordError"></span>
          </div>

            <div class="col-12 text-center">
              <button type="submit" id="changePassword" class="btn btn-primary me-3">Change Password</button>
              <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close"> Cancel </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
<!--/ Add New User Card Modal -->


 <!-- Add Update User form Modal -->
 <div class="modal fade" id="updateprofile" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2"> Update Profile </h4>
          </div>
          <form class="row g-6" id="addform"  enctype="multipart/form-data">
            <div class="col-12">
            <input type="hidden" name ="admin_id" id ="admin_id" class ="form-control" value ="<?=$profile['id'];?>">
              <label class="form-label" for="email"> Email </label>
              <input type="text" name ="email" id ="email" class ="form-control text-bg-only" value ="<?=$profile['email'];?>" readonly>
            </div>
           
            <div class="col-12">
              <label class="form-label w-100" for="name"> Name </label>
                <input id="name" name="name" class="form-control" type="text" placeholder="Enter Name" value = "<?= $profile['name']; ?>" />
            </div>
 
            <div class="col-12 ">
              <label class="form-label" for="image"> Logo </label>
              <input type="file" id="image" name="image" class="form-control">

              <p> <img src="<?= base_url('') . 'uploads/' . $profile['image']; ?>" class="img-fluid" alt=" image" style="max-width: 20px;"> </p>
              <!-- <p id ="image"><?=$profile['image']?> </p> -->
            </div>

            <div class="col-12">
              <label class="form-label" for="phone"> Phone </label>
              <input type="text" name ="phone" id ="phone" class ="form-control" value ="<?= $profile['phone']; ?>">
          </div>

          <div class="col-12">
              <label class="password" for="phone">  </label>
              <input type="hidden" name ="password" id ="password" class ="form-control" value ="<?= $profile['password']; ?>">
          </div>

 
            <div class="col-12 text-center">
              <button type="submit" id="addbtn" class="btn btn-primary me-3">Update</button>
              <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<!--/ Add  Update User Modal -->
 
 
<?php $this->load->view('admin/common/footer');?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>

$(document).ready(function(){


        $("#changePassword").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#change_Passwprd")[0]);
               
                        $.ajax({
                            url: '<?= base_url('BaseController/change_Password'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(response) {
                                if (response.status === 'error') {
                                 
                                  if (response.errors.currentpassword) {
                                  $('#currentpasswordError').html(response.errors.currentpassword).show();
                                    setTimeout(function () {
                                        $('#currentpasswordError').fadeOut();
                                    }, 3000); // 3 seconds
                                  }
                                  if (response.errors.newpassword) {
                                      $('#newpasswordError').html(response.errors.newpassword).show();
                                      setTimeout(function () {
                                          $('#newpasswordError').fadeOut();
                                      }, 3000); // 3 seconds
                                  }
                                  if (response.errors.cpassword) {
                                      $('#cpasswordError').html(response.errors.cpassword).show();
                                      setTimeout(function () {
                                          $('#cpasswordError').fadeOut();
                                      }, 3000); // 3 seconds
                                  }
                                  if (response.errors.message) {
                                      $('#messageError').html(response.errors.message).show();
                                      setTimeout(function () {
                                        $('#messageError').fadeOut();
                                    }, 3000); // 3 seconds
                                  }

                              } else if (response.status === 'success') {
                              
                                  $('#change_Passwprd')[0].reset();
                                  $("#adduser").modal('hide');
                                  toastr.success(resp.message);
                                  toastr.success('Password Change Successfully');
                                  window.location.href = response.redirect_url;  
                              }
                               
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
        });


        $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);
                    var path = $('#image').text().trim();
                    formdata.append('image', path);
 
                        $.ajax({
                            url: '<?= base_url('BaseController/profile_update'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    $("#updateprofile").modal('hide');
                                  
                                } else {
                                    toastr.error('Admin update failed');
                                   
                                }
                               
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
        });

 
});

</script>

               





 