<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
   <!-- Content wrapper -->
   <div class="content-wrapper">

<!-- Content -->

  <div class="container-xxl flex-grow-1 container-p-y">
    
    
<!-- Order List Widget -->

<div class="card mb-6">
<div class="card-widget-separator-wrapper">
<div class="card-body card-widget-separator">
<div class="row gy-4 gy-sm-1">
<div class="col-sm-6 col-lg-4">
  <div class="d-flex justify-content-between align-items-start card-widget-1 border-end pb-4 pb-sm-0">
    <div>
        <h4 class="mb-0"> <span> <?=$total_order;?></span></h4>
        <p class="mb-0">Total Orders</p>
    </div>
    <span class="avatar w-px-40 h-px-40 me-sm-6">
      <span class="avatar-initial bg-label-secondary rounded">
        <i class="bx bx-calendar bx-lg text-heading"></i>
      </span>
    </span>
  </div>
  <hr class="d-none d-sm-block d-lg-none me-6">
</div>
<div class="col-sm-6 col-lg-4">
  <div class="d-flex justify-content-between align-items-start card-widget-2 border-end pb-4 pb-sm-0">
    <div>
        <h4 class="mb-0"> <span> <?=$total_orderSuccess; ?></span></h4>
        <p class="mb-0">Complete Orders </p>
    </div>
    <span class="avatar w-px-40 h-px-40 p-2 me-lg-6">
      <span class="avatar-initial bg-label-secondary rounded">
        <i class="bx bx-check-double bx-lg text-heading"></i>
      </span>
    </span>
  </div>
  <hr class="d-none d-sm-block d-lg-none">
</div>

<!--<div class="col-sm-6 col-lg-4">-->
<!--  <div class="d-flex justify-content-between align-items-start border-end pb-4 pb-sm-0 card-widget-3">-->
<!--    <div>-->
<!--      <h4 class="mb-0">124</h4>-->
<!--      <p class="mb-0">Refunded</p>-->
<!--    </div>-->
<!--    <span class="avatar w-px-40 h-px-40 p-2 me-sm-6">-->
<!--      <span class="avatar-initial bg-label-secondary rounded">-->
<!--        <i class="bx bx-wallet bx-lg text-heading"></i>-->
<!--      </span>-->
<!--    </span>-->
<!--  </div>-->
<!--</div>-->

<div class="col-sm-6 col-lg-4">
  <div class="d-flex justify-content-between align-items-start">
    <div>
        <h4 class="mb-0"><span> <?=$total_orderFailed?></span></h4>
        <p class="mb-0">Failed Orders</p>
    </div>
    <span class="avatar w-px-40 h-px-40 p-2">
      <span class="avatar-initial bg-label-secondary rounded">
        <i class="bx bx-error-alt bx-lg text-heading"></i>
      </span>
    </span>
  </div>
</div>
</div>
</div>
</div>
</div>

<!-- Order List Table -->
<div class="card">
<div class="card-header">
          <h5 class="card-title">Filters</h5>
          <div class="d-flex justify-content-between align-items-center row pt-4 gap-6 gap-md-0 g-md-6">
            <div class="col-md-4 product_status"></div>
            <div class="col-md-4 product_category"></div>
            <div class="col-md-4 product_stock"></div>
          </div>
        </div>
  <div class="card-datatable table-responsive">
    <table class="datatables-order table border-top">
      <thead>
        <tr>
          <!-- <th></th> -->
          <th> Name </th>
          <th> Open Requests</th>
          <th> Closed Requests </th>
          <th>Company Name </th>
          <th>Company Email </th>
          <th> Company Phone </th>
          <th>Create Date</th>
          <!-- <th>status</th> -->
          <th>status</th>
          <th>actions</th>
        </tr>
      </thead>
    </table>
  </div>
</div>


  </div>
  <!-- / Content -->
<?php $this->load->view('admin/common/footer');?>
 
 
 
 
 
 
 
 

 
 
 
 
 
 
 
 
 
 