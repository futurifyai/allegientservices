<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>  
  
  
  <!-- Content wrapper -->
  <div class="content-wrapper">
 
    <!-- Content -->

   <div class="container-xxl flex-grow-1 container-p-y">
    <?php 
    // echo "<pre>";
    // print_r($order_Data);
     ?>
    <?php if (!empty($order_Data)): ?>
        <?php foreach ($order_Data as $order): ?>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">

                <div class="d-flex flex-column justify-content-center">
                <div class="mb-1">
                    <span class="h5">Order Number : <?= htmlspecialchars($order['order_number']); ?> </span>
                        <?php 
                        if ($order['razorpay_new_status'] == '1') { ?>
                           <span class="badge bg-label-success me-1 ms-2"> Paid </span>
                       <?php }else{ ?>
                        <span class="badge bg-label-success me-1 ms-2"> Failed </span>
                     <?php } ?>
                       
                </div>
                <p class="mb-0">Order Date : <?= htmlspecialchars($order['currentdate']); ?> <span id="orderYear"></span></p>
                </div>
                <div class="d-flex align-content-center flex-wrap gap-2">
                <!-- <button class="btn btn-label-danger delete-order">Delete Order</button> -->
                </div>
            </div>

            <!-- Order Details Table -->
            <div class="row">
                <div class="col-12 col-lg-8">
                    <div class="card mb-6">
                        <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title m-0">Order details</h5>
                        <!-- <h6 class="m-0"><a href=" javascript:void(0)">Edit</a></h6> -->
                        </div>

                        <div class="card-datatable table-responsive">
                            <table class="datatables-order-details table border-top">
                                <thead>
                                    <tr>
                                        
                                        <th>Image</th>
                                        <th class="w-50">products</th>
                                        <th class="w-25">price</th>
                                        <th class="w-25">qty</th>
                                        <th>total</th>
                                    </tr>
                                </thead>
                                        <tbody>
                                        <?php if (!empty($order['product_details'])): ?>
                                            <?php foreach ($order['product_details'] as $product): ?>
                                                <tr>
                                                    <td> <img src="<?= base_url('uploads/' . htmlspecialchars($product['variant_img'])); ?>"
                                                     class="img-fluid rounded-start"
                                                     alt="Product Image"
                                                     width="100" height="100"></td>

                                                    <td class="w-50"><?= htmlspecialchars($product['product_name']); ?> <p class="card-text text-muted"><small>1 Year Subscription</small></p> </td>

                                                    <?php 
                                                        $quantity = $product['quantity'];
                                                        $product_price = $product['total_price'];
                                                        $total_price = $quantity * $product_price;
                                                    ?>

                                                    <td class="w-25"><?= $product_price; ?></td>
                                                    <td class="w-25"> <?= $quantity; ?></td>
                                                    <td><?= $total_price; ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td class="text-center text-muted">No products available</td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                            </table>

                            <div class="d-flex justify-content-end align-items-center m-6 mb-2">
                                <div class="order-calculations">
                                    <div class="d-flex justify-content-start mb-2">
                                        <span class="w-px-100 text-heading">Subtotal :</span>
                                        <h6 class="mb-0"> <?=$order['total_Prices']; ?></h6>
                                    </div>

                                        <!-- <div class="d-flex justify-content-start mb-2">
                                            <span class="w-px-100 text-heading">Discount:</span>
                                            <h6 class="mb-0">$2</h6>
                                        </div> -->

                                    <div class="d-flex justify-content-start mb-2">
                                        <span class="w-px-100 text-heading">Tax(18%) : </span>
                                        <h6 class="mb-0"> <?=$order['total_gst']; ?></h6>
                                    </div>
                                    <div class="d-flex justify-content-start">
                                        <h6 class="w-px-100 mb-0">Total : </h6>
                                        <h6 class="mb-0"> <?=$order['total_with_gst']; ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card mb-6">
                        <div class="card-header">
                        <h5 class="card-title m-0">Customer detail</h5>
                        </div>
                        <div class="card-body">
                        <div class="d-flex justify-content-start align-items-center mb-6">
                        <!-- <div class="avatar me-3">
                            <img src="../../assets/img/avatars/1.png" alt="Avatar" class="rounded-circle">
                        </div> -->
                        <div class="d-flex flex-column">
                            <a class="text-body text-nowrap"> Name : 
                            <h6 class="mb-0">  <?=$order['fname']; ?> <?=$order['sname']; ?></h6>
                            </a>
                            <!-- <span>Customer ID: #58909</span> -->
                        </div>
                        </div>
                        <div class="d-flex justify-content-start align-items-center mb-6">
                            <!-- <span class="avatar rounded-circle bg-label-success me-3 d-flex align-items-center justify-content-center">
                                <i class='bx bx-cart bx-lg'></i></span>
                            <h6 class="text-nowrap mb-0">12 Orders</h6> -->
                        </div>

                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">Contact info</h6>
                            <!-- <h6 class="mb-1"><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editUser">Edit</a></h6> -->
                        </div>
                        <p class=" mb-1">Email : <?=$order['email']; ?></p>
                        <p class=" mb-0">Mobile : +(19) <?=$order['phone']; ?></p>
                        </div>
                    </div>

                    <!-- <div class="card mb-6">

                        <div class="card-header d-flex justify-content-between">
                        <h5 class="card-title m-0">Shipping address</h5>
                        <h6 class="m-0"><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a></h6>
                        </div>
                        <div class="card-body">
                        <p class="mb-0">45 Roker Terrace <br>Latheronwheel <br>KW5 8NW,London <br>UK</p>
                        </div>
                    </div> -->

                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
                <h1 class="mb-4">Orders Not Found</h1>
            <?php endif; ?>

   </div>
   <!-- / Content -->

   <?php $this->load->view('admin/common/footer');?>
