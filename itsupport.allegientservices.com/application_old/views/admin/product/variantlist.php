<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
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
                    <p class="mb-1"> Total Variants</p>
                    <h4 class="mb-1"> <?= $totalVariant; ?></h4>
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
                    <p class="mb-1"> Active Product Variants</p>
                    <h4 class="mb-1"> <?= $activeVariant; ?></h4>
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
                    <p class="mb-1"> InActive Product Variants</p>
                    <h4 class="mb-1"> <?= $inactiveVariant; ?></h4>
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
               
               
 
           
            <!-- Users List Table -->
            <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between" >
                <h5 class="card-title mb-0">Search Filters</h5>
                <button class="btn btn-secondary add-new btn-primary ms-auto" tabindex="0" aria-controls="DataTables_Table_0" type="button" data-bs-toggle="modal" data-bs-target="#editModal">
                    <span><i class="bx bx-plus me-0 me-sm-1 bx-xs"></i><span class="d-none d-sm-inline-block">Add Product Variant</span></span>
                </button>
              </div>
            <div class="card-datatable table-responsive">
              <table class="datatables-users table border-top">
                  <thead>
                      <tr>
                          <th></th>
                          <th></th>
                          <th>Product Name</th>
                          <th>Price Type</th>
                          <th>Product Price</th>
                          <th>Discount (%)</th>
                          <th>Price</th>
                          <th>Date</th>
                          <th>Status</th>
                          <th>Actions</th>
                      </tr>
                  </thead>
                  <tbody>
                      <!-- Data will be populated by DataTables -->
                  </tbody>
              </table>
 
            </div>
            <!-- Offcanvas to add new user -->
              <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasAddUser" aria-labelledby="offcanvasAddUserLabel">
                <div class="offcanvas-header border-bottom">
                <h5 id="offcanvasAddUserLabel" class="offcanvas-title">Add User</h5>
                <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body mx-0 flex-grow-0 p-6 h-100">
                  <form class="add-new-user pt-0" id="addNewUserForm" onsubmit="return false">
                  <div class="mb-6">
                    <label class="form-label" for="add-user-fullname">Full Name</label>
                    <input type="text" class="form-control" id="add-user-fullname" placeholder="John Doe" name="userFullname" aria-label="John Doe" />
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="add-user-email">Email</label>
                    <input type="text" id="add-user-email" class="form-control" placeholder="john.doe@example.com" aria-label="john.doe@example.com" name="userEmail" />
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="add-user-contact">Contact</label>
                    <input type="text" id="add-user-contact" class="form-control phone-mask" placeholder="+1 (609) 988-44-11" aria-label="john.doe@example.com" name="userContact" />
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="add-user-company">Company</label>
                    <input type="text" id="add-user-company" class="form-control" placeholder="Web Developer" aria-label="jdoe1" name="companyName" />
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="country">Country</label>
                    <select id="country" class="select2 form-select">
                      <option value="">Select</option>
                      <option value="Australia">Australia</option>
                      <option value="Bangladesh">Bangladesh</option>
                      <option value="Belarus">Belarus</option>
                      <option value="Brazil">Brazil</option>
                      <option value="Canada">Canada</option>
                      <option value="China">China</option>
                      <option value="France">France</option>
                      <option value="Germany">Germany</option>
                      <option value="India">India</option>
                      <option value="Indonesia">Indonesia</option>
                      <option value="Israel">Israel</option>
                      <option value="Italy">Italy</option>
                      <option value="Japan">Japan</option>
                      <option value="Korea">Korea, Republic of</option>
                      <option value="Mexico">Mexico</option>
                      <option value="Philippines">Philippines</option>
                      <option value="Russia">Russian Federation</option>
                      <option value="South Africa">South Africa</option>
                      <option value="Thailand">Thailand</option>
                      <option value="Turkey">Turkey</option>
                      <option value="Ukraine">Ukraine</option>
                      <option value="United Arab Emirates">United Arab Emirates</option>
                      <option value="United Kingdom">United Kingdom</option>
                      <option value="United States">United States</option>
                    </select>
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="user-role">User Role</label>
                    <select id="user-role" class="form-select">
                      <option value="subscriber">Subscriber</option>
                      <option value="editor">Editor</option>
                      <option value="maintainer">Maintainer</option>
                      <option value="author">Author</option>
                      <option value="admin">Admin</option>
                    </select>
                  </div>
                  <div class="mb-6">
                    <label class="form-label" for="user-plan">Select Plan</label>
                    <select id="user-plan" class="form-select">
                      <option value="basic">Basic</option>
                      <option value="enterprise">Enterprise</option>
                      <option value="company">Company</option>
                      <option value="team">Team</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary me-3 data-submit">Submit</button>
                  <button type="reset" class="btn btn-label-danger" data-bs-dismiss="offcanvas">Cancel</button>
                  </form>
                </div>
              </div>
            </div>
 
 
      </div>


      <!-- Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel"> Product Variant </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Form fields for editing the product -->
        <form class="form-repeater" id="VariantData" enctype="multipart/form-data">
                  <input type="hidden" class="form-control" id="updateID" name="updateID" aria-label="Product price">
                  <!--<input type="hidden" class="form-control" id="img" name="img" aria-label="Product price">-->
 
                  <!-- Product Name Selection -->
                  <div class="row mb-3">
                    <label class="form-label w-100" for="product">Product Name</label>
                    <div class="col-12">
                      <select id="product" name="product" class="form-select" data-placeholder="Select Product">
                        <option value="">Select Product</option>
                        <?php
                          if ($product) {
                            foreach ($product as $products) { ?>
                              <option value="<?= $products['id'] . ':' . $products['name'] . ':' . $products['cat_id'] . ':' . $products['sub_cat_id'] . ':' . $products['vendor_id'] . ':' . $products['product_img']; ?>">
                                <?= $products['name']; ?>
                              </option>
                        <?php }} ?>
                      </select>
                    </div>
                  </div>
 
                  <!-- Product Pricing Section -->
                  <div class="row mb-3">
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="pricetype">Price Type</label>
                      <select id="pricetype" name="pricetype" class="form-select" data-placeholder="Select Price Type">
                        <option value="">Select Price Type</option>
                        <option value="1 Month">1 Month</option>
                        <option value="1 Year">1 Year</option>
                        <option value="2 Year">2 Year</option>
                        <option value="3 Year">3 Year</option>
                        <option value="Life Time">Life Time</option>
                      </select>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="productprice">Base Price</label>
                      <input type="number" class="form-control" id="productprice" placeholder="Enter Base Price" name="productprice" aria-label="Product price" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="productDiscountedPrice">Discount Price (%)</label>
                      <input type="number" class="form-control" id="productDiscountedPrice" placeholder="Enter Discount Price (%)" name="productDiscountedPrice" aria-label="Product discounted price" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="additional_info">Additional Information</label>
                      <input type="text" class="form-control" id="additional_info" placeholder="Enter Additional Information" name="additional_info" aria-label="Additional Information" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="system_req">System Requirement</label>
                      <input type="text" class="form-control" id="system_req" placeholder="Enter System Requirements" name="system_req" aria-label="System Requirement" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="title">Title</label>
                      <input type="text" class="form-control" id="title" placeholder="Enter Title" name="title" aria-label="Title" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="price_desc">Description</label>
                      <input type="text" class="form-control" id="price_desc" placeholder="Enter Description" name="price_desc" aria-label="Description" required>
                    </div>
                    <div class="col-12 col-md-6">
                      <label class="form-label" for="status">Status</label>
                      <select id="status" name="status" class="form-select" data-placeholder="Select Status">
                        <option value="">Select Status</option>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                      </select>
                    </div>
                  </div>
 
                  <!-- Variant Features Section -->
                  <div id="variant_feature"></div>
                  <div data-repeater-list="group-a">
                    <div data-repeater-item>
                      <div class="row mb-3">
                        <div class="col-lg-6 col-12">
                          <label class="form-label" for="variant_feature">Variant Features</label>
                          <input type="text" id="variant_feature" name="variant_feature" class="form-control" placeholder="Enter Variant Feature" />
                        </div>
                        <div class="col-lg-6 col-12 d-flex align-items-end">
                          <button class="btn btn-label-danger" data-repeater-delete>
                            <i class="bx bx-x me-1"></i>
                            <span class="align-middle">Delete</span>
                          </button>
                        </div>
                      </div>
                      <hr class="mt-0">
                    </div>
                  </div>
 
                  <!-- Add New Variant Feature -->
                  <div class="mb-3">
                    <button class="btn btn-primary" data-repeater-create>
                      <i class="bx bx-plus me-1"></i>
                      <span class="align-middle">Add</span>
                    </button>
                  </div>
 
                  <!-- Submit and Reset Buttons -->
                  <div class="mb-0 text-center">
                    <button type="submit" id="add_variant" class="btn btn-primary me-3">Save</button>
                    <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                  </div>
                </form>
      </div>
    </div>
  </div>
