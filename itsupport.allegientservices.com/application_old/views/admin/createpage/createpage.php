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
                                                Create New Category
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
                                                            <h4 class="modal-title" id="myModalLabel17"> Add Category </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>
                                                        
                                                        <form action="#" id="addform"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                                
                                                                

                                                                <!-- <label for = "image">Image <span class="btn-outline-danger"> * </span>: </label>
                                                                <div class="form-group">
                                                                    <input type="file" name ="image" id ="image" placeholder="Enter Image" class="form-control formfield">
                                                                     
                                                                        <label><span id ="image_error" class="btn-outline-danger"> </span></label>
                                                                </div> -->

                                                                

                                                                <label for = "category"> Category Type <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="category" id ="category" placeholder="Enter category" class="form-control formfield">
                                                                        <label><span id ="category_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <label for = "categorytype"> Category <span class="btn-outline-danger"> * </span> : </label>

                                                                <div class="form-group">

                                                                    <fieldset class="form-group">
                                                                            <select class="form-select categorySelect" name ="categorytype" id ="subcategorytype_menus">
                                                                                
                                                                                <!-- <option selected value="0">Category Itself</option> -->
                                                                            </select>
                                                                    </fieldset>

                                                                    <!-- <input type="text" name ="categorytype" id ="subcategorytype_menus" placeholder="Enter category type Name" class="form-control formfield">

                                                                    <select class="form-control select select2" id="parent_menus" name="parent" aria-label="Default select example">
                          
                                                                    </select> -->
                                                                        <label><span id ="categorytype_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <div class="form-group">
                                                                    <input type="text" class="additionalInput formfield" name ="url" id ="url" placeholder="Enter URL" style="display:none;" />
                                                                        <label><span id ="url_error" class="btn-outline-danger"> </span></label>
                                                                </div>
                                                              

                                                                <!-- <div class="col-md-6 mb-4">
                                                                   
                                                                  
                                                                    <fieldset class="form-group">
                                                                        <select class="form-select" id="basicSelect">
                                                                            <option>IT</option>
                                                                            <option>Blade Runner</option>
                                                                            <option>Thor Ragnarok</option>
                                                                        </select>
                                                                    </fieldset>
                                                                </div> -->
                                                                
                                                                
                                                                
                                                                <!-- <div class="form-group mb-3">
                                                                    <label for="short_desc" class="form-label"> Category Type: </label>
                                                                    <textarea class="form-control formfield" name = "short_desc" id="short_desc" rows="2"></textarea>
                                                                </div> -->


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
                                                            <h4 class="modal-title" id="myModalLabel33"> Category Delete </h4>
                                                            <button type="button" class="close" data-bs-dismiss="modal"
                                                                aria-label="Close">
                                                                <i data-feather="x"></i>
                                                            </button>
                                                        </div>

                                                        <form action="#" id="deleteform_id"  enctype='multipart/form-data'>
                                                            <div class="modal-body">
                                                               
                                                                <label><span class="btn-outline-danger">Are You Sure Deleting Category /Sub Category Item </span> </label>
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
                                        <th> Sub Category Name</th>
                                        <th>Category</th>
                                        <th> Type </th>
                                        <th> Create Date </th>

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

   <!-- <div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Update Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>


            <div class="modal-body">
                <p>Category ID:  <input type="text" id="categoryId" /></p>
                <p>Category Name: <input type="text" id="categoryName" /></p>
              
            </div>

            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveChanges">Save changes</button>
            </div>
        </div>
    </div>
</div> -->



