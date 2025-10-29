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
            <!--<div class="d-flex gap-4"><button class="btn btn-label-secondary">Discard</button>-->
            <!--  <button class="btn btn-label-primary">Save draft</button></div>-->
              <!-- <button type="submit" class="btn btn-primary">Publish product</button> -->
            </div>

          </div>

          <form class="pt-0" action="#" id="addform" enctype="multipart/form-data">
            <div class="row">
              <!-- First column-->
              <div class="col-12 col-lg-8">
                <!-- Product Information -->
                <div class="card mb-6">
                  <div class="card-header">
                    <h5 class="card-title mb-0">Product Information</h5>
                  </div>
                  <div class="card-body">
                    <div class="mb-6">
                      <label class="form-label" for="name">Name</label>
                      <input type="text" class="form-control" id="name" placeholder="Product Name" name="name" aria-label="Product Name" required>
                    </div>

                    <div class="row mb-6">
                      <div class="col">
                        <label class="form-label" for="sku">SKU</label>
                        <input type="text" class="form-control" id="sku" placeholder="SKU" name="sku" aria-label="Product SKU" required>
                      </div>
                      
                      <div class="col">
                        <label class="form-label" for="barcode">Barcode</label>
                        <input type="text" class="form-control" id="barcode" placeholder="0123-4567" name="barcode" aria-label="Product barcode" required>
                      </div>
                    </div>

                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title">Product Title</label>
                        <input type="text" class="form-control" id="title" placeholder="Product Title" name="title" aria-label="Product Title" required>
                      </div>
                    </div>


                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> Short Description </label>
                        <input type="text" class="form-control" id="short_description" placeholder="Product Description" name="short_description" aria-label="Product Short Description" required>
                      </div>
                    </div>



                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title">Additional information</label>
                        <input type="text" class="form-control" id="add_information" placeholder="Product Additional information" name="add_information" aria-label="Product Additional information" required>
                      </div>
                    </div>

                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> System Requirements </label>
                        <input type="text" class="form-control" id="systam_requirements" placeholder="Product System Requirements" name="systam_requirements" aria-label="Product  System Requirements" required>
                      </div>
                    </div>

                    <div class="mb-6">
                      <div class="col">
                        <label class="form-label" for="title"> Reviews </label>
                        <input type="text" class="form-control" id="reviews" placeholder="Product Reviews" name="reviews" aria-label="Product Reviews" required>
                      </div>
                    </div>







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
              <div class="comment-editor border-0 pb-6" id="description" name="description"></div> 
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
            <label class="form-label mb-1" for="vendor" style="font-size:18px;">Vendor</label> 
              <button type="button" class="btn btn-primary mb-2" data-bs-toggle="modal" data-bs-target="#addNewCCModal" style="margin-left:5rem"> Add Vendor </button>
            <select id="vendor" name="vendor" class="select2 form-select" data-placeholder="Select Vendor">
              <option value="">Select Vendor</option>
               <?php 
                  if ($vendor) {
                      foreach ($vendor as $vendors) { ?>
                              <option value="<?= $vendors['id'] . ':' . $vendors['name']; ?>"> <?= $vendors['name']; ?> </option>
                          <?php 
                          
                      }
                  }
                  ?>
            </select>
          </div>
          <!-- Category -->

            <div class="mb-6 col ecommerce-select2-dropdown">
              <label class="form-label mb-1" for="categoryorg">Category</label>
              <select id="categoryorg" name="categoryorg" class="select2 form-select" data-placeholder="Select Category" onchange="categorySelected()">
                  <option value="">Select Category</option>
                  <?php 
                  if ($category) {
                      foreach ($category as $cat) {
                          if ($cat['categorytypeid'] == 0) { ?>
                              <option value="<?= $cat['id'] . ':' . $cat['category']; ?>">
                                  <?= $cat['category']; ?>
                              </option>
                          <?php 
                          }
                      }
                  }
                  ?>
              </select>
          </div>
          <div class="mb-6 col ecommerce-select2-dropdown">
            <label class="form-label mb-1" for="subcategoryorg"> Sub Category</label>
            <select id="subcategorytype_menus" name="subcategoryorg" class="select2 form-select" data-placeholder="Select Category">

            </select>
          </div>

          <!-- Status -->
          <div class="mb-6 col ecommerce-select2-dropdown">
            <label class="form-label mb-1" for="statusorg">Status</label>
            <select id="statusorg" name="statusorg" class="select2 form-select" data-placeholder="Published">
              <option value="">Select Status</option>
              <option value="Published">Published</option>
              <!--<option value="Scheduled">Scheduled</option>-->
              <option value="Inactive">Inactive</option>
            </select>
          </div>

          <!-- Tags -->
          <div>
            <label for="producttags" class="producttags">Tags</label>
            <input id="producttags" class="form-control" name="producttags" value="" aria-label="Product Tags"/>
          </div>
        </div>
      </div>
      <!-- /Organize Card -->
    </div>
    <!-- /Second column -->
  </div>

  <div class="row">
    <div class="col-12">
      <button type="submit" id="addbtn" class="btn btn-primary">Save Product</button>
    </div>
  </div>
