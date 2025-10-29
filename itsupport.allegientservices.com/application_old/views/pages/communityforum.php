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
   
    <section class="your-order mt-8">
 
        <div class="container d-flex flex-column  justify-content-center">
        <h2 class="text-center mt-2">Your orders</h2>
        <div class="row align-self-center">
            <div class="col-lg-12">
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4 text-center">
                    <img src="22.webp" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title mt-1">
                        Adobe Acrobat Pro for Teams</h5>
                
                    <p class="card-text"><small class="text-body-secondary">Rs 190000</small></p>
                    <button class="btn btn-warning" type="submit">Reorder</button>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="row align-self-center">
            <div class="col-lg-12">
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                <div class="col-md-4 text-center">
                    <img src="22.webp" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                    <h5 class="card-title mt-1">
                        Adobe Acrobat Pro for Teams</h5>
                
                    <p class="card-text"><small class="text-body-secondary">Rs 190000</small></p>
                    <button class="btn btn-warning" type="submit">Reorder</button>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        </div>
    </section>

   
     
      
                  <!-- <div class="col-lg-12">
                    <?php if (isset($cart_items) && !empty($cart_items)): ?> 
                        <table class="table border-bottom">
                            <tr class="text-start">
                                <th>Products</th>
                                <th>Actul Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                
                            <?php foreach ($cart_items as $cart_item): ?>
                                <tr id="cart-item-<?= htmlspecialchars($cart_item['id']); ?>"> 
                                    <td>
                                        <div class="card mb-3 border-0">
                                            <div class="row g-0 border-0 d-flex">
                                                <div class="col-lg-4">
                                                    <img src="<?= base_url('uploads/' . htmlspecialchars($cart_item['product_img'])); ?>" 
                                                         class="img-fluid rounded-start" 
                                                         alt="<?= htmlspecialchars($cart_item['name']); ?>" 
                                                         width="200" height="200">
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="card-body border-0">
                                                        <h6 class="card-title opacity-75 fs-6"><?= htmlspecialchars($cart_item['name']); ?> - 1 Year Subscription</h6>
                                                        <button class="card-text border-0 cartRemove" data-id="<?= htmlspecialchars($cart_item['id']); ?>">
                                                            <small class="text-muted">Remove</small>
                                                        </button>
                                                        <input type="hidden" value="<?= htmlspecialchars($cart_item['id']); ?>"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-start">
                                        <p> ₹ <?= htmlspecialchars($cart_item['total_price']); ?></p>
                                    </td>
                                    <td class="border-0">
                                        <div class="d-flex align-items-center justify-content-start gap-0">
                                            <button class="fs-6 border-0 m-0 btn btn-light"><?= htmlspecialchars($cart_item['quantity']); ?></button>
                                        </div>
                                    </td>
                                    <td>
                                        <p> ₹ <?= htmlspecialchars($cart_item['subtotal_with_quantity_sub']); ?> </p>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        </table>
                    <?php else: ?>
                        <p class="text-center">No Products found.</p>
                    <?php endif; ?>
                </div> -->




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