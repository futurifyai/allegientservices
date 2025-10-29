<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>


<!-- Start button header -->

<div class="page-heading">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <!-- <div class="card-header">
                                    <h4>Buttons <code>.btn-outline</code></h4>
                                </div> -->
                                <div class="card-body">
                                    <!-- <p class="text-muted">Use the <code>.btn .btn-outline-{color}</code> classes.</p> -->
                                    <div class="buttons text-end">                               
                                        
                                        <a> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                Add Customer
                                            </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
</div>
 <!-- End button header -->

<!-- Start Add model -->

 <!--Modal lg size -->
 <div class="me-1 mb-1 d-inline-block">
                                            <!-- Button trigger for large size modal -->
                                            
                                            <!--large size Modal -->
                                            <div class="modal fade text-left" id="large" tabindex="-1" role="dialog"
                                                aria-labelledby="myModalLabel17" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel17"> Add Customer </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>
                                                        
                                                        <form action="#" id="addform"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                                
                                                                <label>Name<span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="add_name" id ="add_name" placeholder=" Enter Customer Name"
                                                                        class="form-control formfield">
                                                                        <label><span id ="name_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <label>Logo<span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name ="add_logo" id ="add_logo" placeholder="Enter logo"
                                                                        class="form-control formfield">
                                                                        <p id="logoPath" class = "formfield" style ="display:none;" ></p> 


                                                                </div>

                                                                <label>Phone<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="add_phone" id ="add_phone" placeholder="Enter Customer Phone"
                                                                        class="form-control formfield">
                                                                        <label><span id ="phone_error" class="btn-outline-danger"> </span></label>
                                                                </div> 

                                                                <label>Email<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="add_email" id ="add_email" placeholder="Enter Customer Email"
                                                                        class="form-control formfield">
                                                                        <label><span id ="email_error" class="btn-outline-danger"> </span></label>
                                                                </div>
                                                                
                                                                
                                                                <div class="form-group mb-3">
                                                                    <label for="message" class="form-label"> Title : </label>
                                                                    <textarea class="form-control formfield" name = "add_message" id="add_message" rows="3"></textarea>
                                                                </div>



                                                                <label> Testimonials : </label>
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
                                                                    <span class="" id = "addbtn"> Customer </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Modal Xl size -->


   <!-- end Add  -->

    <!--login form Modal -->
                                        <div class="modal fade text-left" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
                                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg"
                                                    role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h4 class="modal-title" id="myModalLabel33"> Update Customer </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>

                                                        <form action="#" id="createform"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                                <input type="hidden" name ="cust_id" id ="cust_id" class="form-control">
                                                                <label>Name<span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="name" id ="name" placeholder=" Enter Customer Name"
                                                                        class="form-control formfield">
                                                                        <label><span id ="name_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <label>Logo<span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name ="logo" id ="logo" placeholder="Enter logo"
                                                                        class="form-control formfield">
                                                                        <p id="logoPath" class = "formfield" style ="display:none;" ></p> 
                                                                </div>

                                                                <label>Phone<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="phone" id ="phone" placeholder="Enter Customer Phone"
                                                                        class="form-control formfield">
                                                                        <label><span id ="phone_error" class="btn-outline-danger"> </span></label>
                                                                </div> 

                                                                <label>Email<span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="email" id ="email" placeholder="Enter Customer Email"
                                                                        class="form-control formfield">
                                                                        <label><span id ="email_error" class="btn-outline-danger"> </span></label>
                                                                </div>
                                                                
                                                                
                                                                <div class="form-group mb-3">
                                                                    <label for="message" class="form-label"> Title : </label>
                                                                    <textarea class="form-control formfield" name = "message" id="message" rows="3"></textarea>
                                                                </div>



                                                                <label> Testimonials : </label>
                                                                <div class="form-group">
                                                                <div class="">
                                                                                <div id="editor" class ="formfield" contenteditable="true">
                                                                                    <!-- <p>This is some sample content.</p> -->
                                                                                </div>
                                                                            </div>
                                                                </div>


                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light-secondary"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-x "></i>
                                                                    <span class="" id = "modelemp">Close</span>
                                                                </button>
                                                                <button type="button" class="btn btn-primary ml-1"
                                                                    data-bs-dismiss="modal">
                                                                    <i class="bx bx-check "></i>
                                                                    <span class="" id ="savebtn"> Save </span>
                                                                </button>
                                                            </div>
                                                        </form>

                                                        
                                                    </div>
                                                </div>
                                            </div>

                <!-- Form and scrolling Components end -->


