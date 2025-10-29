
<style type="text/css">

.payment_successful {
    background: url(<?= base_url();?>assets/img/successful.jpg);
    padding: 20% 20%;
    text-align: center;
}

.payment_successful h3 {
    font-size: 30px;
    font-weight: 600;
    color: #6dd26b;
    margin-bottom: 30px;
}

.payment_successful p {
    font-size: 18px;
    margin-bottom: 30px;
}

.payment_successful a {
    color: #ffffff;
    font-weight: 500;
    letter-spacing: .5px;
    background: #7580cf;
    padding: 10px 15px;
    border-radius: 20px;
    font-size: 14px;
}
</style>
<div class="payment_successful">
	<img src="<?=base_url();?>assets/img/tick.gif" alt="" class="img-fluid" width="15%" style="margin-bottom: 20px;">
	<h3>Your Payment Is Successful</h3>
	<p>Thank you for your payment. An automated payment receipt will be sent to your registered email address</p>
	<a href="<?php echo base_url();?>">Back to Home</a>
</div>