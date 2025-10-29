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
    <link href='https://fonts.googleapis.com/css?family=Pacifico|Open+Sans:400,300,700' rel='stylesheet' type='text/css'>
    <!-- Bootstrap CSS -->
    
    <title>Allegient| Reset Password</title>
  </head>

  <style>


body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Montserrat', sans-serif;
      text-align: center;
      font-size: 14px;
      background-color: #DBE3E6;
}
.forget-form {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
   /* background-image: linear-gradient(315deg, #09c6f9 0%, #045de9 74%); */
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
.btn btn-default{
  background-color: #F16669;
  border: none;
  padding: 15px 20px;
  color: white;
  font-size: 2em;
  margin-top: 40px;
  transition: 1s;
  cursor: pointer;
  border-radius: 4px;
}

.btn btn-default:hover{
  background-color: darken(#F16669, 30)
}
  </style>
  <body class="randbg">

    <!----------Forget form--------->
    
      <div class="forget-form" style="background: url(<?php echo base_url('assets/img/banner.jpg');?>)no-repeat center center fixed;">>
        <div class="container">
          <div class="inner-form">
            <div class="row">
              <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                
                <div class="right-side">
                  <img src="<?= base_url();?>assets/img/lock_logo.png" class="img-fluid">
                  <h2>Reset password</h2>

                  <form class="" method="post" autocomplete="off">
                    <div class="form-group">
                     <div class="input-group">
                      <div class="input-group-prepend input">
                        <span class="input-group-text input" id="inputGroup-sizing-default"><i class="fa fa-eye" aria-hidden="true" onclick="show_pass()"></i></span>
                      </div>
                      <input name="password" type="password" class="form-control input" id="pass" placeholder="Password" autocomplete="off">
                    </div>
                    </div>
                    <div class="form-group">
                     <div class="input-group" id="number">
                      <div class="input-group-prepend input">
                        <span class="input-group-text input" id="inputGroup-sizing-default"><i class="fa fa-eye" aria-hidden="true" onclick="show_pass1()"></i></span>
                      </div>
                      <input name="c_password" type="password" id="password"  class="form-control input" placeholder="Confirm Password" autocomplete="off">
                      </div>
                      <p class="text-center mt-2 text-danger match" id="match"></p>
                    </div>
                    <div class="form-group">
                      <input type="button" id="updatepass" name="update" class="btn btn-default" value="Submit">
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
	setTimeout(function(){ $("#match").hide(); },4000);
	$("#updatepass").click(function(){
		var pass=$("#pass").val();
		var password=$("#password").val();
		if(pass==""){
			$("#match").show(400);
			$("#pass").css('border-color','red');
			setTimeout(function(){ $("#match").hide(); $("#pass").css('border-color',''); },3000);
			return false;
		}else if(password!=pass){
			$("#match").show(400);
			$("#password").css('border-color','red');
			$("#match").html('<i class="fa fa-times-circle" style="color: red; margin-right: 10px;"></i> Password missmatched');
			setTimeout(function(){ $("#match").hide(); $("#password").css('border-color',''); },3000);
			return false;
		}else{
		     $.ajax({
             url: "<?= site_url(); ?>home/updatepassword",
             method: "POST",
             data: {password:pass},
             success: function(data){
             // alert(data) ;
               if(data == 200){
                
                   alert('Your Password Successfull Reset.');
                   window.location.href = "<?php echo base_url('');?>"
               
               }else{
                   	$("#match").show(400);
        			$("#password").css('border-color','red');
        			$("#match").html('<i class="fa fa-times-circle" style="color: red; margin-right: 10px;"></i> Some Error Please Try Again!');
        			setTimeout(function(){ $("#match").hide(); $("#password").css('border-color',''); },3000);
        			return false;
               }
			//return true;
		}
	});
		}
	});
	</script>
  </body>
</html>