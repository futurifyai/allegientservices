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

th{
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  td{
    /* white-space: nowrap; */
    /* overflow: hidden; */
    text-overflow: ellipsis;
  }

</style>




<div class="container mt-5">
    <div class="row card p-2">

            <form class="row g-3  p-3 rounded shadow-sm">
                    <div class="col-md-2">
                        <label for="query_type" class="form-label"> Request type</label>
                        <input type="text" class="form-control" name="query_type" id="query_type" placeholder ="Request Type">
                    </div>

                    <div class="col-md-2">
                        <label for="key" class="form-label"> Query Key </label>
                        <input type="text" class="form-control" name="key" id="key" placeholder ="Query Key">
                    </div>

                    <div class="col-md-2">
                        <label for="reporter" class="form-label"> Reporter </label>
                        <input type="text" class="form-control" name="reporter" id="reporter" placeholder ="Search Reporter Name">
                    </div>


                    <div class="col-md-3">
                      <label for="dateRangePicker" class="form-label"> Select Date </label>
                      <input type="text" id="dateRangePicker" class="form-control flatpickr-range" placeholder="Start Date to End Date" readonly="readonly">
 
                      <input type="hidden" name="start_date" id="start_date">
                      <input type="hidden" name="end_date" id="end_date">
                    </div>

                    <div class="col-md-3"> 
                    </div> 
            </form>

        <div class="col-12 table-responsive">

            <table id="data-table" class="table table-bordered table-hover table-striped">
              <thead id="original-header">
                <tr>
                    <th class="sortable" onclick="sortTable(0)">Request Type</th>
                    <th class="sortable" onclick="sortTable(1)">Key</th>
                    <th class="sortable" onclick="sortTable(2)">Summary</th>
                    <th class="sortable" onclick="sortTable(3)">Reporter</th>
                    <th class="sortable" onclick="sortTable(4)">Assignee</th>
                    <th class="sortable" onclick="sortTable(6)">Created</th>
                    <th class="sortable" onclick="sortTable(7)">Time to Resolution</th>
                    <th class="sortable" onclick="sortTable(5)">Status</th>
                    <th class="sortable" onclick="sortTable(7)"> Action </th>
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
                 
                  <?php if (!empty($customer_queues)): ?>
                    <?php foreach ($customer_queues as $queues): ?>
                      <!-- <tr> -->
                      <?php if ($queues['assigne_name'] == "UnAssigned") { ?>
                      <tr data-id="<?= $queues['id']; ?>">
                          <td> <?= $queues['service_type']; ?></td>
                          <td style="white-space: nowrap;"><a href="<?= base_url('BaseController/view_queue/'.$queues['id']); ?>"><?= $queues['querykey']; ?> </a></td>

                            <?php
                              $summary = $queues['summary']; 
                              $words = explode(' ', $summary); 
                              $smy = implode(' ', array_slice($words, 0, 2)); 
                            ?>
                          <td><?= $smy; ?> </td>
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
                                  <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson" class="select2 form-select select2-hidden-accessible" data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                    <option value="">Assign Query Task</option>
                                    <?php foreach ($assignData as $person): ?>
                                        <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                    <?php endforeach; ?>
                                  </select>
                                <?php }else{ ?>
                                  
                                <?php } ?>

                            <?php }elseif ($type == "admin"){ 

                              if ($queues['assigne_name'] == "UnAssigned") { ?>
                                  <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson" class="select2 form-select select2-hidden-accessible" data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                    <option value="">Assign Query Task</option>
                                    <?php foreach ($assignData as $person): ?>
                                        <option value="<?= $person['id']; ?>"><?= $person['name']; ?></option>
                                    <?php endforeach; ?>
                                  </select>
                                <?php }else{ ?>
                                  
                                <?php } ?>

                            <?php }else{

                                if ($queues['assigne_name'] == "UnAssigned") { ?>
                                  <select id="assignPerson_<?= $queues['id']; ?>" name="assignPerson" class="select2 form-select select2-hidden-accessible" data-placeholder="<?= $queues['assigne_name']; ?>" aria-hidden="true">
                                    <option value="">Assign Query Task</option>
                                  
                                  </select>
                                <?php }else{ ?>
                                  
                                <?php } ?>

                            <?php } ?>
                            </div>
                            </div> 
                          </td>

                          <td style = "white-space: nowrap; overflow: hidden;"> <?= date('d-m-Y', strtotime($queues['currentdate'])); ?> </td>
                          <td class="text-danger"><?= date('M d h:i A', strtotime($queues['datetime'] . ' +8 days')); ?> </td>

                          <td>
                                    <?php
                                        $status = $queues['status'];
                                        // Default classes for Bootstrap 5: .text-bg-{color} for badges or .btn-{color} for buttons
                                        switch (strtolower($status)) {
                                            case 'In Progress':
                                          
                                            $cls = 'bg-warning text-dark';
                                            break;

                                            case 'Waiting for support':
                                            $cls = 'bg-warning text-dark';
                                              break;

                                            case 'Pending':
                                            $cls = 'bg-info text-white';
                                              break;

                                            case 'Resolved':
                                            $cls = 'bg-success text-white';
                                            break;

                                            case 'Cancel':
                                            $cls = 'bg-danger text-white';
                                            break;

                                            case 'Escalate':
                                            $cls = 'bg-danger text-white';
                                              break;

                                            default:
                                            $cls = 'bg-secondary text-white';
                                        }
                                        ?>
                                    <span class="badge <?= $cls; ?>">
                                        <?= htmlspecialchars($status); ?>
                                    </span>
                                </td>


                               




                          <!-- <td>
                              <div class="btn-group">
                                  <button type="button" class="btn btn-primary"> <?= $queues['status']; ?> </button> 
                              </div>
                          </td> -->
                          <td><a href="<?= base_url('BaseController/view_queue/'.$queues['id']); ?>"> View</a></td>
                      </tr>

                      <?php } ?>
                    <?php endforeach; ?>

                  <?php else: ?>
                    <tr><td colspan="3">No Queries found.</td></tr>
                  <?php endif; ?>

                </tbody>
            </table> 
           
        </div>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<!-- Quill JS Initialization -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

   <!-- Bootstrap JS and dependencies (CDN links) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> 

<?php $this->load->view('admin/common/footer');?>


<!-- Pagination -->
<script>
    $(document).ready(function () {
      var table = $('#data-table').DataTable({
          "paging": true,
          "pageLength": 10,
          "lengthChange": true,
          "ordering": true,
          "info": true,
          "searching": true // default search box remains
      });

      // Column filters
      $('#query_type').on('keyup', function () {
          table.column(0).search(this.value).draw();
      });

      $('#key').on('keyup', function () {
          table.column(1).search(this.value).draw();
      });

      $('#reporter').on('keyup', function () {
          table.column(3).search(this.value).draw();
      });

      // Date range variables
      var startDate, endDate;

      // Custom filter function for date range
      $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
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
          onChange: function (selectedDates) {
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
 
 
 