<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
<!-- Content wrapper -->
<div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    
      <div class="app-ecommerce">

        <!-- Add Product -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">

          <div class="d-flex flex-column justify-content-center">
            <h4 class="mb-1">Add a new Product</h4>
            <p class="mb-0">Orders placed across your store</p>
          </div>

          <div class="d-flex align-content-center flex-wrap gap-4">
            <div class="d-flex gap-4"><button class="btn btn-label-secondary"></button>
              <button class="btn btn-label-primary">Save draft</button></div>
              <!-- <button type="submit" class="btn btn-primary">Publish product</button> -->
            </div>

          </div>

          <form class="pt-0" action="#" id="addform" enctype="multipart/form-data">
    <div class="row">
        <!-- First column -->
        <div class="col-12 col-lg-8">
            <!-- Product Information -->
            <div class="card mb-6">
                <div class="card-header">
                    <h5 class="card-title mb-0">Product Information</h5>
                </div>
                <div class="card-body">
                    <div class="mb-6">
                        <input type="hidden" class="form-control" id="p_id" name="p_id" value="<?= $product['id']; ?>">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Product title" name="name" aria-label="Product title" required value="<?= $product['name']; ?>">
                    </div>

                    <div class="row mb-6">
                        <div class="col">
                            <label class="form-label" for="sku">SKU</label>
                            <input type="text" class="form-control" id="sku" placeholder="SKU" name="sku" aria-label="Product SKU" value="<?= $product['sku']; ?>">
                        </div>
                        <div class="col">
                            <label class="form-label" for="barcode">Barcode</label>
                            <input type="text" class="form-control" id="barcode" placeholder="0123-4567" name="barcode" aria-label="Product barcode" value="<?= $product['barcode']; ?>">
                        </div>
                    </div>

                    <div class="row mb-6">
                        <div class="col">
                        <label class="form-label" for="title">Product Title</label>
                        <input type="text" class="form-control" id="title" placeholder="Product Title" name="title" aria-label="Product Title" value="<?= $product['title']; ?>">
                        </div>
                    </div>


                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> Short Description </label>
                        <input type="text" class="form-control" id="short_description" placeholder="Product Description" name="short_description" aria-label="Product Short Description" value="<?= $product['add_information']; ?>">
                      </div>
                    </div>



                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title">Additional information</label>
                        <input type="text" class="form-control" id="add_information" placeholder="Product Additional information" name="add_information" aria-label="Product Additional information" value="<?= $product['add_information']; ?>">
                      </div>
                    </div>

                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> System Requirements </label>
                        <input type="text" class="form-control" id="systam_requirements" placeholder="Product System Requirements" name="systam_requirements" aria-label="Product  System Requirements" value="<?= $product['systam_requirements']; ?>">
                      </div>
                    </div>

                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> Reviews </label>
                        <input type="text" class="form-control" id="reviews" placeholder="Product Reviews" name="reviews" aria-label="Product Reviews" value="<?= $product['reviews']; ?>">
                      </div>
                    </div>

                    <!-- Description -->
                  
                    <div>
                        <label class="mb-1">Description (Optional)</label>
                        <div class="form-control p-0">
                            <div class="comment-toolbar border-0 border-bottom">
                                <div class="d-flex justify-content-start">
                                    <span class="ql-formats me-0">
                                        <button class="ql-bold"></button>
                                        <button class="ql-italic"></button>
                                        <button class="ql-underline"></button>
                                        <button class="ql-list" value="ordered"></button>
                                        <button class="ql-list" value="bullet"></button>
                                        <button class="ql-link"></button>
                                        <button class="ql-image"></button>
                                    </span>
                                </div>
                            </div>
                            <div class="border-0 pb-6" id="description" name="description">
                                <?= $product['description']; ?>
                            </div>
                             <!--<?= $product['description']; ?>-->
                            
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Product Information -->

            <!-- Media -->
            <div class="card mb-6">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 card-title">Product Image</h5>
                </div>
                <div class="card-body">
                    <div class="mb-6">
                        <input type="file" class="form-control" id="image" name="image"/>
                        <?php if (!empty($product['product_img'])): ?>
                            <div class="mt-2">
                                <label>Current Image:</label>
                                <img src="uploads/<?= $product['product_img']; ?>" alt="Product Image" style="max-width: 30px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- /Media -->
        </div>
        <!-- /First column -->

        <!-- Second column -->
        <div class="col-12 col-lg-4">
            <!-- Organize Card -->
            <div class="card mb-6">
                <div class="card-header">
                    <h5 class="card-title mb-0">Organize</h5>
                </div>
                <div class="card-body">
                    <!-- Vendor -->
                    <div class="mb-6 col ecommerce-select2-dropdown">
                        <label class="form-label mb-1" for="vendor">Vendor</label>
                        <select id="vendor" name="vendor" class="select2 form-select" data-placeholder="Select Vendor">
                            <option value="">Select Vendor</option>
                            <option value="<?= $product['vendor_id'] . ':' . $product['vendor_name']; ?>" selected><?= $product['vendor_name']; ?></option>

                            <?php 
                            if ($vendor) {
                                foreach ($vendor as $vendors) {
                                    // Check if the vendor is not the selected vendor
                                    if ($product['vendor_id'] !== $vendors['id']) { 
                                        ?>
                                        <option value="<?= $vendors['id'] . ':' . $vendors['name']; ?>"><?= $vendors['name']; ?></option>
                                        <?php
                                    } else {
                                        ?>
                                        <option value="<?= $vendors['id'] . ':' . $vendors['name']; ?>"><?= $vendors['name']; ?></option>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </select>

                    </div>

                    <!-- Category -->
                    <div class="mb-6 col ecommerce-select2-dropdown">
                        <label class="form-label mb-1" for="categoryorg">Category</label>
                        <select id="categoryorg" name="categoryorg" class="select2 form-select" data-placeholder="Select Category">
                            <option value="">Select Category</option>
                            <option value="<?= $product['cat_id'] . ':' . $product['cat_name']; ?>" selected><?= $product['cat_name']; ?></option>
                        </select>
                    </div>

                    <div class="mb-6 col ecommerce-select2-dropdown">
                        <label class="form-label mb-1" for="subcategoryorg"> Sub Category</label>
                        <select id="" name="subcategoryorg" class="select2 form-select" data-placeholder="Select Category">
                        <option value=" <?= $product['sub_cat_id'] . ':' . $product['sub_cat_name']; ?>" selected><?= $product['sub_cat_name']; ?></option>
                        </select>
                    </div>

                    <!-- Status -->
                    <div class="mb-6 col ecommerce-select2-dropdown">
                        <label class="form-label mb-1" for="statusorg">Status</label>
                        <select id="statusorg" name="statusorg" class="select2 form-select" data-placeholder="Published">
                            <option value="">Select Status</option>
                            
                            
                             <option value="Published" <?= ($product['status'] === 'Published') ? 'selected' : ''; ?>>Published</option>
                            <option value="Inactive" <?= ($product['status'] === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>

                    <!-- Tags -->
                    <div>
                        <label for="producttags" class="producttags">Tags</label>
                        <input id="producttags" class="form-control" name="producttags" aria-label="Product Tags" value="<?= $product['tags']; ?>" />
                    </div>
                </div>
            </div>
            <!-- /Organize Card -->
        </div>
        <!-- /Second column -->
    </div>

    <div class="row">
        <div class="col-12">
            <button type="submit" id="addbtn" class="btn btn-primary">Update Product</button>
        </div>
    </div>
</form>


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
                 var description = $('#description').html(); 
                //  alert(description);
                  var formdata = new FormData($("#addform")[0]);
                  formdata.append('description', description);  

                  $.ajax({
                      url: '<?= base_url('BaseController/update_product'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(resp) {
                          if (resp.success === true) {
                              toastr.success(resp.message);
                              window.location.href = '<?= base_url("productList"); ?>';
                              
                              // Redirect after success
                              // setTimeout(function() {
                              //     window.location.href = 'your_redirect_url_here';  // Replace with the URL you want to redirect to
                              // }, 2000); // Redirects after 2 seconds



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





                // $("#saveChanges").click(function(e) {
                //     e.preventDefault();
                //     var formdata = new FormData($("#updateaddform")[0]);

                //         $.ajax({
                //             url: '<?= base_url('BaseController/update_category_by_ID'); ?>',
                //             method: 'POST',
                //             contentType: false,
                //             processData: false,
                //             dataType: 'json',
                //             data: formdata,
                //             success: function(resp) {
                //                 if (resp.success === true) {
                //                     toastr.success(resp.message);
                //                     $("#addform").modal('hide');
                //                     getdata(); 
                //                     $(".formfield").val(''); // Clear form fields

                //                 } else {
                //                     toastr.error('Category creation failed');
                //                     getdata(); 
                //                 }
                                
                //             },
                //             error: function(jqXHR, textStatus, errorThrown) {
                //                 toastr.error('An error occurred: ' + textStatus);
                //             }
                //         });
                // });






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



   </script>




                            
     




  
