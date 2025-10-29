

<!-- Container fluid  -->

<div class="container-fluid">
    
    <!-- Bread crumb and right sidebar toggle -->
    
    <div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Subcategory</h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item active">Edit Subcategory</li>
            </ol>
        </div>
        <div class="col-md-7 col-4 align-self-center">
            <div class="d-flex m-t-10 justify-content-end">       
            </div>
        </div>
    </div>
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- Start Page Content -->
 <div class="row">
        <div class="col-lg-12">
            <div class="card card-outline-info">
                <div class="card-header">
                    <h4 class="m-b-0 text-white"> Edit Subcategory <a href="<?php echo base_url('admin/Subcategory') ?>" class="btn btn-info pull-right"><i class="fa fa-list"></i> All Subcategory </a></h4>
                </div>
                <div class="card-body">
                    <form name="myForm" method="post" action="<?php echo base_url('admin/Subcategory/update/'.$subcategory->Id); ?>" class="form-horizontal" onsubmit="return validateForm()">
                        <div class="form-body">
                            <br>
							<div class="form-body">
                            <br>
                            <div class="row">
							  
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Category Name <span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
											<select class="form-control" name="cat_id" id="cname">
											<option value="">Select Category</option>
											<?php 
												foreach ($category as $value) { ?>
													<option value="<?=$value['id'] ?>"<?php if($subcategory->Cat_id == $value['id']){ echo 'selected'; } ?>><?=$value['Cat_Name'] ?></option>
												<?php } ?>
											</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Subcategory Name <span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="text" name="subcat" value="<?php echo $subcategory->Subcat_name;?>" class="form-control" id="sname">
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <!--/span-->
                            </div>
                            <!-- CSRF token -->
                            <input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" />
                            <hr>
                            <div class="row">
                                <div class="col-md-9">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3"></label>
                                        <div class="controls">
                                            <button type="submit" class="btn btn-success">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                    </form>
                </div>
            </div>
        </div>
     </div>
    </div>
    <!-- End Page Content -->
</div>
<script>
  function validateForm() {
  var catg = document.forms["myForm"]["cname"].value;
  if (catg == "") {
    alert("Category Name must be required");
    return false;
  }
  var scatg = document.forms["myForm"]["sname"].value;
  if (scatg == "") {
    alert("Subcategory Name must be required");
    return false;
  }
}
</script>