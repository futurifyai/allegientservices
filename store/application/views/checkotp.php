<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
	<?php $this->load->view('header');?>
<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" type="image/png" href="<?= base_url();?>assets/img/favicon.png">
    <!-- Bootstrap CSS -->
    
	
    <title>Allegient OTP</title>
  </head>

  <style>
body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Montserrat', sans-serif;
}
.forget-form {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
   /* background-image: linear-gradient(315deg, #09c6f9 0%, #045de9 74%);*/
}
.forget-form .inner-form{
  width: 50%;
  margin: 0 auto;
}
.forget-form .inner-form img{
  width: 25%;
  display:block;
  margin: 0 auto 15px;
}
.forget-form .inner-form .right-side {
    box-shadow: 0px 1px 10px #1f1f1fd4;
    padding: 40px;
    background: #fff;
    border-radius: 5px;
/*    background-image: url(img/new-logo.png);
    background-repeat: no-repeat;
    background-position: bottom right;
    background-size: cover;*/
}
.forget-form .inner-form .right-side h2 {
    font-size: 28px;
    color: #333;
    margin-bottom: 10px;
    text-align: center;
}
.forget-form .inner-form .right-side h6 {
    font-size: 14px;
    text-align: center;
    line-height: 20px;
    color: #888484;
}
.forget-form .inner-form .right-side .form-control {
    border-radius: 0;
    height: 40px;
    border: 0;
    background: transparent;
    border-bottom: 1px solid #ccc;
    margin: 0;
}
.forget-form .inner-form .right-side .form-control:focus {
    box-shadow: none;
}
.forget-form .inner-form .right-side input.btn {
    color: #fff;
    padding: 5px 40px;
    margin: 30px auto 0;
    display: block;
    border-radius: 0;
    font-size: 18px;
    background: linear-gradient(to right, #32a5ff 0%, #478bc5 100%);
}
  </style>
  <body class="randbg">

    <!----------Forget form--------->

    <div class="forget-form" style="background: url(<?php echo base_url('assets/img/banner.jpg');?>)no-repeat center center fixed;">
      <div class="container">
        <div class="inner-form">
          <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
              
              <div class="right-side">
                <img src="<?= base_url();?>assets/img/lock_logo.png" class="img-fluid">
                <h2>Enter OTP</h2>
                <h4>OTP has been sent to your email</h4>

                <form class="" method="post" autocomplete="off">
                  <div class="form-group">
                   <div class="input-group">
                    <div class="input-group-prepend input">
                      <span class="input-group-text input" id="inputGroup-sizing-default"><i class="fa fa-lock" aria-hidden="true"></i></span>
                    </div>
                    <input name="otp" id="otp" type="text" class="form-control input" maxlength="6" placeholder="&#9679;&#9679;&#9679;&#9679;&#9679;&#9679;" autocomplete="off">
                  </div>
				  <div style="height: 26px;padding-top: 5px;">
					<p style="text-align: center; " id="msgp"><?= $this->session->flashdata('msg')?></p>
				  </div>
                  </div>

                  <div class="form-group">
                    <input type="button" id="submitotp" style="margin-top:20px;" class="btn btn-default" value="Submit">
                  </div>
				    <div class="form-group" style="text-align: right;">
				     Back to <a href="<?php echo base_url();?>">login</a>
                    </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> 

<?php $this->load->view('footer');?>
    <!-- Optional JavaScript -->
	 <script>
(function($) {

    $.fn.RandBG = function(options) {

        var settings = $.extend({
            ClassPrefix: "bg",
            count: 10
        }, options);
        
        var index = Math.ceil(Math.random() * settings.count * settings.count) % settings.count;
        
        $(this).addClass(settings.ClassPrefix + index);
    };

}(jQuery));
      $(".randbg").RandBG();

    </script>
	<script>
	setTimeout(function(){ $("#msgp").hide(); },4000);
	
	$("#submitotp").click(function(){
		var otp=$("#otp").val();
		
    		if(otp=="" || otp.length!=6){
			$("#msgp").show(400);
			$("#otp").css('border-color','red');
			$("#msgp").html('<i class="fa fa-times-circle" style="color: red; margin-right: 10px;"></i> Enter valid OTP');
			setTimeout(function(){ $("#msgp").hide(); $("#otp").css('border-color',''); },3000);
			return false;
		}else{
		    $.ajax({
             url: "<?= site_url(); ?>home/checkOtpexist",
             method: "POST",
             data: {otp:otp},
             success: function(data){
              //alert(data) ;
              if(data == 201){
                    $("#msgp").show(400);
        			$("#otp").css('border-color','red');
        			$("#msgp").html('<i class="fa fa-times-circle" style="color: red; margin-right: 10px;"></i> Enter valid OTP');
        			setTimeout(function(){ $("#msgp").hide(); $("#otp").css('border-color',''); },3000);
        			return false;
              }else{
                  window.location.href = "<?php echo base_url('home/resetpassword');?>"
              }
              //$('#msg').html(data);
             }
            });
			
		}
	});
	</script>
  </body>
</html>
