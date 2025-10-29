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

        <!-- Header Start -->
        <div class="container-fluid bg-breadcrumb">
            <div class="container text-center py-5" style="max-width: 900px;">
                <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s"> Service Detail </h4>
                <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
                    <li class="breadcrumb-item"><a href="<?php base_url('/');?>">Home</a></li>
                    <li class="breadcrumb-item active text-primary">Servise Detail</li>
                </ol>    
            </div>
        </div>
        <!-- Header End -->

         <!-- Service Start -->
        <div class="container-fluid service py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Our Services Detail</h4>
                </div>
               
                </div>
            </div>
        </div>

        <div class="container-fluid faq-section bg-light py-5">
                    <div class="container py-5">
                        <div class="row g-5 align-items-center">
                            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                                <div class="h-100">
                                    <div class="mb-5">
                                        <h1 class="display-4 mb-0"><?= $service_detail['title']; ?></h1>
                                        <h4 class="text-primary"><?= $service_detail['short_desc']; ?></h4>
                                        
                                    </div>
                                    <div class="accordion" id="accordionExample">
                                        <div class="accordion-item">
                                            
                                            <div class="accordion-collapse collapse show">
                                                <div class="accordion-body rounded">
                                                <?= $service_detail['description']; ?>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.4s">
                                <img src="<?php echo base_url('uploads/' . $service_detail['image']); ?>" class="img-fluid w-100" alt="image">
                            </div>
                        </div>
                        <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                        <a class="btn btn-primary rounded-pill py-3 px-5" href="<?php echo base_url('service');?>"> Back </a>
                        </div>
                    </div>
                </div>
        <!-- Service End -->


         <!-- Service Start -->
         <div class="container-fluid service py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h4 class="text-primary">Our More Services</h4>
                </div>
               
                </div>
            </div>
            <div class="container py-5">
                <div class="row g-4 justify-content-center">
                    <?php foreach ($service as $services) { ?>
                        <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="service-item">
                                <div class="service-img">
                                <img src="<?php echo base_url('uploads/' . $services['image']); ?>" class="img-fluid rounded-top w-100" alt="image">

                                    <div class="service-icon p-3">
                                        <i class="fa fa-users fa-2x"></i>
                                    </div>
                                </div>
                                <div class="service-content p-4">
                                    <div class="service-content-inner">
                                        <a class="d-inline-block h4 mb-4"><?php echo $services['title']; ?></a>
                                        <p class="mb-4"><?php echo $services['short_desc']; ?></p>
                                        <a class="btn btn-primary rounded-pill py-2 px-4" href="<?php echo base_url('service_detail/' . $services['id']); ?>">Read More</a>

                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                </div>
            </div>
        </div>
        <!-- Service End -->


        



<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>

<h2>eighierhui gihbiurthi gh</h2>