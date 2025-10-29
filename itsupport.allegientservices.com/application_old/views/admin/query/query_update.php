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
                        <button class="btn btn-label-primary me-3">
                            <span class="align-middle"> Back</span>
                        </button>
                        <button class="btn btn-primary">
                            Place Order
                        </button>
                        </div>
                    </div>


                     <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4">Banner Update</h5>
                                <form class="pt-0" id="updateaddform" enctype='multipart/form-data'>
                                    <div class="row g-6">


                                    <div class="col-md-6">
                                    <input type="hidden" id="update_id" name ="update_id" class="form-control" placeholder="Category Title" value ="<?= $update['id']; ?>" />
                                            <label class="form-label" for="category">Title</label>
                                            <input type="text" id="title" name ="title" class="form-control" placeholder="John Doe" value ="<?= $update['title']; ?>" />
                                        </div>
                                       


                                        <div class="col-md-6">
                                            <label class="form-label" for="short_desc">Description </label>
                                            <input type="text" id="short_desc" name ="short_desc" class="form-control" placeholder="Category Title" value ="<?= $update['short_desc']; ?>" />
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
      
  // Fetch Category data from the server
    //   function getdataCat(){
      
    //     $.ajax({
    //         url: '<?= base_url('BaseController/CategoryData'); ?>',  
    //         method: 'POST',
    //         dataType: 'json',
    //         data: {},
    //         success: function(resp) {
    //             // var selectbox = `<option value="${category.parent_categoryname}"> ${category.parent_categoryname}</option>`;
    //             if (resp.data.length > 0) {
                  
    //                 resp.data.forEach(function(category) {
                  
    //                     // if(category.categorytypeid == 0){
    //                         // console.log('fihvhuvyhu');
    //                         selectbox += `<option value="${category.id}:${category.category}"> ${category.category}</option>`;
    //                     // }
    //                 });
    //             } else {
    //                 selectbox += `<option value="">No Data Found</option>`;
    //             }
    //             $('#subcategorytype_menus').html(selectbox);
    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {
    //             toastr.error('An error occurred while fetching categories: ' + textStatus);
    //         }
    //     });
    //   }
    //   getdataCat();

        // Update category (AJAX call)
        $("#updatecat").click(function(e) {
            e.preventDefault();
    
       
            var formdata = new FormData($("#updateaddform")[0]);
            var update_id = $('#update_id').val();
        
                      var url = '<?= base_url('BaseController/update_banner'); ?>'; 
                    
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
                        
                        window.location.href = '<?= base_url("bannerList"); ?>';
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

               





 