<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
    <form action="#" id="updateaddform"  enctype='multipart/form-data'>
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateModalLabel">Update Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <input type="text" name="category_id" id="category_id" placeholder="Enter category" class="form-control formfield">
            <input type="text" name="categorytypeid" id="categorytypeid" placeholder="Enter category" class="form-control formfield">
            <div class="modal-body"> 
                <label for="category">Category Type <span class="btn-outline-danger">*</span>:</label>
                <div class="form-group">
                    <input type="text" name="category_up" id="category_up" placeholder="Enter category" class="form-control formfield">
                    <label><span id="category_error" class="btn-outline-danger"></span></label>
                </div>

                <label for="parent_categoryname">Category <span class="btn-outline-danger">*</span>:</label>
                <div class="form-group">
                    <input type="text" name="parent_categoryname" id="parent_categoryname" placeholder="Enter category" class="form-control formfield">
                    <label><span id="category_error" class="btn-outline-danger"></span></label>
                </div>

                
                <label for="up_url">Category <span class="btn-outline-danger">*</span>:</label>
                <div class="form-group">
                    <input type="text" name="up_url" id="up_url" placeholder="Enter category" class="form-control formfield">
                    <label><span id="category_error" class="btn-outline-danger"></span></label>
                </div>


                <!-- 
                <div class="form-group">
                    <fieldset class="form-group">
                        <select class="form-select categorySelect" name="categorytype" id="subcategorytype_menus_up">
                            
                        </select>
                    </fieldset>
                    <label><span id="categorytype_error" class="btn-outline-danger"></span></label>
                </div> -->

                <!-- <div class="form-group">
                    <input type="text" class="additionalInput formfield" name="url" id="url" placeholder="Enter URL" style="display:none;" />
                    <label><span id="url_error" class="btn-outline-danger"></span></label>
                </div> -->


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveChanges">Save changes</button>
            </div>
        </div>
    </form>
    </div>
</div>




   
   <?php $this->load->view('admin/common/footer');?>


<script>

$(document).ready(function(){


                $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);

                        $.ajax({
                            url: '<?= base_url('BaseController/save_category'); ?>',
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

                                } else {
                                    toastr.error('Category creation failed');
                                    getdata(); 
                                }
                                
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
                });




                $("#saveChanges").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#updateaddform")[0]);

                        $.ajax({
                            url: '<?= base_url('BaseController/update_category_by_ID'); ?>',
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

                                } else {
                                    toastr.error('Category creation failed');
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
                url: '<?= base_url('BaseController/fetch_Category'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    // alert(resp.id);
                    var tablebody = '';
                    var serialNumber = 0;
                    var selectbox = '<option selected value="0">Category Itself</option>';

                    if (resp.length > 0) {
                        resp.forEach(function(category) {

                            if(category.categorytypeid == 0){
                                    var type = 'Category'
                                }
                                else{
                                    var type = 'Sub Category'
                                }
                            
                       
                                serialNumber++; 
                                tablebody += `
                                <tr>
                                    <td>${serialNumber}</td>
                                    
                                    <td>${category.category}</td>
                                    <td>${category.parent_categoryname}</td>
                                    <td>${type}</td>
                                    <td>${category.created_at}</td>
                                    <td>
                                        <div class="btn-icon-list d-flex">
                                           <button data-id="${category.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button> &nbsp;

                                         
                                       <a href="#" class="btn btn-ripple btn-success updatebtn" data-id="${category.id}" data-bs-toggle="modal" data-bs-target="#updateModal"><i class="fa fa-edit"></i></a>



                                        </div>
                                    </td>
                                </tr>`;

                                if(category.categorytypeid==0){
                                            
                                    selectbox +=`   <option value="${category.id +':'+ category.category}"> ${category.category}</option>`;
                                    
                                    }

                                
                            });
                        } else {
                        // If no data found, display a message
                        tablebody = `
                            <tr>
                                <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="6">No Data Found</th>
                            </tr>`;
                    }
                
                    $('#subcategorytype_menus').html(selectbox);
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
                    url:'<?= base_url('BaseController/category_del'); ?>',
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



        $(document).on('click','.updatebtn', function() {
          
            const categoryId = $(this).data('id'); 
            // alert(categoryId);
            $('#categoryId').text(categoryId); 

        
            fetchCategoryData(categoryId);
        });


        function fetchCategoryData(categoryId) {
            $.ajax({
                url: '<?= base_url('BaseController/fetch_Category_id') ?>',
                method: 'GET',
                data: { id: categoryId },
                dataType: 'json', 
                success: function(data) {
                  
                    $('#category_id').val(data.id); // Populate category name
                    $('#categorytypeid').val(data.categorytypeid); // Populate category name
                    $('#category_up').val(data.category); // Populate category name
                    $('#parent_categoryname').val(data.parent_categoryname); // Populate category name
                
                    $('#up_url').val(data.url); // Populate URL 

                    // populateCategoryTypes(data.categorytypeid); // Pass the selected category type ID

                        // Show or hide additional input based on the category type
                        if (data.categorytypeid) {
                            $('.additionalInput').show(); // Show additional input if needed
                        } else {
                            $('.additionalInput').hide(); // Hide if not applicable
                        }
                    
                },
                error: function() {
                    console.error('Error fetching category data');
                }
            });
        }

        // function populateCategoryTypes(selectedId) {
        //     $.ajax({
        //         url: '<?= base_url('BaseController/getCategoryTypes') ?>', // Adjust URL for fetching category types
        //         method: 'GET',
        //         data: { id: selectedId },
        //         dataType: 'json',
        //         success: function(types) {
        //             const $select = $('#subcategorytype_menus_up'); // Ensure the ID matches
        //             $select.empty(); // Clear existing options

        //             // Populate the select box with new options
        //             types.forEach(function(type) {
        //                 $select.append(new Option(type.category, type.id)); // Assuming `type` has `id` and `category`
        //             });

        //             // Set the selected category type if available
        //             if (selectedId) {
        //                 $select.val(selectedId); // Select the category type
        //             }
        //         },
        //         error: function() {
        //             console.error('Error fetching category types');
        //         }
        //     });
        // }



 }); 

