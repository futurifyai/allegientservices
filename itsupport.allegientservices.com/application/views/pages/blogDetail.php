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
   .home-gray {
      background-image: radial-gradient(circle, #0f141a, #000000);
 
   
}
.margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  }
</style>
 
        <!-- Header Start -->
<section class="margin-top">
  <div class="container-fluid home-gray d-flex flex-column justify-content-center" style="min-height: 38vh;">
    <div class="container mx-auto">
      <h1 class="text-white text-center" style="font-size:3rem;">
      Blog Detail
      </h1>
     
      <div class="mx-auto mt-4 text-center" style="max-width: 100%; width: 75%; padding-left: 15px; padding-right: 15px; font-size:1.2rem; display: flex; justify-content: center; align-items: center; gap: 15px;">
    <i class="fa-solid fa-house text-white"></i>
    <span class="text-white">Home</span>
    <i class="fa-solid fa-arrow-right text-white"></i>
    <span class="text-white"> Blog Detail</span>
  </div>
 
     
    </div>
  </div>
</section>
 
        <!-- Header End -->
 
         <!-- blog Start -->
       
<!-- FAQ Section with Blog Detail -->
<div class="container-fluid faq-section bg-light py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-xl-6 wow  fadeInLeft" data-wow-delay="0.2s">
                <div class="h-100">
                    <div class="lh-lg">
                        <h1 class="display-4  fs-1 text-primary fw-semibold"><?= $blog_detail['title']; ?></h1>
                        <!-- <h4 class="fs-5"><?= $blog_detail['short_desc']; ?></h4> -->
                    </div>
                    <div class="accordion border-0" id="accordionExample">
                        <div class="accordion-item border-0">
                            <div class="accordion-collapse collapse show">
                                <div class="accordion-body rounded fs-6">
                                    <?= $blog_detail['description']; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight " data-wow-delay="0.4s">
                <img src="<?php echo base_url('uploads/' . $blog_detail['image']); ?>" class="img-fluid w-100" alt="Blog Image" loading="lazy" title="Blog Image">
            </div>
        </div>
        <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
            <a class="btn btn-primary rounded-pill py-3 px-5 mt-3 fw-semibold " href="<?php echo base_url('blogs');?>"> Back </a>
        </div>
    </div>
</div>
 
<!-- Blog Section -->
<!--<div class="container-fluid blog mt-4">-->
<!--    <div class="container  ">-->
<!--        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">-->
<!--            <h4 class="text-primary fs-2 mb-3">More Blogs</h4>-->
<!--        </div>-->
<!--        <div class="row mt-3 justify-content-center">-->
<!--            <?php foreach ($blog as $blogs) { ?>-->
<!--                <div class="col-lg-6 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">-->
<!--                    <div class="blog-item">-->
<!--                        <div class="blog-img">-->
<!--                            <img src="<?php echo base_url('uploads/' . $blogs['image']); ?>" class="img-fluid rounded-top w-100" alt="Blog Image">-->
<!--                        </div>-->
<!--                        <div class="blog-content p-4">-->
<!--                            <div class="blog-comment d-flex justify-content-between mb-3">-->
<!--                                <div class="small"><span class="fa fa-user text-primary"></span> Clicknbuy-admin</div>-->
<!--                                <div class="small"><span class="fa fa-comment-alt text-primary"></span>  <?php echo $blogs['currentdate']; ?></div>-->
<!--                            </div>-->
<!--                            <a href="<?php echo base_url('blog_detail/' . $blogs['id']); ?>" class="h4 d-inline-block mb-3 text-decoration-none"><?php echo $blogs['title']; ?></a>-->
<!--                            <p class="mb-3"><?php echo $blogs['short_desc']; ?></p>-->
<!--                            <a href="<?php echo base_url('blog_detail/' . $blogs['id']); ?>" class="btn p-0 text-decoration-none text-primary">Read More  <i class="fa fa-arrow-right"></i></a>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            <?php } ?>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

<!-- Blog Section -->
<!--<div class="container-fluid blog mt-4">-->
<!--    <div class="container">-->
<!--        <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">-->
<!--            <h4 class="text-primary fs-2 mb-3">More Blogs</h4>-->
<!--        </div>-->
<!--        <div class="row mt-3 justify-content-center">-->
<!--            <?php foreach ($blog as $blogs) { ?>-->
<!--                <div class="col-md-6 col-lg-4 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">-->
<!--                    <div class="blog-item">-->
                        <!-- Make the entire card clickable using the anchor tag -->
<!--                        <a href="<?php echo base_url('blog_detail/' . $blogs['id']); ?>" class="d-block text-decoration-none">-->
<!--                            <div class="blog-img">-->
<!--                                <img src="<?php echo base_url('uploads/' . $blogs['image']); ?>" class="img-fluid rounded-top w-100" alt="Blog Image">-->
<!--                            </div>-->
<!--                            <div class="blog-content p-3 text-black">-->
<!--                                <div class="blog-comment d-flex justify-content-between mb-2">-->
<!--                                    <div class="small text-primary"><span class="fa fa-user"></span> Clicknbuy-admin</div>-->
<!--                                    <div class="small text-primary"><span class="fa fa-comment-alt"></span> <?php echo $blogs['currentdate']; ?></div>-->
<!--                                </div>-->
<!--                                <h5 class="d-inline-block mb-2 text-primary" style="font-size: 1.1rem;"><?php echo $blogs['title']; ?></h5>-->
<!--                                <p class="mb-2" style="font-size: 0.9rem;"><?php echo $blogs['short_desc']; ?></p>-->
<!--                                <span class="btn p-0 text-decoration-none text-primary" style="font-size: 0.9rem;">Read More <i class="fa fa-arrow-right"></i></span>-->
<!--                            </div>-->
<!--                        </a>-->
<!--                    </div>-->
<!--                </div>-->
<!--            <?php } ?>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->
<div class="container-fluid blog mt-4">
    <div class="container">
        <div class="text-center mx-auto wow fadeInUp p-2" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary fs-2">More Blogs</h4>
        </div>
        <div class="row mt-3" style="margin-left: 0; margin-right: 0;">
            <?php foreach ($blog as $blogs) { ?>
                <div class="col-md-6 col-lg-3 col-12 mb-4 d-flex">
                    <div class="blog-item bg-white d-flex flex-column h-100" style="border-radius:10px; box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">
                        <a href="<?php echo base_url('blog_detail/' . $blogs['id']); ?>" class=" text-decoration-none">
                            <div class="blog-img">
                                <img src="<?php echo base_url('uploads/' . $blogs['image']); ?>" class="img-fluid w-100" alt="Blog Image" loading="lazy" title="Blog Image">
                            </div>
                            <div class="blog-content p-3 text-black ">
                                <div class="blog-comment d-flex justify-content-between mb-2">
                                    <div class="small text-primary"><span class="fa fa-user"></span> Clicknbuy-admin</div>
                                    <div class="small text-primary"><span class="fa fa-comment-alt"></span> <?php echo $blogs['currentdate']; ?></div>
                                </div>
                                <h5 class="d-inline-block mb-2 text-primary" style="font-size: 1.1rem;"><?php echo $blogs['title']; ?></h5>
                                <p class="mb-2" style="font-size: 0.9rem;"><?php echo $blogs['short_desc']; ?></p>
                                <span class="btn p-0 text-decoration-none text-primary" style="font-size: 0.9rem;">Read More <i class="fa fa-arrow-right"></i></span>
                            </div>
                        </a>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
 


        <!-- Blog End -->
        <!-- blog End -->
 
 
       
 
 
 
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>