<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 
 
 
<style>
  th{
    text-align: left;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  td{
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
</style>
    <!-- Content wrapper -->
<div class="content-wrapper">
 
<!-- Content -->
 
  <div class="container-xxl flex-grow-1 container-p-y">
   
<!-- Ajax Sourced Server-side -->
<div class="card">
   <div>
      <div class="card-body text-end">
        <!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewCCModal"> Show </button> -->
      </div>
    </div>
 
 
 
    <div class="container mt-4">
    <!-- Wrap the table in a div with the 'table-responsive' class -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Closed Requests</th>
                    <th>Open Requests</th>
                    <th>Customer No.</th>
                    <th>Company Name</th>
                    <th>Company Email</th>
                    <th>Company Phone</th>
                    <th>Create Date</th>
                    <th>Update Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="tablebody">
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?=$user['fname']; ?></td>
                    <td><?=$user['email']; ?></td>
 
                    <?php
                    $cancelCount = 0;
                    $Count_id = '';
                    if (isset($user['user_data']) && !empty($user['user_data'])):
                        foreach ($user['user_data'] as $data):
                            if ($user['id'] == $data['customer_id'] && ($data['status'] == 'Cancel' || $data['status'] == 'Resolved')):
                                $cancelCount++;
                                $Count_id .= $data['id'] . ', ';
                            endif;
                        endforeach;
                    ?>
                    <td>
                        <?php if ($cancelCount != "0"): ?>
                            <a href="<?php echo base_url('closeData'); ?>?id=<?= urlencode(rtrim($Count_id, ', ')); ?>" class="btn btn-info">
                                <?=$cancelCount; ?> Closed
                            </a>
                        <?php else: ?>
                            Closed
                        <?php endif; ?>
                    </td>
                    <?php else: ?>
                        <td> Closed </td>
                    <?php endif; ?>
 
                    <?php
                    $cancelCount = 0;
                    $id_Count = '';
                    if (isset($user['user_data']) && !empty($user['user_data'])):
                        foreach ($user['user_data'] as $data):
                            if ($user['id'] == $data['customer_id'] && $data['status'] != 'Cancel' && $data['status'] != 'Resolved'):
                                $cancelCount++;
                                $id_Count .= $data['id'] . ', ';
                            endif;
                        endforeach;
                    ?>
                    <td>
                        <?php if ($cancelCount != "0"): ?>
                            <a href="<?php echo base_url('closeData'); ?>?id=<?= urlencode(rtrim($id_Count, ', ')); ?>" class="btn btn-info">
                                <?= $cancelCount; ?> Open
                            </a>
                        <?php else: ?>
                            Open
                        <?php endif; ?>
                    </td>
                    <?php else: ?>
                        <td> Open </td>
                    <?php endif; ?>
 
                    <!-- User Details -->
                    <td><?=$user['customer_no']; ?></td>
                    <td><?=$user['company_name']; ?></td>
                    <td><?=$user['company_email']; ?></td>
                    <td><?=$user['company_contact']; ?></td>
                    <td><?=$user['currentdate']; ?></td>
                    <td><?=$user['updatedate']; ?></td>
                    <td><?=$user['login_status']; ?></td>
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
 
  </div>
 
       
<?php $this->load->view('admin/common/footer');?>
 
<script>
     $(document).ready(function(){
 
      $(document).on('click', '.open-delete-modal', function() {
            const serviceId = $(this).data('id');
            // alert(serviceId) ;
            $('#deleteId').val(serviceId);
        });
     
 
          function getdata(){
            // alert('tet');
            $.ajax({
                url: '<?= base_url('BaseController/fetch_user'); ?>',
                method: 'post',
                dataType: 'json',
                data: {},
                success: function(resp) {
                    // alert(resp.id);
                    var tablebody = '';
                    var serialNumber = 0;
                    if (resp.length > 0) {
                        resp.forEach(function(user) {
                                serialNumber++;
                                var name = user.fname;
                                tablebody += `
                                <tr>
                               
                                    <td>${serialNumber}</td>
                                    <td>${name}</td>
                                    <td>${user.email}</td>
                                    <td>${user.currentdate}</td>
                                    <td>${user.login_status}</td>
                                    <td>
                                        <div class="btn-icon-list d-flex">
                                           <button data-id="${user.id}" class="btn btn-ripple btn-danger open-delete-modal" data-bs-toggle="modal" data-bs-target="#deleteForm"> <i class="fa fa-trash"></i></button> &nbsp;
 
                                        </div>
                                    </td>
                                </tr>`;
                               
                            });
                        } else {
                        // If no data found, display a message
                        tablebody = `
                            <tr>
                                <th class="sorting text-center" tabindex="0" aria-controls="exportexample" rowspan="1" colspan="6">No Data Found</th>
                            </tr>`;
                    }
 
 
               
                        $('#tablebody').html(tablebody);
                        // $('#exportexample').DataTable();
                        // let table1 = document.querySelector('#table1');
                        // let dataTable = new simpleDatatables.DataTable(table1);
                       
 
                }
            });
        }
 
        getdata();
 
 
 
        $("#deletebtn").click(function(e) {
                    e.preventDefault();
                    var formdata = new FormData($("#deleteform_id")[0]);
 
                        $.ajax({
                            url: '<?= base_url('BaseController/user_del'); ?>',
                            method: 'POST',
                            contentType: false,
                            processData: false,
                            dataType: 'json',
                            data: formdata,
                            success: function(resp) {
                                if (resp.success === true) {
                                    toastr.success(resp.message);
                                    // toastr.success('Service Delete Successfully.');
                                    $("#deleteForm").modal('hide');
                                    getdata();
                                   
                                } else {
                                    toastr.error('Customer creation failed');
                                    getdata();
                                }
                               
                            },
                            error: function(jqXHR, textStatus, errorThrown) {
                                toastr.error('An error occurred: ' + textStatus);
                            }
                        });
        });
 
    });
 
 
 


</script>
