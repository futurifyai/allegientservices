<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>

<style>
   
.left-border {
  border-left: none;
}

/* When hover happens */
.left-border:hover {
  border-left: 2px solid blue;
}


.border-around{
    border:1px solid blue;
}
.color-blue-back{
    background-color:#E9F2FF;
    color:#0055CC;
}
.color-back{
    background-color:#DCFFF1;
    color:#216E4E;

}

.selected-person {
    display: none;
}

</style>




<div class="container mt-5">
    <div class="row">
        <div class="col-12">


            <table id="data-table" class="table table-striped table-hover">
              <thead id="original-header">
                <tr>
                    <th>
                        <input type="checkbox" id="select-all" onclick="selectAllCheckboxes()"> 
                    </th>
                    <th class="sortable" onclick="sortTable(0)">Request Type</th>
                    <th class="sortable" onclick="sortTable(1)">Key</th>
                    <th class="sortable" onclick="sortTable(2)">Summary</th>
                    <th class="sortable" onclick="sortTable(3)">Reporter</th>
                    <th class="sortable" onclick="sortTable(4)">Assignee</th>
                    <th class="sortable" onclick="sortTable(5)">Status</th>
                    <th class="sortable" onclick="sortTable(6)">Created</th>
                    <th class="sortable" onclick="sortTable(7)">Time to Resolution</th>
                </tr>
              </thead>

              <thead id="action-buttons" style="display: none;">
                  <tr>
                    <th><input type="checkbox" id="select-all-action" onclick="selectAllActionCheckboxes()"> </th>
                    <th><button class="btn btn-primary" onclick="linkIssue()">Comment</button></th>
                    <th><button class="btn btn-danger" onclick="deleteIssue()">Delete</button></th>
                    <th><button class="btn btn-success" onclick="approveIssue()">Approve</button></th>
                  </tr>
              </thead>


                <tbody>
                
                  

                     <!-- Add New Support Person form Modal -->
                      <div class="modal fade" id="addassigne" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                          <div class="modal-content">
                            <div class="modal-body">
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              <div class="text-center mb-6">
                                <h4 class="mb-2">Add New Support Person</h4>
                              </div>
                              <form class="row g-6" id="addform"  enctype="multipart/form-data">
                              
                                <div class="col-12">
                                  <label class="form-label w-100" for="name"> Name </label>
                                  <div class="input-group input-group-merge">
                                    <input id="name" name="name" class="form-control" type="text" placeholder="Enter Name"/>
                                      <span class="card-type me-n2" id ="nameError"></span>
                                  </div>
                                </div>
                    
                                <div class="col-12 ">
                                  <label class="form-label" for="email"> Email </label>
                                  <input type="text" id="email" name="email" class="form-control" placeholder="Enter Email" />
                                  <span class="card-type me-n2" id ="emailError"></span>
                                </div>

                                <div class="col-12 ">
                                  <label class="form-label" for="phone"> Phone </label>
                                  <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter Phone" />
                                  <span class="card-type me-n2" id= "phoneError"></span>
                                </div>

                               
                    
                                <div class="col-12 text-center">
                                
                                  <button type="submit" id="addbtn" class="btn btn-primary me-3 btn-reset" data-bs-dismiss="modal" aria-label="Close">Save</button>
                                  <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    <!--/ Add New support person Modal -->
                 



                  <?php foreach ($customer_queues as $queues): ?>
                    <!-- <tr> -->
                    <?php if ($queues['assigne_name'] == "UnAssigned") { ?>
                    <tr data-id="<?= $queues['id']; ?>">
                        <td><input type="checkbox" class="row-checkbox" onclick="toggleActionButtons()"></td>
                        <td> <?= $queues['service_type']; ?></td>
                        <td><?= $queues['querykey']; ?></td>
                        <!-- <td><a href=""><?= $queues['summary']; ?></a></td> -->
                        <td><a href="<?= base_url('BaseController/view_queue/'.$queues['id']); ?>"><?= $queues['summary']; ?></a></td>
                        <td><?= $queues['user_fname']; ?></td>
                       

                        <td> 
                          <!-- <i class="fa-regular fa-circle-user" style="margin-right: 8px;"></i>  -->
                          <div class="mb-6 col ecommerce-select2-dropdown"> 
                            <!-- <button type="button" data-bs-toggle="modal" data-bs-target="#addassigne"> Add New </button> -->
                          <label class="form-label mb-1" for="assignPerson"> </label>
                          <div class="position-relative">

                          <?php 
                          if ($queues['assigne_name'] == "UnAssigned") { ?>
                            <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson" class="select2 form-select select2-hidden-accessible" data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                              <option value="">Assign Query Task</option>
                              <?php foreach ($assignData as $person): ?>
                                  <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                              <?php endforeach; ?>
                            </select>
                         <?php }else{ ?>
                           
                        <?php } ?>


                          </div>
                          </div> 
                        </td>



                        <td>
                            
                            <div class="btn-group">
                             
                                <button type="button" class="dropdown-child-color  color-blue-back dropdown-toggle rounded-2 border-around" data-bs-toggle="dropdown" aria-expanded="false">
                                <?= $queues['status']; ?>
                                </button>

                                <ul class="dropdown-menu"> 

                                  <input type="text" name ="name" id = "id" value= "<?= $queues['id']; ?>">
                                  
                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#respondModal" data-id="<?= $queues['id']; ?>">
                                      <span>Respond to customer</span>
                                      <span>→ <span class="dropdown-child-color color-blue-back">Customer For customer</span></span>
                                    </a>
                                  </li>

                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#inProgressModal" data-id="<?= $queues['id']; ?>">
                                      <span>In progress</span>
                                      <span>→ <span class="dropdown-child-color color-blue-back">In progress</span></span>
                                    </a>
                                  </li>
                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#escalateModal" data-id="<?= $queues['id']; ?>">
                                      <span>Escalate</span>
                                      <span>→ <span class="dropdown-child-color  color-blue-back">Escalate</span></span>
                                    </a>
                                  </li>
                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#pendingModal" data-id="<?= $queues['id']; ?>">
                                      <span>Pending</span>
                                      <span>→ <span class="dropdown-child-color color-blue-back">Pending</span></span>
                                    </a>
                                  </li>
                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#cancelModal" data-id="<?= $queues['id']; ?>">
                                      <span>Cancel request</span>
                                      <span>→ <span class="dropdown-child-color color-back">Cancelled</span></span>
                                    </a>
                                  </li>
                                  <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#" data-bs-toggle="modal" data-bs-target="#resolveModal" data-id="<?= $queues['id']; ?>">
                                      <span>Resolve this issue</span>
                                      <span>→ <span class="dropdown-child-color color-back">Resolved</span></span>
                                    </a>
                                  </li>
                                  <li><hr class="dropdown-divider"></li>
                                  <li><a class="dropdown-item" href="#">Separated link</a></li>
                                </ul>
                            </div>
  
                            <!-- Modals -->
                            <!-- Respond to customer Modal -->
                                                  <div class="modal fade" id="respondModal" tabindex="-1" aria-labelledby="respondModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                      <div class="modal-content">
                                                        <div class="modal-header">
                                                          <h5 class="modal-title" id="respondModalLabel">Respond to Customer</h5>
                                                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                        <input type="text" id="respondId" name ="respondId" value="" readonly>
                                                          <p>Are you sure you want to change the status to "Respond to customer"?</p>
                                                          <label>Assignee</label>

                                                          <?php if ($queues['assigne_name'] == "UnAssigned") { ?>
                                                            <select class="form-select" aria-label="Default select example">
                                                              <?php foreach ($assignData as $person): ?>
                                                                  <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                                              <?php endforeach; ?>
                                                            </select>

                                                          <?php }else{ ?>
                                                            <?= $queues['assigne_name']; ?>
                                                          <?php } ?>

                                                          <a href="">Assign to Me</a>

                                                          <div class="text-container mt-2">
                                                            <p>Respond to customer</p>
                                                          </div>
                                                          <div class="form-control p-0">
                                                         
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
        
                                                         
                                                          <div class="comment-editor border-0 pb-6" id="desc_system" name="desc_system">
                                                            <div class="ql-editor ql-blank" contenteditable="true" data-placeholder="Type your response here..."></div>
                                                          </div>
                                                        </div>
  
  
  
                                                        </div>
                                                        <div class="modal-footer">
                                                          <button type="button" class="btn text-primary" data-bs-dismiss="modal">Cancel</button>
                                                          <button type="button" class="btn btn-primary" id="respondBtn">Respond to Customer </button>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>
  
                            <!-- In Progress Modal -->
  
                            <div class="modal fade" id="inProgressModal" tabindex="-1" aria-labelledby="inProgressModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="inProgressModalLabel">In Progress</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                 
                                  <div class="modal-body">
                                    <input type="text" id="inProgressId" name ="inProgressId" value="" readonly>
                                    <p>Are you sure you want to change the status to Inprogress?</p>
                                                          
                                    <!-- Assignee Dropdown -->
                                    <label for="assignee">Assignee</label>
                                    <select class="form-select" aria-label="Default select example" id="assignee">
                                        <option selected>Unassigned</option>
                                        <option value="2">Ashish Bhai</option>
                                        <option value="3">Pushkar</option>
                                    </select>
                                                          
                                    <!-- Assign to Me Link -->
                                    <a href="#" id="assignToMe">Assign to Me</a>
                                                      
                                    <!-- Response Text -->
                                    <div class="text-container mt-2">
                                        <p>Respond to customer</p>
                                    </div>
                                                      
                                    <!-- Quill Text Editor -->
                                    <div class="form-control p-0">
                                        <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                            <div class="d-flex justify-content-start">
                                                <span class="ql-formats me-0">
                                                    <!-- Text Formatting Buttons -->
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
                                                        </svg>
                                                    </button>
                                                    <button class="ql-list" value="bullet" type="button">
                                                        <svg viewBox="0 0 18 18">
                                                            <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4"></line>
                                                            <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9"></line>
                                                            <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14"></line>
                                                            <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4"></line>
                                                        </svg>
                                                    </button>
                                                    <button class="ql-link" type="button">
                                                        <svg viewBox="0 0 18 18">
                                                            <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11"></line>
                                                            <path class="ql-even ql-stroke" d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z"></path>
                                                        </svg>
                                                    </button>
                                                    <button class="ql-image" type="button">
                                                        <svg viewBox="0 0 18 18">
                                                            <rect class="ql-stroke" height="10" width="12" x="3" y="4"></rect>
                                                            <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                        </svg>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                                          
                                        <!-- Quill Editor (contenteditable) -->
                                        <div class="comment-editor border-0 pb-6" id="desc_system" name="desc_system">
                                            <div class="ql-editor ql-blank" contenteditable="true" ></div>
                                        </div>
                                    </div>
                                  </div>
                                                      
                                                      
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="inProgressBtn">In Progess</button>
                                  </div>
                                </div>
                              </div>
                            </div>
  
                            <!-- Escalate Modal -->
                            <div class="modal fade" id="escalateModal" tabindex="-1" aria-labelledby="escalateModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="escalateModalLabel">Escalate</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <input type="text" name ="name" id = "id" value= "<?= $queues['id']; ?>">
                                  <div class="modal-body">
                                  <input type="text" id="escalateId" name ="escalateId" value="" readonly>
                                    <p>Are you sure you want to change the status to Escalate?</p>
                                    <label>Assignee</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Unassigned</option>
                                      <option value="2">Ashish Bhai</option>
                                      <option value="3">Pushkar</option>
                                    </select>
                                    <a href="">Assign to Me</a>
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
                                <div class="ql-editor ql-blank" contenteditable="true"></div>
                              </div>
                              </div>
  
  
  
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="escalateBtn">Escalate</button>
                                  </div>
                                </div>
                              </div>
                            </div>
  
                            <!-- Pending Modal -->
                            <div class="modal fade" id="pendingModal" tabindex="-1" aria-labelledby="pendingModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="pendingModalLabel">Pending</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <input type="text" name ="name" id = "id" value= "<?= $queues['id']; ?>">
                                  <div class="modal-body">
                                  <input type="text" id="pendingId" name ="pendingId" value="" readonly>
                                    <p>Are you sure you want to change the status to "Pending"?</p>
                                    <label>Link Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Block</option>
                                      <option value="2">Clones</option>
                                      <option value="3">Duplicates</option>
                                    </select>
                                    <label>Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected></option>
                                      <option value="2">Kam nhi kr rha </option>
                                      <option value="3">It support do</option>
                                    </select>
                                    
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
                                <div class="ql-editor ql-blank" contenteditable="true"></div>
                              </div>
                              </div>
  
  
  
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="pendingBtn">Pending</button>
                                  </div>
                                </div>
                              </div>
                            </div>
  
                            <!-- Cancel Modal -->
                            <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="cancelModalLabel">Cancel Request</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                 
                                  <div class="modal-body">
                                  <input type="text" id="cancelId" name ="cancelId" value="" readonly>
                                    <p>Are you sure you want to change the status to Cancelled?</p>
                                    <label>Resolution</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Please Select</option>
                                      <option value="2">Won't go</option>
                                      <option value="3">Duplicates</option>
                                      <option value="3">Declined</option>
                                    </select>
                                    <label class="mt-2">Link Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Block</option>
                                      <option value="2">Clones</option>
                                      <option value="3">Duplicates</option>
                                    </select>
                                    <label class="mt-2">Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected></option>
                                      <option value="2">Kam nhi kr rha </option>
                                      <option value="3">It support do</option>
                                    </select>
                                    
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
                                <div class="ql-editor ql-blank" contenteditable="true"></div>
                              </div>
                              </div>
  
  
  
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="cancelBtn">Cancel Request</button>
                                  </div>
                                </div>
                              </div>
                            </div>
  
                            <!-- Resolve Modal -->
                            <div class="modal fade" id="resolveModal" tabindex="-1" aria-labelledby="resolveModalLabel" aria-hidden="true">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title" id="resolveModalLabel">Resolve Issue</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                  </div>
                                  <div class="modal-body">

                                  <input type="text" id="resolveId" name ="resolveId" value="" readonly>
                                    <p>Are you sure you want to change the status to Resolved</p>
                                    <label>Resolution</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Please Select</option>
                                      <option value="2">Won't go</option>
                                      <option value="3">Duplicates</option>
                                      <option value="3">Declined</option>
                                    </select>
                                    <label class="mt-2">Link Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected>Block</option>
                                      <option value="2">Clones</option>
                                      <option value="3">Duplicates</option>
                                    </select>
                                    <label class="mt-2">Issue</label>
                                    <select class="form-select" aria-label="Default select example">
                                      <option selected></option>
                                      <option value="2">Kam nhi kr rha </option>
                                      <option value="3">It support do</option>
                                    </select>
                                    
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
                                <div class="ql-editor ql-blank" contenteditable="true"></div>
                              </div>
                              </div>
  
  
  
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="resolveBtn">Resolved</button>
                                  </div>
                                </div>
                              </div>
                            </div>
  
                          </td>



                        <td> <?= date('d/M/y', strtotime($queues['currentdate'])); ?> </td>
                        <td class="text-danger"><?= date('M d h:i A', strtotime($queues['datetime'] . ' +8 days')); ?>
                        </td>
                    </tr>
                    <?php } ?>
                  <?php endforeach; ?>

                </tbody>
            </table> 
           
        </div>
    </div>
