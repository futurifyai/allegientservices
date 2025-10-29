<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
      $base = realpath(__DIR__);
      $componentPath =$base.'/../component/header.php';;
      if (file_exists($componentPath)) {
          include_once $componentPath;
      } else {
          echo 'Error: header.php file not found.';
      }
   ?>




<div class="container-xxl d-flex align-items-center justify-content-center min-vh-100">
    <div
        class="authentication-wrapper authentication-basic container-p-y col-lg-4 col-m d-4 col-sm-12 col-12 mx-auto card">
        <div class="authentication-inner">
 
            <div class="misc-wrapper text-center">
                <h4 class="mb-2 mx-2">Query Not Found️ ⚠️</h4>
                <p class="mb-6 mx-2">It seems the query you're trying to access doesn't exist or may have been removed. Please check the URL or try again later.</p>
                <a href="<?= base_url('dashboard'); ?>" class="btn btn-primary">Back to home</a>
            </div>
 
        </div>
    </div>
</div>



 
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
   