<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 <!-- Include the required CSS for DataTable -->
 <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
 <!-- Content wrapper -->
 <div class="content-wrapper">
 
<!-- Content -->
 
  <div class="container-xxl flex-grow-1 container-p-y">
      
       <div class="card mb-6">
        <div class="card-widget-separator-wrapper">
          <div class="card-body card-widget-separator">
            <div class="row gy-4 gy-sm-1">
              <div class="col-sm-6 col-lg-4">
                <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
                  <div>
                    <p class="mb-1"> Total </p>
                    <h4 class="mb-1"> <?= $total_category; ?></h4>
                    <!-- <p class="mb-0"><span class="me-2">5k orders</span><span class="badge bg-label-success">+5.7%</span></p> -->
                  </div>
                  <span class="avatar me-sm-6">
                    <span class="avatar-initial rounded w-px-44 h-px-44">
                      <i class="bx bx-store-alt bx-lg text-heading"></i>
                    </span>
                  </span>
                </div>
                <hr class="d-none d-sm-block d-lg-none me-6">
              </div>
              <div class="col-sm-6 col-lg-4">
                <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-4 pb-sm-0">
                  <div>
                    <p class="mb-1"> Total Category </p>
                    <h4 class="mb-1"> <?= $category; ?></h4>
                    <!-- <p class="mb-0"><span class="me-2">21k orders</span><span class="badge bg-label-success">+12.4%</span></p> -->
                  </div>
                  <span class="avatar p-2 me-lg-6">
                    <span class="avatar-initial rounded w-px-44 h-px-44">
                      <i class="bx bx-laptop bx-lg text-heading"></i>
                    </span>
                  </span>
                </div>
                <hr class="d-none d-sm-block d-lg-none">
              </div>
              <div class="col-sm-6 col-lg-4">
                <div class="d-flex justify-content-between align-items-start border-end pb-4 pb-sm-0 card-widget-3">
                  <div>
                    <p class="mb-1"> Total Sub Category </p>
                    <h4 class="mb-1"> <?= $subcategory; ?></h4>
                    <!-- <p class="mb-0">6k orders</p> -->
                  </div>
                  <span class="avatar p-2 me-sm-6">
                    <span class="avatar-initial rounded w-px-44 h-px-44">
                      <i class="bx bx-gift bx-lg text-heading"></i>
                    </span>
                  </span>
                </div>
              </div>
              
              <!-- <div class="col-sm-6 col-lg-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div>
                    <p class="mb-1">Affiliate</p>
                    <h4 class="mb-1">$8,345.23</h4>
                    <p class="mb-0"><span class="me-2">150 orders</span><span class="badge bg-label-danger">-3.5%</span></p>
                  </div>
                  <span class="avatar p-2">
                    <span class="avatar-initial rounded w-px-44 h-px-44">
                      <i class="bx bx-wallet bx-lg text-heading"></i>
                    </span>
                  </span>
                </div>
              </div> -->
            </div>
          </div>
        </div>
      </div>
    <div class="app-ecommerce-category">
      <!-- Category List Table -->
      <div class="card">
        <div class="card-datatable table-responsive">
          <table class="datatables-category-list table border-top" id ="">
            <thead>
              <tr>

                <!-- <th></th>
                <th> Image</th>
                <th></th>
                <th>Category</th>
                <th> Sub Category Name</th>
               
                <th> Type </th>
                <th>Category Title</th>
                <th>Category Status</th>
                <th> Create Date </th> -->
              


                <!-- <th class="text-nowrap text-sm-end">Total Products &nbsp;</th>
                <th class="text-nowrap text-sm-end">Total Earning</th> -->
                <!-- <th class="text-lg-center">Actions</th> -->
              </tr>
            </thead>
            

          </table>
        </div>
      </div>
      


      <!-- Add Category model -->
     <!-- Add Category offcanvas -->
      <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEcommerceCategoryList" aria-labelledby="offcanvasEcommerceCategoryListLabel">
          <div class="offcanvas-header py-6">
              <h5 id="offcanvasEcommerceCategoryListLabel" class="offcanvas-title">Add Category</h5>
              <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
          </div>

          <div class="offcanvas-body border-top">
              <form class="pt-0" action="#" id="addform" enctype='multipart/form-data'>
                  <div class="mb-6">
                      <label class="form-label" for="categorytitle"> Category Title</label>
                      <input type="text" class="form-control" id="categorytitle" placeholder="Enter category title" name="categorytitle" aria-label="category title">
                  </div>

                  <div class="mb-6">
                      <label class="form-label" for="category"> Name </label>
                      <input type="text" class="form-control" name="category" id="category" placeholder="Enter category" aria-label="category title">
                  </div>

                  <div class="mb-6 ecommerce-select2-dropdown">
                      <label class="form-label" for="categorytype"> Category Type</label>
                      <select class="select2 form-select" data-placeholder="Select parent category" class="form-select" name="categorytype" id="subcategorytype_menus">
                          <!-- Options will be populated dynamically -->
                      </select>
                      <label><span id="categorytype_error" class="btn-outline-danger"> </span></label>
                  </div>
                  
                  

                  <div class="mb-6">
                      <label class="form-label" for="image">Image</label>
                      <input class="form-control" type="file" id="image" name="image">
                  </div>
                  
                     <div class="mb-6">
                    <label for="descriptions" class="form-label">Category Descriptions</label>
                    <textarea class="form-control" name="descriptions" id="descriptions" rows="3" ></textarea>
                  </div>

                  <!-- Status -->
                  <div class="mb-6 ecommerce-select2-dropdown">
                      <label class="form-label">Select category status</label>
                      <select id="categorystatus" name="categorystatus" class="select2 form-select" data-placeholder="Select category status">
                          <option value="">Select category status</option>
                          <option value="Scheduled">Scheduled</option>
                          <option value="Publish">Publish</option>
                          <option value="Inactive">Inactive</option>
                      </select>
                  </div>

                  <!-- Submit and reset -->
                  <div class="mb-6">
                      <!-- <button type="submit" id="addbtn" class="btn btn-primary me-sm-3 me-1 data-submit">Create</button> -->
                      <button type="submit" id="addbtn" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Create</button>

                      <button type="reset" class="btn btn-label-danger" data-bs-dismiss="offcanvas">Discard</button>
                  </div>
              </form>
          </div>
      </div>

      <!-- ---- End Category -  ------>
    </div>
 
  </div>
  <!-- / Content -->
 
