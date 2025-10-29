<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 

   <!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="container">
                <?php
                        $Customer_name = $this->session->userdata('Customer_fname');
                        // print_r($Customer_name);die;
                        $name = substr($Customer_name, 0, 2);
                        $timestamp = $clientData['datetime'];
                        $date = new DateTime($timestamp);
                        $currentDate = new DateTime();
                        $diff = $currentDate->diff($date);
                    ?>
                <div class="row">
                    <!-- Order By Section -->
                    <div class="col-lg-3">
                        <div class="bg-primary  p-2 rounded shadow-sm">
                            <h6 class="mb-0 text-white">Order By</h6>
                        </div>
                        <div class="list-group mt-3">
                            <?php foreach ($queryDone as $querys): ?>
                                <?php  $Customer_name = $customer['fname'];
                                $name = substr($Customer_name, 0, 2);?>
                                <div class="list-group-item list-group-item-action demo-btn active" data-tab="<?= $querys['id']; ?>" style="cursor: pointer;">
                                    <h6 class="mb-1"><?= $querys['summary']; ?></h6>
                                    <div class="d-flex justify-content-between align-items-center">
                                    
                                    <?php if ($querys['status'] == "Cancel" || $querys['status'] == "Resolved" || $querys['status'] == "Closed") { ?>
                                        <span class="text-primary fw-semibold" style="text-decoration: line-through;">
                                            <?= $querys['querykey']; ?>
                                        </span>
                                        <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                            <span class="text-primary fw-semibold"><?= $querys['status']; ?></span>
                                        </button>
                                    <?php } else { ?>
                                        <span class="text-primary fw-semibold">
                                            <?= $querys['querykey']; ?>
                                        </span>
                                        <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                            <span class="text-primary fw-semibold"><?= $querys['status']; ?></span>
                                        </button>
                                    <?php } ?>

                                   

                                        <i class="fas fa-user-circle fs-4"></i>
                                    </div>
                                </div><br>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-lg-9 col-md-6 col-sm-12 col-12 d-lg-flex justify-content-lg-between" id="tab-content">
                        <!-- Main Content Section -->
                        <?php if (!empty($querySingle)) { ?>
                        <div class="col-lg-7" id="singleData"> 
                            <div class="shadow-sm p-3 content-box">
                                    <div>
                                        <div class="border rounded p-4 shadow-sm">
                                            <h2><?= $querySingle['querykey']; ?></h2>
                                            <p><?= $querySingle['summary']; ?></p>

                                            <div class="col-12">
                                                   <div class="card">
                                                        <div class="card-body">
                                                            <div class="d-flex align-items-start justify-content-between">
                                                                <div class="content-left">
                                                                    <div class="avatar-wrapper d-flex align-items-center">
                                                                        <div class="avatar me-3">
                                                                            <?php 
                                                                            $Customer_name = $customer['fname'];
                                                                            $name = substr($Customer_name, 0, 2);

                                                                            $timestamp = $clientData['datetime'];
                                                                            $date = new DateTime($timestamp);
                                                                            $currentDate = new DateTime();
                                                                            $diff = $currentDate->diff($date);
                                                                            
                                                                            ?>
                                                                            <span class="avatar-initial rounded-circle bg-label-danger">
                                                                                <?= $name ?>
                                                                            </span>
                                                                        </div>
                                                                        <div class="ms-2">
                                                                            <span class="text-dark fw-bold d-block"><?= $Customer_name; ?></span>
                                                                            <span class="text-muted d-block">
                                                                                <?php
                                                                                    if ($diff->days == 0) {
                                                                                        echo "Today " . $date->format('g:i A');
                                                                                    } else {
                                                                                        // echo $date->format('Y-m-d H:i:s');  
                                                                                        echo "<small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                                                                    }
                                                                                ?>
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <p class="font-bold text-dark mt-2">Description</p>
                                                                    <!-- Description (Initially visible) -->
                                                                    <small class="mb-0 description"><?= $querySingle['description']; ?></small>
                                                                </div>
                                                                <div>
                                                                    <!-- Toggle button -->
                                                                    <h6 class="text-primary" id="toggle-details" style="cursor: pointer;">Hide</h6>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                            </div>

                                            <!-- Display File Image -->
                                            <div class="col-12 mt-4">
                                                <h5>Attachment</h5>
                                                <div class="card">
                                                    <div class="card-body">
                                                        <img class="img-fluid" src="<?= base_url('uploads/' . $querySingle['file']); ?>" alt="Image" width="20%">
                                                    </div>
                                                </div>
                                            </div> <br>
                                           
                                            <!-- Messages Section -->
                                            
                                                <?php foreach ($querySingleMsg as $querysmsg): ?>
                                                    <div class="d-flex align-items-start mb-4">
                                                        <div class="avatar-wrapper me-3">
                                                            <div class="avatar">
                                                                <span class="avatar-initial rounded-circle bg-label-danger">
                                                                <?= $name; ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div>
                                                            <strong><?= $Customer_name; ?></strong> 
                                                          
                                                                <?php

                                                                    $timestamp = $querysmsg['datetime'];
                                                                    $date = new DateTime($timestamp);
                                                                    $currentDate = new DateTime();
                                                                    $diff = $currentDate->diff($date);

                                                                    if ($diff->days == 0) {
                                                                    echo ", Today " . $date->format('g:i A');
                                                                    } else {
                                                                    echo ", <small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                                                    }
                                                                ?>
                                                           
                                                            <p class="mb-1"><?= $querysmsg['message']; ?></p>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                                
                                           
                                                    <?php if ($querySingle['status'] == "Resolved" || $querySingle['status'] == "Cancel" || $querySingle['status'] == "Closed") { ?> 

                                                    <?php }else{ ?>
                                                        <h5>Reply to Customer</h5>
                                                        <form action="#" id="commantform" enctype="multipart/form-data">
                                                            <input type="hidden" id="query_id" name="query_id" value="<?=$querySingle['id']; ?>">
                                                            <div class="card mb-4">
                                                                <div class="card-body">
                                                                    <div class="form-group">
                                                                        <textarea id="summary" name="summary" class="form-control" rows="4" placeholder="Add a comment"></textarea>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <button id="saveButton" class="btn btn-primary mb-2">Send</button>
                                                        </form>
                                                    <?php } ?>

                                                    
                                            
                                        </div>
                                    </div>
                            </div>
                        </div>

                       
                        

                        <!-- Right Side Column (Fixed) -->
                        <div class="col-lg-5" id="statushide">
                            <div class="p-3  text-dark text-center rounded shadow-sm d-flex justify-content-between align-items-center">

                                    <div class="dropdown">
                                        <button type="button" id="actionDropdown" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                            <?= $querySingle['status'] ?> 
                                        </button>
                                        <?php if ($querySingle['status'] == "Resolved") { ?>
                                            <ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                                <li>
                                                    <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#escalateModal" data-id="<?= $querySingle['id']; ?>">
                                                        <span>Back to in Progress </span>
                                                        <span> → <span class="dropdown-child-color  color-blue-back">In Progress </span></span>
                                                    </a>
                                                </li>

                                                <li><button type="button" id="closedid" class="dropdown-item" data-id="<?= $querySingle['id']; ?>">
                                                    <span>Close</span>
                                                    <span> → <span class="dropdown-child-color color-blue-back">Closed</span></span>
                                                    </button>
                                                </li>                                             
                                            </ul>
                                        <?php }else if ($querySingle['status'] == "Cancel"){ ?>
                                            <ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                                <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#escalateModal" data-id="<?= $querySingle['id']; ?>">
                                                        <span>Close</span>
                                                        <span> → <span class="dropdown-child-color  color-blue-back">Closed</span></span>
                                                    </a>
                                                </li>
                                            </ul>

                                        <?php }else{ ?>


                                       <?php } ?>

                                      
                                    </div>

                                            <?php if ($querySingle['supporter_request'] == "supporter request") { ?>
                                              
                                            <?php }else{ ?>
                                                <div class="dropdown">
                                                    <button class="btn btn-primary">
                                                    <?= $querySingle['supporter_request'] ?> 
                                                    </button>
                                                </div>
                                            <?php } ?>
                                        
                                        
                                    <!-- Action Dropdown -->
                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" id="actionDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                            Action
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                            <li><a class="dropdown-item" href="#">Edit</a></li>
                                            <li><a class="dropdown-item" href="#">Delete</a></li>
                                            <li><a class="dropdown-item" href="#">View Details</a></li>
                                        </ul>
                                    </div>
                            </div>
                            
                            <div class="accordion mt-3" id="accordionExample">
                            <!-- First Accordion: SLAs -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            SLAs
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <!-- First Item -->

                                            <?php if ($querySingle['status'] == "Cancel" || $querySingle['status'] == "Resolved" || $querySingle['status'] == "Closed") { ?>

                                                <div class="d-flex align-items-center mb-3 fs-6">
                                                    <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                                        <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                        <?php $currentData = $querySingle['datetime'];
                                                        
                                                        ?>
                                                        <?= !empty($querySingle['datetime']) ? date('M d h:i A', strtotime($querySingle['datetime'])) : 'No Date' ?>

                                                    </button>
                                                    <div style="font-size:0.8rem;">
                                                        <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                        <span>Within 60h</span>
                                                    </div>
                                                </div>

                                            <div class="d-flex align-items-center mb-3 fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?php $currentData = $querySingle['datetime'];
                                                    
                                                    ?>
                                                    <?= !empty($querySingle['datetime']) ? date('M d h:i A', strtotime($querySingle['datetime'])) : 'No Date' ?>

                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                    <span>Within 48h</span>
                                                </div>
                                            </div>

                                            <!-- Second Item -->
                                            <div class="d-flex align-items-center fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?= !empty($querySingle['datetime']) ? date('M d h:i A', strtotime($querySingle['datetime'])) : 'No Date' ?>

                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to first response</p>
                                                    <span>Within 12h</span>
                                                </div>
                                            </div>
                                               
                                            <?php } else { ?>

                                            <div class="d-flex align-items-center mb-3 fs-6">
                                                <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?php $currentData = $querySingle['datetime'];
                                                    
                                                    ?>
                                                    <?= !empty($querySingle['datetime']) ? date('M d h:i A', strtotime($querySingle['datetime'])) : 'No Date' ?>

                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                    <span>Within 48h</span>
                                                </div>
                                            </div>

                                            <!-- Second Item -->
                                            <div class="d-flex align-items-center fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?= !empty($querySingle['datetime']) ? date('M d h:i A', strtotime($querySingle['datetime'])) : 'No Date' ?>

                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to first response</p>
                                                    <span>Within 12h</span>
                                                </div>
                                            </div>
                                               
                                            <?php } ?>
                                            
                                           
                                        </div>
                                   </div>

                                </div>

                                <!-- Second Accordion: Details -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                            Details
                                        </button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <div class="row">
                                                <div class="col-6">
                                                    <p>Assignee:</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i>  <?= $querySingle['assigne_name'] ?></p>
                                                </div>

                                                <div class="col-6">
                                                    <p>Reporter:</p>
                                                </div>
                                                <?php 
                                                    $Customer_name = $customer['fname'];
                                                    $name = substr($Customer_name, 0, 2);
                                                ?>
                                                <div class="col-6 text-end">
                                                    <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> <?= $Customer_name; ?></p>
                                                </div>

                                                <div class="col-6">
                                                    <p>Request Type:</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i>  <?= $querySingle['service_type'] ?></p>
                                                </div>

                                                <div class="col-6">
                                                    <p>Priority:</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <span class="badge bg-danger">High</span>
                                                </div>

                                                <div class="col-6">
                                                    <p>Label:</p>
                                                </div>
                                                <div class="col-6 text-end">
                                                    <span class="badge bg-primary">Demo-Desk</span>
                                                </div>

                                                <div class="col-6">
                                                    <p>Satisfaction: </p>
                                                </div>
                                               
                                                <div class="col-6 text-end">
                                                    <?php if ($querySingle['status'] == "Resolved"): ?>
                                                        <?php if (isset($querySingleMsg) && !empty($querySingleMsg)): ?>
                                                            <?php foreach ($querySingleMsg as $querysmsg): ?> 
                                                               
                                                                <?php if ($querysmsg['status'] == "Resolved"): ?>
                                                                <?php
                                                                    $stars = '';
                                                                    for ($i = 0; $i < $querysmsg['rating']; $i++) {
                                                                        $stars .= '<i class="fa fa-star checked"></i>';
                                                                    }
                                                                ?>

                                                                <span class="text-warning">
                                                                    <?= $stars; ?>
                                                                </span>
                                                                <?php endif; ?>
                                                                
                                                                <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                               

                                                    <?php if ($querySingle['status'] == "Cancel"): ?>
                                                            <?php if (isset($querySingleMsg) && !empty($querySingleMsg)): ?>
                                                                <?php foreach ($querySingleMsg as $querysmsg): ?> 
                                                                
                                                                    <?php if ($querysmsg['status'] == "Cancel"): ?>
                                                                        <?php
                                                                            $stars = '';
                                                                            for ($i = 0; $i < $querysmsg['rating']; $i++) {
                                                                                $stars .= '<i class="fa fa-star checked"></i>';
                                                                            }
                                                                        ?>

                                                                        <span class="text-warning">
                                                                            <?= $stars; ?>
                                                                        </span>
                                                                    <?php endif; ?>
                                                                
                                                                    <?php endforeach; ?>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Third Accordion: Request Participants -->
                                <!-- <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingThree">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                            Request Participants
                                        </button>
                                    </h2>
                                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                
                                            <hr>
                                            <p><strong>Approvers:</strong> <span class="text-muted">None</span></p>
                                            <p><strong>Organizations:</strong> <span class="text-muted">None</span></p>
                                            <p><strong>Time Tracking:</strong> <span class="text-muted">No time logged</span></p>
                                            <p><strong>Approver Groups:</strong> <span class="text-muted">None</span></p>
                                            <p><strong>Team:</strong> <span class="text-muted">None</span></p>
                                            <p><strong>Components:</strong> <span class="text-muted">None</span></p>
                                            <p><strong>Due Date:</strong> <span class="text-muted">None</span></p>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                       </div>

                       <?php } ?>

                    </div>


                    <!-- <div class="col-lg-3">
                    </div>

                    <div class="col-lg-9 col-md-6 col-sm-12 col-12 d-lg-flex justify-content-lg-between">
                       <span id ="queryMessages"> </span>
                       <div class="col-lg-5">
                            <div class="accordion mt-3" id="accordionExample">
                           
                                <div class="accordion-item">
                                   
                                    <div class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                         
                                            <div class="d-flex align-items-center mb-3 fs-6">
                                                <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?php $currentData = $querySingle['datetime'];
                                                    
                                                    ?>
                                                    <?= date('M d h:i A'); ?>
                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                    <span>Within 16h</span>
                                                </div>
                                            </div>

                                          
                                            <div class="d-flex align-items-center fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    <?= date('M d h:i A'); ?>
                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to first response</p>
                                                    <span>Within 8h</span>
                                                </div>
                                            </div>
                                        </div>
                                   </div>

                                </div>

                            </div>
                       </div>

                    </div> -->
                    
                    <!-- <div class ="col-lg-9" id ="">
                    </div> -->

                </div>

            </div>

    </div>
</div>
  <!-- / Content -->


 <!-- Start Closed Modal -->
    <div class="modal fade" id="escalateModal" tabindex="-1" aria-labelledby="escalateModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                              <div class="modal-content">
                                <form class="row g-6" id="escalateform"  enctype="multipart/form-data">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="escalateModalLabel">Back to in Progress </h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                
                                <div class="modal-body">
                                    <!-- <input type="text" id="escalateId" name ="escalateId" value="" readonly> -->
                                    <input type="hidden" id="ticketIdHidden" name="ticketId">
                                  <p>Your comment will be visible to customers. Embed attachments to make them visible to customers.</p>
                                  <div class="text-container mt-2">
                                    <p>Respond to customer</p>
                                  </div>
                                    <div class="form-control p-0">
                                      <!-- Comment Toolbar -->
                                      <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                        <div class="d-flex justify-content-start">
                                          <span class="ql-formats me-0">
                                            <button class="ql-bold" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <path class="ql-stroke" d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z"></path>
                                                <path class="ql-stroke" d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z"></path>
                                              </svg>
                                            </button>
                                            <button class="ql-italic" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4"></line>
                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14"></line>
                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4"></line>
                                              </svg>
                                            </button>
                                            <button class="ql-underline" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <path class="ql-stroke" d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3"></path>
                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5" width="12" x="3" y="15"></rect>
                                              </svg>
                                            </button>
                                            <button class="ql-list" value="ordered" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4"></line>
                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9"></line>
                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14"></line>
                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5" y1="5.5" y2="5.5"></line>
                                                <path class="ql-fill" d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z"></path>
                                                <path class="ql-stroke ql-thin" d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156"></path>
                                                <path class="ql-stroke ql-thin" d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109"></path>
                                              </svg>
                                            </button>
                                            <button class="ql-list" value="bullet" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line>
                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line>
                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line>
                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line>
                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9"></line>
                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14"></line>
                                              </svg>
                                            </button>
                                            <button class="ql-link" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line>
                                                <path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path>
                                                <path class="ql-even ql-stroke" d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z"></path>
                                              </svg>
                                            </button>
                                            <button class="ql-image" type="button">
                                              <svg viewBox="0 0 18 18">
                                                <rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect>
                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                <polyline class="ql-even ql-fill" points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12"></polyline>
                                              </svg>
                                            </button>
                                          </span>
                                        </div>
                                      </div>
                                      
                                      <!-- Comment Editor -->
                                      <div class="comment-editor border-0 pb-6" id="desc_system" name="desc_system">
                                        <div class="ql-editor ql-blank escalate" contenteditable="true"></div>
                                      </div>
                                    </div>

                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                  <button type="button" class="btn btn-primary" id="backInprogressBtn"> Back to in Progress </button>
                                </div>
                                </form>
                              </div>
                            </div>
                          </div>

<!-- End Closed Model -->

    


<script>
    const customerName = "<?php echo $Customer_name; ?>";
    const name = "<?php echo $name; ?>";
    const message = "<?php echo isset($data['message']) ? $data['message'] : 'No Messages available.'; ?>";
   


    
</script>
 
<?php $this->load->view('admin/common/footer');?>
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // const contentDiv = document.getElementById('tab-content');
        const defaultTab = document.querySelector('.demo-btn');
        defaultTab.classList.add('active');
        // loadTabContent(1);
        document.querySelectorAll('.demo-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.demo-btn').forEach(el => el.classList.remove('active'));
                this.classList.add('active');

                const tabNumber = this.getAttribute('data-tab');
                loadTabContent(tabNumber);
            });
        });

        function loadTabContent(tabNumber) {
            $.ajax({
                url: "<?= base_url('BaseController/fetch_queryData'); ?>",
                type: 'POST',
                data: { tabNumber: tabNumber },  
                dataType: 'json', 

                success: function(response) {
                    const contentDiv = document.getElementById('tab-content');

                    if (response.error) {
                        contentDiv.innerHTML = `<p>${response.error}</p>`;
                        return;
                    }

                    const data = response[0];
                    const querySingleMsg = response.querySingleMsg;
                    const queryRating = response.querySingleMsg;
                    // const name = response.name || 'N/A'; // Assuming you're returning this in response
                    // const customerName = response.customerName || 'N/A';

                    // Hides the div with the id of singleData
                    $("#singleData").hide();
                    $("#statushide").hide();


                    const datetime = data.datetime;
                    let formattedDate = 'No Date';
                    if (datetime) {
                        const dateObj = new Date(datetime);
                        // Format: 'Apr 10 03:30 PM'
                        const options = {
                            month: 'short',
                            day: '2-digit',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true,
                        };

                        formattedDate = dateObj.toLocaleString('en-US', options);
                    }

                    contentDiv.innerHTML = `
                        <div class="col-lg-7 col-sm-12"> 
                            <div class="shadow-sm p-3 content-box">
                                <div class="border rounded p-4 shadow-sm">
                                    <h2>${data.querykey}</h2>
                                    <p>${data.summary}</p>

                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start justify-content-between">
                                                    <div class="content-left">
                                                        <div class="avatar-wrapper d-flex align-items-center">
                                                            <div class="avatar me-3">
                                                                <span class="avatar-initial rounded-circle bg-label-danger">${name}</span>
                                                            </div>
                                                            <div class="ms-2">
                                                                <span class="text-dark fw-bold d-block">${customerName} ${formattedDate || 'No Date available.'}</span> 
                                                            </div>
                                                        </div>
                                                        <p class="font-bold text-dark mt-2">Description</p>
                                                        <small class="mb-0 description">${data.description || 'No description available.'}</small>
                                                    </div>
                                                    <div>
                                                        <h6 class="text-primary" id="toggle-details" style="cursor: pointer;">Hide</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Display File Image -->
                                    <div class="col-12 mt-4">
                                        <h5>Attachment</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <img src="uploads/${data.file}" alt="Uploaded file" class="w-25" />
                                            </div>
                                        </div>
                                    </div>

                                    <div id="queryMessages"></div> 
                                    ${ (data.status !== 'Resolved' && data.status !== 'Cancel' && data.status !== 'Closed') 
                                        ? `
                                            <h5>Reply to Customer</h5>
                                            <form action="#" id="commantform" enctype="multipart/form-data">
                                                <input type="hidden" id="query_id" name="query_id" value="${data.id}">
                                                <div class="card mb-4">
                                                    <div class="card-body">
                                                        <div class="form-group">
                                                            <textarea id="summary" name="summary" class="form-control" rows="4" placeholder="Add a comment"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <button id="saveButton" class="btn btn-primary mb-2">Send</button>
                                            </form>
                                        `
                                        : ''
                                    }

        
                                </div>
                            </div>
                        </div>


                        <!-- Right Side Column -->
                        <div class="col-lg-5">
                            <div class="p-3 text-dark text-center rounded shadow-sm d-flex justify-content-between align-items-center">


                                    <div class="dropdown">
                                        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            ${data.status || 'No Status available.'}
                                        </button>
                                        
                                        ${ data.status && data.status === 'Resolved'
                                            ?
                                            `<ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                                <li> 

                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#escalateModal" data-id="${data.id}">
                                                        <span>Back to In Progress</span>
                                                        <span> → <span class="dropdown-child-color color-blue-back">In Progress</span></span>
                                                    </button>
                                                   
                                                </li>

                                                <li><button type="button" id="closedid" class="dropdown-item" data-id="${data.id}">
                                                    <span>Close</span>
                                                    <span> → <span class="dropdown-child-color color-blue-back">Closed</span></span>
                                                    </button>
                                                </li>                                             
                                            </ul>
                                           `
                                            : ''
                                        }


                                        ${ data.status && data.status === 'Cancel'
                                            ?
                                            `<ul class="dropdown-menu" aria-labelledby="actionDropdown">
                                                <li><button type="button" id="closedid" class="dropdown-item" data-id="${data.id}">
                                                    <span>Close</span>
                                                    <span> → <span class="dropdown-child-color color-blue-back">Closed</span></span>
                                                    </button>
                                                </li>                                             
                                            </ul>
                                           `
                                            : ''
                                        }
                                    </div>

                                  <!-- Show supporter_request only if status is 'cancel' --> 
                                ${ data.supporter_request && data.supporter_request !== 'supporter request'
                                        ? `
                                    <div class="dropdown">
                                        <button class="btn btn-green bg-primary text-white" type="button" data-bs-toggle="dropdown">
                                            ${data.supporter_request || 'No Status available.'}
                                        </button>
                                    </div>`
                                        : ''
                                }



                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Action
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Edit</a></li>
                                        <li><a class="dropdown-item" href="#">Delete</a></li>
                                        <li><a class="dropdown-item" href="#">View Details</a></li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Accordion Section -->
                            <div class="accordion mt-3" id="accordionExample">
                                <!-- SLAs Accordion -->
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                            SLAs
                                        </button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show">
                                        <div class="accordion-body">

                                             ${ 
                                                data.status && data.status === 'Cancel' || data.status === 'Resolved' || data.status === 'Closed'
                                                        ?`
                                                    <div class="d-flex align-items-center mb-3 fs-6">
                                                        <button type="button" class="btn rounded-pill btn-danger me-3 p-1" style="font-size:12px;">
                                                            <span class="icon-base bx bx-pie-chart-alt icon-sm"></span> 
                                                            ${formattedDate || 'No Date available.'}

                                                        </button>
                                                        <div style="font-size:0.8rem;">
                                                            <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                            <span>Within 60h</span>
                                                        </div>
                                                    </div>`
                                                        : ''
                                                }

                                             <div class="d-flex align-items-center mb-3 fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span> 
                                                    ${formattedDate || 'No Date available.'}

                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to Resolution</p>
                                                    <span>Within 48h</span>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center fs-6">
                                                <button type="button" class="btn rounded-pill btn-outline-secondary me-3 p-1" style="font-size:12px;">
                                                    <span class="icon-base bx bx-pie-chart-alt icon-sm"></span>
                                                    ${formattedDate || 'No Date available.'}
                                                </button>
                                                <div style="font-size:0.8rem;">
                                                    <p class="mb-0 text-dark fw-semibold">Time to First Response</p>
                                                    <span>Within 12h</span>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                 <div id ="queryrating"> </div>

                              
                            </div>

                        </div>
                    `;

                    // Render messages dynamically
                    let messageHtml = '';
                    querySingleMsg.forEach(function(msg) {

                        const datetime = msg.datetime;
                        let formattedDatemsg = 'No Msg Date';
                        if (datetime) {
                            const dateObjmsg = new Date(datetime);
                            // Format: 'Apr 10 03:30 PM'
                            const optionsmsg = {
                                month: 'short',
                                day: '2-digit',
                                hour: '2-digit',
                                minute: '2-digit',
                                hour12: true,
                            };

                            formattedDatemsg = dateObjmsg.toLocaleString('en-US', optionsmsg);
                        }

                        messageHtml += `
                            <div class="col-lg-12 mt-3">
                                <div class="card">
                                    <div class="card-body d-flex align-items-start">
                                        <div class="avatar me-3">
                                            <span class="avatar-initial rounded-circle bg-label-danger">${name}</span>
                                        </div>
                                        <div>
                                            <strong>${customerName} ${formattedDatemsg}</strong>
                                            <p class="mb-1">${msg.message || 'No Messages available.'}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    });

                    $('#queryMessages').html(messageHtml);

                    // Render messages dynamically
                    let messageHtmlrating = '';

                    if (Array.isArray(queryRating)) {
                        queryRating.forEach(function(rating) {
                            if (rating.status === "Cancel") {
                                let stars = '';

                                for (let i = 0; i < rating.rating; i++) {
                                    stars += '<i class="fa fa-star checked"></i>';
                                }

                                messageHtmlrating += `
                                    <div class="accordion mt-3" id="accordionExample">
                                        <!-- Second Accordion: Details -->
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingTwo">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                    Details
                                                </button>
                                            </h2>
                                             <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <p>Assignee:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Assigne Name .'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Reporter:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Request Type:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Service Type.'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Priority:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <span class="badge bg-danger">High</span>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Label:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <span class="badge bg-primary">Demo-Desk</span>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Satisfaction: </p>
                                                        </div>
                                                    
                                                        <div class="col-6 text-end">
                                                        
                                                            <span class="text-warning">
                                                            
                                                                ${stars || 'No Rating available.'}
                                                            </span>
                                                                        
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        `;
                            }else if (rating.status === "Resolved") {
                                let stars = '';

                                for (let i = 0; i < rating.rating; i++) {
                                    stars += '<i class="fa fa-star checked"></i>';
                                }

                                messageHtmlrating += `
                                     <div class="accordion mt-3" id="accordionExample">
                                        <!-- Second Accordion: Details -->
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingTwo">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                    Details
                                                </button>
                                            </h2>
                                             <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <div class="row">
                                                        <div class="col-6">
                                                            <p>Assignee:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Reporter:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Request Type:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Priority:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <span class="badge bg-danger">High</span>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Label:</p>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <span class="badge bg-primary">Demo-Desk</span>
                                                        </div>

                                                        <div class="col-6">
                                                            <p>Satisfaction: </p>
                                                        </div>
                                                    
                                                        <div class="col-6 text-end">
                                                        
                                                            <span class="text-warning">
                                                            
                                                                ${stars || 'No Rating available.'}
                                                            </span>
                                                                        
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }else {

                                // messageHtmlrating += `
                                //      <div class="accordion mt-3" id="accordionExample">
                                //         <!-- Second Accordion: Details -->
                                //         <div class="accordion-item">
                                //             <h2 class="accordion-header" id="headingTwo">
                                //                 <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                //                     Details
                                //                 </button>
                                //             </h2>
                                //              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                //                 <div class="accordion-body">
                                //                     <div class="row">
                                //                         <div class="col-6">
                                //                             <p>Assignee:</p>
                                //                         </div>
                                //                         <div class="col-6 text-end">
                                //                             <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                                //                         </div>

                                //                         <div class="col-6">
                                //                             <p>Reporter:</p>
                                //                         </div>
                                //                         <div class="col-6 text-end">
                                //                             <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                                //                         </div>

                                //                         <div class="col-6">
                                //                             <p>Request Type:</p>
                                //                         </div>
                                //                         <div class="col-6 text-end">
                                //                             <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                                //                         </div>

                                //                         <div class="col-6">
                                //                             <p>Priority:</p>
                                //                         </div>
                                //                         <div class="col-6 text-end">
                                //                             <span class="badge bg-danger">High</span>
                                //                         </div>

                                //                         <div class="col-6">
                                //                             <p>Label:</p>
                                //                         </div>
                                //                         <div class="col-6 text-end">
                                //                             <span class="badge bg-primary">Demo-Desk</span>
                                //                         </div>

                                //                         <div class="col-6">
                                //                             <p>Satisfaction: </p>
                                //                         </div>
                                                    
                                //                         <div class="col-6 text-end">
                                                        
                                //                             <span class="text-warning">
                                                            
                                                               
                                //                             </span>
                                                                        
                                //                         </div>

                                //                     </div>
                                //                 </div>
                                //             </div>
                                //         </div>
                                //     </div>
                                // `;

                            }
                            
                            // if (rating.status === "Waiting for support"){
                            //     messageHtmlrating += `
                            //          <div class="accordion mt-3" id="accordionExample">
                            //             <!-- Second Accordion: Details -->
                            //             <div class="accordion-item">
                            //                 <h2 class="accordion-header" id="headingTwo">
                            //                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            //                         Details
                            //                     </button>
                            //                 </h2>
                            //                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            //                     <div class="accordion-body">
                            //                         <div class="row">
                            //                             <div class="col-6">
                            //                                 <p>Assignee:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Reporter:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Request Type:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Priority:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-danger">High</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Label:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-primary">Demo-Desk</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Satisfaction: </p>
                            //                             </div>
                                                    
                            //                             <div class="col-6 text-end">
                                                        
                            //                                 <span class="text-warning">
                                                            
                            //                                     ${data.status || 'No Name available.'}
                            //                                 </span>
                                                                        
                            //                             </div>

                            //                         </div>
                            //                     </div>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     `;

                            // }else if (rating.status === "In Progress"){
                            //     messageHtmlrating += `
                            //          <div class="accordion mt-3" id="accordionExample">
                            //             <!-- Second Accordion: Details -->
                            //             <div class="accordion-item">
                            //                 <h2 class="accordion-header" id="headingTwo">
                            //                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            //                         Details
                            //                     </button>
                            //                 </h2>
                            //                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            //                     <div class="accordion-body">
                            //                         <div class="row">
                            //                             <div class="col-6">
                            //                                 <p>Assignee:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Reporter:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Request Type:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Priority:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-danger">High</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Label:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-primary">Demo-Desk</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Satisfaction: </p>
                            //                             </div>
                                                    
                            //                             <div class="col-6 text-end">
                                                        
                            //                                 <span class="text-warning">
                                                            
                            //                                    ${data.status || 'No Name available.'}
                            //                                 </span>
                                                                        
                            //                             </div>

                            //                         </div>
                            //                     </div>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     `;

                            // }else if (rating.status === "Pending"){
                            //     messageHtmlrating += `
                            //          <div class="accordion mt-3" id="accordionExample">
                            //             <!-- Second Accordion: Details -->
                            //             <div class="accordion-item">
                            //                 <h2 class="accordion-header" id="headingTwo">
                            //                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            //                         Details
                            //                     </button>
                            //                 </h2>
                            //                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            //                     <div class="accordion-body">
                            //                         <div class="row">
                            //                             <div class="col-6">
                            //                                 <p>Assignee:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Reporter:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Request Type:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Priority:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-danger">High</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Label:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-primary">Demo-Desk</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Satisfaction: </p>
                            //                             </div>
                                                    
                            //                             <div class="col-6 text-end">
                                                        
                            //                                 <span class="text-warning">
                                                            
                            //                                     ${data.status || 'No Name available.'}
                            //                                 </span>
                                                                        
                            //                             </div>

                            //                         </div>
                            //                     </div>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     `;

                            // }else if (rating.status === "EscalateId"){
                            //     messageHtmlrating += `
                            //          <div class="accordion mt-3" id="accordionExample">
                            //             <!-- Second Accordion: Details -->
                            //             <div class="accordion-item">
                            //                 <h2 class="accordion-header" id="headingTwo">
                            //                     <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            //                         Details
                            //                     </button>
                            //                 </h2>
                            //                  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            //                     <div class="accordion-body">
                            //                         <div class="row">
                            //                             <div class="col-6">
                            //                                 <p>Assignee:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${data.assigne_name || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Reporter:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-user-circle" style="font-size: 1.3rem;"></i> ${customerName || 'No Customer Name .'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Request Type:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <p><i class="fas fa-desktop" style="font-size: 1.2rem;"></i> ${data.service_type || 'No Name available.'}</p>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Priority:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-danger">High</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Label:</p>
                            //                             </div>
                            //                             <div class="col-6 text-end">
                            //                                 <span class="badge bg-primary">Demo-Desk</span>
                            //                             </div>

                            //                             <div class="col-6">
                            //                                 <p>Satisfaction: </p>
                            //                             </div>
                                                    
                            //                             <div class="col-6 text-end">
                                                        
                            //                                 <span class="text-warning">
                                                            
                            //                                    ${data.status || 'No Name available.'}
                            //                                 </span>
                                                                        
                            //                             </div>

                            //                         </div>
                            //                     </div>
                            //                 </div>
                            //             </div>
                            //         </div>
                            //     `;

                            // }
                        });
                    }

                    $('#queryrating').html(messageHtmlrating);



                    $("#saveButton").click(function(e) {
                            e.preventDefault();
                            var formdata = new FormData($("#commantform")[0]);
                            $.ajax({
                                url: "<?= base_url('BaseController/save_comment'); ?>",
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
            
                                    } else if (response.status === 'success') {
                                    // alert('test');
                                        // $('#reportform')[0].reset();
                                        toastr.success('Message Send Successfully');
                                        window.location.reload();
                                    }
            
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    toastr.error('An error occurred: ' + textStatus);
                                }
                            });
                    });


                    // Toggle description logic
                    const toggleButton = document.getElementById('toggle-details');
                    const description = document.querySelector('.description');

                    toggleButton.addEventListener('click', function () {
                        if (description.style.display === 'none') {
                            description.style.display = 'block';
                            toggleButton.textContent = 'Hide';
                        } else {
                            description.style.display = 'none';
                            toggleButton.textContent = 'Show';
                        }
                    });
                },

                error: function(xhr, status, error) {
                    // Handle any errors that occurred during the request
                    console.error('AJAX request failed: ' + error);
                    alert('Failed to load content. Please try again later.');
                }
            });

        }
    });
