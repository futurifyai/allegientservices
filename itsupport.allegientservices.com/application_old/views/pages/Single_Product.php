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
     @media (max-width: 575px) {
        .auto-margin{
            margin-left: auto;
             margin-right: auto;
        }
    }
                              
 


.image-overlay {
    opacity: 1;
    display: block;
    width: 100%;
    transition: .5s ease;
    backface-visibility: hidden;
  }
 
  .middle {
    transition: .5s ease;
    opacity: 0;
    position: absolute;
    top: 35%;
    left: 50%;
    transform: translate(-50%, -50%);
    -ms-transform: translate(-50%, -50%);
    text-align: center;
  }
 
  .overlay:hover .image-overlay {
    opacity: 0.3;
  }
 
  .overlay:hover .middle {
    opacity: 1;
  }



  /* Custom class for the image container */
  .image-container {
    position: relative;
    width: 100%;
    overflow: hidden; /* Ensures the overlay doesn't spill out */
  }
 
  /* Image styling */
  .image-element {
    width: 100%;
    height: 100%; /* Ensures the image takes up the full height of the container */
    display: block; /* Ensures the image takes full width */
    transition: opacity 0.3s ease;
  }
 
  /* Custom overlay effect */
  .focus-overlay {
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0%;
    height: 0%;
    background-color: rgba(255, 255, 255, 0.25); /* White with 25% opacity */
    opacity: 0;
    transform: translate(-50%, -50%); /* Centers the overlay */
    transition: width 0.5s ease, height 0.5s ease, opacity 0.5s ease;
  }
 
  /* On hover, expand the overlay */
  .image-container:hover .focus-overlay {
    width: 100%;
    height: 100%;
    opacity: 1;
  }
 
  /* Optional: Image fade effect on hover */
  .image-container:hover .image-element {
    opacity: 0.9995; /* Slightly fade out the image */
  }
    /* Custom style for list items with dots */
.list-group-item {
    position: relative; /* To position the dot */
    padding-left: 25px; /* Space to make room for the dot */
    list-style-type: none; /* Remove default bullets */
}
 
.shop_attributes{
    border: 0;
    border-top: 1px dotted rgba(0, 0, 0, .1);
    margin-bottom: 1.618em;
    width: 100%;
}
 
th {
    width: 150px;
    font-weight: 700;
    padding: 8px;
    border-top: 0;
    border-bottom: 1px dotted rgba(0, 0, 0, .1);
    margin: 0;
    line-height: 1.5;
}
 
th{
    max-width: 100%;
    padding: .857em .587em;
}
 
.req-list {
    margin: 6px 0 20px;
    padding-bottom: 0 !important;
}

 
 .h-200px {
    height: 400px !important;
    object-fit: cover; /* Ensures image fills the space without distortion */
 }
 

.star-rating .fa {
    color: #ccc; /* Default color (gray) for unselected stars */
    font-size: 16px;
    cursor: pointer;
    }
    .star-rating .fa.checked {
    color: #ffcc00; 
     }
</style>
  <!--Start  Helping Form for Message -->


                      <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h1 class="modal-title fs-3" id="exampleModalLabel">We're Here To Help!</h1>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Modal Form -->
                                <form class="pt-0" id="queryForm" enctype="multipart/form-data">
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="email" name="email" placeholder="Email">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Mobile Number">
                                    </div>
                                    <div class="mb-3">
                                        <input type="text" class="form-control" id="subject" name="subject" placeholder="Subject">
                                    </div>
                                    <div class="mb-3">
                                        <textarea class="form-control" id="message" name="message" placeholder="Your message"></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" id="addbtn" class="btn btn-primary">Send message</button>
                                    </div>
                                </form>



                            </div>
                   
                          </div>
                        </div>
                      </div>


