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

<div class="page-heading">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="buttons text-end">                               
                                        <a> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                Add New
                                            </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
</div>
 <!-- End button header -->

                                        <!-- Start Add Services model -->

                                       
                                        <div class="me-1 mb-1 d-inline-block">
                                           
                                            <!--large size Modal -->
                                            <div class="modal fade text-left" id="large" tabindex="-1" role="dialog"
                                                aria-labelledby="myModalLabel17" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel17"> Add Services </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>
                                                        
                                                        <form action="#" id="addform"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                                
                                                                

                                                                <label for = "image">Image <span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name ="image" id ="image" placeholder="Enter Image" class="form-control formfield">
                                                                        <!-- <p id="logoPath" class = "formfield" style ="display:none;" ></p>  -->
                                                                        <label><span id ="image_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                

                                                                <label for = "title">Title<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="title" id ="title" placeholder="Enter Title Name" class="form-control formfield">
                                                                        <label><span id ="title_error" class="btn-outline-danger"> </span></label>
                                                                </div>
                                                                
                                                                
                                                                <div class="form-group mb-3">
                                                                    <label for="short_desc" class="form-label"> Short Description : </label>
                                                                    <textarea class="form-control formfield" name = "short_desc" id="short_desc" rows="2"></textarea>
                                                                </div>



                                                                <label class = "add_editor"> Description : </label>
                                                                <div class="form-group">
                                                                <div class="">
                                                                                <div id="add_editor">
                                                                                    <!-- <p>This is some sample content.</p> -->
                                                                                </div>
                                                                            </div>
                                                                </div>


                                                            </div>


                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x "></i>
                                                                    <span class="">Close</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary ml-1"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-check "></i>
                                                                    <span class="" id = "addbtn"> Save </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      
                                        <!-- end Add  -->







    <!--login form Modal -->
                                        <div class="modal fade text-left" id="deleteForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Service Delete </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>

                                                        <form action="#" id="deleteform_id"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                               
                                                                <label><span class="btn-outline-danger">Are You Sure Deleting Service Item </span> </label>
                                                                <input type="hidden" id="deleteId" name="deleteId">
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x "></i>
                                                                    <span class="" id = "cancelBtn">Cancel</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary ml-1"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-check "></i>
                                                                    <span class=" " id ="deletebtn"> OK </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                        
                                                    </div>
                                                </div>
                                            </div>

                <!-- Form and scrolling Components end -->


<!-- Start Form update data -->

 <!-- End update form -->
<!-- Delete model -->


        <?php $success = $this->session->flashdata('success');
        if ($success): ?>
            <div class="alert alert-success" id="error-message"><?= $success; ?></div>
        <?php endif; ?>

        <?php $error = $this->session->flashdata('error');
        if ($error): ?>
            <div class="alert alert-success" id="error-message"><?= $error; ?></div>
        <?php endif; ?>




  <!-- Start table strip -->

  <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Services</h3>
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page"> Service </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            Service
                        </div>
                        <div class="card-body">
                        <div class = "table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th> Sr.No.</th>
                                        <th> Image </th>
                                        <th> Title </th>
                                        <th> Short Description </th>
                                        <th style="min-width:800px;"> Description </th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id ="tablebody">
                                  

                               
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                </section>
            </div>
   <!-- end table -->

   
   <?php $this->load->view('admin/common/footer');?>


<script>

$(document).ready(function(){


        //< ----------------  End Validation ------------------>
    // < -------------------------Start  add Service -------------------------------->


            let addInstance;
            ClassicEditor
                .create(document.querySelector('#add_editor'))
                .then(add_editor => {
                    addInstance = add_editor; // Store the editor instance for later use
                })
                .catch(error => {
                    console.error(error);
                });


                $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);

                    var path = $('#image').text().trim();
                    formdata.append('image', path);

                    // Add editor content to the formData
                    if (addInstance) {
                        var addContent = addInstance.getData(); 
                        formdata.append('description', addContent);
                    } else {
                        console.error("Add Editor is not initialized.");
                    }
                    console.log('Form data being sent:', formdata);

                        $.ajax({
                            url: '<?= base_url('service-save'); ?>',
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
                                    $(".formfield").val(''); // Clear form fields

                                    // Clear the CKEditor content
                                    if (addInstance) {
                                        addInstance.setData(''); // Reset the editor content
                                    }
                                   
                                   
                                } else {
                                    toastr.error('Customer creation failed');
                                    getdata(); 
                                }
                                
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
                });


          
    
// < ------------------------------------- End Add Services ------------------------------->
      
// < ------------------------------------ fetching services ------------------------------->
        function getdata(){
            // alert('tet');
            $.ajax({
                url: '<?= base_url('BaseController/fetch_service'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    // alert(resp.id);
                    var tablebody = '';
                    var serialNumber = 0;

                    if (resp.length > 0) {
                        resp.forEach(function(service) {
                            
                                serialNumber++; 
                                tablebody += `
                                <tr>
                                    <td>${serialNumber}</td>
                                    
                                    <td><img src="uploads/${service.image}" alt="image" class="img-fluid" style="max-width: 100px;"></td>
                                    <td>${service.title}</td>
                                    <td>${service.short_desc}</td>
                                    <td>${service.description}</td>
                                    <td>
                                        <div class="btn-icon-list d-flex">
                                           <button data-id="${service.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button> &nbsp;

                                            <a href="<?= base_url('BaseController/fetch_update_service?id=') ?>${service.id}" class="btn btn-ripple btn-success updatebtn"><i class="fa fa-edit"></i></a>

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
                    url:'<?= base_url('BaseController/delete_service'); ?>',
                    method: 'POST',
                    contentType: false,
                    processData: false,
                    dataType: 'json',
                    data: formdata,
                    success:function(resp){
                     if(resp.status=='success'){
                        toastr.success('Service Delete Successfully.');
                        $("#deleteForm").modal('hide');
                             getdata();
                       }
                       else{

                        toastr.success('Service Delete Failed.');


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
        }, 3000); 


 }); 
        
        
   </script>






  
