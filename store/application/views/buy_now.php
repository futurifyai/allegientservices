<!-- header -->
	<?php $this->load->view('header');?>
<!-- header -->
<!-- option -->
<!-- <div class="payment-option text-center">
	<div class="container">
		<ul class="list-inline">
			<li class="list-inline-item"><span>1</span><p class="active">Email</p></li>
			<li class="list-inline-item"><b>></b></li>
			<li class="list-inline-item"><span>2</span><p class="inactive">Payment</p></li>
		</ul>
	</div>
</div> -->
<!-- option -->
<!-- purchase-option -->
<!-- <div class="purchase-option">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-md-6 col-sm-12 col-12">
				<div class="email-section">
					<h6>Enter your business email (new and existing users)</h6>
					<form method="" id="" action="">
						<div class="form-group">
							<input type="email" name="" placeholder="Email Id" class="form-control">
						</div>
						<p>You can assign licenses post purchase. New users will set a password after purchase.</p>
						<p>By clicking "Continue to payment", I agree that the Adobe family of companies can keep me informed by sending personalized emails about products and services. See our Privacy Policy for details or to opt-out at any time</p>
						<button type="button">Continue to payment</button>
					</form>
				</div>
			</div>
			<div class="col-lg-6 col-md-6 col-sm-12 col-12">
				<div class="buy-option">
					<h6>Products for your team</h6>
					<div class="row">
						<div class="col-lg-2 col-md-2 col-sm-6 col-12"></div>
						<div class="col-lg- col-md-2 col-sm-6 col-12"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div> -->
