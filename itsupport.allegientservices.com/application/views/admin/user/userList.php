<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
 
 

    <!-- Content wrapper -->
<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <!-- Ajax Sourced Server-side -->
    <div class="card">
    
        <div class="container mt-4">
        <div class="table-responsive p-2">

            <form class="row g-3  p-3 rounded shadow-sm">
                <div class="col-md-2">
                    <label for="cust_name" class="form-label"> Customer Name </label>
                    <input type="text" class="form-control" name="cust_name" id="cust_name" placeholder="Customer Name ">
                </div>

                <div class="col-md-2">
                    <label for="cust_email" class="form-label"> Customer Email </label>
                    <input type="text" class="form-control" name="cust_email" id="cust_email" placeholder="Customer Email">
                </div>

                <div class="col-md-2">
                    <label for="cust_ket" class="form-label"> Customer Key </label>
                    <input type="text" class="form-control" name="cust_ket" id="cust_ket" placeholder="Customer Key">
                </div>

                <div class="col-md-2">
                    <label for="comp_name" class="form-label"> Company Name </label>
                    <input type="text" class="form-control" name="comp_name" id="comp_name" placeholder="Company Name">
                </div>

                <div class="col-md-2">
                    <label for="dateRangePicker" class="form-label"> Select Date </label>
                    <input type="text" id="dateRangePicker" class="form-control flatpickr-range" placeholder="Start Date to End Date" readonly="readonly">

                    <input type="hidden" name="start_date" id="start_date">
                    <input type="hidden" name="end_date" id="end_date">
                </div>

                <div class="col-md-1">
                       
                </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <a href="<?= base_url('Export_Controller/export_Customer_data'); ?>" class="btn btn-success w-100">Export</a>
                    </div>


            </form>

               

            <table class="table table-bordered table-hover table-striped" id = "data-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Closed Requests</th>
                        <th>Open Requests</th>
                        <th>Customer Key</th>
                        <th>Company Name</th>
                    
                        <th>Phone</th>
                        <th>Create Date</th>
                        <!--<th>Update Date</th>-->
                        <!--<th>Status</th>-->
                    </tr>
                </thead>
                <tbody>
                
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $user['fname']; ?></td>
                            <td><?= $user['email']; ?></td>
                    
                            <?php
                            $closedCount = 0;
                            $closedIds = '';
                            $openCount = 0;
                            $openIds = '';
                    
                            if (isset($user['user_data']) && !empty($user['user_data'])):
                                foreach ($user['user_data'] as $data):
                                    
                                    if ((int)$user['id'] == (int)$data["customer_id"]) {
                                    
                                        if ($data['status'] == 'Cancel' || $data['status'] == 'Resolved') {
                                            $closedCount++;
                                            $closedIds .= $data['id'] . ', ';
                                        } else {
                                            $openCount++;
                                            $openIds .= $data['id'] . ', ';
                                        }
                                    }
                                endforeach;
                            ?>
                            <!-- Closed Requests -->
                            <td>
                                <?php if ($closedCount != 0): ?>
                                    <a href="<?= base_url('closeData'); ?>?id=<?= urlencode(rtrim($closedIds, ', ')); ?>" class="btn btn-info">
                                        <?= $closedCount; ?> Closed
                                    </a>
                                <?php else: ?>
                                    Closed
                                <?php endif; ?>
                            </td>
                    
                            <!-- Open Requests -->
                            <td>
                                <?php if ($openCount != 0): ?>
                                    <a href="<?= base_url('closeData'); ?>?id=<?= urlencode(rtrim($openIds, ', ')); ?>" class="btn btn-info">
                                        <?= $openCount; ?> Open
                                    </a>
                                <?php else: ?>
                                    Open
                                <?php endif; ?>
                            </td>
                            <?php else: ?>
                                <td>Closed</td>
                                <td>Open</td>
                            <?php endif; ?>
                    
                            <!-- User Details -->
                            <td><?= $user['customer_no']; ?></td>
                            <td><?= $user['company_name']; ?></td>
                            <td><?= $user['company_contact']; ?></td>
                            <td><?= date('d-m-Y', strtotime($user['currentdate'])); ?> </td>  
                        </tr>
                    <?php endforeach; ?>


                    
                    
                    
                    
                </tbody>
            </table>
        </div>
    </div>
 
     
   
 
    <!-- Add Delete Query form Modal -->
    <div class="modal fade" id="deleteForm" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered1 modal-simple modal-add-new-cc">
        <div class="modal-content">
            <div class="modal-body">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="text-center mb-6">
                <h4 class="mb-2">Are You Sure Delete User</h4>
            </div>
            <form class="row g-6" id="deleteform_id"  enctype="multipart/form-data">
                <div class="col-12">
                <!-- <label class="form-label w-100" for="modalAddCard"> Are You Sure Delete User</label> -->
                <div class="input-group input-group-merge">
                    <input id="deleteId" name="deleteId"  type="hidden" placeholder="Banner title" aria-describedby="modalAddCard2" />
                    <!-- <input type="text" id="deleteId" name="deleteId" class="form-control credit-card-mask"> -->
                    <!-- <span class="input-group-text cursor-pointer" id="modalAddCard2"><span class="card-type me-n2"></span></span> -->
                </div>
                </div>
    
    
                <div class="col-12 text-center">
                <button type="submit" id="deletebtn" class="btn btn-primary me-3">Delete</button>
                <button type="reset" class="btn btn-label-secondary btn-reset" data-bs-dismiss="modal" aria-label="Close">Cancel</button>
                </div>
    
    
            </form>
            </div>
        </div>
        </div>
    </div>
    
        <?php $this->load->view('admin/common/footer');?>
    </div>
 
       

 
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
    $('#cust_name').on('keyup', function() {
        table.column(0).search(this.value).draw();
    });

    $('#cust_email').on('keyup', function() {
        table.column(1).search(this.value).draw();
    });

    $('#cust_ket').on('keyup', function() {
        table.column(4).search(this.value).draw();
    });

    $('#comp_name').on('keyup', function() {
        table.column(5).search(this.value).draw();
    });

    // $('#phone').on('keyup', function() {
    //     table.column(6).search(this.value).draw();
    // });

    // Date range variables
    var startDate, endDate;

    // Custom filter function for date range
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Column index 6 contains the date (e.g. "10-06-2025")
        var dateStr = data[7]; // "DD-MM-YYYY"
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
