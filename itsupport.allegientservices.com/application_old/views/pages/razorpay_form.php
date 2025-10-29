<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
      ?>
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/header.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
   
   
    <section class="shoppping-cart mt-8">
    <div class="container-xxl ">
     <div class="top-best-seller text-center ">

       </div>
    
    <div id="payment-message"></div> 

        <div class="row  d-flex flex-column gap-2">
             
 
        </div>
 
    </div>
    
    
   
 </section>


 <section class="shopping-cart">
    <div class="container-xxl">
        <div class="top-best-seller text-center"></div>
     
   
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="container p-2">
                    <h2 class="text-center fs-4 mb-4" style="color:#232f3e"> Our Details </h2>

                    <div class="container">
                   
                    <div class="row p-4 bg-white d-flex flex-column" style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px; border-radius: 6px;">
                        <!-- Personal Info -->
                        <div class="col-12 col-md-3 d-flex justify-content-between w-100 ">
                            <h5 style="color:#232f3e;"><span class="fw-bold">Name:</span> <p class="mt-2 fs-6" style="color:#323F7C;"><?= $orderData['fname']; ?> <?= $orderData['sname']; ?></p></h5>
                        
                            <h5 class=" d-flex flex-column text-end" style="color:#232f3e;"><span class="fw-bold">Email:</span><a href="mailto:hello@clicknbuy.ai" class="text-decoration-none mt-1 fs-6" style="color:#323F7C;"><?= $orderData['email']; ?></a></h5>
                        
                        </div>
                    
                        <!-- Phone and Country -->
                        <div class="col-12 col-md-3 d-flex justify-content-between w-100">
                            <h5 style="color:#232f3e;"><span class="fw-bold">Phone:</span>  <p class="mt-2 fs-6" style="color:#323F7C;">+91 <?= $orderData['phone']; ?></p></h5>
                        
                            <h5 style="color:#232f3e;"><span class="fw-bold">Country:</span> <p class="mt-2 text-end fs-6" style="color:#323F7C;"><?= $orderData['country_name']; ?></p></h5>
                        
                        </div>
                    
                        <!-- Address Info -->
                        <div class="col-12 col-md-3 d-flex justify-content-between w-100">
                            <h5 style="color:#232f3e;"><span class="fw-bold">City:</span><p style="color:#323F7C;" class="mt-2"><?= $orderData['city']; ?></p></h5>
                        
                            <h5 style="color:#232f3e;"><span class="fw-bold">State:</span><p class="mt-2 fs-6 text-end"  style="color:#323F7C;"><?= $orderData['state_name']; ?></p></h5>
                        
                        </div>
                    
                        <!-- Apartment and Postcode -->
                        <div class="col-12 col-md-3 d-flex justify-content-between w-100">
                            <h5 style="color:#232f3e; "><span class="fw-bold">Apartment:</span> <p  class="mt-2 fs-6" style="color:#323F7C;"><?= $orderData['apartment']; ?></p></h5>
                        
                            <h5 style="color:#232f3e;"><span class="fw-bold">PostCode:</span>  <p class="mt-2 fs-6 text-end" style="color:#323F7C;"><?= $orderData['postcode']; ?></p></h5>
                        
                        </div>
                    
                        <!-- Company Info -->
                        <div class="col-12 col-md-3 ">
                            <h5 style="color:#232f3e;"><span class="fw-bold">Company Name:</span><p class="mt-2 fs-6"style="color:#323F7C;"><?= $orderData['companyname']; ?></p></h5>
                        
                        </div>
                    </div>
                    
                       
                    </div>

                    <div class="col-lg-12 text-end">
                        <!--<button id="rzp-button1">Pay ₹ <?= $orderData['razorpay_amount']; ?></button>-->
                         <button class ="btn btn-warning mt-2 " id="rzp-button1">Pay ₹ <?= $orderData['razorpay_amount']; ?></button>
                        <form name='razorpay-form' id ="razorpay-form" action="<?= site_url('PaymentController/verify_payment'); ?>" method="POST">

                            <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id" >
                            <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
                            <input type="hidden" name="razorpay_signature" id="razorpay_signature"> 
                            <input type="hidden" name="fname" id="fname"> 

                            <input type="hidden" name="client_order_id" id="client_order_id" value ="<?= $customer_Data['client_order_id']; ?>"> 

                            <input type="hidden" name="razorpay_amount" id="razorpay_amount" value ="<?= $orderData['razorpay_amount']; ?>"> 
                            <input type="hidden" name="product_id" id="product_id" value ="<?= $orderData['product_id']; ?>"> 
                            <input type="hidden" name="variant_id" id="variant_id" value ="<?= $orderData['variant_id']; ?>"> 
                            <input type="hidden" name="quantity" id="quantity" value ="<?= $orderData['quantity']; ?>"> 
                            <input type="hidden" name="razorpay_amount_due" id="razorpay_amount_due" value ="<?= $orderData['amount_due']; ?>"> 
                            <input type="hidden" name="razorpay_amount_paid" id="razorpay_amount_paid" value ="<?= $orderData['amount_paid']; ?>">
                            <input type="hidden" name="razorpay_status" id="razorpay_status" value ="<?= $orderData['razorpay_status']; ?>">
                            <input type="hidden" name="razorpay_new_status" id="razorpay_new_status" value ="<?= $orderData['new_status']; ?>"> 
                            <input type="hidden" name="razorpay_orders_id" id="razorpay_orders_id" value ="<?= $orderData['order_id']; ?>"> 
                            <input type="hidden" name="razorpay_key_id" id="razorpay_key_id" value ="<?= $orderData['key_id']; ?>"> 
                            <input type="hidden" name="razorpay_orderdate" id="razorpay_orderdate" value="<?= date('Y-m-d', strtotime($orderData['currentdate'])); ?>">
                            <input type="hidden" name="razorpay_date" id="razorpay_date" value="<?= date('Y-m-d', strtotime($orderData['created_at'])); ?>">
                            <input type="hidden" name="customer_number" id="customer_number" value ="<?= $orderData['customer_number']; ?>"> 
                            <input type="hidden" name="total_with_gst" id="total_with_gst" value ="<?= $orderData['total_with_gst']; ?>"> 
                            <input type="hidden" name="total_Prices" id="total_Prices" value ="<?= $orderData['total_Prices']; ?>"> 
                            <input type="hidden" name="total_gst" id="total_gst" value ="<?= $orderData['total_gst']; ?>"> 
                            <input type="hidden" name="fname" id="fname" value ="<?= $orderData['fname']; ?>"> 
                            <input type="hidden" name="sname" id="sname" value ="<?= $orderData['sname']; ?>"> 
                            <input type="hidden" name="companyname" id="companyname" value ="<?= $orderData['companyname']; ?>"> 
                            <input type="hidden" name="country_id" id="country_id" value ="<?= $orderData['country_id']; ?>"> 
                            <input type="hidden" name="country_name" id="country_name" value ="<?= $orderData['country_name']; ?>"> 
                            <input type="hidden" name="city" id="city" value ="<?= $orderData['city']; ?>"> 
                            <input type="hidden" name="state" id="state_id" value ="<?= $orderData['state_id']; ?>"> 
                            <input type="hidden" name="state" id="state_name" value ="<?= $orderData['state_name']; ?>"> 
                            <input type="hidden" name="apartment" id="apartment" value ="<?= $orderData['apartment']; ?>"> 
                            <input type="hidden" name="postcode" id="postcode" value ="<?= $orderData['postcode']; ?>"> 
                            <input type="hidden" name="phone" id="phone" value ="<?= $orderData['phone']; ?>"> 
                            <input type="hidden" name="gst" id="gst" value ="<?= $orderData['gst']; ?>"> 
                            <input type="hidden" name="email" id="email" value ="<?= $orderData['email']; ?>"> 
                        </form>
                        </div>
 
                </div>
            </div>
        </div>
    </div>
