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


.border-around {
    border: 1px solid blue;
}

.color-blue-back {
    background-color: #E9F2FF;
    color: #0055CC;
}

.color-back {
    background-color: #DCFFF1;
    color: #216E4E;

}

.selected-person {
    display: none;
}

th {
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

td {
    /* white-space: nowrap;
    overflow: hidden; */
    text-overflow: ellipsis;
}

.dayContainer {
    min-width: 246.875px !important;
    max-width: 307.875px !important;
}
</style>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Date picker Link -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>



<div class="container mt-5">
    <div class="row card p-4">

        <form class="row g-3  p-3 rounded shadow-sm">
            <div class="col-md-2">
                <label for="query_type" class="form-label"> Request type</label>
                <input type="text" class="form-control" name="query_type" id="query_type" placeholder="Request Type">
            </div>

            <div class="col-md-2">
                <label for="key" class="form-label"> Query Key </label>
                <input type="text" class="form-control" name="key" id="key" placeholder="Query Key">
            </div>

            <div class="col-md-3">
                <label for="dateRangePicker" class="form-label"> Select Date </label>
                <input type="text" id="dateRangePicker" class="form-control flatpickr-range"
                    placeholder="Start Date to End Date" readonly="readonly">

                <input type="hidden" name="start_date" id="start_date">
                <input type="hidden" name="end_date" id="end_date">
            </div>

            <div class="col-md-3">
            </div>
        </form>

        <div class="col-12 p-2 table-responsive">
            <table id="data-table" class="table table-bordered table-hover table-striped">
                <thead id="original-header">
                    <tr>
                        <th class="sortable" onclick="sortTable(0)">Request Type</th>
                        <th class="sortable" onclick="sortTable(1)">Key</th>
                        <th class="sortable" onclick="sortTable(2)">Summary</th>
                        <th class="sortable" onclick="sortTable(3)">Reporter</th>
                        <th class="sortable" onclick="sortTable(4)">Assignee</th>
                        <th class="sortable" onclick="sortTable(5)">Created</th>
                        <th class="sortable" onclick="sortTable(6)">Time to Resolution</th>
                        <th class="sortable" onclick="sortTable(7)">Status</th>
                        <th class="sortable" onclick="sortTable(8)">Action</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- Add New Support Person form Modal -->
                    <div class="modal fade" id="addassigne" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                    <div class="text-center mb-6">
                                        <h4 class="mb-2">Add New Support Person</h4>
                                    </div>
                                    <form class="" id="addform" enctype="multipart/form-data">

                                        <div class="col-12">
                                            <label class="form-label w-100" for="name"> Name </label>
                                            <div class="input-group input-group-merge">
                                                <input id="name" name="name" class="form-control" type="text"
                                                    placeholder="Enter Name" />
                                                <span class="card-type me-n2" id="nameError"></span>
                                            </div>
                                        </div>

                                        <div class="col-12 ">
                                            <label class="form-label" for="email"> Email </label>
                                            <input type="text" id="email" name="email" class="form-control"
                                                placeholder="Enter Email" />
                                            <span class="card-type me-n2" id="emailError"></span>
                                        </div>

                                        <div class="col-12 ">
                                            <label class="form-label" for="phone"> Phone </label>
                                            <input type="text" id="phone" name="phone" class="form-control"
                                                placeholder="Enter Phone" />
                                            <span class="card-type me-n2" id="phoneError"></span>
                                        </div>



                                        <div class="col-12 text-center">

                                            <button type="submit" id="addbtn" class="btn btn-primary me-3 btn-reset"
                                                data-bs-dismiss="modal" aria-label="Close">Save</button>
                                            <button type="reset" class="btn btn-label-secondary btn-reset"
                                                data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/ Add New support person Modal -->

                    <?php if (!empty($customer_queues)): ?>
                    <?php foreach ($customer_queues as $queues): ?>
                    <!-- <tr> -->
                    <tr data-id="<?= $queues['id']; ?>">
                                <?php
                                        $service_type = $queues['service_type'];
                                        switch ($service_type) {
                                            case 'Get IT help':
                                            $cls = 'bg-label-warning';
                                            break;
                                            
                                            case 'Account IT help':
                                              $cls = 'bg-label-success';
                                              break; 

                                            default:
                                            $cls = 'bg-label-secondary';
                                        }
                                      ?>
                        <td> <span class="badge <?= $cls; ?>"><?= htmlspecialchars($service_type); ?></span></td> 

                        <!-- <td> <?= $queues['service_type']; ?></td> -->
                        <td style="white-space: nowrap;"> <a href="<?= base_url('BaseController/view_queue/'.$queues['id']); ?>"><?= $queues['querykey']; ?></a></td>


                        <?php
                            $summary = $queues['summary']; 
                            $words = explode(' ', $summary); 
                            $smy = implode(' ', array_slice($words, 0, 2)); 
                          ?>

                        <td><?= $smy; ?></td>
                        <td><?= $queues['user_fname']; ?></td>


                        <td>
                            <!-- <i class="fa-regular fa-circle-user" style="margin-right: 8px;"></i>  -->
                            <div class="mb-6 col ecommerce-select2-dropdown">
                                <!-- <button type="button" data-bs-toggle="modal" data-bs-target="#addassigne"> Add New </button> -->
                                <label class="form-label mb-1" for="assignPerson"> </label>
                                <div class="position-relative">

                                    <?php 
                            $type = $this->session->userdata('user_type');
                            if ($type == "superadmin") { 

                                if ($queues['assigne_name'] == "UnAssigned") { ?>
                                    <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson"
                                        class="select2 form-select select2-hidden-accessible"
                                        data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                        <option value="">Assign Query Task</option>
                                        <?php foreach ($assignData as $person): ?>
                                        <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php }else{ ?>
                                    <?= $queues['assigne_name']; ?>
                                    <?php } ?>


                                    <?php }else if ($type == "admin"){ 

                                if ($queues['assigne_name'] == "UnAssigned") { ?>
                                    <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson"
                                        class="select2 form-select select2-hidden-accessible"
                                        data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                        <option value="">Assign Query Task</option>
                                        <?php foreach ($assignData as $person): ?>
                                        <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php }else{ ?>
                                    <?= $queues['assigne_name']; ?>
                                    <?php } ?>

                                    <?php }else{

                                if ($queues['assigne_name'] == "UnAssigned") { ?>
                                    <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson"
                                        class="select2 form-select select2-hidden-accessible"
                                        data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                        <option value="">Assign Query Task</option>
                                        <?php foreach ($assignData as $person): ?>
                                        <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php }else{ ?>
                                    <?= $queues['assigne_name']; ?>
                                    <?php } ?>

                                    <?php } ?>

                                </div>
                            </div>
                        </td>



                        <td style="white-space: nowrap; overflow: hidden;">
                            <?= date('d-m-Y', strtotime($queues['currentdate'])); ?> </td>
                        <td class="text-danger"><?= date('M d h:i A', strtotime($queues['datetime'] . ' +8 days')); ?>
                        </td>

                        <td>

                          <?php
                                $status = $queues['status'];
                                switch (strtolower($status)) {
                                    case 'in progress':
                                        $cls = 'btn-primary';
                                        break;

                                    case 'waiting for support':
                                        $cls = 'btn-warning';
                                        break;

                                    case 'pending':
                                        $cls = 'bg-info text-white';
                                        break;

                                    case 'resolved':
                                        $cls = 'bg-success text-white';
                                        break;

                                    case 'cancel':
                                        $cls = 'bg-danger text-white';
                                        break;

                                    case 'escalate':
                                        $cls = 'bg-danger text-white';
                                        break;

                                    default:
                                        $cls = 'bg-secondary';
                                }
                                ?>

                            <button type="button"
                                class="btn <?= $cls; ?> dropdown-child-color dropdown-toggle rounded-2" style="height:1.6rem;"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <?= htmlspecialchars($status); ?>
                            </button>


                            <ul class="dropdown-menu">

                                <!-- <input type="text" name ="name" id = "id" value= "<?= $queues['id']; ?>"> -->

                                <?php if ($queues['status'] == "Waitnig For Customer") { ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#escalateModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Escalate</span>
                                        <span>→ <span
                                                class="dropdown-child-color  color-blue-back">Escalate</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" id="supportBtn"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Respond to Support</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">Waiting For Support
                                                test</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#cancelModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Cancel request</span>
                                        <span>→ <span class="dropdown-child-color color-back">Cancelled</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#resolveModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Resolve this issue</span>
                                        <span>→ <span class="dropdown-child-color color-back">Resolved</span></span>
                                    </a>
                                </li>

                                <?php } else if ($queues['status'] == "EscalateId") { ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#inProgressModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>In progress</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">In
                                                progress</span></span>
                                    </a>
                                </li>

                                <?php } else if ($queues['status'] == "In Progress") { ?>


                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#pendingModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Pending</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">Pending</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#cancelModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Cancel request</span>
                                        <span>→ <span class="dropdown-child-color color-back">Cancelled</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#resolveModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Resolve this issue</span>
                                        <span>→ <span class="dropdown-child-color color-back">Resolved</span></span>
                                    </a>
                                </li>

                                <?php } else if ($queues['status'] == "Pending") { ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#respondModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Respond to customer</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">Waiting For
                                                Customer</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#inProgressModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>In progress</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">In
                                                progress</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#cancelModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Cancel request</span>
                                        <span>→ <span class="dropdown-child-color color-back">Cancelled</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#resolveModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Resolve this issue</span>
                                        <span>→ <span class="dropdown-child-color color-back">Resolved</span></span>
                                    </a>
                                </li>

                                <?php } else if ($queues['status'] == "Cancel") { ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#respondModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span> Closed </span>
                                        <span>→ <span class="dropdown-child-color color-blue-back"> Closed
                                            </span></span>
                                    </a>
                                </li>

                                <?php } else if ($queues['status'] == "Resolved") { ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#inProgressModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>In progress</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">In
                                                progress</span></span>
                                    </a>
                                </li>

                                <?php }else{ ?>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#respondModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Respond to customer</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">Waiting For
                                                Customer</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#inProgressModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>In progress</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">In
                                                progress</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#escalateModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Escalate</span>
                                        <span>→ <span
                                                class="dropdown-child-color  color-blue-back">Escalate</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#pendingModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Pending</span>
                                        <span>→ <span class="dropdown-child-color color-blue-back">Pending</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#cancelModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Cancel request</span>
                                        <span>→ <span class="dropdown-child-color color-back">Cancelled</span></span>
                                    </a>
                                </li>

                                <li class="left-border">
                                    <a class="dropdown-item d-flex justify-content-between" href="#"
                                        data-bs-toggle="modal" data-bs-target="#resolveModal"
                                        data-id="<?= $queues['id']; ?>">
                                        <span>Resolve this issue</span>
                                        <span>→ <span class="dropdown-child-color color-back">Resolved</span></span>
                                    </a>
                                </li>

                                <?php } ?>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li><a class="dropdown-item" href="#">Separated link</a></li>
                            </ul>


                        </td>

                        <td><a href="<?= base_url('BaseController/view_queue/'.$queues['id']); ?>"> View </a></td>

                    </tr>

                    <!-- Modals -->
                    <!-- Respond to customer Modal -->
                    <div class="modal fade" id="respondModal" tabindex="-1" aria-labelledby="respondModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="respondform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="respondModalLabel">Respond to Customer</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="text" id="respondId" name="respondId" value="" readonly>


                                        <div class="text-container mt-2">
                                            <p>Respond to customer</p>
                                        </div>
                                        <div class="form-control p-0">

                                            <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                <div class="d-flex justify-content-start">
                                                    <span class="ql-formats me-0">

                                                        <button class="ql-bold" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5"
                                                                    y1="5.5" y2="5.5"></line>
                                                                <path class="ql-fill"
                                                                    d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109">
                                                                </path>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z">
                                                                </path>
                                                            </svg>
                                                        </button>

                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                                <polyline class="ql-even ql-fill"
                                                                    points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12">
                                                                </polyline>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>


                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank" contenteditable="true"
                                                    data-placeholder="Type your response here...">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn text-primary"
                                            data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary" id="respondBtn">Respond to
                                            Customer </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- In Progress Modal -->

                    <div class="modal fade" id="inProgressModal" tabindex="-1" aria-labelledby="inProgressModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="progressform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="inProgressModalLabel">In Progress</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="text" id="inProgressId" name="inProgressId" value="" readonly>
                                        <!-- <p>Are you sure you want to change the status to Inprogress?</p>                                                   -->
                                        <!-- Response Text -->
                                        <div class="text-container mt-2">
                                            <h5>Respond to customer</h5>
                                            <p>Your comment will be visible to customers. Embed attachments to make them
                                                visible to customers.</p>
                                        </div>

                                        <!-- Quill Text Editor -->
                                        <div class="form-control p-0">
                                            <div class="comment-toolbar border-0 border-bottom ql-toolbar ql-snow">
                                                <div class="d-flex justify-content-start">
                                                    <span class="ql-formats me-0">
                                                        <!-- Text Formatting Buttons -->
                                                        <button class="ql-bold" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Quill Editor (contenteditable) -->
                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank inProgress" contenteditable="true"></div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" id="inProgressBtn">In
                                            Progess</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Escalate Modal -->
                    <div class="modal fade" id="escalateModal" tabindex="-1" aria-labelledby="escalateModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="escalateform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="escalateModalLabel">Escalate</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="text" id="escalateId" name="escalateId" value="" readonly>
                                        <p>Are you sure you want to change the status to Escalate?</p>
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
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5"
                                                                    y1="5.5" y2="5.5"></line>
                                                                <path class="ql-fill"
                                                                    d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                                <polyline class="ql-even ql-fill"
                                                                    points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12">
                                                                </polyline>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Comment Editor -->
                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank escalate" contenteditable="true"></div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" id="escalateBtn">Escalate</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Pending Modal -->
                    <div class="modal fade" id="pendingModal" tabindex="-1" aria-labelledby="pendingModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="pendingform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="pendingModalLabel">Pending</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="text" id="pendingId" name="pendingId" value="" readonly>
                                        <!-- <p>Are you sure you want to change the status to "Pending"?</p> -->
                                        <label>Linked Issue</label>
                                        <select class="form-select" aria-label="Default select example" name="linked"
                                            id="linked">

                                            <option value="Blocks">Blocks</option>
                                            <option value="is_Blocked_by">is Blocked by</option>
                                            <option value="Clones">Clones</option>
                                            <option value="is_Clones_by">is Clones by </option>
                                            <option value="Duplicated"> Duplicated </option>
                                            <option value="is_Duplicated_by"> is Duplicated by </option>
                                            <option value="Causes"> Causes </option>
                                            <option value="is_Cause_by"> is Causes by </option>
                                            <option value="Relatedto"> Related to </option>
                                        </select>


                                        <!-- <label>Issue</label>
                                    <select class="form-select" aria-label="Default select example" name ="issue" id ="issue">
                                      <option selected></option>
                                      <?php foreach ($customer_queues as $queues): ?>
                                      <option value=""><?= $queues['querykey']; ?> - <?= $queues['summary']?> </option>
                                      <?php endforeach; ?>
                                      
                                    </select> -->



                                        <label>Pending Reason</label>
                                        <select class="form-select" aria-label="Default select example" name="pending"
                                            id="pending">
                                            <option value="none"> None </option>
                                            <option value="More_info_Required"> More info Required </option>
                                            <option value="Awaiting_approval"> Awaiting approval </option>
                                            <option value="Pending_on_change_request"> Pending on change request
                                            </option>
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
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5"
                                                                    y1="5.5" y2="5.5"></line>
                                                                <path class="ql-fill"
                                                                    d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                                <polyline class="ql-even ql-fill"
                                                                    points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12">
                                                                </polyline>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Comment Editor -->
                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank pending" contenteditable="true"></div>
                                            </div>
                                        </div>



                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" id="pendingBtn">Pending</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Cancel Modal -->
                    <div class="modal fade" id="cancelModal" tabindex="-1" aria-labelledby="cancelModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="cancelform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="cancelModalLabel">Cancel Request</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                        <input type="text" id="cancelId" name="cancelId" value="" readonly>
                                        <p>Are you sure you want to change the status to Cancelled?</p>
                                        <label>Resolution</label>
                                        <select class="form-select" aria-label="Default select example"
                                            name="resolution" id="resolution">
                                            <option selected>Please Select</option>
                                            <option value="done">Done</option>
                                            <option value="won't_do">Won't Do</option>
                                            <option value="duplicate">Duplicate</option>
                                            <option value="declined">Declined</option>
                                        </select>

                                        <label class="mt-2">Link Issue</label>
                                        <select class="form-select" aria-label="Default select example"
                                            name="linkedcancel" id="linkedcancel">
                                            <option value="Blocks">Blocks</option>
                                            <option value="is_Blocked_by">is Blocked by</option>
                                            <option value="Clones">Clones</option>
                                            <option value="is_Clones_by">is Clones by </option>
                                            <option value="Duplicated"> Duplicated </option>
                                            <option value="is_Duplicated_by"> is Duplicated by </option>
                                            <option value="Causes"> Causes </option>
                                            <option value="is_Cause_by"> is Causes by </option>
                                            <option value="Relatedto"> Related to </option>
                                        </select>

                                        <!-- <label>Issue</label>
                                    <select class="form-select" aria-label="Default select example" name ="issuecancal" id ="issuecancal">
                                      <option selected></option>
                                      <?php foreach ($customer_queues as $queues): ?>
                                      <option value="<?= $queues['querykey']; ?>"><?= $queues['querykey']; ?> - <?= $queues['summary']?> </option>
                                      <?php endforeach; ?>
                                      
                                    </select> -->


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
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5"
                                                                    y1="5.5" y2="5.5"></line>
                                                                <path class="ql-fill"
                                                                    d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                                <polyline class="ql-even ql-fill"
                                                                    points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12">
                                                                </polyline>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Comment Editor -->
                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank cancel" contenteditable="true"></div>
                                            </div>
                                        </div>



                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" id="cancelBtn">Cancel
                                            Request</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Resolve Modal -->
                    <div class="modal fade" id="resolveModal" tabindex="-1" aria-labelledby="resolveModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form class="" id="resolveform" enctype="multipart/form-data">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="resolveModalLabel">Resolve Issue</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">

                                        <input type="text" id="resolveId" name="resolveId" value="" readonly>
                                        <p>Are you sure you want to change the status to Resolved</p>
                                        <label>Resolution</label>
                                        <select class="form-select" aria-label="Default select example"
                                            name="resolutionresolve" id="resolutionresolve">
                                            <option selected>Please Select</option>
                                            <option value="done">Done</option>
                                            <option value="won't_do">Won't Do</option>
                                            <option value="duplicate">Duplicate</option>
                                            <option value="declined">Declined</option>
                                        </select>

                                        <label class="mt-2">Link Issue</label>
                                        <select class="form-select" aria-label="Default select example"
                                            name="linkedresolve" id="linkedresolve">
                                            <option value="Blocks">Blocks</option>
                                            <option value="is_Blocked_by">is Blocked by</option>
                                            <option value="Clones">Clones</option>
                                            <option value="is_Clones_by">is Clones by </option>
                                            <option value="Duplicated"> Duplicated </option>
                                            <option value="is_Duplicated_by"> is Duplicated by </option>
                                            <option value="Causes"> Causes </option>
                                            <option value="is_Cause_by"> is Causes by </option>
                                            <option value="Relatedto"> Related to </option>
                                        </select>

                                        <!-- <label>Issue</label>
                                    <select class="form-select" aria-label="Default select example" name ="issueresolve" id ="issueresolve">
                                      <option selected></option>
                                      <?php foreach ($customer_queues as $queues): ?>
                                      <option value=""><?= $queues['querykey']; ?> - <?= $queues['summary']?> </option>
                                      <?php endforeach; ?>
                                      
                                    </select>
                                    -->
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
                                                                <path class="ql-stroke"
                                                                    d="M5,4H9.5A2.5,2.5,0,0,1,12,6.5v0A2.5,2.5,0,0,1,9.5,9H5A0,0,0,0,1,5,9V4A0,0,0,0,1,5,4Z">
                                                                </path>
                                                                <path class="ql-stroke"
                                                                    d="M5,9h5.5A2.5,2.5,0,0,1,13,11.5v0A2.5,2.5,0,0,1,10.5,14H5a0,0,0,0,1,0,0V9A0,0,0,0,1,5,9Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-italic" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="13" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="5" x2="11" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="8" x2="10" y1="14" y2="4">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-underline" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <path class="ql-stroke"
                                                                    d="M5,3V9a4.012,4.012,0,0,0,4,4H9a4.012,4.012,0,0,0,4-4V3">
                                                                </path>
                                                                <rect class="ql-fill" height="1" rx="0.5" ry="0.5"
                                                                    width="12" x="3" y="15"></rect>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="ordered" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="7" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke ql-thin" x1="2.5" x2="4.5"
                                                                    y1="5.5" y2="5.5"></line>
                                                                <path class="ql-fill"
                                                                    d="M3.5,6A0.5,0.5,0,0,1,3,5.5V3.085l-0.276.138A0.5,0.5,0,0,1,2.053,3c-0.124-.247-0.023-0.324.224-0.447l1-.5A0.5,0.5,0,0,1,4,2.5v3A0.5,0.5,0,0,1,3.5,6Z">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M4.5,10.5h-2c0-.234,1.85-1.076,1.85-2.234A0.959,0.959,0,0,0,2.5,8.156">
                                                                </path>
                                                                <path class="ql-stroke ql-thin"
                                                                    d="M2.5,14.846a0.959,0.959,0,0,0,1.85-.109A0.7,0.7,0,0,0,3.75,14a0.688,0.688,0,0,0,.6-0.736,0.959,0.959,0,0,0-1.85-.109">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-list" value="bullet" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="6" x2="15" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="6" x2="15" y1="14" y2="14">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="4" y2="4">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="9" y2="9">
                                                                </line>
                                                                <line class="ql-stroke" x1="3" x2="3" y1="14" y2="14">
                                                                </line>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-link" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <line class="ql-stroke" x1="7" x2="11" y1="7" y2="11">
                                                                </line>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M8.9,4.577a3.476,3.476,0,0,1,.36,4.679A3.476,3.476,0,0,1,4.577,8.9C3.185,7.5,2.035,6.4,4.217,4.217S7.5,3.185,8.9,4.577Z">
                                                                </path>
                                                                <path class="ql-even ql-stroke"
                                                                    d="M13.423,9.1a3.476,3.476,0,0,0-4.679-.36,3.476,3.476,0,0,0,.36,4.679c1.392,1.392,2.5,2.542,4.679.36S14.815,10.5,13.423,9.1Z">
                                                                </path>
                                                            </svg>
                                                        </button>
                                                        <button class="ql-image" type="button">
                                                            <svg viewBox="0 0 18 18">
                                                                <rect class="ql-stroke" height="10" width="12" x="3"
                                                                    y="4"></rect>
                                                                <circle class="ql-fill" cx="6" cy="7" r="1"></circle>
                                                                <polyline class="ql-even ql-fill"
                                                                    points="5 12 5 11 7 9 8 10 11 7 13 9 13 12 5 12">
                                                                </polyline>
                                                            </svg>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>

                                            <!-- Comment Editor -->
                                            <div class="comment-editor border-0 pb-6" id="desc_system"
                                                name="desc_system">
                                                <div class="ql-editor ql-blank resolve" contenteditable="true"></div>
                                            </div>
                                        </div>



                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="button" class="btn btn-primary" id="resolveBtn">Resolved</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php endforeach; ?>

                    <?php else: ?>
                    <tr>
                        <td colspan="3">No Queries found.</td>
                    </tr>
                    <?php endif; ?>

                </tbody>
            </table>

        </div>
    </div>
</div>





<!-- Pagination -->
<script>
$(document).ready(function() {
    var table = $('#data-table').DataTable({
        "paging": true,
        "pageLength": 10,
        "lengthChange": true,
        "ordering": true,
        "info": true,
        "searching": true // default search box remains
    });

    // Column filters
    $('#query_type').on('keyup', function() {
        table.column(0).search(this.value).draw();
    });

    $('#key').on('keyup', function() {
        table.column(1).search(this.value).draw();
    });

    // Date range variables
    var startDate, endDate;

    // Custom filter function for date range
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Column index 6 contains the date (e.g. "10-06-2025")
        var dateStr = data[5]; // "DD-MM-YYYY"
        var parts = dateStr.split("-");
        var rowDate = new Date(parts[2], parts[1] - 1, parts[0]); // convert to Date
        if (!startDate || !endDate) return true;

        return rowDate >= startDate && rowDate <= endDate;
    });

    // Datepicker setup
    flatpickr("#dateRangePicker", {
        mode: "range",
        dateFormat: "d-m-Y",
        onChange: function(selectedDates) {
            if (selectedDates.length === 2) {
                startDate = selectedDates[0];
                endDate = selectedDates[1];

                $('#start_date').val(flatpickr.formatDate(startDate, "Y-m-d"));
                $('#end_date').val(flatpickr.formatDate(endDate, "Y-m-d"));

                table.draw(); // redraw table with new filter
            }
        }
    });
});
</script>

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