<!-- Start Form update data -->

 <!-- End update form -->
<!-- update model -->

<!-- Modal Structure -->




<!-- End Manu model -->
  <!-- Start table strip -->

  <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Customers</h3>
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Customer</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            Customer
                        </div>
                        <div class="card-body">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Sr.No.</th>
                                        <th>Logo</th>
                                        <th> Name </th>
                                        <th> Phone </th>
                                        <th> Email </th>
                                        <th> Messages </th>
                                        <th> Testimonials</th>
                                        <th>Create Date </th>
                                        <th>update Date </th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id ="tablebody">
                                  

                               
                                </tbody>
                            </table>
                        </div>
                    </div>

                </section>
            </div>
   <!-- end table -->

   
   <?php $this->load->view('admin/common/footer');?>

<!-- Start link for ajax -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>





<script>

$(document).ready(function(){

    // <--------Start Validation Client side -------- >
    var errorTimeout;

        $("#add_name").keypress(function() {
            var name = $('#add_name').val(); 
            var errorElement = $("#name_error");

            clearTimeout(errorTimeout);

            if (/^[a-zA-Z\s'-]{2,50}$/.test(name)) {
            
                errorElement.text('');
            } else {
                errorElement.text('Please Enter Alpha Numeric');
                errorTimeout = setTimeout(function() {
                    errorElement.text('');
                }, 5000);
            }
        });


        $("#add_phone").keypress(function() {
            var phone = $('#add_phone').val(); 
            var errorElement = $("#phone_error");
            clearTimeout(errorTimeout);

            if (/^\+?[1-9]\d{1,14}$/.test(phone)) {
                errorElement.text('');
            } else {
                errorElement.text('Please Enter Number');
                errorTimeout = setTimeout(function() {
                    errorElement.text('');
                }, 5000);
            }
        });

        $("#add_email").keypress(function() {
            var email = $('#add_email').val(); 
            var errorElement = $("#email_error");

            clearTimeout(errorTimeout);

            // Simple email regex pattern
            if (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errorElement.text('');
            } else {
                errorElement.text('Please Enter a Valid Email');
                errorTimeout = setTimeout(function() {
                    errorElement.text('');
                }, 5000);
            }
        });

        //< ----------------  End Validation ------------------>

    // < -------------------------Start  add Customers -------------------------------->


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

                    var path = $('#logoPath').text().trim();
                    formdata.append('logoPath', path);

                    // Add editor content to the formData
                    if (addInstance) {
                        var addContent = addInstance.getData(); // Use getData() to get the content
                        formdata.append('description', addContent);
                    } else {
                        console.error("Add Editor is not initialized.");
                    }


                        $.ajax({
                            url: '<?= base_url('customer'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    $("#addform").modal('hide');
                                    $(".formfield").val(''); // Clear form fields
                                    getdata(); // Refresh data
                                } else {
                                    toastr.error('Customer creation failed');
                                    getdata(); // Refresh data
                                }
                                
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
                });


          
    
// < ------------------------------------- End Add Customers ------------------------------->

        // <------ Start model open clear Date case od update and save --------->
        // $("#modelemp").click(function(e){
        //     $(".formfield").val('');
        //     getdata();

        // });




    // < -----------------------  update Customers  -------------------------------->
            let editorInstance;

            ClassicEditor
                .create(document.querySelector('#editor'))
                .then(editor => {
                    editorInstance = editor; // Store the editor instance for later use
                })
                .catch(error => {
                    console.error(error);
                });



            $("#savebtn").click(function(e) {
                e.preventDefault();
                var formdata = new FormData($("#createform")[0]);

                var path = $('#logoPath').text().trim();
                formdata.append('logoPath', path);

                // Add editor content to the formData
                if (editorInstance) {
                    var editorContent = editorInstance.getData(); // Use getData() to get the content
                    formdata.append('description', editorContent);
                } else {
                    console.error("Editor is not initialized.");
                }

                // alert(editorInstance)

                    var cust_id = $('#cust_id').val();
                    var url = '';

                    if (!cust_id) {
                        url = '<?= base_url('customer'); ?>';
                    } else {
                        url = '<?= base_url('update-customer'); ?>'; 
                    }

                    $.ajax({
                        url: url,
                        method: 'POST',
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        data: formdata,
                        success: function(resp) {
                            if (resp.success === true) {
                                toastr.success(resp.message);
                                $("#createform").modal('hide');
                                $(".formfield").val(''); // Clear form fields
                                getdata(); // Refresh data
                            } else {
                                toastr.error('Customer Update failed');
                                getdata(); // Refresh data
                            }
                            
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            toastr.error('An error occurred: ' + textStatus);
                        }
                    });
                });

// < ---------------------------------- end update Customer --------------------------------->

    function getdata(){
        // alert('tet');
      $.ajax({
      url: '<?= base_url('fetch-cust'); ?>',
      method: 'post',
      dataType: 'json',
      data: {},
      success: function(resp) {

        // alert(resp.id);
         var tablebody = '';
         var serialNumber = 0;

         if (resp.length > 0) {
               resp.forEach(function(catog) {
                  
                    serialNumber++; 
                    tablebody += `
                     <tr>
                           <td>${serialNumber}</td>
                           
                           <td><img src="uploads/${catog.logo}" alt="Logo" class="img-fluid" style="max-width: 100px;"></td>
                           <td>${catog.name}</td>
                           <td>${catog.phone}</td>
                           <td>${catog.email}</td>
                           <td>${catog.message}</td>
                           <td>${catog.description}</td>
                           <td>${new Date(catog.created_at).toLocaleDateString()}</td>
                           <td>${new Date(catog.updated_at).toLocaleDateString()}</td>

                           
                           <td>
                              <div class="btn-icon-list d-flex">
                                 <button data-id="${catog.id}" class="btn btn-ripple btn-danger deletebtn"><i class="fa fa-trash"></i> Delete</button> &nbsp;
                                 <button type =""data-id="${catog.id}" class="btn btn-ripple btn-success updatebtn" data-bs-toggle="modal" data-bs-target="#inlineForm"><i class="fa fa-edit"></i> Update </button>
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


        $(document).on('click', '.deletebtn', function() {
              var id = $(this).data('id');
              alert('Sure you are deleting Customer');
              $.ajax({
                    url:'<?= base_url('delete-cust'); ?>',
                    method:'post',
                    dataType:'json',
                    data:{id:id},
                    success:function(resp){
                     if(resp.status=='success'){
                        toastr.success('Customer Delete Successfully.');
                             getdata();
                       }
                       else{

                        toastr.success('Customer Delete Failed.');


                       }
                        
                    }
               });
        });

                   
        $(document).on('click', '.updatebtn', function() {
            var id = $(this).data('id'); 

            $.ajax({
                url: '<?= base_url('fetch-customer'); ?>',  
                method: 'post',                            
                dataType: 'json',                         
                data: { id: id },                    
                success: function(resp) {  
                    if (resp) {
                        // alert('test1');
                        $('#cust_id').val(resp.id);
                        $('#name').val(resp.name);
                        $('#phone').val(resp.phone);
                        $('#email').val(resp.email);
                        $('#message').val(resp.message);
                        // $('#editor').val(resp.description);

                        if (editorInstance) {
                            editorInstance.setData(resp.description); 
                        } else {
                            console.error("Editor is not initialized.");
                        }

                        if (resp.logo) {
                            var logoPath = resp.logo;
                            $('#logoPath').text(logoPath);

                            // console.log('Image path:', logoPath); 
                        } else {
                            // $('#logoPath').hide();
                            $('#logoPath').text('');
                        }
        
                    }
                },
                error: function(xhr, status, error) {
                    console.error("An error occurred: " + error);  
                }
            });
        });

 }); 
        
        
   </script>






  
