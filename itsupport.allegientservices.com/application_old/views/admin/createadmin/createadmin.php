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
 
</style>
<!-- Start button header -->

<div class="content-wrapper">
 
 <!-- Content -->
  
   <div class="container-xxl flex-grow-1 container-p-y">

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

       

                                <?php $success = $this->session->flashdata('success');
                                if ($success): ?>
                                    <div class="alert alert-success" id="error-message"><?= $success; ?></div>
                                <?php endif; ?>

                                <?php $error = $this->session->flashdata('error');
                                if ($error): ?>
                                    <div class="alert alert-success" id="error-message"><?= $error; ?></div>
                                <?php endif; ?>

                                                               

 

                            

    <!--login form Modal -->
                                        <div class="modal fade text-left" id="deleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Create Admin Delete </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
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

                <!-- Form and scrolling Components end -->


<!-- Start Form update data -->

  <!-- Start table strip -->

        <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Created Users</h3>
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href=""> User</a></li> 
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            User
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
                                        <th> Status </th>
                                        <th>Action</th>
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


<script>

$(document).ready(function(){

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
                                        <td>${adminUser.status}</td>
                                        <td>
                                            <div class="btn-icon-list d-flex">
                                            <button data-id="${adminUser.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button> &nbsp;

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






  