</section>




 


<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>




<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 

    <script>

        var options = {
            "key": "<?= $orderData['key_id']; ?>", // Key ID generated from Razorpay Dashboard
            "amount": "<?= $orderData['razorpay_amount']; ?>", // Amount in paise
            "currency": "INR",
            "name": " Allegient Services",
            "description": "Test Transaction",
            "order_id": "<?= $orderData['order_id']; ?>", // Order ID
            "handler": function (response){
                // Collect payment details
                console.log("Payment Response Object: ", response);
               
                var paymentData = {
                    client_order_id: "<?= $customer_Data['client_order_id']; ?>",
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature,
                    razorpay_amount: "<?= $orderData['razorpay_amount']; ?>", 
                    product_id: "<?= $orderData['product_id']; ?>", 
                    variant_id: "<?= $orderData['variant_id']; ?>", 
                    quantity: "<?= $orderData['quantity']; ?>", 
                    razorpay_amount_due: "<?= $orderData['amount_due']; ?>",
                    razorpay_amount_paid: "<?= $orderData['amount_paid']; ?>",
                    razorpay_status: "<?= $orderData['razorpay_status']; ?>",
                    razorpay_new_status: "<?= $orderData['new_status']; ?>",
                    razorpay_orders_id: "<?= $orderData['order_id']; ?>",
                    razorpay_key_id: "<?= $orderData['key_id']; ?>",
                    razorpay_orderdate: "<?= date('Y-m-d', strtotime($orderData['currentdate'])); ?>",
                    razorpay_date: "<?= date('Y-m-d', strtotime($orderData['created_at'])); ?>",
                    customer_number: "<?= $orderData['customer_number']; ?>",
                    total_with_gst: "<?= $orderData['total_with_gst']; ?>",
                    total_Prices: "<?= $orderData['total_Prices']; ?>",
                    total_gst: "<?= $orderData['total_gst']; ?>",
                    fname: "<?= $orderData['fname']; ?>",
                    sname: "<?= $orderData['sname']; ?>",
                    companyname: "<?= $orderData['companyname']; ?>",
                    country_id: "<?= $orderData['country_id']; ?>",
                    country_name: "<?= $orderData['country_name']; ?>",
                    city: "<?= $orderData['city']; ?>",
                    state_id: "<?= $orderData['state_id']; ?>",
                    state_name: "<?= $orderData['state_name']; ?>",
                    apartment: "<?= $orderData['apartment']; ?>",
                    postcode: "<?= $orderData['postcode']; ?>",
                    phone: "<?= $orderData['phone']; ?>",
                    gst: "<?= $orderData['gst']; ?>",
                    email: "<?= $orderData['email']; ?>"
                };


            $.ajax({
                url: '<?= site_url('CartController/verify_payment'); ?>',
                method: 'POST',
                data: paymentData,
                dataType: 'json',
                success: function(resp) {
                    console.log("Success:", resp);
                    if (resp.status === 'success') {
                        // alert('test');
                        window.location.href = 'payment_Details?product_id=' + paymentData.product_id;
                        // window.location.href = 'payment_Details?product_id=' + paymentData.product_id + '&order_number=' + paymentData.order_number;
                        toastr.success(resp.message);

                    } else {
                        toastr.error(resp.message);
                        // alert("Error: " + resp.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error Response:", xhr.responseText);
                    alert("An error occurred: " + error);
                }
            });

            },     
            "prefill": {
                "name": "Mp User",
                "email": "mp@allegientservices.com",
                // "email": "mp@test.com",
                "contact": "9873550688"
            },
            "theme": {
                "color": "#528FF0"
            }
        };

        var rzp1 = new Razorpay(options);

        // Trigger Razorpay checkout on button click
        document.getElementById('rzp-button1').onclick = function(e){
            console.log("Button clicked"); 
            rzp1.open();
            e.preventDefault();
        }
 


    </script>

