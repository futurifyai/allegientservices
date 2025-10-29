<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
      <!-- Content wrapper -->
      <div class="content-wrapper">
 
        <!-- Content -->
       
          <div class="container-xxl flex-grow-1 container-p-y">
           
           
                <div class="row mb-6 g-6">
                        <?php
                        // Assuming $review contains the array data
                        $ratingData = $review; 
                        $count = count($ratingData);
                        $ratingCounts = [
                            5 => 0,
                            4 => 0,
                            3 => 0,
                            2 => 0,
                            1 => 0,
                        ];
                        
                        // Calculate the count of each rating
                        foreach ($ratingData as $data) {
                            $rating = (int)$data['rating'];
                            if (isset($ratingCounts[$rating])) {
                                $ratingCounts[$rating]++;
                            }
                        }
                        
                        // Calculate the average rating
                        $totalRating = array_sum(array_map(fn($rate, $count) => $rate * $count, array_keys($ratingCounts), $ratingCounts));
                        $averageRating = $totalRating ? round($totalRating / $count, 2) : 0;
                        ?>
                    <div class="col-md-12">
                        <div class="card h-100">
                            <div class="card-body row widget-separator g-0">
                                <div class="col-sm-5 border-shift border-end pe-sm-6">
                                    <h3 class="text-primary d-flex align-items-center gap-2 mb-2">
                                        <?= $averageRating; ?>
                                        <i class="bx bxs-star bx-30px"></i>
                                    </h3>
                                    <p class="h6 mb-2">Total <?= $count; ?> reviews</p>
                                    <p class="pe-2 mb-2">All reviews are from genuine customers</p>
                                    <hr class="d-sm-none">
                                </div>
                    
                                <div class="col-sm-7 gap-2 text-nowrap d-flex flex-column justify-content-between ps-sm-6 pt-2 py-sm-2">
                                    <?php foreach ($ratingCounts as $star => $starCount): 
                                        $percentage = $count ? ($starCount / $count) * 100 : 0;
                                    ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <small><?= $star; ?> Star</small>
                                        <div class="progress w-100 bg-label-primary" style="height:8px;">
                                            <div class="progress-bar bg-primary" role="progressbar" 
                                                 style="width: <?= $percentage; ?>%" 
                                                 aria-valuenow="<?= $percentage; ?>" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small class="w-px-20 text-end"><?= $starCount; ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                
                    <!--<div class="col-md-6">-->
                    <!--    <div class="card h-100">-->
                    <!--        <div class="card-body row">-->
                    <!--        <div class="col-sm-5">-->
                    <!--        <div class="mb-12">-->
                    <!--            <h5 class="mb-2 text-nowrap">Reviews statistics</h5>-->
                    <!--            <p class="mb-0"> <span class="me-2">12 New reviews</span> <span class="badge bg-label-success">+8.4%</span></p>-->
                    <!--        </div>-->
     
                    <!--        <div>-->
                    <!--            <h6 class="mb-2 fw-normal">-->
                    <!--            <span class="text-success me-1">87%</span>Positive reviews-->
                    <!--            </h6>-->
                    <!--            <small>Weekly Report</small>-->
                    <!--        </div>-->
                    <!--        </div>-->
                    <!--        <div class="col-sm-7 d-flex justify-content-sm-end align-items-end">-->
                    <!--        <div id="reviewsChart"></div>-->
                    <!--        </div>-->
     
                    <!--    </div>-->
                    <!--    </div>-->
                    <!--</div>-->
                </div>
 
                <!-- review List Table -->
                <div class="card">
                <div class="card-datatable table-responsive">
                    <table class="datatables-review table border-top">
                    <thead>
                        <tr>
                        <th>Product</th>
                        <th>Reviewer</th>
                        <th class="text-nowrap">Review</th>
                        <th>Email</th>
                        <th>Date</th>
                        <th class="text-nowrap">Rating</th>
                        <th>Actions</th>
                        </tr>
                    </thead>
                    </table>
                </div>
                </div>
 
 
          </div>
          <!-- / Content -->
<?php $this->load->view('admin/common/footer');?>