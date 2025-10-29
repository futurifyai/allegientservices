<div class="card">
   <div class="card-body">   
    <span class="card-title">User Profile
	<button class="btn btn-info btn-sm" style="float:right"><a href="<?php echo base_url('admin/user'); ?>" style="color:white;"><b>Back</b></a></button></span>
	
	 </span>
	  <hr size="30"> 
	  <div class="col-md-12 row"  style="margin-left: 5%;">
	  <div class="col-md-6 mt-2">
      <b class="text-secondary">User Id:</b><h6 class="text-primary"><?=$user_details[0]['id'] ?></h6>  
      </div>
            <div class="col-md-6 mt-2">
             <b class="text-secondary">User name:</b><h6 class="text-primary"><?=$user_details[0]['uname'] ?></h6>
            </div>
            <div class="col-md-6 mt-2">
             <b class="text-secondary">User Email:</b><h6 class="text-primary"><?=$user_details[0]['uemail'] ?></h6>
            </div>
             <div class="col-md-6 mt-2">
              <b class="text-secondary">User Mobile Number:</b><h6 class="text-primary" id="mobile"><?=$user_details[0]['umobileno'] ?></h6>
            </div>	
            <div class="col-md-6  mt-2">
              <b class="text-secondary">Date:</b><h6 class="text-primary"><?=date('d M Y',strtotime($user_details[0]['create_at'])) ?></h6>
            </div>
           </div> 
            <br> 
			<?php if(count($order_details)>0){ ?>
			Order Details
			<div class="col-md-12 row"  style="margin-left: 5%;">
	        <div class="col-md-6 mt-2">
             <b class="text-secondary">Order Id:</b><h6 class="text-primary"><?=$order_details[0]['order_id'] ?></h6>  
           </div>
            <div class="col-md-6 mt-2">
             <b class="text-secondary">Product Name:</b><h6 class="text-primary"><?=$order_details[0]['pro_name'] ?></h6>
            </div>
			 <div class="col-md-6  mt-2">
               <b class="text-secondary">Payment Status:</b><h6 class="text-primary"><?php  if($order_details[0]['payment_status'] =='1' ) { ?><i class="fas fa-check-circle" aria-hidden="true" style="font-size:20px;color:green">Success</i> <?php }else{ ?><i class="fa fa-check-circle" style="font-size:20px;color:red">Failed</i>  <?php } ?> </h6>
            </div>
            <div class="col-md-6  mt-2">
              <b class="text-secondary">Order Date:</b><h6 class="text-primary"><?=date('d M Y',strtotime($order_details[0]['order_date'])) ?></h6>
            </div>
           </div> 
            <?php } else { ?>
            
            <?php } ?>
        </div>
    </div>
</div>
                 
			