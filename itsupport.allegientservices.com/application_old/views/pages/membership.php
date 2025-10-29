<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath;
      ?>
 
    <?php
        $base = realpath(__DIR__);
        $componentPath =$base.'/../component/membership_header.php';
       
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
 
 
    /* For Default Tab Navigation */
.bottom-growth-tabs .bottom-tab-links.active {
    background-color: #0155AD;
    color: white !important;
}
 
.nav-tabs .nav-link {
    color: #333 !important;
   font-size:15px;
}
 
/* Responsiveness for mobile */
@media (max-width: 768px) {
    /* Make tabs stack vertically on smaller screens */
    .bottom-growth-tabs {
        display: flex;
        flex-direction: column;
    }
   
    .bottom-growth-tabs .nav-item {
        width: 100% !important;  /* Ensures each tab takes full width */
        margin-bottom: 5px;  /* Adds spacing between tabs */
    }
 
    /* Adjust the tab text alignment */
    .bottom-growth-tabs .nav-item.text-center {
        text-align: center !important;
    }
 
    .bottom-growth-tabs .nav-link {
        padding: 10px;
        font-size: 14px;
    }
}
 
    .card {
        transition: border-color 0.3s ease; /* Smooth transition for border color */
    }
 
    .card:hover {
        border: 2px solid #007bff; /* Blue border on hover */
    }
 
 
  .order-fixed-footer {
    background-color: #fff;
    padding: 20px 0;
}
 
.custom-container {
    max-width: 1140px;
    margin: 0 auto;
}
 

 
.totalcost .price-plans {
    font-weight: 600;
    font-size: 18px;
}
 
.dropdown-menu {
    width: 100%;
    padding: 0;
    margin: 0;
}
 
.addtocart-text {
    font-size: 12px;
    color: #6c757d;
}
 
.guaranteed-left svg {
    margin-right: 10px;
}
 
.guaranteed-textbox h4 {
    font-size: 16px;
    font-weight: bold;
}
 
.checkout_b .btn {
    width: 100%;
    padding: 10px;
    font-size: 16px;
}
 
.checkout_b .btn-primary {
    background-color: #007bff;
    border: none;
}
 
.checkout_b .btn-secondary {
    background-color: #6c757d;
    border: none;
}
 
.addcart-bnds {
    width: 100%;
    text-align: center;
}
 
.dropdown-toggle-split .arrowpricebox {
    margin-left: 5px;
}
 
 
 
    .hover-btn:hover {
        opacity: 0.8;
    }
 
    /* Customize hover colors for the buttons */
    .btn-outline-primary.hover-btn:hover {
        background-color: #007bff;
        color: white;
    }
 
    .btn-outline-danger.hover-btn:hover {
        background-color: #dc3545;
        color: white;
    }
 
    .btn-outline-info.hover-btn:hover {
        background-color: #17a2b8;
        color: white;
    }
 
    /* Add border between the two sections */
    .border-end {
        border-right: 1px solid #ddd;
    }
 
    /* Add padding to sections for better spacing */
    .col-lg-6 {
        padding: 20px;
    }
 
    /* Styling for Already Signed In Section */
    .text-center h4 {
        font-weight: 600;
        color: #28a745;
    }
 
    /* Adjust button text size and margins for "Continue Shopping" and "Checkout" */
    .btn-primary {
        font-size: 16px;
        padding: 10px 20px;
        margin: 5px;
    }
 
 
.bottom-growth-tabs .bottom-tab-links.active {
    background-color: #0155AD;
    color: white !important;
}
 
.nav-tabs .nav-link {
    color: #333 !important;
   font-size:15px;
}
 