<?php $this->load->view('admin/common/footer');?>


<script>

$(document).ready(function(){  
  // Fetch Category data from the server
      function getdataCat(){
      
        $.ajax({
            url: '<?= base_url('BaseController/CategoryData'); ?>',  
            method: 'POST',
            dataType: 'json',
            data: {},
            success: function(resp) {
                var selectbox = '<option selected value="0">Category Itself</option>';
                if (resp.data.length > 0) {
                  
                    resp.data.forEach(function(category) {
                      console.log(category);
                        if(category.categorytypeid == 0){
                            selectbox += `<option value="${category.id}:${category.category}"> ${category.category}</option>`;
                        }
                    });
                } else {
                    selectbox += `<option value="">No Data Found</option>`;
                }
                $('#subcategorytype_menus').html(selectbox);
            },
            error: function(jqXHR, textStatus, errorThrown) {
                toastr.error('An error occurred while fetching categories: ' + textStatus);
            }
        });
      }
      getdataCat();

        // Save category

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
                           
                              $("#addform")[0].reset();
                              getdata();
                               
                          } else {
                             
                              toastr.error(resp.message); // Show error message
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




 }); 

// < ----------------------  Dynamic input field ------------------------------>

        // document.querySelector('.categorySelect').addEventListener('change', function() {
        //     const selectedValue = this.value; // Get the selected value
        //     const inputField = document.querySelector('.additionalInput');

        //     if (selectedValue) {
        //         // Show the input field if a category is selected
        //         inputField.style.display = 'block';
        //         inputField.style.width = '48rem';
        //         inputField.style.padding = '0.4rem';
        //         inputField.style.border = '1px solid #e1dbdb;';
               
              
        //         // Optional: Set the input field value based on selected category
        //         // inputField.value = selectedValue.split(':')[1]; // Sets the category name as input
        //     } else {
        //         // Hide the input field if no category is selected
        //         inputField.style.display = 'none';
        //         inputField.value = ''; // Clear the input field
        //     }
        // });

        






   </script>












 
 