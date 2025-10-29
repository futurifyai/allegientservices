<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
<style>
.fa-star {
    color: gray; /* Default color */
    cursor: pointer;
}
/*.fa-star.highlighted {*/
    color: gold; /* Highlighted color */
/*}*/
 

.star-rating .fa {
    color: #ccc; 
    font-size: 16px;
    cursor: pointer;
    }
    .star-rating .fa.checked, .fa-star.highlighted {
    color: #ffcc00; 
     }
</style>
 
<div class="content-wrapper">
      <div class="container-xxl flex-grow-1 container-p-y mx-auto">
        <div class="row">
            <div class="col-8 mx-auto">
                <div class="card">
                     <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mx-auto">
                             
                                <h5 class="mb-4 text-center">Review Update</h5>
                                 <form class="pt-0" id="review-form" action="#" method="POST"  enctype="multipart/form-data">
 
                                 <label for="rating">Your Rating <span class = "text-danger fs-4 m-0 p-0">* </span></label>
                                    <div class="star-rating" id="star-rating">
                                        <?php
                                        $current_rating = $review_data['rating']; 
                                        for ($i = 1; $i <= 5; $i++) {
                                            $highlighted = ($i <= $current_rating) ? 'highlighted' : '';
                                            echo "<i class='fa fa-star $highlighted' data-value='$i'></i>";
                                        }
                                        ?>
                                    </div>
                                    
                                    <!--<div class="form-group">-->
                                    <!--    <label for="rating">Your Rating *</label>-->
                                    <!--  <div class="star-rating" id="star-rating">-->
                                    <!--    <i class="fa fa-star" data-value="1"></i>-->
                                    <!--    <i class="fa fa-star" data-value="2"></i>-->
                                    <!--    <i class="fa fa-star" data-value="3"></i>-->
                                    <!--    <i class="fa fa-star" data-value="4"></i>-->
                                    <!--    <i class="fa fa-star" data-value="5"></i>-->
                                    <!--  </div>-->
                                      <!--<input type="text" id="rating" name="rating" required>-->
                                    <!--</div>-->
                        
                                    
                                    <input type="hidden" id="rating" name="rating" value ="<?= $review_data['rating']; ?>">
                                    <input type="hidden" id="review_id" name="review_id" value ="<?= $review_data['id']  ?>">
                             
                                        <div class="form-group col-md-12 mt-2">
                                            <label for="review">Your Review <span class = "text-danger fs-4 m-0 p-0">* </span></label>
                                           <textarea class="form-control" id="review" name="review" rows="5" cols="4"><?= $review_data['review'] ?></textarea>
                                        </div>
                                        <div class="mt-4">
                                                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit" data-bs-dismiss="offcanvas">Update</button>
                                                    <button type="submit" id="deleteCancel" class="btn btn-label-secondary" data-bs-dismiss="offcanvas">Cancel</button>
                                        </div>
                                 </form>
                            </div>
                               
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </div>
  <!-- / Content -->
 
        </div>
        <?php $this->load->view('admin/common/footer');?>
        
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        
        
        <script>
        // Handle Star Rating Click
    $(document).ready(function() {
                        
      $('#star-rating i').click(function() {
        var ratingValue = $(this).data('value');
        $('#rating').val(ratingValue);

                  
        $('#star-rating i').removeClass('checked');
        $(this).prevAll().addClass('checked'); 
        $(this).addClass('checked'); 
      });
                  
      // Handle Form Submission
      $('#review-form').submit(function(e) {
          e.preventDefault();

          // alert('teste');
            var formdata = new FormData($("#review-form")[0]); 
            // alert(formdata);
                  $.ajax({
                      url: '<?= base_url('BaseController/save_review_update'); ?>',
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(resp) {
                          if (resp.success === true) {
                            $("#review-form")[0].reset(); 
                            location.reload();
                            toastr.success('Thanks For Your Review');
                              // alert('test');
                             window.location.href = 'manageReviews';
                          } else {
                              toastr.error('Review Update failed');
                               window.location.href = 'manageReviews';
                          }
                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
              
       
      });





    });
</script>
 
 