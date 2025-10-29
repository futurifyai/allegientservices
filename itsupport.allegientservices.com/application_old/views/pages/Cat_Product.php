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
  .from{
    font-size: .67em;
    margin: -2px 0 0;
    text-transform: uppercase;
    color: rgba(132, 132, 132, .5);
  }
</style>
  <!-- shop products cards -->


  <section class="shop-product mt-8">
    <div class="container">
        <div class="row d-flex flex-column">

            <div class="col-lg-3  w-100 d-flex flex-column gap-2">
                <nav class="navbar  w-100 mt-5" style="background: #f3f3f3;">
                    <div class="container-fluid">
                        <span class="opacity-75">
                            <a class="navbar-brand m-0" href="<?= base_url('');?>" style="font-size: .92em;color: #777;">Home/</a>
                            <a class="navbar-brand m-0" href="#" style="font-size: .92rem;color: #777;">Shop</a>  
                        </span>
                    </div>
                </nav>
                <p class="fs-2 fw-bold ms-2">Shop</p>
            </div>


            <div class="col-lg-9 w-100  ">
                <div class="container-fluid d-flex flex-wrap w-100 gap-4  justify-content-center">
                    
                    <?php 
                        //   echo "<pre>";
                        //     print_r($variant_product);die;
                    ?>

                    <?php if (isset($product) && !empty($product)): ?>
                        <?php foreach ($product as $products): ?>
                            <?php if ( $products['status'] === 'Published'): ?>
                       
                              <a href="<?php echo base_url('Product_variant/' . $products['product_id'] . '/' . $products['id']); ?>" style="text-decoration: none !important;">
                              <div class="card p-2" style="box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px; width:15rem !important; height:20rem">
                              <img src="<?php echo base_url('uploads/' . $products['product_img']); ?>" class="card-img-top" alt="..." width="400" height="200" title="<?php echo htmlspecialchars($products['name']); ?>" loading="lazy">
                              <div class="card-body text-center">
                              <h5 class="card-title "  style="font-size: 15px !important;"><?php echo $products['name']; ?></h5>

                              <!-- <p class="card-text " style="font-size: 0.90rem;">
                                  <small class="from">From:</small> ₹<?php echo $products['total_price']; ?>  <span style="color: #666;"> for <?php echo $products['year']; ?></span>
                              </p> -->

                              <?php
                                        $product_id = $products['id']; 
                                        if (!empty($variant_product[$product_id])) {  
                                            foreach ($variant_product[$product_id] as $variant) { 

                                                // Trim the pricetype to remove any whitespace or hidden characters
                                                $pricetype = trim($variant['pricetype']);
                                                if (isset($pricetype) && $pricetype === '1 Year') { ?>
                                                    <p id="subscription-price" class="card-text mt-1 mb-0" style="color:#666666; font-size: 0.7em;">
                                                        <del>₹<?= number_format((float) $variant['productprice'], 2, '.', ','); ?></del>
                                                        <strong class="text-black">₹<?= number_format((float) $variant['total_price'], 2, '.', ','); ?></strong> for <?= htmlspecialchars($pricetype); ?>
                                                    </p>
                                                <?php 
                                                }
                                            }
                                        } else { ?>
                                            <p>No variants available for this product.</p>
                                        <?php 
                                        } 
                                        ?>

                              
                              </div>
                              </div>
                            </a>

                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>

                        <?php if (isset($results) && !empty($results)): ?>
                            <?php foreach ($results as $products): ?>


                                <a href="<?php echo base_url('Product_variant/' . $products['product_id'] . '/' . $products['id']); ?>" style="text-decoration: none !important;">
                                <div class="card" style="box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                                <img src="<?php echo base_url('uploads/' . $products['product_img']); ?>" class="card-img-top" alt="..." width="400" height="200" title="<?php echo htmlspecialchars($products['name']); ?>" loading="lazy">
                                <div class="card-body text-center">
                                <h5 class="card-title "  style="font-size: 15px !important;"><?php echo $products['name']; ?></h5>

                                <!-- <p class="card-text " style="font-size: 0.90rem;">
                                    <small class="from">From:</small>  ₹<?php echo $products['total_price']; ?>  <span style="color: #666;"> for <?php echo $products['year']; ?></span>
                                </p> -->

                                    <?php
                                        $product_id = $products['id']; 
                                        if (!empty($variant_product[$product_id])) {  
                                            foreach ($variant_product[$product_id] as $variant) { 

                                                // Trim the pricetype to remove any whitespace or hidden characters
                                                $pricetype = trim($variant['pricetype']);
                                                if (isset($pricetype) && $pricetype === '1 Year') { ?>
                                                    <p id="subscription-price" class="card-text mt-1 mb-0" style="color:#666666; font-size: 0.7em;">
                                                        <del>₹<?= number_format((float) $variant['productprice'], 2, '.', ','); ?></del>
                                                        <strong class="text-black">₹<?= number_format((float) $variant['total_price'], 2, '.', ','); ?></strong> for <?= htmlspecialchars($pricetype); ?>
                                                    </p>
                                                <?php 
                                                }
                                            }
                                        } else { ?>
                                            <p>No variants available for this product.</p>
                                        <?php 
                                        } 
                                    ?>

                                </div>
                                </div>
                              </a>
                             
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="container-fluid bg-light py-5">
                                <div class="container py-5 text-center">
                                    <div class="row justify-content-center">
                                        <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                                            
                                            <h1 class="mb-4">No products found.</h1>
                                            <!--<p class="mb-4">We’re sorry, the page you have looked for does not exist in our website! Maybe go to our home page or try to use a search?</p>-->
                                            <a class="btn btn-warning rounded-pill py-3 fw-semibold px-5" href="<?=base_url(''); ?>">Go Back To Home</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php endif; ?>

                    <?php endif; ?>

                   

                </div>
 
            </div>
        </div>
    </div>
  </section>
 

 
  <section class="Shop-details mt-4">
      <div class="container">
          <div class="row ">
              <div class="col-lg d-flex flex-column gap-2">
                 
                  <div class="card border-0 mb-3">
                    
                      <div class="card-body">
                          <h3>
                            <span class="fw-bold"> <?= $sub_category['categorytitle']; ?>  </span> 
                            <!-- <span style="color:#007ac3;"> Buy Adobe Software’s in India</span> -->
                          </h3>
                          <p class="card-text fs-6 lh-lg opacity-75">
                          <?= $sub_category['descriptions']; ?>
                            
                          </p>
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
 