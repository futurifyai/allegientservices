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
    <div class="container">
        <?php foreach ($Customer_allOrders as $order): ?>
            <div class="row mb-4">
                <div class="col-12 col-lg-7 mx-auto bg-white shadow-sm rounded-2">
                    <!-- Order details as an unordered list, better aligned -->
                    <ul class="list-unstyled d-flex flex-column flex-sm-row justify-content-between mb-4">
                        <li class="d-flex align-items-center mb-2 mt-2">
                            <span>Order number : </span>
                            <span class="ms-2"><?= htmlspecialchars($order['order_number']); ?></span>
                        </li>
                        <li class="d-flex align-items-center mb-2 mb-sm-0">
                            <span>Date of order :</span>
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
                                            <p class="card-text text-muted"> <small> <?= $product['pricetype']; ?> Subscription</small></p>
                                          </td>

                                          <?php 
                                            $quantity =$product['quantity'];
                                            $product_price =$product['total_price'];
                                            $total_price = $quantity *$product_price;
                                            
                                            ?>


                                            <td class="align-middle"><?= $quantity; ?></td>
                                            <td class="align-middle">₹<?= htmlspecialchars($total_price); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <!-- Total price row -->
                                    <tr style ="border:none;">
                                        <td colspan="3" class="text-end align-middle" style ="border:none;"></td>
                                        <td class="align-middle fw-semibold" style ="border:none;"> Total : ₹ <?= htmlspecialchars($order['total_with_gst']); ?></td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No Order Available</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
 
                    <!-- Go Back Button -->
                    <?php if (empty($order['product_details'])): ?>
                        <div class="container-fluid bg-light py-5">
                            <div class="container py-5 text-center">
                                <a class="btn btn-warning rounded-pill py-3 fw-semibold px-5" href="<?= base_url(''); ?>">Go Back To Home</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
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