</script>

<script>
    // Select the toggle button and the description element
    const toggleButton = document.getElementById('toggle-details');
    const description = document.querySelector('.description');

    // Event listener to toggle visibility
    toggleButton.addEventListener('click', function() {
        // Check if description is visible
        if (description.style.display === 'none') {
            // Show description
            description.style.display = 'block';
            toggleButton.textContent = 'Hide';  
        } else {
            // Hide description
            description.style.display = 'none';
            toggleButton.textContent = 'Show';  
        }
    });



    $('#escalateModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget); 
        var ticketId = button.data('id'); 

        // Update the modal's content
        var modal = $(this);
        modal.find('#ticketIdDisplay').text(ticketId);      
        modal.find('#ticketIdHidden').val(ticketId);        
    });




    $(document).ready(function() {
        $('#closedid').click(function(e) {
            e.preventDefault();
            alert('test')
            var queryId = $(this).data('id');

            if (queryId == '') {
                alert('Please fill in all fields with a valid response');
                return;
            }

            $.ajax({
                url: '<?= base_url("BaseController/close_query"); ?>', 
                type: 'POST',
                data: { queryId: queryId},
                dataType: 'json', 
                success: function(response) {
                    if (response.status === 'error') {
                        if (response.errors.name) {
                            $('#nameError').html(response.errors.name);
                        }   
                    } else if (response.status === 'success') {
                            // $('#escalateform')[0].reset();  
                            // $('#escalateModal').modal('hide'); 
                            toastr.success('Query closed successfully!');
                            window.location.href = '<?= base_url("queuenew") ?>';
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error in Ajax request: ' + error);
                }
            });

        });


        $('#backInprogressBtn').click(function(e) {
            e.preventDefault();
            
            var escalateId = $('#ticketIdHidden').val();
            var descSystem = $('#desc_system').html();  

            if (escalateId == '' || descSystem == '' || descSystem === '<p><br></p>') {
                alert('Please fill in all fields with a valid response');
                return;
            }

            $.ajax({
                url: '<?= base_url("BaseController/save_BackProgress"); ?>', 
                type: 'POST',
                data: { 
                escalateId: escalateId,
                    descSystem: descSystem
                },
                dataType: 'json', 
                success: function(response) {
                
                if (response.status === 'error') {
                            if (response.errors.name) {
                            $('#nameError').html(response.errors.name);
                            }
                            
                        } else if (response.status === 'success') {
                            $('#escalateform')[0].reset();  
                            $('#escalateModal').modal('hide'); 
                            toastr.success('Status Update Successfully');
                            window.location.href = '<?= base_url("queuenew") ?>';
                        }


                
                },
                error: function(xhr, status, error) {
                    alert('Error in Ajax request: ' + error);
                }
            });
        });


        $("#saveButton").click(function(e) {
                  e.preventDefault();
                  var formdata = new FormData($("#commantform")[0]);
                  // formdata.append('description', desc_problem);  
                  $.ajax({
                      url: "<?= base_url('BaseController/save_comment'); ?>",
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
 
                        } else if (response.status === 'success') {
                        //   alert('test');
                            // $('#reportform')[0].reset();
                            toastr.success('Message Send Successfully');
                            window.location.reload();
                        }
 
                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
        });

    });

    
</script>

