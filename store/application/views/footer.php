        <!--Modal: Login / Register Form-->
        <div class="modal fade" id="modalLRForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
          <div class="modal-dialog cascading-modal" role="document">
            <!--Content-->
            <div class="modal-content">

              <!--Modal cascading tabs-->
              <div class="modal-c-tabs">

                <!-- Nav tabs -->
                <ul class="nav nav-tabs md-tabs tabs-2 light-blue darken-3" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#panel7" role="tab"><i class="fas fa-user mr-1"></i>
                      Login</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#panel8" role="tab"><i class="fas fa-user-plus mr-1"></i>
                      Register</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#panel9" role="tab"><i class="fas fa-unlock-alt mr-1"></i></i>
                      Forget Password?</a>
                  </li>
                </ul>
                <!--Change Password and conform password-->
                
                <!-- Tab panels -->
                <div class="tab-content">
                  <!--Panel 7-->
                  
                  <div class="tab-pane fade in show active" id="panel7" role="tabpanel">
                       <?php if(!empty($this->session->flashdata('error_message'))){ ?>
					    <div class="errorWrap" style="color:red;"><strong>ERROR</strong>:&nbsp;&nbsp;<?php echo $this->session->flashdata('error_message'); ?> 
						</div> <script>  $("#clkLogn").click(); </script>
			           <?php }else if(!empty($this->session->flashdata('success_message'))){?>
						<div class="succWrap" style="color:green;"><strong>SUCCESS</strong>:&nbsp;&nbsp;<?php echo $this->session->flashdata('succ_message'); ?> 
					    </div>
			     	<?php }?>
                    <!--Body-->
                    <form method="post" action="<?= base_url('Home/login');?>">
                    <div class="modal-body mb-1">
                      <div class="md-form form-sm mb-4">
                        <i class="fas fa-envelope prefix"></i>
                        <input type="email" name="uemail" class="form-control form-control-sm validate" placeholder="Your email" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" required="">
                        <!-- <label data-error="wrong" data-success="right" for="modalLRInput10">Your email</label> -->
                      </div>
                      <div class="md-form form-sm mb-4">
                        <i class="fas fa-lock prefix"></i>
                        <input type="password" name="upass" class="form-control form-control-sm validate" placeholder="Your password" required="">
                        <!-- <label data-error="wrong" data-success="right" for="modalLRInput11">Your password</label> -->
                      </div>
                      <div class="text-center mt-2">
                        <button class="btn btn-info" type="submit">Log in</button>
                      </div>
                    </div>
                    <!--Footer-->
                    <div class="modal-footer">
                      <div class="options text-center text-md-right mt-1">
                        <!-- <p>Not a member? <a href="#" class="blue-text">Sign Up</a></p> -->
                        <!-- <p>Forgot <a href="#" class="blue-text" data-toggle="modal" data-target="#modalpassForm">Password?</a></p> -->
                      </div>
                      <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Close</button>
                    </div>
                      </form>
                  </div>
                  <!--/.Panel 7-->
                  <!--Panel 8-->
                 <div class="tab-pane fade" id="panel8" role="tabpanel">
                    <!--Body-->
                   <?php if(!empty($this->session->flashdata('err_message'))){ ?>
					    <div class="errorWrap" style="color:red;"><strong>ERROR</strong>:&nbsp;&nbsp;<?php echo $this->session->flashdata('err_message'); ?> 
						</div>
			    <?php }else if(!empty($this->session->flashdata('succ_message'))){?>
						<div class="succWrap" style="color:green;"><strong>SUCCESS</strong>:&nbsp;&nbsp;<?php echo $this->session->flashdata('succ_message'); ?> 
					    </div>
				<?php }?>
                    <div class="modal-body">
                        <form method="post" name="registerform" id="registerform" action="<?= base_url('Home/register');?>">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="md-form form-sm mb-4">
                            <i class="fas fa-user prefix"></i>
                            <input type="text" name="uname"  class="form-control form-control-sm validate" placeholder="Your Name" required="">
                           
                            <!-- <label data-error="wrong" data-success="right" for="modalLRInput12">Your email</label> -->
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-form form-sm mb-4">
                            <i class="fas fa-phone prefix"></i>
                            <input type="text" name="mnumber" class="form-control form-control-sm validate" onkeypress="validate(event)" placeholder="Your Mobile No."  required="">
                           
                            <!-- <label data-error="wrong" data-success="right" for="modalLRInput13">Your password</label> -->
                          </div>
                          
                        </div>
                        
                      </div>
                      <div class="row">
                        <div class="col-md-12">
                          <div class="md-form form-sm mb-4">
                            <i class="fas fa-envelope prefix"></i>
                            <input type="email" name="uemail" id="uemail" class="form-control form-control-sm validate" placeholder="Your email" required="">
                            <!-- <label data-error="wrong" data-success="right" for="modalLRInput12">Your email</label> -->
                            <span style="color:red;" id="msg"></span>
                          </div>
                        </div>
                        </div>
                        <div class="row">
                        <div class="col-md-6">
                          <div class="md-form form-sm mb-4">
                            <i class="fas fa-lock prefix"></i>
                            <input type="password" id="upass" name="upass" class="form-control form-control-sm validate" placeholder="Your password" required="">
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="md-form form-sm mb-4">
                            <i class="fas fa-lock prefix"></i>
                            <input type="password" id="cpass" class="form-control form-control-sm validate" placeholder="Your Conform password" required="">
                             <span id="message"></span>
                          </div>
                        </div>
                      </div>
                      <div class="text-center form-sm mt-2">
                        <button class="btn btn-info" type="submit" id="saveData">Sign up </button>
                      </div>
                      </form>
                    </div>
                    <!--Footer-->
                    <div class="modal-footer">
                      <div class="options text-right">
                        <!-- <p class="pt-1">Already have an account? <a href="#" class="blue-text">Log In</a></p> -->
                      </div>
                      <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                  <!--/.Panel 8-->

                  <!-- panel9 -->
                  <div class="tab-pane fade" id="panel9" role="tabpanel">

                    <!--Body-->
                    <div class="modal-body mb-1">
                       <form method="post" action="<?=base_url('Home/forgetpass');?>"> 
                      <div class="md-form form-sm mb-4">
                        <i class="fas fa-envelope prefix"></i>
                        <input type="email" name="uemail" class="form-control form-control-sm validate" placeholder="Your email" required="">
                        <!-- <label data-error="wrong" data-success="right" for="modalLRInput10">Your email</label> -->
                      </div>
                      <div class="text-center mt-2">
                        <button class="btn btn-info" type="submit" name="submit">Submit</button>
                      </div>
                      </form>
                    </div>
                    <!--Footer-->
                    <div class="modal-footer">
                      <button type="button" class="btn btn-outline-info waves-effect ml-auto" data-dismiss="modal">Close</button>
                    </div>
                  </div>
                  <!-- panel9 -->
                </div>
              </div>
            </div>
            <!--/.Content-->
          </div>
        </div>
        <!--Modal: Login / Register Form-->
        <!--Modal: Forget Password-->
        
        <!--End of Modal: Forget Password-->
  <div class="logo_section">
            <div class="container" style="text-align: center;">
                    <strong>Copyright &copy; 2014-2020 <a href="http://www.allegientservices.com/" target="_blank">Allegient Services</a>.</strong>
                    All rights reserved.
                    <div class="float-right d-none d-sm-inline-block">
                    </div>
            </div>
        </div>      
        <!-- jQuery first, then Popper.js, then Bootstrap JS
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script> -->
        <script src="https://code.jquery.com/jquery-3.1.1.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/jquery.dataTables.min.js"></script>
        <script type="text/javascript" src="https://cdn.datatables.net/1.10.22/js/dataTables.bootstrap4.min.js"></script>
        <!-- owl carousel js -->
        <script src="<?= base_url('assets/js/owl.carousel.js');?>"></script>
        <!-- custom js -->
        <script src="<?= base_url('assets/js/index.js');?>"></script>
        
      <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
        
        <!-- Optional JavaScript -->
