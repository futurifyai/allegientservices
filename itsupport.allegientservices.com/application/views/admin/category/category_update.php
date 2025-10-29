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
                           <a href="<?php echo base_url('categoryList'); ?>">
                                <span class="align-middle"> Back</span> </a>
                        </button>
                       
                        </div>
                    </div>


                     <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4">Categorty Update</h5>
                                <form class="pt-0" id="updateaddform" enctype='multipart/form-data'>
                                    <div class="row g-6">

                                    <div class="col-md-6">
                                            <label class="form-label" for="categorytype">Parent Category</label>
                                            <select name ="categorytype" id ="subcategorytype_menus" class="select2 form-select" data-allow-clear="true">
                                            <option value="<?= $category['parent_categoryname']; ?>"> <?= $category['parent_categoryname']; ?></option>
                                            <?php foreach ($cat_total as $cat): ?>
                                                <option value="<?= $cat['category']; ?>"><?= $cat['category']; ?></option>
                                            <?php endforeach; ?>

                                            </select>
                                        </div>

                                    <div class="col-md-6">
                                    <input type="hidden" id="update_id" name ="update_id" class="form-control" placeholder="Category Title" value ="<?= $category['id']; ?>" />
                                            <label class="form-label" for="category">Category</label>
                                            <input type="text" id="category" name ="category" class="form-control" placeholder="John Doe" value ="<?= $category['category']; ?>" />
                                        </div>
                                       


                                        <div class="col-md-6">
                                            <label class="form-label" for="categorytitle">Category Title</label>
                                            <input type="text" id="categorytitle" name ="categorytitle" class="form-control" placeholder="Category Title" value ="<?= $category['categorytitle']; ?>" />
                                        </div>
                                        
                                          <div class="col-md-6">
                                            <label for="descriptions" class="form-label">Category Descriptions</label>
                                            <input type="text" class="form-control" name="descriptions" id="descriptions"  value ="<?= $category['descriptions']; ?>" />
                                        </div> 

                                       
                                        <div class="col-md-6">
                                            <label class="form-label" for="image">Image</label>
                                            <input class="form-control" type="file" id="image" name ="image">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label" for="categorystatus">Select Category Status</label>
                                                <select id="categorystatus" name="categorystatus" class="select2 form-select" data-allow-clear="true">
                                                    <!-- Show the current category -->
                                                    <option value="<?= $category['categorystatus']; ?>"><?= $category['categorystatus']; ?></option>

                                                    <!-- Only show these options if the current category is not the same as the option -->
                                                    <?php if ($cat['categorystatus'] != 'Scheduled') { ?>
                                                        <option value="Scheduled">Scheduled</option>
                                                    <?php } ?>

                                                    <?php if ($cat['categorystatus'] != 'Publish') { ?>
                                                        <option value="Publish">Publish</option>
                                                    <?php } ?>

                                                    <?php if ($cat['categorystatus'] != 'Inactive') { ?>
                                                        <option value="Inactive">Inactive</option>
                                                    <?php } ?>
                                                </select>
                                            </div>

                                    
                                        <div class="mt-4">
                                                   
                                            <button type="submit" id="updatecat" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Update</button>
                                            
                                              <a class="btn btn-label-primary me-3" href="<?php echo base_url('categoryList'); ?>"><span class="align-middle"> Cancel</span> </a>       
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
      function getdataCat(){
      
        $.ajax({
            url: '<?= base_url('BaseController/CategoryData'); ?>',  
            method: 'POST',
            dataType: 'json',
            data: {},
            success: function(resp) {
                // var selectbox = `<option value="${category.parent_categoryname}"> ${category.parent_categoryname}</option>`;
                if (resp.data.length > 0) {
                  
                    resp.data.forEach(function(category) {
                  
                        // if(category.categorytypeid == 0){
                            // console.log('fihvhuvyhu');
                            selectbox += `<option value="${category.id}:${category.category}"> ${category.category}</option>`;
                        // }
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

        // Update category (AJAX call)
        $("#updatecat").click(function(e) {
            e.preventDefault();
    
       
            var formdata = new FormData($("#updateaddform")[0]);
            var update_id = $('#update_id').val();
            var url = '';

                if (!update_id) {
                        url = '<?= base_url('BaseController/save_service'); ?>';
                    } else {
                        url = '<?= base_url('BaseController/update_category'); ?>'; 
                    }
            // alert(update_id);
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
                        
                        window.location.href = '<?= base_url("categoryList"); ?>';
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

               





 