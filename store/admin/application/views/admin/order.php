<!-- Container fluid  -->

<div class="container-fluid">
    
    <!-- Bread crumb and right sidebar toggle -->
    
    <!--<div class="row page-titles">
        <div class="col-md-5 col-8 align-self-center">
            <h3 class="text-themecolor m-b-0 m-t-0">Order List</h3>
            <ol class="breadcrumb">
                <div class="row no-m-t no-m-b">
               <div class="col s12 m12 l12">
                    <div class="card invoices-card">
                     <div class="card-content">
                    <span class="card-title">
					 <div class="col-lg-2">
					 <select id="filter_payment" style="width:140px">
					 <option selected>Select Payment Status</option>
                        <option value="1" <?php if($this->session->userdata('filterpayment_status') == '1') { echo "selected"; } ?> >Accepted</option>
                        <!--<option value="pending" <?php if($this->session->userdata('filterpayment_status') == 'pending') { echo "selected"; } ?>>Pending</option>
						 <option value="u" <?php if($this->session->userdata('filterpayment_status') == 'u') { echo "selected"; } ?>>Failed</option>
                     </select>
                       <b>From Date:</b>	  
                     <input type="date" placeholder="From Date" value="<?=$this->session->userdata('filter_fromDate') ?>" id="fromDate" style="width:140px">
					 
                        <b>To Date:</b>
                       <input type="date" placeholder="To Date" value="<?=$this->session->userdata('filter_toDate') ?>" id="toDate" style="width:140px"></div>
					 <!--<button class="btn btn-info btn-sm" style="float:right"><a href="<?php echo base_url('add-product'); ?>" style="color:white;"><b>Add Product</b></a></button>
					 </span>
					 </div>
					 </div>
					 </div>
				</div>
            </ol>
        </div>
         
    </div>-->
    
    <!-- End Bread crumb and right sidebar toggle -->
    <!-- Start Page Content -->

    <div class="row">
        <div class="col-12">

            <?php $msg = $this->session->flashdata('msg'); ?>
            <?php if (isset($msg)): ?>
                <div class="alert alert-success delete_msg pull" style="width: 100%"> <i class="fa fa-check-circle"></i> <?php echo $msg; ?> &nbsp;
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                </div>
            <?php endif ?>

            <?php $error_msg = $this->session->flashdata('error_msg'); ?>
            <?php if (isset($error_msg)): ?>
                <div class="alert alert-danger delete_msg pull" style="width: 100%"> <i class="fa fa-times"></i> <?php echo $error_msg; ?> &nbsp;
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">×</span> </button>
                </div>
            <?php endif ?>

            <div class="card">
                <div class="card-body">
                   <a href="<?php //echo base_url('admin/product/add_product')?>"></a>
                    <div class="table-responsive m-t-40">
                        <table id="example23" class="display nowrap table table-hover table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
								    <th>SNo.</th>
                                    <th>Order ID</th>
									 <th>Product Name</th>
									 <th>User Name</th>
									 <th>Total Quantity</th>
                                     <th>Total Price</th>
                                     <th>Order Status</th>
                                     <th>Payment Status</th> 
                                </tr>
                            </thead>
                            <tfoot>
                            </tfoot>
                            <tbody>
                                <?php 
                                $i=1;
                                foreach($order_list as $row){
                                ?>
                                <tr>
                                    <td><?= $i++;?></td>
                                    <td><?= $row['order_id'];?></td>
                                    <td><?= $row['pro_name'];?></td>
                                    <td><a href="<?=base_url(); ?>admin/order/view_orderDetails/<?=$row['order_id'] ?>"><?=$row['user_name'];?></td>
                                    <td><?= $row['order_quantity'];?></td>
                                    <td><?= $row['total_price'];?></td>
                                    <td><?php if($row['status'] == 1){echo 'Active'; } else{ echo 'Pending';  } ?></td>
                                    <td><?php if($row['payment_status'] == 1){echo 'Success'; } else{ echo 'Failed';  } ?></td> 
                                </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- End Page Content -->

</div>



<?php //foreach ($product as $user): ?>
 
<div class="modal fade" id="confirm_delete_<?php //echo $user['id'];?>">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h4 class="modal-title"></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
       
            <div class="form-body">
                
                Are you sure want to delete? <br> <hr>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="<?php //echo base_url('admin/product/delete/'.$user['id']) ?>" class="btn btn-danger"> Delete</a>
                
            </div>

      </div>


    </div>
  </div>
</div>


<?php //endforeach ?>