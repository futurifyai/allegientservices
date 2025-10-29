<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>

<style>

@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch; 
    }
    table th, table td {
        font-size: 14px; 
        white-space: nowrap; 
    }
}
 

@media (max-width: 576px) {
    table th, table td {
        font-size: 12px; 
    }
 
    table th:nth-child(2), table td:nth-child(2) {
        display: none; 
    }
}

   input.text-bg-only {
    background: linear-gradient(to right, #fff3cd 0%, #fff3cd 100%) no-repeat;    background-size: 45% 70%;
    background-position: 0 55%;
}
 </style>
<!-- Start button header -->

<div class="content-wrapper">
 
 <!-- Content -->
  
   <div class="container-xxl flex-grow-1 container-p-y">

   <?php $userType = $this->session->userdata('user_type');
   if ($userType == 'superadmin' || $userType == 'admin') { ?>
   
        <div class="page-heading">
                        <section class="section">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="buttons text-end">                               
                                                <a href="<?php echo base_url('adminForm'); ?>"> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                        data-bs-target="#">
                                                        Create New User
                                                    </button></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
        </div>

     <?php }else{
        
     } ?>               

                <!--Delete form Modal -->
                                        <div class="modal fade text-left" id="deleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Created Admin Delete </h4>
                                                           
                                                        </div>

                                                        <form action="#" id="deleteform_id"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                               
                                                                <label><span class="btn-outline-danger">Are You Sure Deleting Create Admin User Item </span> </label>
                                                                <input type="hidden" id="deleteId" name="deleteId">
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x "></i>
                                                                    <span id = "cancelBtn">Cancel</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary ml-1"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-check "></i>
                                                                    <span id ="deletebtn"> OK </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                        
                                                    </div>
                                                </div>
                                            </div>
                
                
                <!--update form Modal -->
                                        <div class="modal fade text-left" id="updateForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Update Admin User </h4>
                                                           
                                                        </div>

                                                        <form action="#" id="updateform_id"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                               
                                                                <input type="hidden" id="userId" name="userId">
                                                                
                                                                <label>Email<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="email" id="email" class="form-control text-bg-only formfield" readonly>
                                                                    <label><span id="email_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                           
                                                                <label>Name<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="name" id="name" class="form-control formfield">
                                                                    <label><span id="name_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                                
                                                                <label>Phone<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="phone" id="phone" class="form-control formfield">
                                                                    <label><span id="phone_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                            
                                                                <label>Type<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <select id="userType" name ="userType" class="form-control">
                                                                        <option value="">Select Type</option>
                                                                        <option value="admin">Admin</option>
                                                                        <option value="user">User</option>
                                                                    </select>
                                                                </div>
                                                                

                                                                <label>Image <span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name="image" id="image" placeholder="Enter Image" class="form-control formfield">
                                                                    <input type="hidden" name="userimage" id="userimage" class="form-control formfield">
                                                                    <!-- <p>Current Image:<span id ="userimage"> </span> </p> -->
                                                                    <label><span id="image_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                                
                                                            <div class="modal-footer">
                                    
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <!--<i class="bx bx-x "></i>-->
                                                                    <span id = "updateBtn">Cancel</span>
                                                                </button>

                                                                <button type="button" class="btn btn-primary ml-1"
                                                                    data-bs-dismiss="modal">
                                                                    <!--<i class="bx bx-check "></i>-->
                                                                    <span id ="updatebtn"> Update </span>
                                                                </button>
                                                            </div>
                                                            
                                                             </div>
                                                        </form>
                                                        
                                            
                                          
                                                        
                                                    </div>
                                                </div>
                                            </div>


                <!-- Change Password -->

                                        <div class="modal fade text-left" id="passwordForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Change Password </h4>
                                                           
                                                        </div>

                                                        <form action="#" id="passwordform_id" enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                                <input type="hidden" id="password_Id" name="id">
                                                                <label>Current Password <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="current_password" id="current_password" class="form-control formfield" placeholder ="Enter Current Password"/>
                                                                    <label><span id="current_password_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                           
                                                                <label>New Password <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="new_password" id="new_password" class="form-control formfield" placeholder ="Enter New Password">
                                                                    <label><span id="new_password_error" class="btn-outline-danger"></span></label>
                                                                </div>
                                                                
                                                                <label>Confirm Password <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name="cpassword" id="cpassword" class="form-control formfield" placeholder ="Enter Confirm Password">
                                                                    <label><span id="cpassword_error" class="btn-outline-danger"></span></label>
                                                                </div>

                                                            </div>

                                                            
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                                  <span id = "cancelBtn">Cancel</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary ml-1" data-bs-dismiss="#">
                                                                    <span id ="passwordbtn"> Change Password </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                        
                                                    </div>
                                                </div>
                                            </div>

                <!-- Form and scrolling Components end --> 


<!-- Start Form update data -->

  <!-- Start table strip -->

        <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <!--<h3>Created Admin Users</h3>-->
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <!-- <li class="breadcrumb-item"><a href=""> User</a></li>  -->
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                          Admin User List
                        </div>
                        <div class="card-body">
                            <div class = "table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th> Sr.No.</th>
                                        <th> Image </th>
                                        <th> Name </th>
                                        <th> Phone </th>
                                        <th> Email </th>
                                        <th>Action</th>
                                        <?php $userType = $this->session->userdata('user_type');
                                        if ($userType == 'superadmin') { ?>
                                        <th> Change Password </th>
                                        <?php }else{

                                        } ?>
                                    </tr>
                                </thead>
                               
                                <tbody id = "tablebody">
                                   
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                </section>


        </div>
</div>
</div>
   <!-- end table -->

   
   <?php $this->load->view('admin/common/footer');?>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

$(document).ready(function(){
    
     let userType = "<?php echo $this->session->userdata('user_type'); ?>";

                $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);

                    var path = $('#image').text().trim();
                    formdata.append('image', path);

                  
                    console.log('Form data being sent:', formdata);

                        $.ajax({
                            url: '<?= base_url('BaseController/admin_save'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    $("#addform").modal('hide');
                                    getdata(); 
                                    $(".formfield").val('');
                                   
                                   
                                } else {
                                    toastr.error('Admin Creation failed');
                                    getdata(); 
                                }
                                
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
                });


                function getdata(){
                // alert('tet');
                $.ajax({
                    url: '<?= base_url('BaseController/fetch_Adminuser'); ?>',
                    method: 'post',
                    dataType: 'json',
                    data: {},
                    success: function(resp) {
                        // alert(resp.id);
                        var tablebody = '';
                        var serialNumber = 0;
                        if (resp.length > 0) {
                            resp.forEach(function(adminUser) {
                                    serialNumber++; 
                                    tablebody += `
                                    <tr>
                                        <td>${serialNumber}</td>
                                        <td><img src="uploads/${adminUser.image}" alt="image" class="img-fluid" style="max-width: 100px;"></td>
                                        <td>${adminUser.name}</td>
                                        <td>${adminUser.phone}</td>
                                        <td>${adminUser.email}</td>
                                        <td>
                                            <div class="btn-icon-list d-flex">
                                              ${userType === "superadmin" ? `
                                                <button data-id="${adminUser.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button>  <button data-updateid="${adminUser.id}" class="btn btn-ripple btn-primary open-update-modal" data-bs-toggle="modal" data-bs-target="#updateForm"> <i class="fa fa-edit"></i></button>`: ''}
                                            </div>
                                        </td>

                                         <td>
                                            <div class="btn-icon-list d-flex">
                                              ${userType === "superadmin" ? `
                                                <button data-passwordid="${adminUser.id}" class="btn btn-primary open-password-modal" data-bs-toggle="modal" data-bs-target="#passwordForm"> Change Password</button>`: ''}
                                            </div>
                                        </td>

                                         <td>
                                            <div class="btn-icon-list d-flex">
                                              ${userType === "admin" ? `
                                                <button data-id="${adminUser.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button>  <button data-updateid="${adminUser.id}" class="btn btn-ripple btn-primary open-update-modal" data-bs-toggle="modal" data-bs-target="#updateForm"> <i class="fa fa-edit"></i></button>`: ''}
                                            </div>
                                        </td>

                                         <td>
                                            <div class="btn-icon-list d-flex">
                                              ${userType === "admin" ? `
                                               <button data-passwordid="${adminUser.id}" class="btn btn-primary open-password-modal" data-bs-toggle="modal" data-bs-target="#passwordForm"> Change Password</button>`: ''}
                                            </div>
                                        </td>

                                         <td>
                                            <div class="btn-icon-list d-flex">
                                              ${userType === "user" ? `
                                                <button data-id="${adminUser.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button>  <button data-updateid="${adminUser.id}" class="btn btn-ripple btn-primary open-update-modal" data-bs-toggle="modal" data-bs-target="#updateForm"> <i class="fa fa-edit"></i></button>`: ''}
                                            </div>
                                        </td>
                                    </tr>`;
                                    
                                });
                            } else {
                            // If no data found, display a message
                            tablebody = `
                                <tr>
                                    <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="6">No Data Found</th>
                                </tr>`;
                        }
                    
                            $('#tablebody').html(tablebody);
                            // $('#exportexample').DataTable();
                            let table1 = document.querySelector('#table1');
                            let dataTable = new simpleDatatables.DataTable(table1);
                            

                    }
                });
            }

             getdata();
   
       
            $(document).on('click', '.open-delete-modal', function() {
                const serviceId = $(this).data('id'); 
                $('#deleteId').val(serviceId); 
            });

            $('#cancelBtn').click(function() {
                $('#deleteForm').modal('hide'); 
            });


            $("#deletebtn").click(function(e) {
                        e.preventDefault();
                        var formdata = new FormData($("#deleteform_id")[0]);

                $.ajax({
                        url:'<?= base_url('BaseController/delete_Adminuser'); ?>',
                        method: 'POST',
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        data: formdata,
                        success:function(resp){
                        if(resp.status=='success'){
                            toastr.success('Created Admin User Delete Successfully.');
                            $("#deleteForm").modal('hide');
                            getdata();
                        }
                        else{

                            toastr.success('Create Admin User Delete Failed.');
                            getdata();


                        }
                            
                        }
                });
            });
            
            
            // Update User
            $(document).on('click', '.open-update-modal', function() {
                const update_Id = $(this).data('updateid'); 
                
                $.ajax({
                    url: '<?= base_url('BaseController/admin_update'); ?>',
                    method: 'POST',
                    dataType: 'json',
                    data: { update_id: update_Id },  
                    success: function(resp) {
                        
                        if (resp.success === true) {
                            const user = resp.data;
            
                            // Populate modal fields
                            $('#userId').val(user.id);
                            $('#name').val(user.name);
                            $('#email').val(user.email);
                            $('#phone').val(user.phone);
                            
                            if (!$('#userType option[value="' + user.type + '"]').length) {
                                $('#userType').append(`<option value="${user.type}">${user.type}</option>`);
                            }
                            $('#userType').val(user.type);

                              $('#userimage').val(user.image); 
                            // Add more as needed
            
                            // Show the modal
                            $('#addform').modal('show');
                        } else {
                            toastr.error(resp.message || 'User not found');
                             getdata(); 
                        }
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        toastr.error('An error occurred: ' + textStatus);
                    }
                });
            });


            $('#updateBtn').click(function() {
                $('#updateForm').modal('hide'); 
            });


            $("#updatebtn").click(function(e) {
                        e.preventDefault();
                        var formdata = new FormData($("#updateform_id")[0]);

                $.ajax({
                        url:'<?= base_url('BaseController/update_Adminuser'); ?>',
                        method: 'POST',
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        data: formdata,
                        success:function(resp){
                        if(resp.status=='success'){
                            toastr.success('Created Admin User Update Successfully.');
                            $("#updateForm").modal('hide');
                            getdata();
                        }
                        else{

                            toastr.success('Create Admin User Update Failed.');
                            getdata();
                        }
                            
                        }
                });
            });



            $(document).on('click', '.open-password-modal', function() {
                const passwordId = $(this).data('passwordid'); 
                $('#password_Id').val(passwordId); 
            }); 

            $("#passwordbtn").click(function(e) {
                        e.preventDefault();
                        var formdata = new FormData($("#passwordform_id")[0]);

                $.ajax({
                            url: '<?= base_url('BaseController/change_Password'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(response) {
                                if (response.status === 'error') {
                                //  alert('test')
                                  if (response.errors.currentpassword) {
                                    // alert(test2)
                                    $('#current_password_error').html(response.errors.currentpassword).show();
                                    setTimeout(function () {
                                        $('#current_password_error').fadeOut();
                                    }, 3000); 
                                  }

                                  if (response.errors.newpassword) {
                                      $('#new_password_error').html(response.errors.newpassword).show();
                                      setTimeout(function () {
                                          $('#new_password_error').fadeOut();
                                      }, 3000);
                                  }

                                  if (response.errors.cpassword) {
                                      $('#cpassword_error').html(response.errors.cpassword).show();
                                      setTimeout(function () {
                                          $('#cpassword_error').fadeOut();
                                      }, 3000);
                                  }

                                  if (response.errors.message) {
                                      $('#messageError').html(response.errors.message).show();
                                      setTimeout(function () {
                                        $('#messageError').fadeOut();
                                    }, 3000);
                                  }

                              } else if (response.status === 'success') {
                              
                                  $('#passwordform_id')[0].reset();
                                  $("#passwordForm").modal('hide');
                                  toastr.success(resp.message);
                                  toastr.success('Password Change Successfully');
                                  
                              }
                               
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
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






  
