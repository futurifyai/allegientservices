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
 
<style>
 
  .accordion-button{
    height: 4rem;
  }
  .home-gray {
  background: linear-gradient(to bottom, #09090B, #2C2C2E);
   
}
  .margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  }
  
  .price-button{
    width:60%;
    background-image: linear-gradient(90deg, rgb(223, 56, 33), rgb(255, 105, 47));
    box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;
    opacity: 0.9;
  }
  .price-button:hover{
    transition-duration: 0.8s;
    opacity: 1;
  }
/* Default font size */
.accordion-button {
  font-size: 1rem; /* Adjust this to your preferred base font size */
}
.card-bodys:hover{
  outline:2px solid #3589FF;
  border-radius:4px;
}
/* For smaller screens (e.g., mobile devices) */
@media (max-width: 576px) {
  .accordion-button {
    font-size: 0.875rem; /* Smaller font size for mobile */
  }
}
 
/* For medium screens (e.g., tablets) */
@media (max-width: 768px) {
  .accordion-button {
    font-size: 1rem; /* Default or adjusted font size for tablets */
  }
}
 
/* For larger screens (e.g., desktops) */
@media (min-width: 1024px) {
  .accordion-button {
    font-size: 1.25rem; /* Larger font size for desktops */
  }
}
 
 
/* For smaller screens (e.g., mobile devices) */
@media (max-width: 576px) {
  .heading-button {
    font-size: 1rem; /* Smaller font size for mobile */
  }
}
 
/* For medium screens (e.g., tablets) */
@media (max-width: 768px) {
  .heading-button {
    font-size: 2rem; /* Default or adjusted font size for tablets */
  }
}
 
/* For larger screens (e.g., desktops) */
@media (min-width: 1024px) {
  .heading-button {
    font-size: 3rem; /* Larger font size for desktops */
  }
}
</style>
 
<section class="margin-top">
  <div class="container-fluid home-gray d-flex flex-column justify-content-center" style="min-height: 25vh;">
    <div class="container mx-auto">
      <h1 class="text-white text-center">
        Buy EaseUS Partition Recovery
      </h1>
     
      <p class="text-white text-center">Choose the plan that's right for you</p>
     
    </div>
  </div>
</section>

<section class="price">
  <div class="tab-content mx-auto mt-4" id="myTabContent">
    <div class="container mx-auto">
    <div class="row d-flex justify-content-around" id="home-products1st">
        
      <!-- Card 1 -->

          <?php if (isset($single_product) && !empty($single_product)): ?>
            <?php foreach ($single_product as $products): ?>
              <?php if ( $products['status'] === 'Active'): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 col-12 mb-4 mt-4">
                    <div class="card border-0 mx-auto" style="min-height: 400px; max-width: 500px; box-shadow: 0rem .1rem 1.125rem 0rem rgba(21, 58, 160, 0.1);">
                       
                        <div class="card-body card-bodys d-flex flex-column justify-content-between">
                            <h3 class="text-center fw-bold text-dark mb-2"> <?= $products['pricetype']; ?> </h3>
                            <p class="text-center text-secondary mb-1">No renewal fees </p>
 
                              <?php
                                $product_monthprice = $products['productprice'];
                                $total_price = $products['total_price'];
                              ?>                      
                              <p class="text-center fw-bold d-flex flex-column" style="font-size:1.3rem; color: rgb(223 56 33)">
                              <del style="font-size:1rem;">₹<?= number_format($product_monthprice, 2, '.', ','); ?></del>
                                ₹ <?= number_format($total_price, 2, '.', ','); ?></p>
                       
                            <div class="text-center mb-0">
                              <!-- <a href="<?php echo base_url('Single_Product/' . $products['product_id']); ?>"> -->
                              <a href="<?php echo base_url('Single_Product/' . $products['product_id'] . '/' . $products['id']); ?>">
 
                                  <button class="btn text-uppercase text-white fw-bold px-4 price-button" style="width:60%; background-image: linear-gradient(90deg, rgb(223, 56, 33), rgb(255, 105, 47)); box-shadow: rgba(60, 64, 67, 0.3) 0px 1px 2px 0px, rgba(60, 64, 67, 0.15) 0px 1px 3px 1px;">Buy Now</button>
                              </a>
                            </div>
                            <p class="text-start text-muted mt-2 pt-3 border-top " style="font-size:0.96rem;">
                              <!-- * One license for one Mac<br>* 1-month free upgrades<br>* Free remote assistance -->
                              <?= $products['variant_feature'];?>
 
                          </p>
                        </div>
                    </div>
                </div>

                <?php endif; ?>
            <?php endforeach; ?>
          <?php else: ?>

            <div class="container-fluid py-5">
                <div class="container py-5 text-center">
                  <div class="row justify-content-center">
                      <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                        <p class="mb-4 h1">No Variant products found.</p>
                      </div>
                    </div>
                  </div>
                </div>
          <?php endif; ?>

    

    </div>
 
    </div>
  </div>
</section>
 
