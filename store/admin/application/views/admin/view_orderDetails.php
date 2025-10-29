<div class="card">
   <div class="card-body">   
    <span class="card-title">Order Details
	<button class="btn btn-info btn-sm" style="float:right"><a href="<?php echo base_url('admin/order'); ?>" style="color:white;"><b>Back</b></a></button></span>
	
	 </span>
	  <hr size="30"> 
	  <div class="col-md-12 row"  style="margin-left: 5%;">
	  <div class="col-md-6 mt-2">
      <b class="text-secondary">Order Id:</b><h6 class="text-primary"><?=$order_details[0]['order_id'] ?></h6>  
      </div>
            <div class="col-md-6 mt-2">
             <b class="text-secondary">Currency:</b><h6 class="text-primary"><?=$order_details[0]['currency'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
             <b class="text-secondary">Order Per Price:</b><h6 class="text-primary"><?=$order_details[0]['product_price'] ?></h6>
            </div>
             <div class="col-md-6 mt-2">
              <b class="text-secondary">Order Quantity:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['order_quantity'] ?></h6>
            </div>	
             <div class="col-md-6 mt-2">
              <b class="text-secondary">Total Price:</b><h6 class="text-primary"><?=$order_details[0]['total_price'] ?></h6>
            </div>
			<div class="col-md-6 mt-2">
              <b class="text-secondary">Payment Id:</b><h6 class="text-primary"><?=$order_details[0]['payment_id'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">Payment Method:</b><h6 class="text-primary"><?=$order_details[0]['payment_method'] ?></h6>
            </div>
            <div class="col-md-6  mt-2">
              <b class="text-secondary">Transction Id:</b><h6 class="text-primary"><?=$order_details[0]['trans_id'] ?></h6>
            </div>
			 <div class="col-md-6  mt-2">
               <b class="text-secondary">Payment Status:</b><h6 class="text-primary"><?php  if($order_details[0]['payment_status'] =='1' ) { ?><i class="fas fa-check-circle" aria-hidden="true" style="font-size:20px;color:green">Success</i> <?php }else{ ?><i class="fa fa-check-circle" style="font-size:20px;color:red">Failed</i>  <?php } ?> </h6>
            </div>
            <div class="col-md-6  mt-2">
              <b class="text-secondary">Transction Date:</b><h6 class="text-primary"><?=date('d M Y',strtotime($order_details[0]['payment_date'])) ?></h6>
            </div>
            <div class="col-md-6  mt-2">
              <b class="text-secondary">Order Date:</b><h6 class="text-primary"><?=date('d M Y',strtotime($order_details[0]['order_date'])) ?></h6>
            </div>
           </div> 
            <br> 
			 <span class="card-title">User shipping  Details</span>
			 <hr size="30"> 
			<div class="col-md-12 row"  style="margin-left: 5%;">
            <div class="col-md-6  mt-2">
              <b class="text-secondary">User name:</b><h6 class="text-primary"><?=$order_details[0]['user_name'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">User Email:</b><h6 class="text-primary"><?=$order_details[0]['user_email'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">User Phone:</b><h6 class="text-primary"><?=$order_details[0]['user_phone'] ?></h6>
            </div>
			 <div class="col-md-6 mt-2">
              <b class="text-secondary">User City:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_city'] ?></h6>
            </div>
			 <div class="col-md-6 mt-2">
              <b class="text-secondary">User State:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_state'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">User Zip Code:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_pin'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">User Address:</b><h6 class="text-primary"><?=$order_details[0]['user_address'] ?></h6>
            </div>
        </div>
            <div class="col m12">
			 <hr size="30"> 
            </div>
			<?php if($order_details[0]['bill_name']){ ?>
			 <span class="card-title">User Billing  Details</span>
			 <hr size="30">
            <div class="col m4">
              <b class="text-secondary">User name:</b><h6 class="text-primary"><?=$order_details[0]['user_name'] ?></h6>
            </div>
            <div class="col m4">
              <b class="text-secondary">User Email:</b><h6 class="text-primary"><?=$order_details[0]['user_email'] ?></h6>
            </div>
            <div class="col m4">
              <b class="text-secondary">User Phone:</b><h6 class="text-primary"><?=$order_details[0]['user_phone'] ?></h6>
            </div>
			 <div class="col m4">
              <b class="text-secondary">User City:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_city'] ?></h6>
            </div>
			 <div class="col m4">
              <b class="text-secondary">User State:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_state'] ?></h6>
            </div>
            <div class="col m4">
              <b class="text-secondary">User Zip Code:</b><h6 class="text-primary" id="mobile"><?=$order_details[0]['user_pin'] ?></h6>
            </div>
            <div class="col-m12">
              <b class="text-secondary">User Address:</b><h6 class="text-primary"><?=$order_details[0]['user_address'] ?></h6>
            </div>
            <?php } else { ?>
            <div class="col-md-12 row" style="margin-left: 5%;">
                  <span class="card-title">User Billing  Details Are Same</span> 
            <div class="col-md-6 mt-2">
              <b class="text-secondary">Order ID:</b><h6 class="text-primary"><?=$order_details[0]['order_id'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">Product Name:</b><h6 class="text-primary"><?=$order_details[0]['pro_name'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
              <b class="text-secondary">Product Price:</b><h6 class="text-primary"><?=$order_details[0]['product_price'] ?></h6>
            </div>
            <div class="col-md-6">
              <b class="text-secondary">Order Quantity:</b><h6 class="text-primary"><?=$order_details[0]['order_quantity'] ?></h6>
            </div>
            <div class="col-md-6">
              <b class="text-secondary">Sub Price:</b><h6 class="text-primary"><?=$order_details[0]['subtotal_price'] ?></h6>
            </div> </div>
            <?php } ?>
        </div>
    </div>
</div>
                 
			