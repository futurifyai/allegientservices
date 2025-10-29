<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
    <!-- Content wrapper -->
    <div class="content-wrapper">
 
<!-- Content -->
 
  <div class="container-xxl flex-grow-1 container-p-y">
   
<!-- Ajax Sourced Server-side -->
<div class="card">
  <div>
      <div class="card-body text-end">
        <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewCCModal"> Add </button> -->

        <button class="btn btn-secondary add-new btn-primary ms-auto" tabindex="0" aria-controls="DataTables_Table_0" type="button" data-bs-toggle="modal" data-bs-target="#editModal">
                    <span><i class="bx bx-plus me-0 me-sm-1 bx-xs"></i><span class="d-none d-sm-inline-block"> New Services</span></span>
                </button>
      </div>

               
    </div>
 
 
 
    <div class="container mt-4">
      <table class="table table-bordered table-hover table-striped table-responsive">
        <thead>
          <tr>
            <th>Sr. No.</th>
            <th>Title</th>
            <th>Plane</th>
            <th> Price </th>
            <th>Total Price </th>
            <th> Quantity </th>
            <th> Status </th>
            <th> Date </th>
            <th>Actions</th>
          </tr>
        </thead>
      <tbody id="tablebody">
      <!-- Table rows will be added here dynamically -->
      </tbody>
      </table>
    </div>
       
 
 
 
  <!-- Add New Blog form Modal -->
  <div class="modal fade" id="addNewCCModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2">Add New Blog</h4>
          </div>
          <form class="row g-6" id="addform"  enctype="multipart/form-data">
           
            <div class="col-12">
              <label class="form-label w-100" for="modalAddCard">Blog Tittle</label>
              <div class="input-group input-group-merge">
                <input id="title" name="title" class="form-control credit-card-mask formfield" type="text" placeholder="Blog title" aria-describedby="modalAddCard2" />
                <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span>
              </div>
            </div>
 
            <div class="col-12 ">
              <label class="form-label" for="image">Blog image </label>
              <input type="file" id="image" name="image" class="form-control" placeholder="" />
            </div>
            <div class="col-12">
              <label class="form-label" for="short_desc">Blog Descriptions</label>
              <textarea id="short_desc" name ="short_desc" class="form-control formfield" placeholder=""></textarea>
          </div>
            <div class="col-12">
              <label class="form-label" for="description">Blog Short Descriptions</label>
              <textarea id="description" name ="description" class="form-control formfield" placeholder=""></textarea>
          </div>
 
            <div class="col-12 text-center">
              <button type="submit" id="addbtn" class="btn btn-primary me-3">Submit</button>
              <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
<!--/ Add New Credit Card Modal -->
 
 
 
 <!-- Add Delete Blog form Modal -->
 <div class="modal fade" id="deleteForm" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
      <div class="modal-content">
        <div class="modal-body">
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          <div class="text-center mb-6">
            <h4 class="mb-2">Delete Blog</h4>
          </div>
          <form class="row g-6" id="deleteform_id"  enctype="multipart/form-data">
            <div class="col-12">
              <label class="form-label w-100 text-center fs-4" for="modalAddCard"> Are you sure delete blog ?</label>
              <div class="input-group input-group-merge">
                <input type="text" id="deleteId" name="deleteId"  type="text" placeholder="Blog title" aria-describedby="modalAddCard2" />
                <!-- <input type="text" id="deleteId" name="deleteId" class="form-control credit-card-mask"> -->
              </div>
            </div>
 
 
            <div class="col-12 text-center">
              <button type="submit" id="deletebtn" class="btn btn-primary me-3">Submit</button>
              <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
            </div>
 
 
          </form>
        </div>
      </div>
    </div>
  </div>
<!--/ Add New Credit Card Modal -->


<!-- New Model -->

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel"> Services </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Form fields for editing the product -->
        <form class="form-repeater" id="VariantData" enctype="multipart/form-data">
                  <input type="text" class="form-control" id="updateID" name="updateID" aria-label="Product price">
                  <!--<input type="hidden" class="form-control" id="img" name="img" aria-label="Product price">-->
                  
                    <div class="row mb-3">
                        <div class="col-12">
                        <label class="form-label" for="planetype">Plane </label>
                        <select id="planetype" name="planetype" class="form-select" data-placeholder="Select Plane Type">
                            <option value="">Select Plane </option>
                            <option value="1 Month">1 Month</option>
                            <option value="1 Year">1 Year</option>
                            <option value="2 Year">2 Year</option>
                            <option value="3 Year">3 Year</option>
                            <option value="Life Time">Life Time</option>
                        </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                    <div class="col-12">
                            <label class="form-label" for="title">Title</label>
                            <input type="text" class="form-control" id="titles" placeholder="Enter Title" name="title" aria-label="Title" >
                        
                    </div>
                  </div>
 

                    <div class="row mb-3">
                        <div class="col-12">
                        <label class="form-label" for="price"> Price</label>
                        <input type="number" class="form-control" id="price" placeholder="Enter Membership Price" name="price" aria-label="Membership price" >
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                        <label class="form-label" for="DiscountedPrice">Discount Price (%)</label>
                        <input type="number" class="form-control" id="DiscountedPrice" placeholder="Enter Discount Price (%)" name="DiscountedPrice" aria-label=" Discounted price">
                        </div>
                    </div> 

                    <div class="row mb-3">
                        <div class="col-12">
                        <label class="form-label" for="quantity"> Quantity </label>
                        <input type="number" class="form-control" id="quantity" placeholder="Enter Plane Quantity" name="quantity" aria-label=" Plane quantity">
                        </div>
                    </div> 

                    <div class="row mb-3">
                        <div class="col-12">
                        <label class="form-label" for="desc">Description</label>
                        <input type="text" class="form-control" id="desc" placeholder="Enter Description" name="desc" aria-label="Description">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                            <label class="form-label" for="status">Status</label>
                            <select id="status" name="status" class="form-select" data-placeholder="Select Status">
                                <option value="">Select Status</option>
                                <option value="Active">Active</option>
                                <option value="Inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                  
 
                  <!-- Variant Features Section -->
                  <div id="service_feature"></div>
                  <div data-repeater-list="group-a">
                    <div data-repeater-item>
                      <div class="row mb-3">
                        <div class="col-lg-6 col-12">
                          <label class="form-label" for="service_feature">Service Features</label>
                          <input type="text" id="service_feature" name="service_feature" class="form-control" placeholder="Enter Service Feature" />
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
 
 
 
  </div>
 
       
