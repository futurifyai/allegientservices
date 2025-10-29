<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
 
     
 
    <!-- Content wrapper -->
    <div class="content-wrapper">
          <div class="container-xxl flex-grow-1 container-p-y">
            <!-- Form with Tabs -->
            <div class="row">
            <div class="col">
                <h6 class="mt-4"> Portal </h6>
                <div class="card mb-6 col-6  mx-auto">
                <div class="card-header p-0 nav-align-top">
                    <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#form-tabs-personal" role="tab" aria-selected="true">Portal Configuration</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link " data-bs-toggle="tab" data-bs-target="#form-tabs-account" role="tab" aria-selected="false">Portal Groups</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#form-tabs-social" role="tab" aria-selected="false">Social Links</button>
                    </li>
                    </ul>
                </div>
 
                <div class="tab-content">
                    <div class="tab-pane fade active show" id="form-tabs-personal" role="tabpanel">

                     <form id="portalform" enctype="multipart/form-data" class="mb-6 fv-plugins-bootstrap5 fv-plugins-framework">
                        <div class="row g-6">
                        <div class="col-md-12">
                            <label class="form-label" for="portalurl">Portal URL</label>
                            <input type="text" id="id" name ="id" class="form-control" value ="<?= $portal['id'];?>">
                            <input type="text" id="portalurl" name ="portalurl" class="form-control" value ="<?= $portal['portalurl'];?>"/>
                        </div>
                        <div class="col-md-12">
                            <p class="fw-semibold">Service project information</p>
                            <label class="form-label" for="portalname">Portal Name*</label>
                            <input type="text" id="portalname" name= "portalname" class="form-control" placeholder="Demo service project" value ="<?= $portal['portalname'];?>" />
                        </div>
 
                        <div class="col-md-12">
                            <label class="form-label" for="portaltext">Introduction text</label>
                             <label class="mb-1">Describe what happened and how it occurred</label>
                             <!-- <textarea name="description" class="form-control" id="description" rows="4" placeholder=""></textarea> -->
                             <input type="text" id="description" name= "description" class="form-control" placeholder="Welcome to Demo service project's portal! " value ="<?= $portal['portaltext'];?>" />                   
                                             
                        </div>
                        <div class="col-md-12">
                            <label for="formFile" class="form-label">Logo</label>
                            <input class="form-control" type="file" id="image" name="image">
                          
                            <img src="<?= base_url('') . 'uploads/' . $portal['file']; ?>" alt="image" class="img-fluid" style="max-width: 100px;">
                        </div>

                        <div class="col-md-12">
                           <p class="text-dark">Channel access</p>
                           <p><span class="text-primary" style="padding:4px;border-radius: 1.4rem;font-size:10px;background-color: rgba(105, 108, 255, .16) !important;">OPEN</span> &nbsp; &nbsp; Anyone can submit requests to this project.</p>
                           <p><a href="/jira/servicedesk/projects/DEMO/settings/customer-permissions" target="_self">Edit customer permissions</a></p>
                        </div>
                        <div class="col-md-12">
                           <p class="text-dark fw-semibold">Announcement</p>
                           <p><a href="/jira/servicedesk/projects/DEMO/settings/customer-permissions" target="_self">Manage portal announcements</a></p>
               
                        <div class="col-sm-9">
                            <p class="font-bold" style="font-size:14px;">Can agents add announcements to this portal?</p>
                                <div class="form-check mb-2">
                                <input name="collapsible-addressType" class="form-check-input" type="radio" value="" id="collapsible-addressType-home" checked="">
                                <label class="form-check-label" for="collapsible-addressType-home" style="font-size:13px;">Yes, agents can add announcements to this portal </label>
                                </div>
                                <div class="form-check">
                                <input name="collapsible-addressType" class="form-check-input" type="radio" value="" id="collapsible-addressType-office">
                                <label class="form-check-label" for="collapsible-addressType-office" style="font-size:13px;"> No, only project administrators can add announcements to this portal </label>
                                </div>
                        </div>

                        </div>
                        </div>
                        <div class="pt-6">
                         <button id="portalbtn" class="btn btn-primary me-4">Save</button>
                        </div>
                    </form>
                    
                    </div>


                    <div class="tab-pane fade" id="form-tabs-account" role="tabpanel">
                        <form>
                            <div class="row g-6">
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-username">Username</label>
                                <input type="text" id="formtabs-username" class="form-control" placeholder="john.doe" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-email">Email</label>
                                <div class="input-group input-group-merge">
                                <input type="text" id="formtabs-email" class="form-control" placeholder="john.doe" aria-label="john.doe" aria-describedby="formtabs-email2" />
                                <span class="input-group-text" id="formtabs-email2">@example.com</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-password-toggle">
                                <label class="form-label" for="formtabs-password">Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="formtabs-password" class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="formtabs-password2" />
                                    <span class="input-group-text cursor-pointer" id="formtabs-password2"><i class="bx bx-hide"></i></span>
                                </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-password-toggle">
                                <label class="form-label" for="formtabs-confirm-password">Confirm Password</label>
                                <div class="input-group input-group-merge">
                                    <input type="password" id="formtabs-confirm-password" class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="formtabs-confirm-password2" />
                                    <span class="input-group-text cursor-pointer" id="formtabs-confirm-password2"><i class="bx bx-hide"></i></span>
                                </div>
                                </div>
                            </div>
                            </div>
                            <div class="pt-6">
                            <button type="submit" class="btn btn-primary me-4">Submit</button>
                            <button type="reset" class="btn btn-label-secondary">Cancel</button>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="form-tabs-social" role="tabpanel">
                        <form>
                            <div class="row g-6">
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-twitter">Twitter</label>
                                <input type="text" id="formtabs-twitter" class="form-control" placeholder="https://twitter.com/abc" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-facebook">Facebook</label>
                                <input type="text" id="formtabs-facebook" class="form-control" placeholder="https://facebook.com/abc" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-google">Google+</label>
                                <input type="text" id="formtabs-google" class="form-control" placeholder="https://plus.google.com/abc" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-linkedin">Linkedin</label>
                                <input type="text" id="formtabs-linkedin" class="form-control" placeholder="https://linkedin.com/abc" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-instagram">Instagram</label>
                                <input type="text" id="formtabs-instagram" class="form-control" placeholder="https://instagram.com/abc" />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="formtabs-quora">Quora</label>
                                <input type="text" id="formtabs-quora" class="form-control" placeholder="https://quora.com/abc" />
                            </div>
                            </div>
                            <div class="pt-6">
                            <button type="submit" class="btn btn-primary me-4">Submit</button>
                            <button type="reset" class="btn btn-label-secondary">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
                </div>
            </div>
            </div>
 
          </div>
          <!-- / Content -->
          <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
 
<?php $this->load->view('admin/common/footer');?>

<script>
    
  
    $(document).ready(function() {
              $("#portalbtn").click(function(e) {
                  e.preventDefault();

                  var formdata = new FormData($("#portalform")[0]);
                 
                  $.ajax({
                      url: '<?= base_url('BaseController/save_portal'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      data: formdata,
                      dataType: 'json',
                      success: function(response) {
                        
                        if (response.status === 'error') {
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
                          if (response.errors.description) {
                              $('#descriptionError').html(response.errors.description);
                          }
                          if (response.errors.message) {
                              $('#passwordError').html(response.errors.message);
                          }
                          

                        } else if (response.status === 'success') {
                            $('#portalform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            // window.location.href = response.redirect_url;  
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });




    });
</script>