</div>


                    
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

  //<-----------Start Send Id In Model --------------->
  $(document).ready(function() {
    $(".dropdown-item").click(function() {
        var queueId = $(this).data('id');
        var targetModal = $(this).data('bs-target');
        
        $(targetModal).find("input[type='text']").val(queueId);
    });
});

//<--------------------  End Send model ID ---------------->


$(document).ready(function() {
    // Bind a change event to the select box
    $('#assignPerson_<?= $queues['id']; ?>').on('change', function() {

        var selectedPersonId = $(this).val(); // Get the selected value
        var selectedPersonName = $(this).find('option:selected').text(); 

        // If a person is selected
        if (selectedPersonId) {
            // Hide the select box
            $(this).hide();

            // Show the selected person's name in the span
            $('#selectedPerson_<?= $queues['id']; ?>').text(selectedPersonName).show();
        } else {
            // If no person is selected, show the select box again and hide the span
            $(this).show();
            $('#selectedPerson_<?= $queues['id']; ?>').hide();
        }
    });
});


    $(document).ready(function() {
      $('.select2').select2();

     

        $('select[name="assignPerson"]').on('change', function() {
          alert('Are You Sure Assigned this Task For Support!')
          var queue_id = $(this).closest('tr').data('id');
          var assign_id = $(this).val();

        
            if (assign_id && queue_id) {
                  $.ajax({
                      url: '<?= base_url('BaseController/save_assignData'); ?>', 
                      method: 'POST',
                      data: {
                          assign_id: assign_id,
                          queue_id: queue_id
                      },
                      success: function(response) {
                        if (response.status === 'error') {
                            toastr.success('An error occurred');
                        } else if (response.status === 'success') {
                            toastr.success('Data Save Successfully');
                            window.location.href = response.queuenew;  
                        }

                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        toastr.error('An error occurred: ' + textStatus);
                    }
                  });

            }
        });
    });