<?php if(!empty($this->session->flashdata('error_message'))){ ?>
	     <script>  $('#modalLRForm').modal('show'); </script>
	     <?php } else if(!empty($this->session->flashdata('success_message'))){?>
	     <script>
	     swal({
	         title: "You are signed successfully",
	         timer: 2000,
	         className: "entry",
	         showConfirmButton: false,
	         });
	         </script>
	     <?php }else if(!empty($this->session->flashdata('succ_message'))){?>
	     <script>
	     swal({
	         title: "You are Register successfully",
	         timer: 2000,
	         showConfirmButton: false,
	         });
	         </script>
	         <?php } ?>
<script>
 $("#uemail").change(function(){
  var uemail = $('#uemail').val();
  if(uemail != ''){
      
    $.ajax({
     url: "<?= site_url(); ?>home/checkexist",
     method: "POST",
     data: {uemail:uemail},
     success: function(data){
      //alert(data) ;  
      $('#msg').html(data);
     }
    });
  }else{
       $("#uemail").css('border-color','red');
        return false;
  }
  });
       /* $("#saveData").click(function(){
            var uemail = $("#uemail").val();
            if(uemail==""){
                $("#uemail").css('border-color','red');
                return false;
            }else{
                 $.ajax({
                type: "POST",
                url: "<?php echo base_url()."home/checkexist";?>",
                data: {email:uemail},
                //dataType: "json",
                success: function (data) {
                }
                });
            }
        });*/
 </script>
 <script>  
        $(document).ready(function(){
          $('[data-toggle="tooltip"]').tooltip();   
        });
        $(document).ready(function() {
          $('#example').DataTable();
        } );
        $(document).ready(function() {
          $('#example-2').DataTable();
        } );
        </script>
  <!------------Match password and confirm password---------------->
<script>
   $(document).ready(function() {
      $('#cpass').on('keyup', function() {
         if ($('#upass').val() == $('#cpass').val()) {
              //$('#saveData').removeAttr("disabled");
            $('#message').html('<b>Confirm Password is Match</b>').css('color', 'green');
           
         } else
            $('#message').html('<b>Confirm Password is Not Match</b>').css('color', 'red');
            //$('#saveData').attr('disabled',true);
      });
   });
</script>
<!------------validation only numeric value---------------->
<script>
   function validate(evt) {
      var theEvent = evt || window.event;
      var key = theEvent.keyCode || theEvent.which;
      key = String.fromCharCode(key);
      var regex = /[0-9]|\./;
      if (!regex.test(key)) {
         theEvent.returnValue = false;
         if (theEvent.preventDefault) theEvent.preventDefault();
      }
   }
</script>

    </body>
</html>

