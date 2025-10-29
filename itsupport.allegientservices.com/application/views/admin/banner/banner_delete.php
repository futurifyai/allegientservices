<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 

                             
                                <!-- <h5 class="mb-4">Categorty Delete</h5>
                                <form class="pt-0" id="deleteform" enctype='multipart/form-data'>
                                    <div class="row g-6">
                                    <div class="col-md-6">
                                            <input type="hidden" id="delete_id" name ="delete_id" class="form-control" value ="<?= $category_id; ?>" />
                                            <h5 class="mb-4"> Are you Sure Delete Category</h5>
                                        </div>
                                        <div class="mt-4">  
                                            <button type="submit" id="deletecat" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Delete</button>
                                            <button type="submit" id="deleteCancel" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>      
                                        </div>
                                    </div>
                                </form>
                          -->

  <!-- Content wrapper -->
  <div class="content-wrapper">
      <div class="container-xxl flex-grow-1 container-p-y mx-auto">
        <div class="row">
            <div class="col-4 mx-auto">
                <div class="card">
                     <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4">Categorty Delete</h5>
                                <form class="pt-0" id="deleteform" enctype='multipart/form-data'>
                                       <div class="col-md-12">
                                            <input type="hidden" id="delete_id" name ="delete_id" class="form-control" value ="<?= $category_id; ?>" />
                                            <h5 class="mb-4 mt-2"> Are you Sure Delete Category</h5>
                                        </div>
                                        <div class="mt-4">
                                                    <button type="submit" id="deletecat" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Delete</button>
                                                    <button type="submit" id="deleteCancel" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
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
        $("#deletecat").click(function(e) {
            e.preventDefault();
   
            var formdata = new FormData($("#deleteform")[0]);
            var delete_id = $('#delete_id').val();
            var url = '';
            // alert(delete_id);
                if (delete_id) {
                        url = '<?= base_url('BaseController/category_delete'); ?>'; 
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
                        
                        window.location.href = '<?= base_url("categoryList"); ?>';
                        $("#deleteform")[0].reset(); 
                       
                       
                    } else {
                        toastr.error('Category Delete failed');
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Handle error case
                    toastr.error('An error occurred: ' + textStatus);
                }
            });
        });


        $("#deleteCancel").click(function(e) {
            e.preventDefault();
   
            var formdata = new FormData($("#deleteform")[0]);
            var delete_id = $('#delete_id').val();
            var url = '';
            // alert(delete_id);
                if (delete_id) {
                        url = '<?= base_url('BaseController/category_delete_Cancel'); ?>'; 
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
                        
                        window.location.href = '<?= base_url("categoryList"); ?>';
                        $("#deleteform")[0].reset(); 
                       
                       
                    } else {
                        toastr.error('Category Delete failed');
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

               





 