<!-- purchase-option -->
<?php
$merchant_order_id  = "ORDR-".date("YmdHis");
$description        = $merchant_order_id;
$txnid              = "TRAN".date("YmdHis"); 
$paymentid          = "alleg".date("YmdHis");      
$key_id             = "rzp_live_ueohvN1q49h0Vj";
//$key_id             = "rzp_test_PGtHX7wCTGNzXM";
$currency_code      = 'INR'; 
?>
<!--checkout-->
<section class="checkout">
    <?php   if(!empty($cartItems)){ ?>
	<div class="container">
		<div class="bill-section">
		    <?php 
		    $totalprice=0;
		 
		    foreach($cartItems as $cardata){ 
		    /*foreach($row as $cardata){ */ ?>
		    
		     <form name="razorpay-form" id="razorpay-form" action="<?php echo base_url('home/callback_rozarpay'); ?>" method="POST">
		         
					<input type="hidden" class="inptfld"  name="razorpay_payment_id" id="razorpay_payment_id" value="<?= $paymentid; ?>" />
					<input type="hidden" class="inptfld" name="merchant_order_id" id="merchant_order_id" value="<?php echo $merchant_order_id; ?>"/>
					<input type="hidden" class="inptfld" name="merchant_trans_id" id="merchant_trans_id" value="<?php echo $txnid; ?>"/>
					<input type="hidden" class="inptfld" name="merchant_product_info_id" id="merchant_product_info_id" value="<?php echo $description; ?>"/>
					<input type="hidden" class="inptfld" name="merchant_surl_id" id="merchant_surl_id" value="<?php echo $surl; ?>"/>
					<input type="hidden" class="inptfld" name="merchant_furl_id" id="merchant_furl_id" value="<?php echo $furl; ?>"/>
					<input type="hidden" class="inptfld" name="productname" id="productname" value="<?php echo $cardata['name'];?>"/>
					<input type="hidden" class="inptfld" name="product_id" id="product_id" value="<?=$cardata['id'];?>"/>
			<div class="row">
				<div class="col-lg-1 col-md-1 col-sm-2 col-2">
					<div class="product-images">
						<img src="<?=base_url('admin/upload/product/'.$cardata['image']);?>">
						<img src="<?//= base_url('assets/img/creative-cloud.svg');?>">
					</div>
				</div>
				<div class="col-lg-4 col-md-3 col-sm-4 col-4">
					<div class="product-detail">
						<h5><?php echo $cardata['name'];?></h5>
						<span><i>(1 - Year Subscription)</i></span>
					</div>
				</div>
					<div class="col-lg-2 col-md-2 col-sm-2 col-2 ">
					<div class="product-rate">
						<h4><?php echo IND_money_format($cardata['price']);/*$proprice=($cardata['pro_qty'])*($cardata['Sale_price']); echo $proprice;*/ ?> ₹</h4>
					</div>
				</div>
				<div class="col-lg-2 col-md-2 col-sm-2 col-2 text-right">
					<div class="qty" >
						<p>Quantity</p>
							 <input type="number" value="<?php echo ($cardata['qty']);?>" onchange="updateCartItem(this, '<?php echo $cardata['rowid'] ?>')"class="validate" name="qty" required="">
							    
					</div>
				</div>
				<div class="col-lg-3 col-md-2 col-sm-2 col-2 text-right">
					<div class="product-rate">
						<h4><?php echo IND_money_format($cardata['subtotal']);/*$proprice=($cardata['pro_qty'])*($cardata['Sale_price']); echo $proprice;*/ ?> ₹</h4>
						<button type="button" class="remove_product" id="<?=$cardata['rowid']; ?>" onclick="return confirm('Do you want to delete');">
                        <i class="fas fa-trash-alt"></i> </button>
                        <input id="id" type="hidden" value="<?php echo ($cardata['id']);?>" class="validate" name="id" required>
					</div>
				</div>
			</div>
			<?php   /*$totalprice= ($totalprice)+($proprice);*/ } ?>
			<hr>
			<div class="row">
			<!--	<div class="col-lg-6 col-md-6 col-sm-12 col-6">
					<div class="promo-section">
						
							<div class="form-group">
								<input type="text" name="" placeholder="Promo Code">
								<button type="button">Add</button>
							</div>
						
					</div>
				</div>-->
				<?php 
				    $percentage = 18;
                    $gstprice = ($percentage / 100) * $grand_total; ?>
				<div class="col-lg-12 col-md-12 col-sm-12 col-6 text-right">
					<div class="full-price">
						<h4>Total price: <?php echo IND_money_format($grand_total+$gstprice); ?></h4>
						<h6>Total GST (18%) : <?=IND_money_format($gstprice);?>/-</h6>
						<button><a href="<?=base_url('#slip'); ?>">Continue Shopping</a></button>
					</div>
				</div>
			</div>
		</div>
		
		<input type="hidden" class="inptfld" name="merchant_total" id="merchant_total" value="<?php echo ($grand_total*100);?>"/>
		<input type="hidden" class="inptfld" name="merchant_amount" id="merchant_amount" value=""/>
		
		<div class="checkout-form">
			<h2 class="text-center">Checkout Shipping Address</h2>
		
			    <div class="form-group">
			      <input type="text" class="form-control" id="id_name" placeholder="Enter Name" name="id_name" value="<?=$profile['uname'];?>" required="" autocomplete="off">
			    </div>
			    <div class="form-group">
			      <input type="email" class="form-control" id="id_email" placeholder="Enter Email Id" name="id_email" value="<?=$profile['uemail'];?>" required="" autocomplete="off">
			    </div>
			     <div class="form-group">
			      <input type="text" class="form-control" id="id_phone" placeholder="Phone Number" onkeypress="validate(event)" name="id_phone" required="" value="<?=$profile['umobileno'];?>" autocomplete="off">
			    </div>
			    <div class="form-group">
			      <textarea type="text" class="form-control" id="id_address_line_1" placeholder="Enter Address" name="id_address_line_1" value="<?=$profile['address'];?>" required="" autocomplete="off"></textarea>
			    </div>
			    <div class="form-group">
                   <select name="country" id="id_country" name="id_country" class="form-control" autocomplete="off">
                    <option value="">Select Country</option>
                    <?php
                    foreach($country as $row)
                    {?>
                        <option value="<?= $row->id?>"><?= $row->name?></option>
                  <?php  }
                    ?>
                   </select>
                  </div>
                  <div class="form-group">
                   <select id="id_state" name="id_state" class="form-control" autocomplete="off">
                    <option value="">Select State</option>
                   </select>
                  </div>
                  <div class="form-group">
                   <select id="id_city" name="id_city" class="form-control" autocomplete="off">
                    <option value="">Select City</option>
                   </select>
                  </div>
			     <div class="form-group">
			    	<input class="form-control" id="id_postalcode" name="id_postalcode" placeholder="Pin Code" onkeypress="validate(event)" maxlength="6" value="" type="text" autocomplete="off">
                    <ul id="cityui">
                      <!-- <li class="cicount" data-name="cityname"></li> -->
                   </ul>
			    </div>
			    <div class="form-group">
			      <!-- <input type="checkbox" name="" class="form-check-input" value=""> Inform me about product updates, upgrades and offers. -->
			      	 <!--<div hidden id ="show_billingAddress">-->
			      	<div class="form-check">
				      <label class="form-check-label" for="check1">
				        <!--<input type="checkbox" class="form-check-input" id="check1" name="check1" value="something">Inform me about product updates, upgrades and offers.<br>-->
				      <input type="checkbox" class="form-check-input" id="clkchk" name="check1" value="">Click here if you have a different billing address.</label>
            		</div>
            		</div>
            	
<!-- 			    <div class="form-group">
			      <input type="checkbox" name=""> <span>Click here if you have a different billing address.</span>
			    </div> -->
			     <div style="display: none;padding-top: 5%;" id="show_billingAddress" >
			    <h2 class="text-center">Checkout Billing Address</h2>
			<!--<form name="checkout" id="checkout" action="<?= base_url('Home/register');?>" method="post">-->
			    <div class="form-group">
			      <input type="text" class="form-control" id="bill_name" placeholder="Enter Name" name="bill_name" value="" required="" autocomplete="off">
			    </div>
			    <div class="form-group">
			      <input type="email" class="form-control" id="bill_email" placeholder="Enter Email Id" name="bill_email" value="" required="" autocomplete="off">
			    </div>
			     <div class="form-group">
			      <input type="text" class="form-control" id="bill_phone" placeholder="Phone Number" onkeypress="validate(event)" name="bill_phone" required="" value="" autocomplete="off">
			    </div>
			    <div class="form-group">
			      <textarea type="text" class="form-control" id="bill_address_line_1" placeholder="Enter Address" name="bill_address_line_1" value="" required="" autocomplete="off"></textarea>
			    </div>
			    <div class="form-group">
                   <select  id="bill_country" name="bill_country" class="form-control" autocomplete="off">
                    <option value="">Select Country</option>
                    <?php
                    foreach($country as $row)
                    {?>
                        <option value="<?= $row->id?>"><?= $row->name?></option>
                  <?php  }
                    ?>
                   </select>
                  </div>
			    <div class="form-group">
                   <select id="bill_state" name="bill_state" class="form-control" autocomplete="off">
                    <option value="">Select State</option>
                   </select>
                  </div>
			     <div class="form-group">
                   <select id="bill_city" name="bill_city" class="form-control" autocomplete="off">
                    <option value="">Select City</option>
                   </select>
                  </div>
			    <div class="form-group">
			    	<input class="form-control" id="bill_postalcode" name="bill_postalcode" placeholder="Pin Code" onkeypress="validate(event)" maxlength="6" value="" type="text" autocomplete="off">
                    <ul id="cityui">
                      <!-- <li class="cicount" data-name="cityname"></li> -->
                   </ul>
			    </div>
			    
			    </div>
			    <div class="form-group">
			      <!-- <input type="checkbox" name="" class="form-check-input" value=""> Inform me about product updates, upgrades and offers. -->
			   
			<p class="text-center">By placing this order you agree to the Terms and Conditions.</p>
			  <button type="button" id="pay-btn" onclick="razorpaySubmit(this);">Pay now</button>
			   </div>
			</form>
			</div>  
		
		
	</div>
	<div class="merchant text-center">
		<div class="container">
			<img src="<?= base_url('assets/img/merchant.png');?>" class="img-fluid">
		</div>
	</div>
	<?php } else{ ?>
	    <div class="col-md-12" style="padding: 15%; min-height:700px;">
	        <h2 style="text-align:center; font-size:18px;">Your Cart Empty......<p>Please Add To Product<a href="<?=base_url(); ?>">Click</a></p></h2>
	    </div>
	<?php } ?>
	<div id="detail_cart">
 
        </div>
