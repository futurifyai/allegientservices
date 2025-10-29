<!-- Container fluid  -->
<div class="container-fluid">
    
    <!-- Bread crumb and right sidebar toggle -->
    
    <div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Product</h3>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="javascript:void(0)">Home</a></li>
                <li class="breadcrumb-item active">Add New Product</li>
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
                    <h4 class="m-b-0 text-white"> Add New Product<a href="<?php echo base_url('admin/product') ?>" class="btn btn-info pull-right"><i class="fa fa-list"></i> All Product</a></h4>

                </div>
                <div class="card-body">
                    <form name="myForm" method="post" action="<?php echo base_url('admin/product/update/'.$product->id); ?>" class="form-horizontal" enctype="multipart/form-data" onsubmit="return validateForm()">
                        <div class="form-body">
                            <br>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Category Name <span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
											<select class="form-control" name="catname" id="cname">
											<option value="">Select Category</option>
											<?php 
												foreach ($category as $value) { ?>
													<option value="<?=$value['id'] ?>"<?php if($product->Product_category == $value['id']){ echo 'selected'; } ?>><?=$value['Cat_Name'] ?></option>
												<?php } ?>
											</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Subcategory Name<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
											<select class="form-control" name="subcat" id="sname">
											<option value="">Subcategory Name</option>
											<?php 
												
												foreach ($subcategory as $row) {
												?>
													<option value="<?=$row['Id'] ?>"<?php  if($product->Product_subcat == $row['Id']){ echo 'selected'; } ?>><?=$row['Subcat_name'] ?></option>
												<?php } ?>
											</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product Name<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="text" name="pname" placeholder="Product Name" value="<?php echo $product->Product_name;?>" class="form-control" id="pname">
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product image<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="file" name="pimage" placeholder="Product Image" class="form-control" >
                                        </div>
                                    </div>
                                    <input type="hidden" name="pro_image" value="<?php echo $product->Product_Img;?>" class="form-control" >
                                </div>
								<div class="form-group row">
								    <?php if($product->Product_Img) { ?>
                                       <img src="<?=base_url('upload/product/'.$product->Product_Img);?>" width="100px" height="70px" style="margin-left:12em;"> 
                                    <?php }else{ ?>
                                    <img src="<?=base_url('upload/product/product_dummy.jpg');?>" width="100px" height="70px" style="margin-left:12em;"> 
                                    <?php } ?>
                                    </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product Brand<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="text" name="pbrand" value="<?php echo $product->Product_Brand;?>" placeholder="Product Brand" class="form-control" id="pbrand">
                                        </div>
                                    </div>
                                </div>
								
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product MRP Price<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="number" name="mrpprice" value="<?php echo $product->Product_MRP_price;?>"placeholder="Product MRP Price" class="form-control" id="mrp">
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product Sale Price<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="number" name="saleprice" value="<?php echo $product->Sale_price;?>" placeholder="Product Sale Price" class="form-control" id="salep">
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">GST Rate<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
											<select class="form-control" name="gstrate" placeholder="GST Rate" id="gst">
											<option value="">GST Rate</option>
											<option value="GST5%"<?php if($product->Product_GST == 'GST5%'){ echo 'selected'; } ?>>GST 5%</option>
											<option value="GST12%"<?php if($product->Product_GST == 'GST12%'){ echo 'selected'; } ?>>GST 12%</option>
											<option value="GST18%"<?php if($product->Product_GST == 'GST18%'){ echo 'selected'; } ?>>GST 18%</option>
											<option value="GST28%"<?php if($product->Product_GST == 'GST28%'){ echo 'selected'; } ?>GST 28%</option>
											</select>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product description<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
										<textarea name="description" placeholder="Product description" class="form-control" rows="4" cols="50" id="pdesc"><?php echo $product->Product_description;?></textarea>
                                        </div>
                                    </div>
                                </div>
								<div class="col-md-4">
                                    <div class="form-group row">
                                        <label class="control-label text-right col-md-3">Product quantity<span class="text-danger">*</span></label>
                                        <div class="col-md-9 controls">
                                            <input type="number" name="pqty" value="<?php echo $product->Product_quantity;?>" placeholder="Product quantity" class="form-control" id="pquant">
                                        </div>
                                    </div>
                                </div>
                                <!--/span-->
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
  var cat = document.forms["myForm"]["cname"].value;
  if (cat == "") {
    alert("Category Name must be required");
    return false;
  }
  var scat = document.forms["myForm"]["sname"].value;
  if (scat == "") {
    alert("Subcategory Name must be required");
    return false;
  }
  var pname = document.forms["myForm"]["pname"].value;
  if (pname == "") {
    alert("Product Name must be required");
    return false;
  }
  var pimg = document.forms["myForm"]["pimg"].value;
  if (pimg == "") {
    alert("Product Image must be required");
    return false;
  }
  var pbrand = document.forms["myForm"]["pbrand"].value;
  if (pbrand == "") {
    alert("Product Brand must be required");
    return false;
  }
  var mrp = document.forms["myForm"]["mrp"].value;
  if (mrp == "") {
    alert("Product Mrp Price must be required");
    return false;
  }
  var salep = document.forms["myForm"]["salep"].value;
  if (salep == "") {
    alert("Product sale price must be required");
    return false;
  }
   var gst = document.forms["myForm"]["gst"].value;
  if (gst == "") {
    alert("GST Rate must be required");
    return false;
  }
  var pdesc = document.forms["myForm"]["pdesc"].value;
  if (pdesc == "") {
    alert("Product description must be required");
    return false;
  }
  var pquant = document.forms["myForm"]["pquant"].value;
  if (pquant == "") {
    alert("Product quantity must be required");
    return false;
  }
}
</script>