<section class="deleivery-cart">
        <div class="container bg-white mb-4 mx-auto" style="border: 1px solid #e2e2e2; padding: 30px;">
          <div class="row">
            <!-- Free Delivery Card -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
              <div class="d-flex" style="border-right: 1px solid rgba(0, 0, 0, 0.1);">
                <div class="col-2" style="border-right: 1px solid rgba(0, 0, 0, 0.2);padding-right: 15px;width: 30%;">
                  <img src=" <?= base_url('theme-file/assets/shipping.webp')?>" alt="shipping" class="w-100" title="Free Shipping Available" loading="lazy">
                </div>
                <div class="col-10" style="color: #646464;padding-left: 25px;width: 70%;">
                  <h3 style="font-size: 20px; color:#000;">Free Delivery</h3>
                  <p>For all orders over $100</p>
                </div>
              </div>
            </div>
 
            <!-- 100% Money Back Card -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
              <div class="d-flex" style="border-right: 1px solid rgba(0, 0, 0, 0.1);">
                <div class="col-2" style="border-right: 1px solid rgba(0, 0, 0, 0.2);padding-right: 15px;width: 30%;">
                  <img src="<?= base_url('theme-file/assets/guarantee.webp')?>" alt="guarantee" class="w-100" title="Money Back Guarantee" loading="lazy">
                </div>
                <div class="col-10" style="color: #646464;padding-left: 25px;width: 70%;">
                  <h3 style="font-size: 20px; color:#000;">100% Money Back</h3>
                  <p>Within 30Days Guaranted</p>
                </div>
              </div>
            </div>
 
            <!-- Secure Payment Card -->
            <div class="col-12 col-md-6 col-lg-3 mb-4 mb-md-0">
              <div class="d-flex" style="border-right: 1px solid rgba(0, 0, 0, 0.1);">
                <div class="col-2" style="border-right: 1px solid rgba(0, 0, 0, 0.2);padding-right: 15px;width: 30%;">
                  <img src=" <?= base_url('theme-file/assets/payment.webp')?>" alt="payment" class="w-100" title="Secure Payment" loading="lazy">
                </div>
                <div class="col-8" style="color: #646464;padding-left: 25px;width: 70%;">
                  <h3 style="font-size: 20px; color:#000;">Secure Payment</h3>
                  <p>100% secure payment</p>
                </div>
              </div>
            </div>
 
            <!-- 24/7 Live Support Card -->
            <div class="col-12 col-md-6 col-lg-3">
              <div class="d-flex" style="border-right: 1px solid rgba(0, 0, 0, 0.1);">
                <div class="col-2" style="border-right: 1px solid rgba(0, 0, 0, 0.2);padding-right: 15px;width: 30%;">
                  <img src=" <?= base_url('theme-file/assets/support.webp')?>" alt="support" class="w-100" title="24/7 Live Support" loading="lazy">
                </div>
                <div class="col-10" style="color: #646464;padding-left: 25px;width: 70%;">
                  <h3 style="font-size: 20px; color:#000;">24/7 Live Support</h3>
                  <p>Get Help Any Time</p>
                </div>
              </div>
            </div>
 
          </div>
        </div>
</section>
 
<section class="faq">
  <div class="accordion container p-0 mb-4" id="accordionPanelsStayOpenExample" style="margin-top:5rem;">
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingOne">
              <button class="accordion-button fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseOne" aria-expanded="true" aria-controls="panelsStayOpen-collapseOne">
               What payment methods are supported?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseOne" class="accordion-collapse collapse show" aria-labelledby="panelsStayOpen-headingOne">
              <div class="accordion-body">
                Credit Card, Paypal, and Wire Transfer are all available for you. Credit Card is highly recommended.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingTwo">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseTwo" aria-expanded="false" aria-controls="panelsStayOpen-collapseTwo">
                If the product cannot solve my problem, am I eligible for a refund? or How to cancel subscription from EaseUS.
              </button>
            </h2>
            <div id="panelsStayOpen-collapseTwo" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingTwo">
              <div class="accordion-body">
               We do have 30 days money-back guarantee if the software cannot help you solve your issue. And you can cancel your subscription at any time. please refer: <a href="<?php echo base_url('refund_policy')?>" target="_blank"  style="text-decoration:none;">Cancellation and Refund </a>
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingThree">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseThree" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                How to use the privilege of VAT Exemption?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseThree" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingThree">
              <div class="accordion-body">
                If there is a VAT applied to your order and you have the privilege of VAT Exemption, please enter VAT Exemption ID at the checkout.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingFour">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFour" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
                If I pay for the software now, how long will it take before I receive my download URL?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseFour" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingFour">
              <div class="accordion-body">
               It depends on the payment method you use. In general, it only takes you a few minutes if you pay your order online by credit card.
              </div>
            </div>
          </div>
          <div class="accordion-item">
            <h2 class="accordion-header" id="panelsStayOpen-headingFive">
              <button class="accordion-button collapsed fs-5 fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#panelsStayOpen-collapseFive" aria-expanded="false" aria-controls="panelsStayOpen-collapseThree">
               Do I need to purchase a license key for the software again if I change my computer?
              </button>
            </h2>
            <div id="panelsStayOpen-collapseFive" class="accordion-collapse collapse" aria-labelledby="panelsStayOpen-headingFive">
              <div class="accordion-body">
               No, you do not need to purchase a license again. You can simply contact us to reset the license code by email <a href="mailto:hello@clicknbuy.ai">hello@clicknbuy.ai</a> or on livechat.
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