</form>


        </div>
      </div>
      
      
      
        <!-- Add New Vendor form Modal -->
  <div class="modal fade" id="addNewCCModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2">Add New Vendor</h4>
          </div>

          <form class="row g-6" id="vendorform"  enctype="multipart/form-data">
            <div class="col-12">

              <label class="form-label w-100" for="modalAddCard"> Name</label>
              <div class="input-group input-group-merge">
                <input id="name" name="name" class="form-control credit-card-mask formfield" type="text" placeholder="Vendor Name" aria-describedby="modalAddCard2" />
                <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span>
              </div>
            </div>

            <div class="col-12 ">
              <label class="form-label" for="image">Vendor Icon </label>
              <input type="file" id="image" name="image" class="form-control" placeholder="" />
            </div>


            <div class="col-12">
              <label class="form-label w-100" for="modalAddCard"> Email</label>
                <div class="input-group input-group-merge">
                  <input id="email" name="email" class="form-control credit-card-mask formfield" type="text" placeholder="Vendor Email" aria-describedby="modalAddCard2" />
                  <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span>
                </div>
            </div>

            <div class="col-12">
              <label class="form-label w-100" for="modalAddCard"> Phone</label>
                <div class="input-group input-group-merge">
                  <input id="phone" name="phone" class="form-control credit-card-mask formfield" type="text" placeholder="Vendor Phone" aria-describedby="modalAddCard2" />
                  <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span>
                </div>
            </div>

            <div class="col-12">
              <label class="form-label w-100" for="modalAddCard"> Address </label>
                <div class="input-group input-group-merge">
                  <input id="address" name="address" class="form-control credit-card-mask formfield" type="text" placeholder="Vendor Address" aria-describedby="modalAddCard2" />
                  <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span>
                </div>
            </div>

            <div class="col-12 text-center">
              <button type="submit" id="addVendor" class="btn btn-primary me-3">Submit</button>
              <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<!--/ Add New Vendor Card Modal -->
  <!-- / Content -->
<?php $this->load->view('admin/common/footer');?>

<!-- Fetch Sub Category  -->
<script>


     function categorySelected() {
        //  var selectedCategory = document.getElementById('categoryorg').value;
         var selectedValue = document.getElementById('categoryorg').value;
          if (selectedValue) {
              // Split the selected value into id and category
              var values = selectedValue.split(':');
              var selectedCategory = values[0];   // This is the category ID
              var categoryName = values[1]; // This is the category name

              console.log("Selected Category ID: " + selectedCategory);
              console.log("Selected Category Name: " + categoryName);

              getdataSubcat(selectedCategory);
          } else {
              console.log("No category selected.");
          }



        
        
     }


     function getdataSubcat(categoryId) {
         console.log("Selected Category ID: " + categoryId);

         $.ajax({
             url: '<?= base_url('BaseController/SubCategoryData'); ?>',  
             method: 'POST',
             dataType: 'json',
             data: { categoryId: categoryId },  
             success: function(resp) {
                 var selectbox = '';
                 // var selectbox = '<option selected value="0">Sub Category</option>';
                 if (resp.data.length > 0) {
                  
                     resp.data.forEach(function(category) {
                         console.log(category);
                         if (!category.categorytypeid == 0) {
                             selectbox += `<option value="${category.id}:${category.category}">${category.category}</option>`;
                         }
                     });
                 } else {
                     selectbox += `<option value="">No Data Found</option>`;
                 }
                 // Update the subcategory dropdown with the new options
                 $('#subcategorytype_menus').html(selectbox);
             },
             error: function(jqXHR, textStatus, errorThrown) {
                 toastr.error('An error occurred while fetching subcategories: ' + textStatus);
             }
         });
     }

     </script>
<script>

$(document).ready(function(){

            // Function to add a new variant
    $('#add-variant-btn').on('click', function() {
      // Get the last variant item and clone it
      var lastItem = $('.variant-item').last();
      var newVariant = lastItem.clone();
 
      // Get the next index (based on the number of current variants)
      var nextIndex = $('.variant-item').length + 1;
 
      // Update classes for the new select and input fields to avoid conflicts
      newVariant.find('.attribute-select').attr('class', 'form-select select2 attribute-select');
      newVariant.find('.attribute-input').attr('class', 'form-control attribute-input');
 
      // Clear the input fields for the new variant
      newVariant.find('.attribute-select').val('').trigger('change');
      newVariant.find('.attribute-input').val('');
 
      // Hide the select2 dropdown of the new variant (optional)
      newVariant.find('.select2-selection').hide(); // This hides the dropdown container
 
      // Append the new variant item to the variant group
      $('#variant-group').append(newVariant);
    });
 
    // Optional: Reset the first select field value to its placeholder on page load
    $('.attribute-select').first().val('').trigger('change');



      
            // Fetch Vendor data from the server
            $("#addVendor").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#vendorform")[0]);

                    var path = $('#image').text().trim();
                    formdata.append('image', path);

                    // Add editor content to the formData
                    console.log('Form data being sent:', formdata);

                        $.ajax({
                            url: '<?= base_url('vendor-save'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    $("#addNewCCModal").modal('hide');
                                   
                                    $("#vendorform").val('');
                                    location.reload(); 
                                   
                                } else {
                                    toastr.error('Vendor creation failed');
                                    
                                }
                                
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
            });
     
        // Save Product

                $("#addbtn").click(function(e) {
                  e.preventDefault(); 
                 var description = $('#description').html(); 
                  //  alert(description);
                  var formdata = new FormData($("#addform")[0]);
                  formdata.append('description', description);  

                  $.ajax({
                      url: '<?= base_url('BaseController/save_product'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(resp) {
                          if (resp.success === true) {
                              toastr.success(resp.message);
                              window.location.href = 'productList';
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
                  
                    $('#category_id').val(data.id); 
                    $('#categorytypeid').val(data.categorytypeid); 
                    $('#category_up').val(data.category); 
                    $('#parent_categoryname').val(data.parent_categoryname); 
                
                    $('#up_url').val(data.url); 
                        if (data.categorytypeid) {
                            $('.additionalInput').show(); 
                        } else {
                            $('.additionalInput').hide(); 
                        }
                    
                },
                error: function() {
                    console.error('Error fetching category data');
                }
            });
        }

 }); 



   </script>




                            
     




  
