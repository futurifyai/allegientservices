 <!--header -->
	<?php $this->load->view('header');?>
<!-- header -->

<!-- profile -->
<section class="profile-page">
	<div class="container">
		<div class="inner-profile">
			<div class="container">
			    <?php 
            if(!empty($profile)){ ?>
				<div class="row">
					<div class="col-lg-5 col-md-5 col-sm-12 col-12 mb-5">
						<div class="customer-detail">
							<h4><b><?php echo $profile['uname'];?></b></h4>
							<!--<h5>Customer ID: <b><?php //echo 'user'.$profile ['id'];?></b></h5>-->
							<h6>Contact No: <b><?php echo $profile['umobileno'];?></b></h6>
							<h6>Email ID: <b><?php echo $profile['uemail'];?></b></h6>
						</div>
						<?php } ?>
					</div>
					<div class="col-lg-12 col-md-12 col-sm-12 col-12">
						<div class="customer-service">
							<h2>My Orders</h2>
							<table id="example" class="table table-hover table-striped table-bordered table-responsive-lg">
						    <thead>
						      <tr>
						        <th>Order Id</th>
						        <th>Order Date</th>
						        <th>Product</th>
						        <th>Qty</th>
						        <th>Price</th>
						        <th>Payment Mode</th>
						        <th>Payment Status</th>
						      </tr>
						    </thead>
						    <tbody>
						        <?php 
                                 if(!empty($order_list)){
                                     foreach($order_list as $row){
                                 ?>
						      <tr>
						        <td><?=$row['order_id'] ;?></td>
						        <td><?=$row['order_date'] ;?></td>
						        <td><?=$row['pro_name'] ;?></td>
						        <td><?=$row['order_quantity'] ;?></td>
						        <td><?=$row['subtotal_price'] ;?> ₹</td>
						        <td><?=$row['payment_method'] ;?></td>
						        <td><?php if($row['payment_status']==1){ echo "Success" ; }else { echo "Pending"; }?></td>
						      </tr>
						      <?php }  }else{ ?>
						        <tr>
						            <td colspan=7 style="text-align:center;">Order not found please create order <a href="<?=base_url('#slip'); ?>">Click</a></td>
						        </tr>
						      <?php } ?>
						    </tbody>
						  </table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- profile -->


<!-- footer -->
	<?php $this->load->view('footer');?>
<!-- footer-->