<?php $this->load->view('admin/common/footer');?>

<script>
$(document).ready(function() {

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









$(document).ready(function() {
    $('#respondBtn').click(function(e) {
        e.preventDefault();

        var respondId = $('#respondId').val();
        var descSystem = $('.ql-editor').html();

        if (respondId == '' || descSystem == '' || descSystem === '<p><br></p>') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_respondToCustomer"); ?>',
            type: 'POST',
            data: {
                respondId: respondId,
                descSystem: descSystem
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }

                } else if (response.status === 'success') {
                    $('#respondform')[0].reset();
                    $('#respondModal').modal('hide');
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }



            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: ' + error);
            }
        });
    });

    //<-------------------Start inProgressBtn ------------------>

    $('#inProgressBtn').click(function(e) {
        e.preventDefault();

        var inProgressId = $('#inProgressId').val();
        var descSystem = $('.inProgress').html();

        if (inProgressId == '' || descSystem == '' || descSystem === '<p><br></p>') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_inProgress"); ?>',
            type: 'POST',
            data: {
                inProgressId: inProgressId,
                descSystem: descSystem
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }

                } else if (response.status === 'success') {
                    $('#progressform')[0].reset();
                    $('#inProgressModal').modal('hide');
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }



            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: ' + error);
            }
        });
    });

    // <----------------- Start escalateBtn ------------------>

    $('#escalateBtn').click(function(e) {
        e.preventDefault();

        var escalateId = $('#escalateId').val();
        var descSystem = $('.escalate').html();

        if (escalateId == '' || descSystem == '' || descSystem === '<p><br></p>') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_escalate"); ?>',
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

    // <------------------- Start pendingBtn ------------------->

    $('#pendingBtn').click(function(e) {
        e.preventDefault();

        var pendingId = $('#pendingId').val();
        var linked = $('#linked').val();
        // var issue = $('#issue').val();
        var pending = $('#pending').val();
        var descSystem = $('.pending').html();

        if (pendingId == '' || descSystem == '' || descSystem === '<p><br></p>' || linked == '' ||
            pending == '') {
            alert('Please fill in all fields with a valid response');
            return;
        }
        $.ajax({
            url: '<?= base_url("BaseController/save_pending"); ?>',
            type: 'POST',
            data: {
                pendingId: pendingId,
                linked: linked,
                pending: pending,
                descSystem: descSystem
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }

                } else if (response.status === 'success') {
                    $('#pendingform')[0].reset();
                    $('#pendingModal').modal('hide');
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }



            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: ' + error);
            }
        });
    });

    // <--------------------- Start cancelBtn ------------------>

    $('#cancelBtn').click(function(e) {
        e.preventDefault();

        var cancelId = $('#cancelId').val();
        var linked = $('#linkedcancel').val();
        // var issue = $('#issuecancal').val();
        var resolution = $('#resolution').val();
        var descSystem = $('.cancel').html();

        if (cancelId == '' || descSystem == '' || descSystem === '<p><br></p>' || linked == '' ||
            resolution == '') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_cancel"); ?>',
            type: 'POST',
            data: {
                cancelId: cancelId,
                linked: linked,
                resolution: resolution,
                descSystem: descSystem
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }

                } else if (response.status === 'success') {
                    $('#cancelform')[0].reset();
                    $('#cancelModal').modal('hide');
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }



            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: ' + error);
            }
        });
    });

    //<--------------------- Start resolveBtn ----------------->

    $('#resolveBtn').click(function(e) {
        e.preventDefault();

        var resolveId = $('#resolveId').val();
        var linked = $('#linkedresolve').val();
        // var issue = $('#issueresolve').val();
        var resolutionresolve = $('#resolutionresolve').val();
        var descSystem = $('.resolve').html();

        if (resolveId == '' || descSystem == '' || descSystem === '<p><br></p>' || linked == '' ||
            resolutionresolve == '') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_resolved"); ?>',
            type: 'POST',
            data: {
                resolveId: resolveId,
                linked: linked,
                resolutionresolve: resolutionresolve,
                descSystem: descSystem
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }

                } else if (response.status === 'success') {
                    $('#resolveform')[0].reset();
                    $('#resolveModal').modal('hide');
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }



            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: test ' + error);
            }
        });
    });

    // <-------------------- Start Support ------------------>
    $('#supportBtn').click(function(e) {
        e.preventDefault();
        var queueId = $(this).data('id');

        if (queueId == '') {
            alert('Please fill in all fields with a valid response');
            return;
        }

        $.ajax({
            url: '<?= base_url("BaseController/save_support"); ?>',
            type: 'POST',
            data: {
                queueId: queueId
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'error') {
                    if (response.errors.name) {
                        $('#nameError').html(response.errors.name);
                    }
                } else if (response.status === 'success') {
                    toastr.success('Status Update Successfully');
                    window.location.href = '<?= base_url("queuenew") ?>';
                }

            },
            error: function(xhr, status, error) {
                alert('Error in Ajax request: ' + error);
            }
        });
    });


});


$(document).ready(function() {
    $('.select2').select2();
});


$(document).ready(function() {
    $(".dropdown-item").click(function() {
        var queueId = $(this).data('id');
        var targetModal = $(this).data('bs-target');

        // Set the value of the input field
        $(targetModal).find("input[type='text']").val(queueId);

        // Change the input field type to 'hidden' to hide it
        $(targetModal).find("input[type='text']").attr("type", "hidden");
    });
});
</script>