</section>
<!--checkout-->
<!-- footer -->
	<?php $this->load->view('footer');?>
<!-- footer-->

<!--Shipping Country State and City-->
<script>
  $(document).ready(function(){
   $('#id_country').change(function(){
   var country_id = $('#id_country').val();
   if(country_id != '')
   {
   $.ajax({
    url:"<?php echo base_url(); ?>home/fetch_state",
    method:"POST",
    data:{country_id:country_id},
    success:function(data)
    {
     $('#id_state').html(data);
     $('#id_city').html('<option value="">Select City</option>');
    }
   });
  }
  else
  {
   $('#id_state').html('<option value="">Select State</option>');
   $('#id_city').html('<option value="">Select City</option>');
  }
 });

 $('#id_state').change(function(){
  var state_id = $('#id_state').val();
  if(state_id != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>home/fetch_city",
    method:"POST",
    data:{state_id:state_id},
    success:function(data)
    {
     $('#id_city').html(data);
    }
   });
  }
  else
  {
   $('#id_city').html('<option value="">Select City</option>');
  }
 });
 
});
</script>
<!--Billing Country state city-->
<script>
  $(document).ready(function(){
   $('#bill_country').change(function(){
   var country_id = $('#bill_country').val();
   if(country_id != '')
   {
   $.ajax({
    url:"<?php echo base_url(); ?>home/fetch_state",
    method:"POST",
    data:{country_id:country_id},
    success:function(data)
    {
     $('#bill_state').html(data);
     $('#bill_city').html('<option value="">Select City</option>');
    }
   });
  }
  else
  {
   $('#bill_state').html('<option value="">Select State</option>');
   $('#bill_city').html('<option value="">Select City</option>');
  }
 });

 $('#bill_state').change(function(){
  var state_id = $('#bill_state').val();
  if(state_id != '')
  {
   $.ajax({
    url:"<?php echo base_url(); ?>home/fetch_city",
    method:"POST",
    data:{state_id:state_id},
    success:function(data)
    {
     $('#bill_city').html(data);
    }
   });
  }
  else
  {
   $('#bill_city').html('<option value="">Select City</option>');
  }
 });
 
});
</script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
	
    <script>
	
	
	function checkVal(){
		var id_name 	= $("#id_name").val();
		var id_phone 	= $("#id_phone").val();
		var id_email 	= $("#id_email").val();
		var id_address 	= $("#id_address_line_1").val();
		var id_city 	= $("#id_city").val();
		var id_pincode 	= $("#id_postalcode").val();
		var id_state 	= $("#id_state").val();
		var id_country 	= $("#id_country").val();
		if($("#clkchk").prop("checked") == true){
		    //var bill_company_name 	= $("#bill_company_name").val();
			var bill_name 	= $("#bill_name").val();
			var bill_phone 	= $("#bill_phone").val();
			var bill_email 	= $("#bill_email").val();
			var bill_address 	= $("#bill_address_line_1").val();
			var bill_city 	= $("#bill_city").val();
			var bill_pincode 	= $("#bill_postalcode").val();
			var bill_state 	= $("#bill_state").val();
			var bill_country 	= $("#bill_country").val();
		//alert(bill_city);
		}
		
		if(id_name==""){
			changeClr('id_name');
			return false;
		}else if(id_phone==""){
			changeClr('id_phone');
			return false;
		}else if(id_email==""){
			changeClr('id_email');
			return false;
		}else if(id_address==""){
			changeClr('id_address_line_1');
			return false;
		}else if(id_city==""){
			changeClr('id_city');
			return false;
		}else if(id_pincode==""){
			changeClr('id_postalcode');
			return false;
		}else if(id_state==""){
			changeClr('id_state');
			return false;
		}else if(id_country==""){
			changeClr('id_country');
			return false;
		}else if($("#clkchk").prop("checked") == true){
		 
		   if(bill_name==""){
			changeClr('bill_name');
			return false;
		 }else if(bill_phone==""){
			changeClr('bill_phone');
			return false;
		}else if(bill_email==""){
			changeClr('bill_email');
			return false;
		}else if(bill_address==""){
			changeClr('bill_address_line_1');
			return false;
		}else if(bill_country==""){
			changeClr('bill_country');
			return false;
		}else if(bill_pincode==""){
			changeClr('bill_postalcode');
			return false;
		}else if(bill_state==""){
			changeClr('bill_state');
			return false;
		}else if(bill_city==""){
			changeClr('bill_city');
			return false;
		}else{
			return true;
		}
	
		}else{
			return true;
		}
		
	}
	
	function changeClr(inptId){
		$("#"+inptId).css('border-color','red');
		$("#"+inptId).focus();
		setTimeout(function(){ $("#"+inptId).css('border-color',''); },5000);
	}
	
	
        
        var razorpay_pay_btn, instance;
        function razorpaySubmit(el) {
			if(checkVal()==true){
				
			var options = {
            key:            "<?php echo $key_id; ?>",
            amount:         $("#merchant_total").val(),
            //name:           "<?php //echo $name; ?>",
            description:    "Order # <?php echo $description; ?>",
            netbanking:     true,
            currency:       "<?php echo $currency_code; ?>", // INR
            prefill: {
                name:       $("#id_name").val(),
                email:      $("#id_email").val(),
                contact:    $("#id_phone").val(),
            },
            notes: {
                soolegal_order_id: "<?php echo $merchant_order_id; ?>",
            },
            handler: function (transaction) {
                //alert(transaction);
                document.getElementById('razorpay_payment_id').value = transaction.razorpay_payment_id;
                document.getElementById('razorpay-form').submit();
            },
            "modal": {
                "ondismiss": function(){
                    location.reload()
                }
            }
        };
        /*var objrzpv1 = 	new Razorpay(options);
			objrzpv1.open();
			e.preventDefault();*/
				
            if(typeof Razorpay == 'undefined') {
                setTimeout(razorpaySubmit, 200000);
                if(!razorpay_pay_btn && el) {
                    razorpay_pay_btn    = el;
                    el.disabled         = true;
                    el.value            = 'Please wait...';  
                }
            } else {
                if(!instance) {
                    instance = new Razorpay(options);
                    if(razorpay_pay_btn) {
                    razorpay_pay_btn.disabled   = false;
                    razorpay_pay_btn.value      = "Pay Now";
                    }
                }
                instance.open();
            }
			
			}
		
        }  
    </script>