<!--End  Helping Form for Messages -->


  <section class="product mt-8">
    <div class="container">

    <div class="col-lg-3  w-100 d-flex flex-column gap-2">
                <nav class="navbar  w-100 mt-3 mb-3" style="background: #f3f3f3;">
                    <div class="container-fluid">
                        <span class="opacity-75">
                            <a class="navbar-brand m-0" href="<?= base_url('');?>" style="font-size: .92em;color: #777;">Home/</a>
                            <a class="navbar-brand m-0" href="<?= base_url('')?>" style="font-size: .92rem;color: #777;">Shop/</a>
                            <a class="navbar-brand m-0" href="#" style="font-size: .92rem;color: #777;">Product Details</a>  
                        </span>
                    </div>
                </nav>
            </div>
        
      <?php 
      // echo "<pre>";
      // print_r($variant_product);?>
        <div class="row ">
            <div class="col-lg-7 d-flex justify-content-center">
                <div class="top-product-large-img mt-2">
                    <img src="<?php echo base_url('uploads/' . $variant_product['product_image']); ?>" alt="image" class="w-100 h-200px p-3 bg-white" id="large-image" style="box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;"
                     title="<?= htmlspecialchars($variant_product['Single_variants']['product_name']); ?>">
                </div>
              
            </div>
      
            <div class="col-lg-5">
                <div class="card border-0">
                    <div class="card-body">
                        <h3 class="card-title fs-4"><?= $variant_product['Single_variants']['product_name']; ?></h3>
                        <del style="color:#2EA3F2;">₹<?= number_format($variant_product['Single_variants']['productprice'], 2, '.', ','); ?></del>
                        <p style="color: #2EA3F2;">
                            From: <span class="text-black">₹<?= number_format($variant_product['Single_variants']['total_price'], 2, '.', ','); ?></span> 
                            for <?= $variant_product['Single_variants']['pricetype']; ?>
                        </p>

                        <h6 class="card-title fs-4" id ="variant-title"><?= $variant_product['Single_variants']['price_title']; ?></h6>
                        <button type="button" class="btn rounded-3 text-white" data-bs-toggle="modal" data-bs-target="#exampleModal" style="background-color: #15314e;">Talk with an expert</button>
                        <span class="fw-semibold fs-6 ps-3">Looking for Multiple Licenses or Free Trial?</span>
                        <!-- <p class="card-text mt-2"><?= $variant_product['Single_variants']['price_desc']; ?></p> -->
                        <p class="card-text mt-2" id="variant-desc"><?= $variant_product['Single_variants']['price_desc']; ?></p>

                        <div class="d-flex mb-3">
                            <div class="me-auto p-2">Subscription Plan</div>
                            <div>
                                <select class="form-select" id="subscription-plan" name="subscription-plan">
                                    <?php foreach ($variant_product['All_variantData'] as $variant) { ?>
                                        <option value="<?= $variant['pricetype']; ?>" 
                                            data-price="<?= $variant['total_price']; ?>" 
                                            data-productprice="<?= $variant['productprice']; ?>" 
                                            data-title="<?= htmlspecialchars($variant['price_title']); ?>"
                                            data-desc="<?= htmlspecialchars($variant['price_desc']); ?>"
                                            data-product_id="<?= htmlspecialchars($variant['product_id']); ?>"
                                            data-variant_id="<?= htmlspecialchars($variant['id']); ?>"
                                            <?= ($variant_product['Single_variants']['pricetype'] == $variant['pricetype']) ? 'selected' : ''; ?>>
                                            <?= $variant['pricetype']; ?> - ₹<?= number_format($variant['total_price'], 2); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <!-- Dynamic Content -->
                        <p id="dynamic-content" class="card-text mt-1 mb-0" style="color:#2EA3F2;">
                            <del style="color:#2EA3F2;">₹<?= number_format($variant_product['Single_variants']['productprice'], 2, '.', ','); ?></del>
                            <strong class="text-black">₹<?= number_format($variant_product['Single_variants']['total_price'], 2, '.', ','); ?></strong> 
                            for <?= $variant_product['Single_variants']['pricetype']; ?>

                          <input type="hidden" name ="product_price" id ="product_price" value ="<?= $variant_product['Single_variants']['productprice']; ?>">
                          <input type="hidden" name ="total_price" id ="total_price" value ="<?=$variant_product['Single_variants']['total_price']; ?>">
                          <input type="hidden" name ="product_ID" id ="product_ID" value ="<?=$variant_product['Single_variants']['product_id']; ?>">
                          <input type="hidden" name ="variant_ID" id ="variant_ID" value ="<?=$variant_product['Single_variants']['id']; ?>">

                            <!-- <p class="card-text mt-2" id="variant-desc"><?= $variant_product['Single_variants']['price_desc']; ?></p> -->
                        </p>


                        <!-- Buttons -->
                        <div class="btnns-buy w-100 d-flex mt-2 gap-2">
                            <div class="d-flex border rounded-3 overflow-hidden shadow-sm p-0 m-0" style="background-color: #163e69;">
                                <!--<button class="btn p-2 border-0 fw-semibold text-white" onclick="decrementQuantity()" style="background-color: #163e69;">-</button>-->
                                <input type="text" class="form-control p-2 mx-2 border-0 text-white fw-semibold" id="quantity" value="1" style="width: 60px; text-align: center; background-color: #163e69;" readonly>
                                <!--<button class="btn p-2 border-0 fw-semibold text-white" onclick="incrementQuantity()" style="background-color: #163e69;">+</button>-->
                            </div>


                            <!-- <button type="button" class="btn text-white w-50" style="background-color: #15314e;" onclick="addToCart()">Add to cart</button> -->
                            <button id="add_to_cart" type="button" class="btn text-white w-50" style="background-color: #15314e;">Add to cart</button>


                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- tabs product -->
<section class="tabs-product">
    <div class="container mt-5 bg-white" style="border: 1px solid #f6eaea;">
        <ul class="nav nav-pills  mb-3 d-flex  mt-2"  id="v-pills-tab" role="tablist" aria-orientation="vertical">
            <!-- Description Tab -->
            <li class="nav-item" role="presentation">
                <a class="nav-link active custom-tab" id="v-pills-description-tab" data-bs-toggle="pill" href="#v-pills-description" role="tab" aria-controls="v-pills-description" aria-selected="true">
                    Description 
                </a>
            </li>
            <!-- Review Tab -->
            <li class="nav-item" role="presentation">
                <a class="nav-link custom-tab" id="v-pills-review-tab" data-bs-toggle="pill" href="#v-pills-review" role="tab" aria-controls="v-pills-review" aria-selected="false">
                  Additional information
                </a>
            </li>
            <!-- Shipping & Returns Tab -->
            <li class="nav-item" role="presentation">
                <a class="nav-link custom-tab" id="v-pills-shipping-tab" data-bs-toggle="pill" href="#v-pills-shipping" role="tab" aria-controls="v-pills-shipping" aria-selected="false">
                  System Requirements
                </a>
            </li>
            <!-- Custom Tab 1 -->
            <li class="nav-item" role="presentation">
                <a class="nav-link custom-tab" id="v-pills-custom-tab1" data-bs-toggle="pill" href="#v-pills-custom" role="tab" aria-controls="v-pills-custom" aria-selected="false">
                  Reviews (<?= $reviewCount; ?>)
                </a>
            </li>
        </ul>
       
        <!-- Tab Content -->
        <div class="tab-content" id="v-pills-tabContent">
            <!-- Description Tab Content -->
            <div class="tab-pane fade show active" id="v-pills-description" role="tabpanel" aria-labelledby="v-pills-description-tab">
                        <h4><span style="color: #007ac3;"> <?= $variant_product['Single_variants']['price_title']; ?> </span></h4>
                        <p> <?= $variant_product['Single_variants']['price_desc']; ?></p>
                       
 
            </div>


            <!-- Review Tab Content -->
            <div class="tab-pane fade" id="v-pills-review" role="tabpanel" aria-labelledby="v-pills-review-tab">
              <div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--additional_information panel entry-content wc-tab" id="tab-additional_information" role="tabpanel" aria-labelledby="tab-title-additional_information" style="">
                
                  <table class="shop_attributes">
                              <tbody>
                                  <tr>
                                      <!-- <th>Subscription Plan</th> -->
                                      <td><p> <?= $variant_product['Single_variants']['additional_info']; ?></p></td>
                                  </tr>
                          </tbody>
                  </table>
              </div>
            </div>


            <!-- Shipping & Returns Tab Content -->
            <div class="tab-pane fade" id="v-pills-shipping" role="tabpanel" aria-labelledby="v-pills-shipping-tab">
               
                <div class="row" style="color: #494d56;">
                   
                        <ul class="req-list">
                          <li style="list-style-type: none;">
                            <ul class="req-list">
                            <li> <?= $variant_product['Single_variants']['system_req']; ?></li>
                            
                            </ul>
                          </li>
                        </ul>

                       
                    </ul>
                </div>
            </div>
            <!-- Custom Tab1 Content -->

            <div class="tab-pane fade" id="v-pills-custom" role="tabpanel" aria-labelledby="v-pills-custom-tab1">
                <!-- <h5>Custom Tab1 Content</h5> -->
                <!-- <p><?= $single_product[0]['reviews']; ?></p> -->


                  <div class="container mt-5">
                    <!-- <h2> Review (<?= $reviewCount; ?>)</h2> -->
                    
                      <!-- Section to display the review after form submission -->
                      <?php if (isset($review) && !empty($review)): ?>
                          <div class="row">
                              <?php foreach ($review as $reviews): ?>
                                  <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                      <div id="review-display"
                                          style="padding:1rem; min-height:260px; box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;"
                                          class="bg-light d-flex flex-column">
                                          <?php
                                              $stars = '';
                                              for ($i = 0; $i < $reviews['rating']; $i++) {
                                                  $stars .= '<i class="fa fa-star checked"></i>';
                                              }
                                          ?>
 
                                          <p> <span class="text-warning"><?= $stars; ?></span></p>
                                          <p> <span> <strong><?= $reviews['name']; ?></strong>  <?= date('F Y', strtotime($reviews['created_at'])); ?></span></p>
                                          <p> <span><?= $reviews['review']; ?></span></p>
 
                                          <!-- <p><strong>Email:</strong> <span id="review-email"><?= $reviews['email']; ?></span></p> -->
                                      </div>
                                  </div>
                              <?php endforeach; ?>
                          </div>
                      <?php endif; ?>
                      <!-- Review Form -->
                      <form id="review-form" action="#" method="POST" class="bg-light p-4 mb-4" style="max-width: 35rem; margin: auto; margin-top: 1rem;    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                        <div class="form-group">
                            <label for="rating">Your Rating <span class="text-danger">*</span></label>
                          <div class="star-rating" id="star-rating">
                            <i class="fa fa-star" data-value="1"></i>
                            <i class="fa fa-star" data-value="2"></i>
                            <i class="fa fa-star" data-value="3"></i>
                            <i class="fa fa-star" data-value="4"></i>
                            <i class="fa fa-star" data-value="5"></i>
                          </div>
                          <input type="hidden" id="rating" name="rating" required>
                        </div>
                     
                          <div class="form-group">
                            <label for="review">Your Review <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="review" name="review" rows="2" required></textarea>
                          </div>
 
                          <div class="form-group row mt-2 mb-2">
                            <div class="col-md-6">
                              <label for="name">Name *</label>
                              <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="col-md-6">
                            <label for="email">Email *</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                           </div>
                          </div>
                           
                         
                          <input type="hidden" class="form-control" id="product_id" name="product_id" value = "<?= $variant_product['Single_variants']['product_id']; ?>">
                          <input type="hidden" class="form-control" id="product_name" name="product_name" value = "<?= $variant_product['Single_variants']['product_name']; ?>">
                     
                            <button type="submit" class="btn btn-warning fw-semibold  mt-2 mb-4">Add Review</button>
                      </form>

                  </div>
                  

            </div>
        </div>
    </div>
</section>


  
     
<!-- cards trending product -->
 <section class="mt-5">
  <div class="container p-0">
  <div class="trending-cards row ">
    <div class="col-lg-12 ">


      <!-- top left -->
      <div class="top-left-trending-cards  d-flex justify-content-between bg-black">
        <!-- trending product -->
        <div class="trending-product-text mx-auto ">
          <p class="fs-6 fw-semibold pt-2 ps-2" style ="color:#fff;">Related Product</p>
        </div>
      </div>


      <!-- bottom trending cards  -->
      <div class="bottom-trending-cards mt-3">
    <!-- Tab Content -->
    <div class="tab-content mx-auto" id="myTabContent">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
           
                <div class="row d-flex" id="home-products1st">
                    <?php 
                    $single_product_name = $single_product[0]['id'];
                   
                    if (isset($variant_product) && !empty($variant_product)): ?>
                    
                    
                   
                    
                    

                        <?php foreach ($variant_product['All_variantData'] as $related_Products): ?>
                         
                            <?php if ($single_product_name !== $related_Products['id']): ?>
                               <div class="col-lg-2 col-md-3 col-sm-6 col-8 auto-margin mb-4 overlay your-element small-width">
                                  <a href="<?php echo base_url('Product_variant/' . $related_Products['product_id']); ?>" style="text-decoration:none;">
                                      <div class="card trending-cards-child position-relative overflow-hidden p-2 "
                                           style="box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                                          <img src="<?php echo base_url('uploads/' . $related_Products['variant_img']); ?>"
                                               class="card-img-top img-items-trending default-image image-overlay"
                                               alt="Product 1" width="100%" height="200">
                                          <div class="middle">
                                              <span class="fs-3"><i class="fa-solid fa-circle-plus"></i></span>
                                          </div>
                                          <div class="card-body mx-auto" style="background: #fafafa; height: 6rem;">
                                              <h6 class="card-title text-center" style="font-size: 0.87rem;"><?php echo htmlspecialchars($related_Products['product_name']); ?></h6>
                                              <p id="subscription-price" class="card-text mt-1 mb-0 d-flex flex-column text-center" style="color:#666666; font-size: 0.7em;">
                                                  <span style="text-decoration: line-through; color: #999;">₹<?= number_format($related_Products['productprice'], 2, '.', ','); ?></span>
                                                  <span style="color: #000; font-weight: bold;">₹<?= number_format($related_Products['total_price'], 2, '.', ','); ?> for <?php echo htmlspecialchars($related_Products['pricetype']); ?></span>
                                              </p>
                                          </div>
                                      </div>
                                  </a>
                              </div>
                             
                              
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="container-fluid py-5">
                            <div class="container py-5 text-center">
                                <div class="row justify-content-center">
                                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                                        <h1 class="mb-4">No products found.</h1>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
          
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
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Handle select box change
    document.getElementById("subscription-plan").addEventListener("change", function () {
        const selectedOption = this.options[this.selectedIndex];
        const newPrice = selectedOption.getAttribute("data-price");
        const newProductPrice = selectedOption.getAttribute("data-productprice");
        const newDesc = selectedOption.getAttribute("data-desc");
        const newTitle = selectedOption.getAttribute("data-title");
        const productId = selectedOption.getAttribute("data-product_id");
        const variantId = selectedOption.getAttribute("data-variant_id");
        const newPlan = selectedOption.value;

        // Update content dynamically
        document.getElementById("dynamic-content").innerHTML = `
            <del style="color:#2EA3F2;">₹${newProductPrice}</del>
            <strong class="text-black">₹${parseFloat(newPrice).toFixed(2)}</strong> for ${newPlan.charAt(0).toUpperCase() + newPlan.slice(1)}
            <input type="hidden" name="product_price" id="product_price" value="${parseFloat(newPrice).toFixed(2)}">
            <input type="hidden" name="total_price" id="total_price" value="${parseFloat(newPrice).toFixed(2)}">
            <input type="hidden" name="product_ID" id="product_ID" value="${productId}">
            <input type="hidden" name="variant_ID" id="variant_ID" value="${variantId}">
            <h6 class="card-title fs-4" id="variant-title" style="display: none;">${newTitle.charAt(0).toUpperCase() + newTitle.slice(1)}</h6>
            <p class="card-text mt-2" id="variant-desc" style="display: none;">${newDesc.charAt(0).toUpperCase() + newDesc.slice(1)}</p>`;
    });

    // Handle star rating click
    $(document).ready(function () {
        $('#star-rating i').click(function () {
            const ratingValue = $(this).data('value');
            $('#rating').val(ratingValue);

            // Update star display
            $('#star-rating i').removeClass('checked');
            $(this).prevAll().addClass('checked');
            $(this).addClass('checked');
        });

        // Handle review form submission
        $('#review-form').submit(function (e) {
            e.preventDefault();

            const formData = new FormData($("#review-form")[0]);

            $.ajax({
                url: '<?= base_url('Ui_Controller/save_review'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formData,
                success: function (resp) {
                    if (resp.success) {
                        $("#review-form")[0].reset();
                        location.reload();
                        toastr.success('Thanks for your review');
                    } else {
                        toastr.error('Failed to save your review');
                    }
                },
                error: function () {
                    toastr.error('An error occurred while saving your review');
                }
            });
        });

        // Handle cart addition
        document.getElementById('add_to_cart').addEventListener('click', function () {
            const quantity = document.getElementById('quantity').value;
            const subscriptionPlan = document.getElementById('subscription-plan').value;
            const productPrice = document.getElementById('product_price').value;
            const totalPrice = document.getElementById('total_price').value;
            const variantId = document.getElementById('variant_ID').value;

            $.ajax({
                url: '<?= base_url('CartController/add_to_cart') ?>',
                method: 'POST',
                data: {
                    variant_id: variantId,
                    subscriptionPlan: subscriptionPlan,
                    quantity: quantity,
                    product_price: productPrice,
                    total_price: totalPrice
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        toastr.success('Added to cart successfully');
                        location.reload();
                    } else {
                        toastr.error(response.message || 'Error updating the cart');
                    }
                },
                error: function () {
                    toastr.error('An error occurred while adding to the cart');
                }
            });
        });

        // Increment quantity
        window.incrementQuantity = function () {
            const quantityElem = document.getElementById('quantity');
            let currentValue = parseInt(quantityElem.value) || 1;
            quantityElem.value = currentValue + 1;
        };

        // Decrement quantity
        window.decrementQuantity = function () {
            const quantityElem = document.getElementById('quantity');
            let currentValue = parseInt(quantityElem.value) || 1;
            quantityElem.value = Math.max(1, currentValue - 1);
        };
    });
</script>


<script>
    $(document).ready(function () {
        $(document).on("click", "#addbtn", function (e) {
            e.preventDefault(); 

            const formData = new FormData($("#queryForm")[0]);
            // alert(formData);

            $.ajax({
                url: '<?= base_url('Ui_Controller/save_message'); ?>',
                method: 'POST',
                contentType: false,
                processData: false,
                dataType: 'json',
                data: formData,
                success: function (resp) {
                    if (resp.success) {
                        $("#queryForm")[0].reset();
                        $('#exampleModal').modal('hide');
                        toastr.success('Message Send Successfully!');
                    } else {
                        toastr.error('Failed to save your Message');
                    }

                },
                error: function () {
                    toastr.error('An error occurred while saving your Message');
                }
            });
        });
    });
</script>

