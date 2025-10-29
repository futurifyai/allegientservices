<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>

<style>
  
@media (max-width: 768px) {
    .table-responsive {
        overflow-x: auto; 
        -webkit-overflow-scrolling: touch; 
    }
    table th, table td {
        font-size: 14px; 
        white-space: nowrap; 
    }
}
 

@media (max-width: 576px) {
    table th, table td {
        font-size: 12px; 
    }
 
    table th:nth-child(2), table td:nth-child(2) {
        display: none; 
    }
}
 
</style>
<!-- Start button header -->

<div class="page-heading">
                <section class="section">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="buttons text-end">                               
                                        
                                        <a href ="BaseController/Admin_Export"> <button class="btn btn-outline-dark">
                                               Export
                                            </button>
                                        </a>
                                        <!-- <a href="<?php echo site_url('export'); ?>" class="btn btn-primary">Export to Excel</a> -->


                                        <!-- <a> <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal"
                                                data-bs-target="#large">
                                                PDF
                                            </button>
                                        </a> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
</div>
 <!-- End button header -->
 
  <!-- Start table strip -->

  <div class="page-heading">
                <div class="page-title">
                    <div class="row">
                        <div class="col-12 col-md-6 order-md-1 order-last">
                            <h3>Query</h3>
                            <!-- <p class="text-subtitle text-muted">For user to check they list</p> -->
                        </div>
                        <div class="col-12 col-md-6 order-md-2 order-first">
                            <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Query</li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
                <section class="section">
                    <div class="card">
                        <div class="card-header">
                            Query
                        </div>
                        <div class="card-body">
                        <div class = "table-responsive">
                            <table class="table table-striped" id="table1">
                                <thead>
                                    <tr>
                                        <th>Sr.No.</th>
                                        <!-- <th>Image</th> -->
                                        <th> Name </th>
                                        <th> Phone </th>
                                        <th> Email </th>
                                        <th> Subject </th>
                                        <th> Messages </th>
                                     
                                    </tr>
                                </thead>
                                <tbody id ="tablebody">
                                  

                               
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                </section>
            </div>
   <!-- end table -->

   
   <?php $this->load->view('admin/common/footer');?>

<!-- Start link for ajax -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>





<script>

$(document).ready(function(){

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
                                tablebody += `
                                <tr>
                                    <td>${serialNumber}</td>
                                    <td>${user.name}</td>
                                    <td>${user.phone}</td>
                                    <td>${user.email}</td>
                                    <td>${user.subject}</td>
                                    <td>${user.message}</td>

                                   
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
                        let table1 = document.querySelector('#table1');
                        let dataTable = new simpleDatatables.DataTable(table1);
                        

                }
            });
        }

        getdata();


}); 
        
        
   </script>






  
