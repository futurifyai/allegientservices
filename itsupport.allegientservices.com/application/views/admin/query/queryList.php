<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
     <!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
th {
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.dayContainer{
    min-width: 246.875px !important;
    max-width: 307.875px !important;
}
</style>
<!-- Content wrapper -->
<div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="card">
            <div class="container mt-4">
                <form class="row g-3  p-3 rounded shadow-sm">
                    <div class="col-md-2">
                        <label for="query_key" class="form-label"> Query Key </label>
                        <input type="text" class="form-control" name="query_key" id="query_key" placeholder="Query Key ">
                    </div>

                    <div class="col-md-2">
                        <label for="request_type" class="form-label"> Request Type </label>
                        <input type="text" class="form-control" name="request_type" id="request_type" placeholder="Request Type">
                    </div>

                    <div class="col-md-2">
                        <label for="assignie_name" class="form-label"> Assignie Name </label>
                        <input type="text" class="form-control" name="assignie_name" id="assignie_name" placeholder="Assignie Name">
                    </div>

                    <div class="col-md-2">
                        <label for="status" class="form-label"> Status </label>
                        <input type="text" class="form-control" name="status" id="status" placeholder="Status">
                    </div>

                    <div class="col-md-2">
                        <label for="dateRangePicker" class="form-label"> Select Date </label>
                        <input type="text" id="dateRangePicker" class="form-control flatpickr-range"
                            placeholder="Start Date to End Date" readonly="readonly">

                        <input type="hidden" name="start_date" id="start_date">
                        <input type="hidden" name="end_date" id="end_date">
                    </div>

                    <div class="col-md-1">
                       
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <a href="<?= base_url('Export_Controller/export_Query_data'); ?>" class="btn btn-success w-100">Export</a>
                    </div>
                </form>


                <!-- Wrap the table in a div with the 'table-responsive' class -->
                <div class="table-responsive p-2">
                    <table class="table table-bordered table-hover table-striped" id="data-table">
                        <thead>
                            <tr>
                                <th>Query Key</th>
                                <th> Request Type</th>
                                <th>Assignie Name</th>
                                <th>Summary</th>
                                <th>Current Date</th>
                                <th>Status</th>
                                <th>Action </th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($all_queues as $querie): ?>

                              
                          <?php $summary = $querie['summary']; 
                                $words = explode(' ', $summary); 
                                $smy = implode(' ', array_slice($words, 0, 2)); ?>

                            <tr>
                              <td><a href="<?= base_url('BaseController/view_queue/'.$querie['id']); ?>"> <?= $querie['querykey']; ?> </a></td>
                              <?php
                                        $service_type = $querie['service_type'];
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
                                    <?php
                                        $assign = $querie['assigne_name'];
                                        switch ($assign) {
                                            case 'UnAssigned':
                                            $cls = 'bg-label-danger';
                                            break; 

                                            default:
                                            $cls = 'bg-label-secondary';
                                        }
                                      ?>
                                <td> <span class="badge <?= $cls; ?>"><?= htmlspecialchars($assign); ?></span></td> 
                                <td><?= $smy; ?></td>
                             
                                <td><?= date('d-m-Y', strtotime($querie['currentdate'])); ?> </td>  
                                <td>
                                    <?php
                                        $status = $querie['status'];
                                        switch (strtolower($status)) {
                                            case 'in progress':                                       
                                            $cls = 'bg-label-warning';
                                            break; 

                                            case 'waiting for support':                                       
                                              $cls = 'bg-label-warning';
                                              break; 

                                            case 'resolved':
                                            $cls = 'bg-label-success';
                                            break;

                                            case 'cancel':
                                            $cls = 'bg-label-danger';
                                            break; 

                                            case 'escalate':
                                            $cls = 'bg-label-danger';
                                            break; 

                                            default:
                                            $cls = 'bg-label-secondary';
                                        }
                                        ?>
                                    <span class="badge <?= $cls; ?>">
                                        <?= htmlspecialchars($status); ?>
                                    </span>
                                </td>

                                <td><a href="<?= base_url('BaseController/view_queue/'.$querie['id']); ?>"> View </a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>


                    </table>
                </div>
            </div>


        </div>

    </div>
   


<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<?php $this->load->view('admin/common/footer');?>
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
    $('#query_key').on('keyup', function() {
        table.column(0).search(this.value).draw();
    });

    $('#request_type').on('keyup', function() {
        table.column(1).search(this.value).draw();
    });

    $('#assignie_name').on('keyup', function() {
        table.column(2).search(this.value).draw();
    });

    $('#status').on('keyup', function() {
        table.column(5).search(this.value).draw();
    });

    // Date range variables
    var startDate, endDate;

    // Custom filter function for date range
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        // Column index 6 contains the date (e.g. "10-06-2025")
        var dateStr = data[4]; // "DD-MM-YYYY"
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



