<!-- Container fluid  -->
<div class="container-fluid">
    <!-- Bread crumb and right sidebar toggle -->
    <div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Slider</h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item active">Update Slider</li>
            </ol>
        </div>
    </div>
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- Start Page Content -->
    <div class="row">
        <div class="col-lg-12">
            <?php $error_msg = $this->session->flashdata('error_msg'); ?>
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger delete_msg pull" style="width: 100%"> <i class="fa fa-times"></i> <?php echo $error_msg; ?> &nbsp;
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                </div>
            <?php endif ?>
            
            <div class="card card-outline-info">
                <div class="card-header">
                    <h4 class="m-b-0 text-white"> Update Slider<a href="<?php echo base_url('admin/slider') ?>" class="btn btn-info pull-right"><i class="fa fa-list"></i> All Slider </a></h4>
                </div>
                <div class="card-body">
                    <form name="myForm" method="post" action="<?php echo base_url('admin/slider/update/'.$slider->id); ?>" class="form-horizontal" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <div class="form-body">
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Slider image<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="file" name="simage" class="form-control" id="simg" value="<?php echo $slider->slider_img;?>">
                                        </div>
                                        <div class="form-group row">
								    <?php if($slider->slider_img) { ?>
                                       <img src="<?=base_url('upload/slider/'.$slider->slider_img);?>" width="100px" height="70px" style="margin-left:12em;"> 
                                    <?php }else{ ?>
                                    <img src="<?=base_url('upload/slider/product_dummy.jpg');?>" width="100px" height="70px" style="margin-left:12em;"> 
                                    <?php } ?>
                                    </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Slider Heading<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
										<textarea name="sheading" placeholder="Slider quotation" class="form-control" rows="4" cols="50" id="shad"><?php echo $slider->slider_heading;?></textarea>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Slider quotation description<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
										<textarea name="quotation" placeholder="Slider quotation" class="form-control" rows="4" cols="50" id="sdesc"><?php echo $slider->slider_quotation;?></textarea>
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
    <!-- End Page Content -->
</div>
<script>
  function validateForm() {
  var simg = document.forms["myForm"]["simg"].value;
  if (simg == "") {
    alert("Slider Image must be required");
    return false;
  }
  var shad = document.forms["myForm"]["shad"].value;
  if (shad == "") {
    alert("Slider Heading must be required");
    return false;
  }
  var sdesc = document.forms["myForm"]["sdesc"].value;
  if (sdesc == "") {
    alert("Slider Description must be required");
    return false;
  }
}
</script>