/* Responsiveness for mobile */
@media (max-width: 768px) {
    /* Make tabs stack vertically on smaller screens */
    .bottom-growth-tabs {
        display: flex;
        flex-direction: column;
    }
   
    .bottom-growth-tabs .nav-item {
        width: 100% !important;
        margin-bottom: 5px;  
    }
 
    /* Adjust the tab text alignment */
    .bottom-growth-tabs .nav-item.text-center {
        text-align: center !important;
    }
 
    .bottom-growth-tabs .nav-link {
        padding: 10px;
        font-size: 14px;
    }
}
.margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  }
 
    .card {
        transition: border-color 0.3s ease;
    }
 
    .card:hover {
        border: 2px solid #007bff;
    }
   
 
  .drop {
    width: 100% !important;
    max-width: 25rem !important;
    padding: 1rem;
    margin: 0;
    margin-left: 0;
    box-sizing: border-box;
  }
 
  .dropdown-menu {
    width: 100% !important;
  }
 
  .order-fixed-footer {
    background-color: #fff;
    padding: 20px 0;
}
 
.custom-container {
    max-width: 1140px;
    margin: 0 auto;
}
 

 
.totalcost .price-plans {
    font-weight: 600;
    font-size: 18px;
}
 
.product-item {
    display: flex;
    flex-direction: column;
    padding: 8px 0;
    border-bottom: 1px solid #ddd;
}
 
.product-item .product-name {
    font-weight: bold;
}
 
.product-item .product-price,
.product-item .product-setup {
    margin-top: 5px;
}
 
.addtocart-text {
    font-size: 12px;
    color: #6c757d;
}
 
.guaranteed-left svg {
    margin-right: 10px;
}
 
.guaranteed-textbox h4 {
    font-size: 16px;
    font-weight: bold;
}
 
.checkout_b .btn {
    width: 100%;
    padding: 10px;
    font-size: 16px;
}
 
.checkout_b .btn-primary {
    background-color: #007bff;
    border: none;
}
 
.checkout_b .btn-secondary {
    background-color: #6c757d;
    border: none;
}
 
.addcart-bnds {
    width: 100%;
    text-align: center;
}
 
@media (max-width: 768px) {
  .drop {
    margin-left: 0 !important;
    padding: 1rem;
  }
 
  .dropdown-menu {
    width: 100% !important;
  }
 
  .totalcost .price-plans {
    font-size: 16px;
  }
 
  .product-item {
    padding: 5px 0;
  }
}
 
    /* Hover effect for all the buttons */
    .hover-btn:hover {
        opacity: 0.8;
    }
 
    /* Customize hover colors for the buttons */
    .btn-outline-primary.hover-btn:hover {
        background-color: #007bff;
        color: white;
    }
 
    .btn-outline-danger.hover-btn:hover {
        background-color: #dc3545;
        color: white;
    }
 
    .btn-outline-info.hover-btn:hover {
        background-color: #17a2b8;
        color: white;
    }
 
    /* Add border between the two sections */
    .border-end {
        border-right: 1px solid #ddd;
    }
 
    /* Add padding to sections for better spacing */
    .col-lg-6 {
        padding: 20px;
    }
 
    /* Styling for Already Signed In Section */
    .text-center h4 {
        font-weight: 600;
        color: #28a745;
    }
 
    /* Adjust button text size and margins for "Continue Shopping" and "Checkout" */
    .btn-primary {
        font-size: 16px;
        padding: 10px 20px;
        margin: 5px;
    }
    .tab-content{
      margin-left:4px;
    }


    .custom-modal {
        max-width: 90%; /* Adjust width for smaller screens */
        margin: 10vh auto;
    }
 
    .modal-content {
        max-height: 80vh; /* Adjust height for smaller screens */
        padding: 15px;
        overflow-y: auto; /* Add scroll if content overflows */
    }
 
    .table {
        font-size: 14px;
    }
 
    .modal-footer {
        border-top: none !important;
    }
 
    /* Responsive adjustments for smaller screens */
    @media (max-width: 768px) {
        .modal-dialog {
            margin: 5vh auto;
        }
 
        .modal-content {
            max-height: 90vh;
        }
 
        .table {
            font-size: 12px; /* Smaller font size for mobile */
        }
 
        .modal-title {
            font-size: 18px; /* Adjust title size */
        }
 
        h6 {
            font-size: 16px; /* Adjust heading size */
        }
    }
 
    @media (max-width: 576px) {
        .modal-dialog {
            margin: 2vh auto;
        }
 
        .modal-content {
            padding: 10px;
        }
 
        .table {
            font-size: 10px; /* Even smaller font size for very small screens */
        }
 
        .modal-title {
            font-size: 16px;
        }
 
        h6 {
            font-size: 14px;
        }
    }


    .button-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1rem;
    }
 
   
    .add-to-cart-btn {
        width: 28%; /* Equal width for both buttons */
    }



   .custom-modal {
       max-width: 45%;
       margin: 10vh auto;
   }
 
   .table {
       font-size: 1rem;
   }
 
   @media (max-width: 992px) {
       .custom-modal {
           max-width: 70%;
       }
       .table {
           font-size: 0.9rem;
       }
   }
 
   @media (max-width: 768px) {
       .custom-modal {
           max-width: 85%;
       }
       .table {
           font-size: 0.85rem;
       }
   }
 
   @media (max-width: 576px) {
       .custom-modal {
           max-width: 95%;
       }
       .table {
           font-size: 0.8rem;
       }
   }
   .big-radio {
        width: 20px;
        height: 20px;
        margin-top: -1rem;
    }
    .card:has(input[type="radio"]:checked) {   
        border: 2px solid hsl(211, 84.10%, 49.20%) !important; }

    .summary-plans {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}
 
 
 
