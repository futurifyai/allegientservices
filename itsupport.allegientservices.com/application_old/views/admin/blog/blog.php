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
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewCCModal"> Add </button>
      </div>
    </div>
 
 
 
    <div class="container mt-4">
      <table class="table table-bordered table-hover table-striped table-responsive">
      <thead>
      <tr>
      <th>Sr. No.</th>
      <th>Image</th>
      <th>Title</th>
      <th>Short Description</th>
      <th>Description</th>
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
                    <input type="hidden" id="deleteId" name="deleteId"  type="text" placeholder="Blog title" aria-describedby="modalAddCard2" />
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
 
 
  </div>
 
       
<?php $this->load->view('admin/common/footer');?>
 
<script>
     $(document).ready(function(){
 
      $(document).on('click', '.open-delete-modal', function() {
            const serviceId = $(this).data('id');
            // alert(serviceId) ;
            $('#deleteId').val(serviceId);
        });
     
          
 
          function getdata(){
            // alert('tet');
            $.ajax({
                url: '<?= base_url('BaseController/fetch_blog'); ?>',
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
 
                                            <a href="<?= base_url('BaseController/fetch_update_blog?id=') ?>${service.id}" class="btn btn-ripple btn-success updatebtn"><i class="fa fa-edit"></i></a>
 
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
                            url: '<?= base_url('BaseController/delete_blog'); ?>',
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
                                    toastr.error('Blog deletation failed');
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