<?php $this->load->view('admin/common/footer');?>
 
<script>
     $(document).ready(function(){

        $("#add_variant").click(function (e) {
            e.preventDefault();
            var updateID_variant = $('#updateID').val();
            // alert(updateID_variant);
            var url = '<?= base_url("BaseController/saveMembership"); ?>';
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
 
        $(document).on('click', '.open-delete-modal', function() {
            const serviceId = $(this).data('id');
            // alert(serviceId) ;
            $('#deleteId').val(serviceId);
        });
     
          
 
          function getdata(){
            // alert('tet');
            $.ajax({
                url: '<?= base_url('BaseController/fetch_membership'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    // alert(resp.id);
                    var tablebody = '';
                    var serialNumber = 0;
 
                    if (resp.length > 0) {
                        resp.forEach(function(membership) {
                           
                                serialNumber++;
                                tablebody += `
                                <tr>
                                    <td>${serialNumber}</td>
                                    <td>${membership.title}</td>
                                    <td>${membership.planetype}</td>
                                    <td>${membership.price}</td>
                                    
                                    <td>${membership.total_prices}</td>
                                    <td>${membership.quantity}</td>
                                    <td>${membership.status}</td>
                                    <td>${membership.currentdate}</td>
                                    <td>
                                        <div class="btn-icon-list d-flex">
                                           <button data-id="${membership.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button> &nbsp;
 
                                           

                                              <button data-id="${membership.id}" class="updatebtn" tabindex="0" aria-controls="DataTables_Table_0" type="button" data-bs-toggle="modal" data-bs-target="#editModal">
                                                   <a class="btn btn-ripple btn-success"><i class="fa fa-edit"></i></a>
                                              </button>
 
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
                       
                }
            });
        }
 
        getdata();


        $(document).on('click', '.updatebtn', function() {
            const updateID = $(this).data('id');
         
          $.ajax({
            url: '<?= base_url('BaseController/fetch_membershipData'); ?>',
            method: 'POST',
            data: { id: updateID },
            dataType: 'json',
            success: function (resp) {
                if (resp.status === "success") {
                    $('#updateID').val(resp.data.id);
                      // Populate the price type dropdown
                    let selectbox_pricetype = `<option value="${resp.data.planetype}">${resp.data.planetype}</option>`;
                    const pricetypes = ["1 Month", "1 Year", "2 Year", "3 Year", "Life Time"];
                    pricetypes.forEach(type => {
                        if (type !== resp.data.planetype) {
                            selectbox_pricetype += `<option value="${type}">${type}</option>`;
                        }
                    });

                    $('#planetype').html(selectbox_pricetype);

                    $('#titles').val(resp.data.titlemembership);

                    $('#price').val(resp.data.price);
                    $('#DiscountedPrice').val(resp.data.discountprice);
                    $('#quantity').val(resp.data.quantity);
                    $('#desc').val(resp.data.desc);
                    // $('#variant_feature').val(resp.data.variant_feature);

                       const features = resp.data.membership_feature.split('<br>');
                        // Clear existing repeater items
                        $('[data-repeater-list="group-a"]').empty();

                        // Add a repeater item for each feature
                        features.forEach((feature) => {
                            const repeaterItem = `
                                <div data-repeater-item>
                                    <div class="row">
                                        <div class="mb-6 col-lg-6 col-xl-8 col-12 mb-0">
                                            <label class="form-label" for="service_feature">Service Features</label>
                                            <input type="text" id="service_feature" name="service_feature" class="form-control" placeholder="Enter Membership Feature" value="${feature}" />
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


                    // Populate the status dropdown
                    let selectbox_status = `<option value="${resp.data.statusmembership}">${resp.data.statusmembership}</option>`;
                    if (resp.data.statusmembership === "Active") {
                        selectbox_status += `<option value="Inactive">Inactive</option>`;
                    } else if (resp.data.statusmembership === "Inactive") {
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
 
 
 
        $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);
                    var path = $('#image').text().trim();
                    formdata.append('image', path);
 
                    // Add editor content to the formData
                    console.log('Form data being sent:', formdata);
 
                        $.ajax({
                            url: '<?= base_url('blog-save'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    $("#addNewCCModal").modal('hide');
                                    getdata();
                                    $(".formfield").val(''); // Clear form fields
 
                                    // Clear the CKEditor content
                                    if (addInstance) {
                                        addInstance.setData(''); // Reset the editor content
                                    }
                                   
                                   
                                } else {
                                    toastr.error('Blog creation failed');
                                    getdata();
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
                            url: '<?= base_url('BaseController/delete_membership'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    // toastr.success('Service Delete Successfully.');
                                    $("#deleteForm").modal('hide');
                                    getdata();
                                   
                                } else {
                                    toastr.error('Data deletation failed');
                                    getdata();
                                }
                               
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
        });
 
 
    });
 
 
 
</script>