</script>


<!-- Quill JS Initialization -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

   <!-- Bootstrap JS and dependencies (CDN links) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 
<?php $this->load->view('admin/common/footer');?>

<script>
     $(document).ready(function(){
 
      $(document).on('click', '.open-delete-modal', function() {
            const serviceId = $(this).data('id');
            // alert(serviceId) ;
            $('#deleteId').val(serviceId);
        });
     
 
      
        $("#addbtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#addform")[0]);
                
                        $.ajax({
                            url: '<?= base_url('BaseController/save_assigneParson'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(response) {
                        
                              if (response.status === 'error') {
                                if (response.errors.name) {
                                  $('#nameError').html(response.errors.name);
                                }
                                if (response.errors.email) {
                                    $('#emailError').html(response.errors.email);
                                }
                                if (response.errors.phone) {
                                    $('#phoneError').html(response.errors.phone);
                                }
                                

                              } else if (response.status === 'success') {
                                  $('#addform')[0].reset();
                                  toastr.success('Data Save Successfully');
                                  // window.location.href = response.view_url;  
                              }

                          },
                          error: function(jqXHR, textStatus, errorThrown) {
                              toastr.error('An error occurred: ' + textStatus);
                          }

                      
                        });
        });
 
 
    });
 
 
 
</script>
 
 
 