.price-plans {
    font-size: 14px;
    font-weight: 100 !important;
}
 
.totalcost .price-plans {
    font-weight: 100 !important;
    font-size: 18px;
}
.table-responsive {
    overflow-x: hidden;
}
#membershipType, .pricehide, .subtotalhide, .totalPricehide,.prime1 {
    text-align: right;
    padding-right: 20px; /* Isko aur badhane se aur right shift hoga */
}
.row .axis {
    text-align: left;  /* ya center, right jo tujhe chahiye */
 
}
.table-responsive .row {
    border-bottom: 1px solid #ccc; /* Light grey line */
    padding: 10px 0; /* Thoda gap dene ke liye */
}
.accordion-button {
    background-color: transparent !important;
    border: none !important;
    box-shadow: none !important;
    color: black !important; /* Jo color chahiye wo rakh sakta hai */
}
 
.accordion-button:not(.collapsed) {
    background-color: transparent !important;
    color: black !important;
}
 
.accordion-item {
    border: none !important;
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
 
 
 
<section class="business-growth pb-5 pt-2 mb-3 bg-white">
        <div class="container">
            <div class="bottom-business-growth mt-4">
                <ul class="nav nav-tabs w-100 d-flex justify-content-between bottom-growth-tabs" id="myTab" role="tablist"style="background: #D8EBFF !important; border-radius: 2rem !important;">
                    <li class="nav-item text-center  " role="presentation" style="width:20%; background: #D8EBFF !important; border-radius: 2rem !important;">
                       
                        <a class="nav-link bottom-tab-links active" id="home-tab" data-bs-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true" style="border-radius: 2rem !important;"><span><i class="fa-regular fa-message"></i></span>&nbsp; Order Configuration </a>

                    </li>
                    <li class="nav-item text-center " role="presentation"  style="width:20%;  background: #D8EBFF !important; border-radius: 2rem !important;">
                    <?php $user = $this->session->userdata('Customer_email');
                            if ($user) { ?>
                                <a class="nav-link bottom-tab-links" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false" style="border-radius: 2rem !important;"><span><i class="fa-solid fa-cart-shopping"></i></span> Sign Up / Sign In</a>
                            <?php } else{ ?>
                                <a class="nav-link bottom-tab-links" id="profile-tab" data-bs-toggle="tab" href="#profile" role="tab" aria-controls="profile" aria-selected="false"style="border-radius: 2rem !important;"><span><i class="fa-regular fa-user"></i></span> Sign Up / Sign In</a>
                            <?php } ?>

                        
                    </li>
                    <li class="nav-item text-center " role="presentation"  style="width:20%;  background: #D8EBFF !important;border-radius: 2rem !important;">
                        <a class="nav-link bottom-tab-links" id="contact-tab" data-bs-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false" style="border-radius: 2rem !important;"><span><i class="fa-solid fa-cart-shopping"></i></span> Review cart /Checkout</a>
                    </li>
                </ul>
               
               
               
                <div class="tab-content" id="myTabContent" style="padding: 2rem; background: white; box-shadow: rgba(17, 17, 26, 0.1) 0px 8px 24px, rgba(17, 17, 26, 0.1) 0px 16px 56px, rgba(17, 17, 26, 0.1) 0px 24px 80px; margin-top: 1rem; margin-left: 1px;">
                    <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                      <div class="container d-flex flex-column mt-2 gap-3">
                         <h3>Complete Your Order</h3>
                          <div class="container">
                            <div class="row">
                              <div class="col-lg-6">
                                <h6>Selected Plan:ZNet Prime - <?= $membershipID['title']; ?></h6>
                              </div>
                              <div class="col-lg-6">
                                <div class="border-start border-black ">  
                                  <h6 class="mx-3"> Quantity: <?= $membershipID['quantity']; ?></h6>
                                </div>
                              </div>
                            </div>
                              <h5>Choose a Period</h5>
                          </div>
                   
                     <?php 
                    //  $cart = $this->session->userdata('cart_data') ?: array(); 
                    //  echo "<pre>";
                    //  print_r($cart);die;
                     ?>
   
                        <div class="container mt-4">
                            <div class="row ">
 
                             <?php if ($Allmembership) {
                                  foreach($Allmembership as $AllmembershipPrimes): ?>
                                  <div class="col-md-3 mb-3">
                                      <div class="card shadow-sm border-2 border-transparent rounded-3" style="height:16.3rem; box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px!important;">
                                                <label for="memberprice" class="card-body">
                                                <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                                <?php 
                                                if ($membershipID) { 
                                                    $singleID = $membershipID['id'];
                                                    $multipleID = $AllmembershipPrimes['id']; 
                                                ?>
                                                   <input type="radio" 
                                                    id="memberprice" 
                                                    value="<?= $AllmembershipPrimes['price']; ?>:<?= $AllmembershipPrimes['total_prices']; ?>:<?= $AllmembershipPrimes['planetype']; ?>:<?= $AllmembershipPrimes['discountprice']; ?>:<?= $AllmembershipPrimes['quantity'];?>:<?= $AllmembershipPrimes['id'];?>" 
                                                    name="memberprice" 
                                                    onclick="show_prices(this.value, 'INR');" 
                                                    <?= ($singleID === $multipleID) ? 'checked' : ''; ?> class="big-radio">

                                                <?php } ?>
                                                    <p>Quantity: <?= $AllmembershipPrimes['quantity']; ?></p>
                                                </div>
 
                                              <div class="d-flex flex-column align-items-center text-center">
                                                  <div class="chosebox-onemonth mb-2 fs-4"> <?=$AllmembershipPrimes['planetype']; ?> </div>
                                                  <div class="period-box mb-2  text-black p-auto" style="background:#e6f2ff; font-size:13px;width: 6rem; border-radius: 1rem;">Save <?=$AllmembershipPrimes['discountprice']; ?>%</div>
                                                  <div class="period-strickp text-decoration-line-through fw-bold fs-6">INR <?=$AllmembershipPrimes['price']; ?></div>
                                     
                                                  <div class="period-main-price">
                                                    INR <span style="font-size:20px; font-weight: 800px;"><?=$AllmembershipPrimes['total_prices']; ?> </span> /<?=$AllmembershipPrimes['planetype']; ?>
                                                  </div>
 
                                                  <?php $one_year = strtotime("365 Day");
                                                    $currentDate = date('d-m-Y',$one_year);
                                                  ?>
                                                  <div class="plan-renewtext-out mt-2 " style="font-size: 13px;">
                                                      Plan renews at INR <?=$AllmembershipPrimes['total_prices']; ?> for <?=$AllmembershipPrimes['planetype']; ?>.<br> on <?= $currentDate; ?>
                                                  </div>
                                              </div>
                                          </label>
                                      </div>
                                  </div>
                                  <?php endforeach; ?>
                              <?php }?>

                              

                           
                          </div>
                        </div>
                      </div>
                    </div>
 
 
 
 
                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="container d-flex flex-column mt-3">
                          <div class="row microsoft-ai">
                              <!-- New User Section -->
                              <div class="col-lg-6 border-end pe-4">
                                  <h3>New User?</h3>
                                  <p>Create an account in less than 60 seconds.</p>
                                  <div class="d-grid gap-2 col-10 mx-auto">
                                      <a href="#" class="btn btn-outline-primary hover-btn" role="button" data-bs-toggle="button" aria-pressed="true">
                                          <i class="fa-regular fa-envelope me-2"></i>Continue with Email
                                      </a>
                                      <a href="#" class="btn btn-outline-danger hover-btn" role="button" data-bs-toggle="button" aria-pressed="true">
                                          <i class="fa-brands fa-google me-2"></i>Continue with Google
                                      </a>
                                      <a href="#" class="btn btn-outline-primary hover-btn" role="button" data-bs-toggle="button" aria-pressed="true">
                                          <i class="fa-brands fa-facebook me-2"></i>Continue with Facebook
                                      </a>
                                      <a href="#" class="btn btn-outline-info hover-btn" role="button" data-bs-toggle="button" aria-pressed="true">
                                          <i class="fa-brands fa-linkedin-in me-2"></i>Continue with LinkedIn
                                      </a>
                                  </div>
                                  <p class="text-center mt-3">By creating an account, you agree to our Privacy Policy and Terms and Conditions.</p>
                              </div>
                           
                              <!-- Sign In Section -->


                           
                                <div class="col-lg-6">
                                    <h3>Sign In</h3>
                                    <form action="#" id="loginformdata" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">User ID *</label>
                                        <input type="text" class="form-control" id="email" name="email" placeholder=" Valid Email">
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label">Password *</label>
                                        <input type="password" class="form-control" id="password" name="password" placeholder="Valid Password">
                                    </div>
                                    <div class="d-grid mt-3">
                                       
                                        <button type="submit" id="loginmembership" class="btn btn-warning" style="font-weight:600;" onclick="openSignInTabbilling()"> Login </button>
                                    </div>
                                    </form>  
                                    <p class="text-center mt-2">
                                        <a href="#" style="text-decoration: none;">Need to find Username or Password?</a>
                                    </p>
                                    <div class="border-top mt-3">
                                        <h6 class="text-center mt-3">Sign In Using</h6>
                                    </div>
                                    <div class="d-flex justify-content-center mt-2">
                                        <a href="#" class="btn btn-outline-primary me-2 hover-btn"><i class="fa-brands fa-facebook"></i></a>
                                        <a href="#" class="btn btn-outline-danger me-2 hover-btn"><i class="fa-brands fa-google"></i></a>
                                        <a href="#" class="btn btn-outline-info me-2 hover-btn"><i class="fa-brands fa-linkedin-in"></i></a>
                                    </div>
                                </div>
                             


                          </div>
                 
                          <!-- Already Signed In Section -->
                          <div class="text-center mt-5">
                              <h4 class="text-center p-3"><span><i class="fa-regular fa-circle-check"></i></span> You're already signed in</h4>
                              <div class="d-grid gap-2 d-md-block text-center mb-5">
                                  <button class="btn btn-primary" type="button">Continue Shopping</button>
                                  <button class="btn btn-primary" type="button">Checkout</button>
                              </div>
                          </div>
                      </div>
                    </div>
 
   
   
                    <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                        <div class="container d-flex flex-column mt-2 gap-3">
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                                Billing Details
                                </button>
                                </h2>
                                <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">
                                    <div class="container mt-5">
                                    <h3 class="mb-3">Billing Details</h3>
                                    <form>
                                        <div class="mb-3">
                                            <label class="form-label">Account Type</label><br>
                                            <input type="radio" name="accountType" checked> Personal Account
                                            <input type="radio" name="accountType"> Business Account
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">GSTIN ID</label>
                                                <input type="text" class="form-control" placeholder="Enter GSTIN ID">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Company Name *</label>
                                                <input type="text" class="form-control" placeholder="Enter Company Name">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Address *</label>
                                                <input type="text" class="form-control" placeholder="Enter Address">
                                            </div>
                                        </div>
                                        <div class="row">
                                        
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Select Country *</label>
                                                <select class="form-select">
                                                    <option>India</option>
                                                </select>
                                            </div>
                                    
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Select State *</label>
                                                <select class="form-select">
                                                    <option>Select State</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">City *</label>
                                                <input type="text" class="form-control" placeholder="Enter City">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Select Currency *</label>
                                                <select class="form-select">
                                                    <option>INR</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Zipcode *</label>
                                                <input type="text" class="form-control" placeholder="Enter Zipcode">
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end">
                                            <button type="reset" class="btn btn-secondary me-2">Reset</button>
                                            <button type="submit" class="btn btn-primary">Submit</button>
                                        </div>
                                    </form>
                            
                                </div>      
                                </div>
                                </div>
                            </div>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                                    Review Order Details
                                </button>
                                </h2>
                                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the second item's accordion body. Let's imagine this being filled with some actual content.</div>
                                </div>
                            </div>
                            
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                                Payment Summary
                                </button>
                                </h2>
                                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                <div class="accordion-body">Placeholder content for this accordion, which is intended to demonstrate the <code>.accordion-flush</code> class. This is the third item's accordion body. Nothing more exciting happening here in terms of content, but just filling up the space to make it look, at least at first glance, a bit more representative of how this would look in a real-world application.</div>
                                </div>
                            </div>
                        </div>      
                         
                         
                        </div>
                           
                    </div>
 
 
                </div>
 
 
                <div class="tab-content" style="padding: 2rem; background: white; box-shadow: rgba(17, 17, 26, 0.1) 0px 8px 24px, rgba(17, 17, 26, 0.1) 0px 16px 56px, rgba(17, 17, 26, 0.1) 0px 24px 80px; margin-top: 1rem; margin-left: 1px;">
                    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="home-tab">
                      <div class="container d-flex flex-column mt-2 gap-3">
                         <h3>Satisfaction Guaranteed</h3>
                            <div class="container">

                               
                                <form action = "" id="membershipdata" enctype="multipart/form-data">
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <h6>If you're not completely happy with your purchase, contact our AllegientLive Expert's Team, 24/7/365, and we'll make it right.</h6>
        
                                            <h5>Taxes:</h5>
                                            <div class="border-start border-black ">  
                                            <h6 class="mx-3">  Applicable Taxes shall be calculated and added during checkout.</h6>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                                <div class="box">
                                                    <div class="summary-plans">
                                                        <div class="plan-summry">Subtotal:</div>
                                                        <div class ="price-plans mainprice">
                                                            <div class="price-plans mainprice total_hidden1 "> <?= $membershipID['price']; ?>/<?= $membershipID['planetype']; ?> </div>
                                                            <span id="M_prices"></span>  <span id="M_Planetype"></span></div>
                                                            <input type="hidden" name ="m_prices" id ="m_prices" value ="<?= $membershipID['price']; ?>" />
                                                    </div>
 
                                                   
                           
                                                    <!-- Setup Fees -->
                                                    <div class="summary-plans">
                                                        <div class="plan-summry">Discount :</div>
                                                        <div class ="price-plans mainprice">
                                                            <div class="price-plans setupprice total_hidden2">INR <?= $membershipID['discountprice']; ?> </div>
                                                            <span id ="M_discountprice"> </span>
                                                            <input type="hidden" name ="m_discountprice" id ="m_discountprice" value ="<?= $membershipID['discountprice']; ?>" />
                                                        </div>
                                                    </div>
                           
                                                    <!-- Total Price Section with Dropdown Button and Scrollable List -->
                                                    <div class="summary-plans totalcost">
                                                        <div class="plan-summry">Total Price :</div>
   
                                                        <div class ="price-plans mainprice">
                                                            <div class="price-plans setupprice total_hidden3" >INR <?=$membershipID['total_prices']; ?> </div>
                                                            <span id="M_total_prices"></span>
                                                            <input type="hidden" name ="m_total_prices" id ="m_total_prices" value ="<?= $membershipID['total_prices']; ?>">
                                                         </div>
 
                                                        <input type="hidden" name ="m_planetype" id ="m_planetype" value ="<?= $membershipID['planetype']; ?>">
                                                        <input type="hidden" name ="m_quantity" id ="m_quantity" value ="<?= $membershipID['quantity']; ?>">
                                                        <input type="hidden" name ="m_id" id ="m_id" value ="<?= $membershipID['id']; ?>">
                                                   
                                                   
                                                    </div>
                                                </div>
                                        </div>
   
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <!-- View Details Button -->
                                                <button type="button" class="btn  add-to-cart-btn" data-bs-toggle="modal" data-bs-target="#membershipModal" style="border-radius: 2rem;background-color:#151618 ; color:white; padding: 0.5rem;border-color:yellow; box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                                                    View Details
                                                </button>
                                            </div>
                                            <div class="col-lg-6">
                                          <div class="d-flex justify-content-end">
                                          <?php $user = $this->session->userdata('Customer_email');
                                                    if ($user) { ?>
                                                        <button class="btn add-to-cart-btn" id="addcartData" style="border-radius:2rem; background-color:#151618; color:white;padding: 0.5rem; border-color:yellow; box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;"><span> Add To Cart</button>
                                                    <?php } else{ ?>
                                                        <button type="button" class="btn add-to-cart-btn" style="border-radius:2rem; background-color:#151618; color:white;padding: 0.5rem; border-color:yellow; box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;" onclick="openSignInTab()"> Add to Cart</button>
                                                <?php  } ?>
                                          </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                            </div>
                                        <!-- Modal  -->
                                        <div class="modal fade" id="membershipModal" tabindex="-1" aria-labelledby="membershipModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg custom-modal">  
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="membershipModalLabel">Membership Details</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="membership-details text-center">
                                                            <h5 class="mb-3"><strong>Prime - Allegient Prime Membership</strong></h5>

                                                            <!-- Responsive Table -->
                                                            <div class="table-responsive">
                                                                <div class="row">
                                                                    <div class="col-6 axis"><strong>Membership Type</strong></div>
                                                                    <div class="col-6" id="membershipType">Allegient Prime</div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6 axis"><strong>Price</strong></div>
                                                                    <div class="col-6 pricehide"> <?= number_format($membershipID['price'], 2); ?></div>
                                                                    <div class="col-6 prime1"> <span id="view_price"> </span></div>
                                                                    
                                                                </div>
                                                                <!-- <div class="row">
                                                                    <div class="col-6"><strong>Setup Fees</strong></div>
                                                                    <div class="col-6" id="setupFees"> 0.00</div>
                                                                </div> -->
                                                                <div class="row">
                                                                    <div class="col-6 axis"><strong>Subtotal</strong></div>
                                                                    <div class="col-6 subtotalhide"> <?= number_format($membershipID['price'], 2); ?></div>
                                                                    <div class="col-6 prime1"> <span id="view_subtotal"> </span></div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6 axis"><strong>Total</strong></div>
                                                                    <div class="col-6 totalPricehide"> <?= number_format($membershipID['total_prices'], 2); ?></div>
                                                                    <div class="col-6 prime1"> <span id="view_totalPrice"> </span></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                         
                          </div>
 
       
                       
                     
                      </div>
                    </div>
 
 
                </div>
 
               
            </div>
 
        </div>                                          
    </section>
 
 
 
 

<section class="pt-5 pb-5 mt-3 position-relative" style="background-image: radial-gradient(circle, #264f81, #100b0b);">
  <div class="container-fluid ">
    <div class="row justify-content-center align-items-center position-relative z-index-1">
      <div class="col-12 col-md-10">
        <div class="row justify-content-center align-items-center py-4">
          <!-- Text Section -->
          <div class="col-lg-8 col-md-7">
            <h2 class="font-weight-bold text-white text-left">Shield Your Data, Supercharge Your Business</h2>
            <p class="font-size-15 text-white text-left pt-3 d-none d-lg-block">
              Enhance your data security with inDefend Advanced. Explore our plans and shield your business.
            </p>
          </div>
          <!-- Contact Button Section -->
          <div class="col-lg-4 col-md-5 text-center ">
            <a href="<?php echo base_url('contact')?>" class="btn btn-light" data-bs-toggle="modal" data-bs-target="#callBackModal">Contact Us</a>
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
 
<!-- Start link for ajax -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>


<script>
    function openSignInTab() {
        var signInTab = document.getElementById('profile-tab');
        var signInContent = document.getElementById('profile');
       
        if (signInTab && signInContent) {
            signInTab.click();
        }
    } 

    function openSignInTabbilling() {
        var signInTaba = document.getElementById('contact-tab');
        var signInContenta = document.getElementById('contact');
       
        if (signInTaba && signInContenta) {
            signInTaba.click();
        }
    } 
</script>
 
<script>
   $(document).ready(function () {
    $("#loginmembership").click(function(e) {
                  e.preventDefault(); 
                  var formdata = new FormData($("#loginformdata")[0]); 
                  $.ajax({
                      url: '<?= base_url('Ui_Controller/save_login'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {

                        $('.text-danger').html('');
                        if (response.status === 'error') {
                           
                            $.each(response.errors, function(key, value) {
                                // alert('test');
                                $('#' + key + '_errorslogin').html(value);
                            });
                        } else if (response.status === 'success') {
                            $('#loginformdata')[0].reset();
                            $('#exampleModalLogin').modal('hide');
                            toastr.success('User Login Successfully');
                            location.reload();
                            // openSignInTab();
                            // redirect('admin');
                          
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
    });

    $("#addcartData").on("click", function (e) {
        e.preventDefault();
        var formdata = new FormData($("#membershipdata")[0]);
        // alert(formdata);
        $.ajax({
            url: '<?= base_url('Ui_Controller/save_membership_Cart'); ?>',
            method: 'POST',
            contentType: false,
            processData: false,
            dataType: 'json',
            data: formdata,
            success: function (resp) {
                // alert(resp);
                if (resp.success === true) {
                    $("#membershipdata")[0].reset();
                    toastr.success('Cart Add successfully');
                } else {
                    toastr.success('Cart Add Failed');
                    toastr.error(resp.message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
                toastr.error('An error occurred: ' + textStatus);
            }
        });
    });
 
 
});
 
 
function show_prices(value, currency) {
    let values = value.split(':');
    
    let prices = values[0];    
    let total_prices = values[1]; 
    let planetype = values[2];  
    let discountprice = values[3];  
    let quantity = values[4];  
    let id = values[5];  


        // alert(value);
        document.getElementsByClassName('total_hidden1')[0].style.display = 'none';
        document.getElementsByClassName('total_hidden2')[0].style.display = 'none';
        document.getElementsByClassName('total_hidden3')[0].style.display = 'none';

        document.getElementsByClassName('pricehide')[0].style.display = 'none';
        document.getElementsByClassName('subtotalhide')[0].style.display = 'none';
        document.getElementsByClassName('totalPricehide')[0].style.display = 'none';

        $('#M_prices').html(`${prices}`);
        $('#M_total_prices').html(`${total_prices}`);
        $('#M_discountprice').html(`${discountprice}`);
        $('#M_Planetype').html(`${planetype}`);


        $('#view_price').html(`${prices}`);
        $('#view_subtotal').html(`${total_prices}`);
        $('#view_totalPrice').html(`${total_prices}`);



        $('#m_prices').val(prices);
        $('#m_total_prices').val(total_prices);
        $('#m_planetype').val(planetype);
        $('#m_discountprice').val(discountprice);
        $('#m_quantity').val(quantity);
        $('#m_id').val(id);

        
        

}
 
 
</script>