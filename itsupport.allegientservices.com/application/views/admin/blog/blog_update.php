 
<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
  <!-- Content wrapper -->
  <div class="content-wrapper">
 
<!-- Content -->
 
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header sticky-element bg-label-secondary d-flex justify-content-sm-between align-items-sm-center flex-column flex-sm-row">
                        <h5 class="card-title mb-sm-0 me-2"></h5>
                        <div class="action-btns">
                        <button class="btn btn-label-primary me-3" onclick="window.location.href='<?= base_url('blog'); ?>'">
                          <span class="align-middle">Back</span>
                        </button>
 
                        </div>
                    </div>
 
 
                     <div class="card-body mt-5">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4">Blog Update</h5>
                                <form class="pt-0" id="updateaddform" enctype='multipart/form-data'>
                                    <div class="row g-6">
 
 
                                    <div class="col-md-6">
                                    <input type="hidden" id="update_id" name ="update_id" class="form-control" placeholder="Category Title" value ="<?= $update['id']; ?>" />
                                            <label class="form-label" for="category">Title</label>
                                            <input type="text" id="title" name ="title" class="form-control" placeholder="John Doe" value ="<?= $update['title']; ?>" />
                                        </div>
                                       
 
 
                                        <div class="col-md-6">
                                            <label class="form-label" for="short_desc">Short Description </label>
                                            <input type="text" id="short_desc" name ="short_desc" class="form-control" placeholder="Category Title" value ="<?= $update['short_desc']; ?>" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label" for="description">Description </label>
                                            <input type="text" id="description" name ="description" class="form-control" placeholder="Category Title" value ="<?= $update['description']; ?>" />
                                        </div>
                                       
                                        <div class="col-md-6">
                                            <label class="form-label" for="image">Image</label>
                                            <!-- <input type="text" id="photo" name ="photo" class="form-control" placeholder=" Title" value ="<?= $update['image']; ?>" /> -->
                                            <input class="form-control" type="file" id="image" name ="image">
                                            </div>
                                         
 
                                   
                                        <div class="mt-4">
                                                   
                                                    <button type="submit" id="updatecat" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Update</button>
                                                    <!-- <button type="submit" id="deleteCancel" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button> -->
                                        </div>
                                    </div>
                                </form>
                        </div>
                    </div>
 
                 
                </div>
            </div>
        </div>
 
    </div>
  <!-- / Content -->
 
 
<?php $this->load->view('admin/common/footer');?>
 
<script>
 
$(document).ready(function(){
        // Update category (AJAX call)
        $("#updatecat").click(function(e) {
            e.preventDefault();
   
       
            var formdata = new FormData($("#updateaddform")[0]);
            var update_id = $('#update_id').val();
       
                      var url = '<?= base_url('BaseController/blog_update'); ?>';
                   
            console.log(formdata);
   
         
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
                       
                        window.location.href = '<?= base_url("blog"); ?>';
                        $("#updateaddform")[0].reset();
                       
                       
                    } else {
                        toastr.error('Category update failed');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Handle error case
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });
 
 
});
 
</script>
 
               
 
 
 
 
 
 
 
 
 
<!--                
                                    <div class="card-body">
                                        <form action="#" id="updateform" enctype='multipart/form-data'>
                                            <input type="hidden" name="update_id" id="update_id" class="form-control" value="<?= htmlspecialchars($update['id']); ?>">
                                            <input type="text" name="logoPath" id="logoPath" value="<?= htmlspecialchars($update['image']); ?>">
                                           
                                            <label>Image <span class="btn-outline-danger"> * </span>: </label>
                                            <div class="form-group">
                                                <input type="file" name="image" id="image" placeholder="Enter Image" class="form-control formfield">
                                             
                                                <p>Current Image: <?= htmlspecialchars($update['image']); ?></p>
                                             
                                                <label><span id="image_error" class="btn-outline-danger"></span></label>
                                            </div>
 
                                            <label>Title<span class="btn-outline-danger"> * </span> : </label>
                                            <div class="form-group">
                                                <input type="text" name="title" id="title" placeholder="Enter Title Name" class="form-control formfield" value="<?= htmlspecialchars($update['title']); ?>">
                                                <label><span id="title_error" class="btn-outline-danger"></span></label>
                                            </div>
 
                                            <div class="form-group mb-3">
                                                <label for="short_desc" class="form-label">Short Description :</label>
                                                <textarea class="form-control formfield" name="short_desc" id="short_desc" rows="2"><?= htmlspecialchars($update['short_desc']); ?></textarea>
                                            </div>
 
                                            <label>Description :</label>
                                            <div class="form-group">
                                                <div id="add_editor">
                                                    <textarea class="form-control formfield" name="description" id="description" rows="4"><?= htmlspecialchars($update['description']); ?></textarea>
                                                </div>
                                            </div>
 
                                            <div class="modal-footer">
                                                <a href="<?= base_url('servicess'); ?>"> <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                    <i class="bx bx-x "></i>
                                                    <span>Cancel</span>
                                                </button> </a>
                                                <button type="button" class="btn btn-primary ml-1" id="update">
                                                    <i class="bx bx-check"></i>
                                                    <span>Update</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div> -->
 
   
       
 
<script>
 
$(document).ready(function(){
 
    // < -----------------------  Update Customers  -------------------------------->
           
            $("#update").click(function(e) {
                e.preventDefault();
                var formdata = new FormData($("#updateform")[0]);
 
                    var update_id = $('#update_id').val();
                    var url = '';
 
                    if (!update_id) {
                        url = '<?= base_url('BaseController/save_blog'); ?>';
                    } else {
                        url = '<?= base_url('BaseController/blog_update'); ?>';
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
                                window.location.href = '<?= base_url("blog"); ?>';
                            } else {
                                toastr.error('Blog Update failed');
                               
                            }
                           
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            toastr.error('An error occurred: ' + textStatus);
                        }
                    });
                });
 
 
 });
       
       
   </script>
 
 
 