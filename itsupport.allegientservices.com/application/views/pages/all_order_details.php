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
    tr{
        text-align: center !important;
       
    }
 </style>
 
 
<section class="mt-8">
    <div class="container mb-4">
    <?php                
    // echo "<pre>";
    // print_r($Customer_allOrders);die;
                ?>
        <?php if (!empty($Customer_allOrders)): ?>
        <?php foreach ($Customer_allOrders as $order): ?>
            <div class="row d-flex flex-column mb-4">
                <div class="col-12 col-lg-7 mx-auto bg-white shadow-sm rounded-2">
                    <!-- Order details as an unordered list, better aligned -->
                    <ul class="list-unstyled d-flex flex-column flex-sm-row justify-content-between mt-3 mb-3">
                        <li class="d-flex align-items-center mb-2 mb-sm-0">
                            <strong>Order number : </strong>
                            <span class="ms-2"><?= htmlspecialchars($order['order_number']); ?></span>
                        </li>
                        <li class="d-flex align-items-center mb-2 mb-sm-0">
                            <strong>Date of Order :</strong>
                            <span class="ms-2"><?= htmlspecialchars($order['currentdate']); ?></span>
                        </li>
                    </ul>

                    <!-- Product details table -->
                    <div class="table-responsive">
                        <table class="table table-bordered mb-4">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th> 
                                    <th scope="col"> Subscription Type</th> 
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($order['product_details'])): ?>
                                    <?php foreach ($order['product_details'] as $product): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= base_url('uploads/' . htmlspecialchars($product['variant_img'])); ?>"
                                                     class="img-fluid rounded-start"
                                                     alt="Product Image"
                                                     width="100" height="100" loading="lazy">
                                            </td>
                                            <td class="align-middle"><?= htmlspecialchars($product['product_name']); ?>
                                                <!-- <p class="card-text text-muted"><small>1 Year Subscription</small></p> -->
                                            </td>

                                            <td class="align-middle"><?= htmlspecialchars($product['pricetype']); ?>
                                            </td>

                                            <?php 
                                                $quantity = $product['quantity'];
                                                $product_price = $product['total_price'];
                                                $total_price = $quantity * $product_price;
                                            ?>

                                            <td class="align-middle"><?= $quantity; ?></td>
                                            <td class="align-middle"> <?= htmlspecialchars($total_price); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <!-- Total price row -->
                                    <tr style ="border:none;">
                                        <td colspan="4" class="text-end align-middle" style ="border:none;"> </td>
                                        
                                        <td class="align-middle" style ="border:none;"><span class = "fw-semibold"> SubTotal : ₹  </span><?= htmlspecialchars($order['total_Prices']); ?></td>
                                       
                                        
                                    </tr>
                                     <tr style ="border:none;">
                                        <td colspan="4" class="text-end align-middle" style ="border:none;"> </td>
                                        
                                      
                                        <td class="align-middle" style ="border:none;"><span class = "fw-semibold"> GST(18%) : ₹</span> <?= htmlspecialchars($order['total_gst']); ?></td>
                                        
                                    </tr>
                                    <tr style ="" >
                                        <td colspan="4" class="text-end align-middle" style ="border:none;"> </td>
                                        
                                        <td class="align-middle" style ="border:none;"><span class = "fw-semibold"> Total : ₹ </span><?= htmlspecialchars($order['total_with_gst']); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No products available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                   

                    <!-- Go Back Button -->
                    <?php if (empty($order['product_details'])): ?>
                        <div class="container-fluid py-5">
                            <div class="container py-5 text-center">
                                <a class="btn btn-warning rounded-pill py-3 fw-semibold px-5" href="<?= base_url(''); ?>">Go Back To Home</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php else: ?>
            <div class="container-fluid py-5">
                <div class="container py-5 text-center">
                    <div class="row justify-content-center">
                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                            <i class="far fa-frown-open display-1 text-warning mb-4" style="width: 80px; height: 80px;"></i>
                            <h1 class="mb-4">Orders Not Found</h1>
                            <a class="btn btn-warning rounded-pill py-3 fw-semibold px-5" href="<?= base_url(''); ?>">Go Back To Home</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  
    $(document).ready(function() {
        
        
    });
</script>