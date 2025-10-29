
<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
      $base = realpath(__DIR__);
      $componentPath =$base.'/../component/header.php';
      if (file_exists($componentPath)) {
          include_once $componentPath;
      } else {
          echo 'Error: header.php file not found.';
      }
   ?>

   <style>
    .custom-modal-size {
        max-width: 70%;
         
    }
    @media (min-width: 992px) {
    .custom-margin-top {
        margin-top:-1rem;
    }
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


    <!--<div class="container-xxl">-->
    <!--  <div class="authentication-wrapper authentication-basic container-p-y">-->
    <!--      <div class="authentication-inner">-->
    <!--          <div class="accordion">-->
                 
    <!--            <form id="review-form" action="#" method="POST" class="bg-light p-4 mb-4" style="max-width: 35rem; margin: auto; margin-top: 1rem;    box-shadow: rgba(50, 50, 93, 0.25) 0px 6px 12px -2px, rgba(0, 0, 0, 0.3) 0px 3px 7px -3px;">-->
    <!--                        <div class="form-group">-->
    <!--                            <label for="rating">Your Rating <span class="text-danger">*</span></label>-->
    <!--                        <div class="star-rating" id="star-rating">-->
    <!--                            <i class="fa fa-star" data-value="1"></i>-->
    <!--                            <i class="fa fa-star" data-value="2"></i>-->
    <!--                            <i class="fa fa-star" data-value="3"></i>-->
    <!--                            <i class="fa fa-star" data-value="4"></i>-->
    <!--                            <i class="fa fa-star" data-value="5"></i>-->
    <!--                        </div>-->
    <!--                        <input type="hidden" id="rating" name="rating" required>-->
    <!--                        </div>-->
                        
    <!--                        <div class="form-group">-->
    <!--                            <label for="review">Your Review <span class="text-danger">*</span></label>-->
    <!--                            <textarea class="form-control" id="review" name="review" rows="2" required></textarea>-->
    <!--                        </div>-->
    
    <!--                        </div>-->
                            
                            
    <!--                        <input type="hidden" class="form-control" id="query_id" name="query_id" value = "<?= $clientData['id']; ?>">-->
    <!--                         <input type="hidden" class="form-control" id="rating_id" name="rating_id" value = "<?= $rating['id']; ?>"> -->
                           
                        
    <!--                            <button type="submit" class="btn btn-warning fw-semibold  mt-2 mb-4 text-center">Add Review</button>-->
    <!--                    </form>-->
                    
                    
    <!--            </div>-->
              
    <!--      </div>-->
    <!--  </div>-->
    <!--</div>-->
    
    <div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <div class="accordion">
                <form id="review-form" action="#" method="POST" class="bg-light rounded-3 p-4 mb-5 shadow"
                    style="max-width: 500px; margin: 2rem auto;">
                    <div class="mb-3">
                        <label for="rating">Your Rating <span class="text-danger">*</span></label>
                        <div class="star-rating d-flex gap-1 fs-4 text-warning" id="star-rating">
                            <i class="fa fa-star" data-value="1"></i>
                            <i class="fa fa-star" data-value="2"></i>
                            <i class="fa fa-star" data-value="3"></i>
                            <i class="fa fa-star" data-value="4"></i>
                            <i class="fa fa-star" data-value="5"></i>
                        </div>
                        <input type="hidden" id="rating" name="rating" required>
                    </div>
 
                    <div class="mb-3">
                        <label for="review" class="form-label fw-semibold">Your Review <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="review" name="review" rows="2" required
                            placeholder="Write your feedback here..."></textarea>
                    </div>
 
 
                    <input type="hidden" class="form-control" id="query_id" name="query_id" value="<?= $clientData['id']; ?>">
                       <input type="hidden" class="form-control" id="rating_id" name="rating_id" value = "<?= $rating['id']; ?>">
            
 
 
                    <!-- Submit Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning fw-semibold">
                            <i class="fa fa-paper-plane me-1"></i> Add Review
                        </button>
                    </div>
                </form>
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


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Your custom script -->
<script>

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
                success: function (response) {
                    // alert('test');
                    if (response.status === 'error') {
                        // alert('test');
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
 
                    } else if (response.status === 'success') {
                        //   alert('test2');
                            // $('#reportform')[0].reset();
                            toastr.success('Review Send Successfully');
                            window.location.href = response.view_url; 
                            // window.location.reload();
                    }
                },
                error: function () {
                    toastr.error('An error occurred while saving your review');
                }
            });
        });
    });
    
  
    $(document).ready(function() {
              $("#systembtn").click(function(e) {
                  e.preventDefault();
              
                  var desc_system = $('#description').html(); 
                  var formdata = new FormData($("#systemform")[0]);
                  formdata.append('description', desc_system);  
                  //  alert('desc_system');
                  $.ajax({
                      url: "<?= base_url('Ui_Controller/save_Client'); ?>",
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        if (response.status === 'error') {
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
                          if (response.errors.description) {
                              $('#descriptionError').html(response.errors.description);
                          }
                          if (response.errors.message) {
                              $('#passwordError').html(response.errors.message);
                          }
                        } else if (response.status === 'success') {
                            $('#systemform')[0].reset();
                            
                            toastr.success('Message Send Successfully');
                            window.location.href = response.view_url + '/' + response.id;   
                        }

                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              });


             


    });
</script>

<!-- Review Link -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>



<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>



</script>