<script>
 $(document).on('click', '.remove_product', function(){
   // alert("hello");
  var row_id = $(this).attr("id");
 //alert(row_id);
 /* if(confirm("Are you sure you want to remove this?"))
  {*/
   $.ajax({
    url:"<?php echo base_url(); ?>home/delete_cart",
    method:"POST",
    data:{row_id:row_id},
    success:function(data)
    {
       // alert(data);
     alert("Product removed from Cart");
     location.reload();
    // $('#cart_details').html(data);
    }
   });
 /* }
  else
  {
   return false;
  }*/
 });
</script>
 <!-------------update cart ------------------->
<script>

   function updateCartItem(obj,row_id){
  
  // alert(row_id);
   //alert(obj.value);

   $.ajax({
    url:"<?php echo base_url(); ?>home/update_qty",
    method:"POST",
    data:{row_id:row_id, qty:obj.value},
    success:function(data)
    {
      // alert(data);
      if(data == 'ok'){
            location.reload();
        }else{
            alert('Cart update failed, please try again.');
        }
    // $('#cart_details').html(data);
    }
   });
} 
</script>

<!--=-billing checkbox-->
<script>
//function checkValbill();
$("#clkchk").click(function(){
   // alert('hello');
	if($(this).prop("checked") == true){
	   // alert('checked in');
        $("#show_billingAddress").show();
       
    }else if($(this).prop("checked") == false){
         //alert('checked out');
        $("#show_billingAddress").hide();
      
    }
});
</script>

    