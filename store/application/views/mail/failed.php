
<style>
.float_banner{position:fixed; bottom:0; left:0;}
.float_totop{bottom:2.6rem !important;}
.inptfld{
	    background: #f4f4f5;
    width: 50%;
    padding: 6px;
    margin: 5px;
}
</style>
</head>
<body>
<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<link rel='stylesheet' type='text/css' href='<?= base_url();?>default/css/style.css' />
<link rel='stylesheet' type='text/css' href='<?= base_url();?>default/css/print.css' media="print" />

<div class='col-md-12'>
    <div id='mainContentWrapper'>
        <div class="col-md-8 col-md-offset-2">
            <h3 style="text-align: center; font-size: 15px;">Your Order Detail</h3>
                <hr/>
            
			<div id="page-wrap">
				<div id="header">INVOICE</div>

				<div id="identity">
					<div id="address">
						<?=$orders[0]->user_name;?><br>
						<?=$orders[0]->user_address;?><br>
						<?=$orders[0]->user_city;?> - 
						<?=$orders[0]->user_pin;?>, 
						<?=$orders[0]->user_state;?><br>
						Phone: <?=$orders[0]->user_phone;?>
					</div>
					<div class="logo-inv">
					  <img id="" src="<?= base_url();?>assets/img/logo-allegient.png" alt="logo" />
					</div>
				</div>
		
		              <?php
					  $ci = & get_instance();
					  $ci->load->model('common_model');
					  $product_details=$ci->common_model->product_by_id($orders[0]->product_id)
					  ?>
				<div style="clear:both"></div>
				<div id="customer">
					<div id="customer-title"><?=$product_details->Product_name;?></div>
					<table id="meta">
						<tr>
							<td class="meta-head">Invoice #</td>
							<td><div>INVC/ORD<?=$orders[0]->order_id;?></div></td>
						</tr>
						<tr>

							<td class="meta-head">Date</td>
							<td><div id="date"><?php
							$date=date_create($orders[0]->payment_date);
							echo date_format($date,"d F Y");?></div></td>
						</tr>
						<tr>
							<td class="meta-head">Transaction Id</td>
							<td><div class="due"><?=$orders[0]->trans_id;?></div></td>
						</tr>
						<tr>
							<td class="meta-head">Order Id</td>
							<td><div class="due"><?=$orders[0]->order_id;?></div></td>
						</tr>
						<tr>
							<td class="meta-head">Total Amount</td>
							<td><div class="due">INR <?=$orders[0]->total_price;?></div></td>
						</tr>
					</table>
				</div>
					<table id="items" class="table-responsive">
					  <thead>  
					  <tr>
						  <th>Item</th>
						  <th>Description</th>
						  <th>Unit Cost</th>
						  <th>Quantity</th>
						  <th>Price</th>
					  </tr>
					  </thead>
					  <tbody>
					 <?php
                    foreach($orders as $val => $row){
                      ?>
					  <tr class="item-row">
						<td class="item-name">
							<div class="delete-wpr">
								<div><?=$product_details->Product_name;?></div>
							</div>
						</td>
						  <td class="description">
						  <div><?=$product_details->Product_description;?></div>
						  </td>
						  <td><div class="cost"><?=$row->product_price;?></div></td>
						  <td><div class="qty"><?=$row->order_quantity;?></div></td>
						  <td><span class="price"><?=$row->subtotal_price;?></span></td>
					  </tr>
					  <?php } ?>
					  <tr id="hiderow">
						<td colspan="5"></td>
					  </tr>
					  
					  <tr>
						  <td colspan="2" class="blank"> </td>
						  <td colspan="2" class="total-line">Subtotal</td>
						  <td class="total-value"><div id="subtotal">INR <?=$orders[0]->total_price;?></div></td>
					  </tr>
					  <tr>

						  <td colspan="2" style="text-align:center;" class="blank">PAYMENT</td>
						  <td colspan="2" class="total-line">Total</td>
						  <td class="total-value"><div id="total">INR <?=$orders[0]->total_price;?></div></td>
					  </tr>
					  <tr>
					      
						  <td colspan="2" style="text-align:center;" class="blank">FAILED&nbsp;&nbsp;<img src="<?= base_url();?>assets/img/error.gif" style="width: 80px;"></td>
						  <td colspan="2" class="total-line">Amount Paid</td>

						  <td class="total-value"><div id="paid">INR 00.00</div></td>
					  </tr>
					  <tr>
						  <td colspan="2" class="blank"> </td>
						  <td colspan="2" class="total-line balance">Balance Due</td>
						  <td class="total-value balance"><div class="due">INR <?=$orders[0]->total_price;?></div></td>
					  </tr>
					</tbody>
					</table>
		
				<div id="terms">
				  <h5>Terms</h5>
				  <div>NET 30 Days. Finance Charge of 1.5% will be made on unpaid balances after 30 days.</div>
				</div>
			</div>
		</div>	
	</div>
</div>


</body>

</html>