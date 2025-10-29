<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
 
<style>
.custom_width{
    max-width: 80%;
    margin: auto;
}
.form-control{
    background-color: #f7f7f7;
}
 
</style>


<!-- Start button header -->

<div class="page-heading">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="buttons text-end">                               
                                        <a href = "<?= base_url('servicess'); ?>"> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                Back 
                                            </button></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
</div>
 <!-- End button header -->
 
 <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Category</h3>
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('BaseController'); ?>">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Category Update</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>


              <!-------------------------------------- update services ------------------------  -->

                <section id="multiple-column-form">
                    <div class="row match-height">
                        <div class="col-12 custom_width">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Update Category</h4>
                                </div>
                                <div class="card-content" style="background: #f8faff;">
                                    <div class="card-body">
                                        <form action="#" id="updateform" enctype='multipart/form-data'>
                                            <input type="text" name="update_id" id="update_id" class="form-control" value="<?= htmlspecialchars($update['id']); ?>">
                                            <!-- <input type="text" name="logoPath" id="logoPath" value="<?= htmlspecialchars($update['image']); ?>"> -->
                                            
                                           <?php print_r($update);?>

                                            <label for = "category"> Category Type <span class="btn-outline-danger"> * </span> : </label>
                                                                <div class="form-group">
                                                                    <input type="text" name ="category" id ="category" placeholder="Enter category" class="form-control formfield" value="<?= htmlspecialchars($update['category']); ?>">
                                                                        <label><span id ="category_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <label for = "categorytype"> Category <span class="btn-outline-danger"> * </span> : </label>
                                                                
                                                                <div class="form-group">

                                                                    <fieldset class="form-group">
                                                                            <select class="form-select categorySelect" name ="categorytype" id ="subcategorytype_menus">
                                                                                
                                                                                <option selected value="0">Category Itself</option>
                                                                            </select>
                                                                    </fieldset>

                                                                    <!-- <div class="form-group">
                                                                    <input type="text" name ="category" id ="category" placeholder="Enter category" class="form-control formfield" value="<?= htmlspecialchars($update['parent_categoryname']); ?>">
                                                                        <label><span id ="category_error" class="btn-outline-danger"> </span></label>
                                                                    </div> -->

                                                                    

                                                                    <!-- <input type="text" name ="categorytype" id ="subcategorytype_menus" placeholder="Enter category type Name" class="form-control formfield">

                                                                    <select class="form-control select select2" id="parent_menus" name="parent" aria-label="Default select example">
                          
                                                                    </select> -->
                                                                        <label><span id ="categorytype_error" class="btn-outline-danger"> </span></label>
                                                                </div>

                                                                <div class="form-group">
                                                                    <input type="text" class="additionalInput formfield" name ="url" id ="url" placeholder="Enter URL" style="display:none;" value="<?= htmlspecialchars($update['id']); ?>" />
                                                                        <label><span id ="url_error" class="btn-outline-danger"> </span></label>
                                                                </div>
                                                              



                                            <div class="modal-footer">
                                                <a href="<?= base_url('servicess'); ?>"> <button type="button" class="btn btn-light-secondary" data-bs-dismiss="modal">
                                                    <i class="bx bx-x "></i>
                                                    <span>Cancel</span>
                                                </button> </a>
                                                <button type="button" class="btn btn-primary ml-1" id="update">
                                                    <i class="bx bx-check "></i>
                                                    <span>Update</span>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

        </div>
        
   <?php $this->load->view('admin/common/footer');?>

<script>

    $(document).ready(function(){


        function getdata(){
            // alert('tet');
            $.ajax({
                url: '<?= base_url('BaseController/fetch_sub_Category'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    // alert(resp.id);
                    var selectbox = '<option selected value="0">Category Itself</option>';

                    if (resp.length > 0) {
                        resp.forEach(function(category) {

                                if(category.categorytypeid==0){
                                            
                                    selectbox +=`   <option value="${category.id +':'+ category.category}"> ${category.category}</option>`;
                                    
                                    }

                                
                            })
                
                    $('#subcategorytype_menus').html(selectbox);
                    }
                }
            });
        }

        getdata();

        // < -----------------------  Update Customers  -------------------------------->
            
            $("#update").click(function(e) {
                e.preventDefault();
                var formdata = new FormData($("#updateform")[0]);

                    var update_id = $('#update_id').val();
                    var url = '';

                    if (!update_id) {
                        url = '<?= base_url('BaseController/save_service'); ?>';
                    } else {
                        url = '<?= base_url('BaseController/service_update'); ?>'; 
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
                                window.location.href = '<?= base_url("servicess"); ?>';
                            } else {
                                toastr.error('Services Update failed');
                               
                            }
                            
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            toastr.error('An error occurred: ' + textStatus);
                        }
                    });
                });


    }); 
        
        
</script>






  