// < ----------------------  Dynamic input field ------------------------------>

        document.querySelector('.categorySelect').addEventListener('change', function() {
            const selectedValue = this.value; // Get the selected value
            const inputField = document.querySelector('.additionalInput');

            if (selectedValue) {
                // Show the input field if a category is selected
                inputField.style.display = 'block';
                inputField.style.width = '48rem';
                inputField.style.padding = '0.4rem';
                inputField.style.border = '1px solid #e1dbdb;';
               
              
                // Optional: Set the input field value based on selected category
                // inputField.value = selectedValue.split(':')[1]; // Sets the category name as input
            } else {
                // Hide the input field if no category is selected
                inputField.style.display = 'none';
                inputField.value = ''; // Clear the input field
            }
        });





    // public function save_category(){
    //     $validation = \Config\Services::validation();
    //     if($this->request->getMethod()=='POST'){
    //         $validation->setRules([
    //             'title' => ['label' => 'Title', 'rules' => 'required|max_length[150]|is_unique[category.title]'],
                
             
    //         ]); 
           
    //         if (!$validation->withRequest($this->request)->run()) {
    //             // Custom error messages
    //             $errors = $validation->getErrors();
    //             $errorMessage = implode(" / ", $errors);
    //            $response = ['status' => 'error', 'message' => $errorMessage];
    //         }
    //        else{
      
    //         $title = $this->request->getPost('title');
    //         $parent = $this->request->getPost('parent');
    //         if($parent == 0){
    //             $parentid =0;
    //             $parenttitle = $title;
    //         }else{
    //         $parentstringparts = explode(':',$parent);
    //         $parentid=$parentstringparts[0];
    //         $parenttitle=$parentstringparts[1];
    //         }


    //         $savingdata = ['title'=>$title,'parentid'=>$parentid,'parent_title'=>$parenttitle,'created_at'=>date('y-m-d'),'delete_status'=>0];
    //         $save = $this->mymodel->insertdata('category',$savingdata);


    //         if($save){
    //             $response = ['status'=>'success','message'=>'Data saved Successfully'];
    //         }
    //         else{
    //             $response = ['status'=>'error','message'=>'Something went wrong'];
    //         }
             
    //        }
    //     }
    //     else{
    //         $response = ['status'=>'error','message'=>'Something went wrong'];
    //     }
    //     echo json_encode($response);
    // }
        

        
   </script>






  
