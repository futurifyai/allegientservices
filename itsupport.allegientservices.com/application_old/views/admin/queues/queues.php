<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>
 

<div class="content-wrapper">

        <!-- Content -->
        
          <div class="container-xxl flex-grow-1 container-p-y">       
            <!-- Multiple Lists Draggable -->
            <div class="row mb-6">
            <div class="col-12">
                <div class="card">
                <h5 class="card-header">Multiple List</h5>
                <div class="card-body">
    <div class="row">
        <!-- TO DO Column -->
        <div class="col-md-4 col-12 mb-md-0 mb-6" style="background-color: #fafafa;box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
            <p class="mt-4" style="font-size:12px; font-weight:500">TO DO</p>

            <div class="list-group list-group-flush" id="pending-tasks">
                <div class="drag-item cursor-move" draggable="true">
                    <div class="card  text-white mb-6" style="    background-color: rgba(105, 108, 255, .16) !important;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between mb-4">
                              <div class="cursor-move" style="color:#172B4D;">Collecting custom request details</div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="cardOpt1" style="">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                </div>
                            </div>
                            </div>
                            <p class="mb-1"><button type="button" class="btn" style="font-size:12px; padding:2px; background-color:rgb(10 15 239 / 16%); color:#172B4D;">
                              WAITING FOR APPROVAL
                           </button></p>
                            <button type="button" class="btn btn-danger mt-2" style="font-size:10px; padding:2px;" data-bs-toggle="tooltip" data-bs-offset="0,8" data-bs-placement="top" data-bs-custom-class="tooltip-danger" data-bs-original-title="Danger tooltip">
                              Mar 10 10:50 AM
                           </button>
                        </div>
                   </div>

               </div>
           </div>

           <div class="list-group list-group-flush" id="pending-tasks">
                <div class="drag-item cursor-move" draggable="true">
                    <div class="card  text-white mb-6" style="    background-color: rgba(105, 108, 255, .16) !important;">
                        <div class="card-body">
                            <div class="card-title d-flex align-items-start justify-content-between mb-4">
                              <div class="cursor-move" style="color:#172B4D;">Collecting custom request details</div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded text-muted"></i>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="cardOpt1" style="">
                                <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                </div>
                            </div>
                            </div>
                            <p class="mb-1"><button type="button" class="btn" style="font-size:12px; padding:2px; background-color:rgb(10 15 239 / 16%); color:#172B4D;">
                              WAITING FOR APPROVAL
                           </button></p>
                            <button type="button" class="btn btn-danger mt-2" style="font-size:10px; padding:2px;" data-bs-toggle="tooltip" data-bs-offset="0,8" data-bs-placement="top" data-bs-custom-class="tooltip-danger" data-bs-original-title="Danger tooltip">
                              Mar 10 10:50 AM
                           </button>
                        </div>
                   </div>

               </div>
           </div>
        </div>
        <!-- IN PROGRESS Column -->
        <div class="col-md-4 col-12 mb-md-0 mb-6"  style="background-color: #fafafa;box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;">
            <p class="mt-4" style="font-size:12px; font-weight:500">IN PROGRESS</p>


                <?php foreach ($customer_queues as $queues): ?>

                <div class="list-group list-group-flush"  id="progress-tasks">
                    <div class="drag-item cursor-move" draggable="true">
                        <div class="card  text-white mb-6" style="    background-color: rgba(105, 108, 255, .16) !important;">
                            <div class="card-body">
                                <div class="card-title d-flex align-items-start justify-content-between mb-4">
                                <div class="cursor-move" style="color:#172B4D;"><?= $queues['summary']; ?></div>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" id="cardOpt1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="bx bx-dots-vertical-rounded text-muted"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="cardOpt1">
                                    <a class="dropdown-item" href="javascript:void(0);">View More</a>
                                    <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                    </div>
                                </div>
                                </div>
                                <p class="mb-1"><button type="button" class="btn" style="font-size:12px; padding:2px; background-color:rgb(10 15 239 / 16%); color:#172B4D;">
                                WAITING FOR SUPPORT
                            </button></p>
                                <button type="button" class="btn btn-danger mt-2" style="font-size:10px; padding:2px;" data-bs-toggle="tooltip" data-bs-offset="0,8" data-bs-placement="top" data-bs-custom-class="tooltip-danger" data-bs-original-title="Danger tooltip">
                                <?= $queues['currentdate']; ?>
                            </button>
                            </div>
                    </div>

                </div>
            </div>

            <?php endforeach; ?>

        </div>
        
        <!-- DONE Column -->
        <div class="col-md-4 col-12 mb-md-0 mb-6"  style="background-color: #fafafa;box-shadow: rgba(99, 99, 99, 0.2) 0px 2px 8px 0px;" id="completed-tasks">
            <p class="mt-4" style="font-size:12px; font-weight:500">DONE</p>
            <ul class="list-group list-group-flush">
               
                <!-- More items here -->
            </ul>
        </div>
    </div>
</div>

                </div>
            </div>
            </div>
            <!-- /Multiple Lists Draggable ends -->
          </div>
          <!-- / Content -->

          
          



          
          <div class="content-backdrop fade"></div>
        </div>




<?php $this->load->view('admin/common/footer');?>

<script>
    // Get all columns
const columns = document.querySelectorAll('.col-md-4');

// Enable drag-and-drop functionality
columns.forEach((column) => {
    column.addEventListener('dragover', (e) => {
        e.preventDefault(); // Allow drop
    });

    column.addEventListener('drop', (e) => {
        e.preventDefault();

        // Get the dragged item
        const draggedItem = document.querySelector('.dragging');

        // Append dragged item to the column where it was dropped
        column.querySelector('ul').appendChild(draggedItem);
    });
});

// Add event listeners for each task item
document.querySelectorAll('.drag-item').forEach((item) => {
    item.addEventListener('dragstart', () => {
        item.classList.add('dragging');
    });

    item.addEventListener('dragend', () => {
        item.classList.remove('dragging');
    });
});

</script>