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
 
::placeholder {
    font-size: 12px; /* Change this value to your desired font size */
    color: #999; /* You can also change the color if needed */
}
 
input::placeholder,
textarea::placeholder {
    font-size: 12px; /* Change this value to your desired font size */
    color: #999; /* Placeholder color */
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
                                        <a href = "<?= base_url('BaseController'); ?>"> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                Back Dashboard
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
                            <h3>Company</h3>
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="<?php echo base_url('BaseController'); ?>">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Company </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
 


           <section id="multiple-column-form">
                    <div class="row match-height">
                        <div class="col-12 custom_width">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title">Company</h4>
                                </div>
                                <div class="card-content" style="background: #f8faff;">
                                    <div class="card-body">
                                        <form class="form" id = "companyform" enctype='multipart/form-data'>
                                            <input type="hidden" id="company_id" class="form-control" placeholder="Company Name" name="company_id" value ="<?php echo $company->id; ?>">
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="companyname">Company Name :</label>
                                                        <input type="text" id="companyname" class="form-control" placeholder="Company Name" name="companyname" value ="<?php echo $company->companyname; ?>">
                                                    </div>
                                                    <!-- <span id ="error_companyname"></span> -->
                                                    <span class = "error btn-outline-danger"> <?php echo form_error('companyname'); ?></span>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="email">Email :</label>
                                                        <input type="email" id="email" class="form-control" placeholder="Email" name="email" value ="<?php echo $company->email; ?>">
                                                    </div>
                                                    <span id ="error_email"></span>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="phone">Phone :</label>
                                                        <input type="number" id="phone" class="form-control" placeholder="Phone" name="phone" value ="<?php echo $company->phone; ?>">
                                                    </div>
                                                    <span id ="error_phone"></span>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="whatsapp">Whatsapp No. :</label>
                                                        <input type="number" id="whatsapp" class="form-control" name="whatsapp" placeholder="Whatsapp No." value ="<?php echo $company->whatsapp; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                    <label for="address" class="form-label">Address-1 :</label>
                                                    <textarea class="form-control" id="address" name ="address" rows="3"> <?php echo $company->address; ?></textarea>
                                                    </div>
                                                    <span id ="error_address"></span>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                    <label for="short_address" class="form-label">Address-2 :</label>
                                                    <textarea class="form-control" id="short_address" name = "short_address" rows="3"> <?php echo $company->short_address; ?> </textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="company_email">Company Email :</label>
                                                        <input type="email" id="company_email" class="form-control" name="company_email" placeholder="Info Email" value ="<?php echo $company->company_email; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="office_hours">Office Hours :</label>
                                                        <input type="text" id="office_hours" class="form-control" name="office_hours" placeholder="Office Hours" value ="<?php echo $company->office_hours; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="working_days">Working Days :</label>
                                                        <input type="text" id="working_days" class="form-control" placeholder="Working days" name="working_days" value ="<?php echo $company->working_days; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="icon">Icon :</label>
                                                        <input type="file" id="icon" class="form-control" name="icon" accept="image/*">
                                                        <p style ="display:none;">Current Icon: <?php echo isset($company->icon) ? $company->icon : 'No icon uploaded'; ?></p>
                                                    </div>
                                               </div>    
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                    <label for="logo">Logo :</label>
                                                        <input type="file" id="logo" class="form-control" name="logo" accept="image/*">
                                                        <p style ="display:none;">Current logo: <?php echo isset($company->logo) ? $company->logo : 'No icon uploaded'; ?></p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="footer_logo">Footer Logo :</label>
                                                        <input type="file" id="footer_logo" class="form-control" name="footer_logo" accept="image/*">
                                                        <p style ="display:none;">Current Footer logo: <?php echo isset($company->footer_logo) ? $company->footer_logo : 'No icon uploaded'; ?></p>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="facebook">Facebook Url :</label>
                                                        <input type="text" id="facebook" class="form-control" name="facebook" placeholder="facebook url" value ="<?php echo $company->facebook_url; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="twitter">Twitter Url :</label>
                                                        <input type="text" id="twitter" class="form-control" name="twitter" placeholder="twitter url" value ="<?php echo $company->twitter_url; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="linkedin">Linkedin Url :</label>
                                                        <input type="text" id="linkedin" class="form-control" name="linkedin" placeholder="linkedin url" value ="<?php echo $company->linkedin_url; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="instagram">Instagram Url :</label>
                                                        <input type="text" id="instagram" class="form-control" placeholder="Instagram url" name="instagram" value ="<?php echo $company->instagram_url; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="youtube">YouTube Url :</label>
                                                        <input type="text" id="youtube" class="form-control" placeholder="YouTube url" name="youtube" value ="<?php echo $company->youtube_url; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="copyright">Copyright :</label>
                                                        <input type="text" id="copyright" class="form-control" placeholder="copyright" name="copyright" value ="<?php echo $company->copyright; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="short_desc">Short Description :</label>
                                                        <input type="text" id="short_desc" class="form-control" name="short_desc" placeholder="Country" value ="<?php echo $company->short_desc; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="meta_title">Meta Title :</label>
                                                        <input type="text" id="meta_title" class="form-control" name="meta_title" placeholder="Company" value ="<?php echo $company->meta_title; ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                    <label for="meta_desc" class="form-label">Meta Descriptions :</label>
                                                    <textarea class="form-control" id="meta_desc" name = "meta_desc" rows="3"><?php echo $company->meta_desc; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <div class="form-group">
                                                        <label for="meta_keyword">Meta Keyword :</label>
                                                        <input type="text" id="meta_keyword" class="form-control" name="meta_keyword" placeholder="Meta Keyword" value ="<?php echo $company->meta_keyword; ?>">
                                                    </div>
                                                </div>


                                                <div class="col-12 d-flex justify-content-end">
                                                    <button type="submit" class="btn btn-primary me-1 mb-1" id ="companybtn" >update</button>

                                                    <!-- <button type="reset" class="btn btn-light-secondary me-1 mb-1">Reset</button> -->
                                                </div>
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

            // < -----------------------  Update Customers  -------------------------------->
            
            $("#companybtn").click(function(e) {
                e.preventDefault();

                var formdata = new FormData($("#companyform")[0]);
                    var company_id = $('#company_id').val();
                    // alert(company_id);

                    var url = '';

                    if (company_id) {
                        url = '<?= base_url('BaseController/update_company'); ?>';
                    }

                    $.ajax({
                        url: url,
                        method: 'POST',
                        contentType: false,
                        processData: false,
                        dataType: 'json',
                        data: formdata,
                        success: function(resp) {
                            if (resp.status === 'success') { 
                                toastr.success(resp.message);
                                setTimeout(function() {
                                    window.location.href = '<?= base_url("BaseController"); ?>';
                                }, 1500);
                            } else{
                                toastr.error(resp.message); 
                            }
                            
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            toastr.error('An error occurred: ' + textStatus);
                        }
                    });
            });



        });
            
    




        
        
   </script> 
  