</div>
 

  <!-- / Content -->
 
 
 
<?php $this->load->view('admin/common/footer');?>


<script>
     $(document).ready(function(){

        $("#add_variant").click(function (e) {
            e.preventDefault();

            var updateID_variant = $('#updateID').val();
            var url = '<?= base_url("BaseController/saveProductFeatures"); ?>';
            var formdata = new FormData($("#VariantData")[0]);

            // Log the form data to the console
            for (let [key, value] of formdata.entries()) {
                console.log(key + ": " + value);
            }

            $.ajax({
                url: url,
                method: 'POST',
                data: formdata,
                processData: false, 
                contentType: false, 
                dataType: 'json',
                success: function (resp) {
                    if (resp.status === "success") {
                        toastr.success(resp.message);
                        $("#editModal").modal('hide');
                        // getdata();
                        location.reload();
                        
                    } else {
                        toastr.error('Variant creation failed');
                        // getdata();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });



        $(document).on('click', '.open-update-modal', function() {
            const updateID = $(this).data('id');
           

          $.ajax({
            url: '<?= base_url('BaseController/fetch_variant'); ?>',
            method: 'POST',
            data: { id: updateID },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === "success") {
                    // Populate modal fields with fetched data
                    $('#updateID').val(resp.data.id);

                    // Populate the product dropdown
                    let selectbox_product = `<option value="">Select Product</option>`;
                    if (resp.data.all_products && resp.data.all_products.length > 0) {
                        resp.data.all_products.forEach(product => {
                            const selected = (product.id === resp.data.product_id) ? 'selected' : '';
                            selectbox_product += `<option value="${product.id}:${product.name}:${product.cat_id}:${product.sub_cat_id}:${product.vendor_id}" ${selected}>${product.name}</option>`;
                        });
                    }
                    $('#product').html(selectbox_product);

                    // Populate other fields
                    $('#productprice').val(resp.data.productprice);

                    $('#productDiscountedPrice').val(resp.data.productDiscountedPrice);
                    $('#additional_info').val(resp.data.additional_info);
                    $('#system_req').val(resp.data.system_req);
                    $('#title').val(resp.data.price_title);
                    $('#price_desc').val(resp.data.price_desc);
                    // $('#variant_feature').val(resp.data.variant_feature);

                       const features = resp.data.variant_feature.split('<br>');
                        // Clear existing repeater items
                        $('[data-repeater-list="group-a"]').empty();

                        // Add a repeater item for each feature
                        features.forEach((feature) => {
                            const repeaterItem = `
                                <div data-repeater-item>
                                    <div class="row">
                                        <div class="mb-6 col-lg-6 col-xl-8 col-12 mb-0">
                                            <label class="form-label" for="variant_feature">Variant Features</label>
                                            <input type="text" id="variant_feature" name="variant_feature" class="form-control" placeholder="Enter Variant Feature" value="${feature}" />
                                        </div>
                                        <div class="mb-6 col-lg-12 col-xl-4 col-12 d-flex align-items-end mb-0">
                                            <button class="btn btn-label-danger" data-repeater-delete>
                                                <i class="bx bx-x me-1"></i>
                                                <span class="align-middle">Delete</span>
                                            </button>
                                        </div>
                                    </div>
                                    <hr class="mt-0">
                                </div>
                            `;
                            $('[data-repeater-list="group-a"]').append(repeaterItem);
                        });

                        // Initialize the repeater functionality for dynamically added elements
                        $('[data-repeater-list="group-a"]').parent().repeater({
                            show: function () {
                                $(this).slideDown();
                            },
                            hide: function (deleteElement) {
                                $(this).slideUp(deleteElement);
                            },
                        });

                    // Populate the price type dropdown
                    let selectbox_pricetype = `<option value="${resp.data.pricetype}">${resp.data.pricetype}</option>`;
                    const pricetypes = ["1 Month", "1 Year", "2 Year", "3 Year", "Life Time"];
                    pricetypes.forEach(type => {
                        if (type !== resp.data.pricetype) {
                            selectbox_pricetype += `<option value="${type}">${type}</option>`;
                        }
                    });
                    $('#pricetype').html(selectbox_pricetype);

                    // Populate the status dropdown
                    let selectbox_status = `<option value="${resp.data.status}">${resp.data.status}</option>`;
                    if (resp.data.status === "Active") {
                        selectbox_status += `<option value="Inactive">Inactive</option>`;
                    } else if (resp.data.status === "Inactive") {
                        selectbox_status += `<option value="Active">Active</option>`;
                    }
                    $('#status').html(selectbox_status);

                    // Open the modal
                    $('#addvariant').modal('show');
                } else {
                    toastr.error('Failed to fetch variant details');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                toastr.error('An error occurred: ' + textStatus);
            }
          });

        });

    });



</script>










