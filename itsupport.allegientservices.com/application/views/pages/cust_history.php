
<?php 
        $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
     
      $base = realpath(__DIR__);
      $componentPath =$base.'/../component/header.php';;
      if (file_exists($componentPath)) {
          include_once $componentPath;
      } else {
          echo 'Error: header.php file not found.';
      }
   ?>
 
<style>
.list-group-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
}
</style>

<!--<div class="container-xxl">-->
<!--      <div class="authentication-wrapper authentication-basic container-p-y">-->
          
          
<!--           <div class="row">-->
<!--                                <div class="col-12">-->
<!--                                    <div class="card">-->
<!--                                        <div class="card-body">-->
<!--                                            <div class="buttons text-end"> -->
                                            
                                            
<!--                                                <a href="<?= base_url('dashboard'); ?>">-->
<!--                                                     <button type="button" class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#">-->
<!--                                                        Back To Dashboard-->
<!--                                                    </button>-->
<!--                                                </a>-->

<!--                                            </div>-->
<!--                                        </div>-->
<!--                                    </div>-->
<!--                                </div>-->
<!--                            </div>           -->
<!--      </div>-->
<!--    </div>-->



<div class="container-xxl">
      <div class="authentication-wrapper authentication-basic container-p-y">
          
        <div class="row mt-4">
            <div class="col-12">
                <div class="card-body py-3 px-4">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb mb-1 justify-content-end"
                            style="--bs-breadcrumb-divider: '/'; color: #6B778C;">
                            <li class="breadcrumb-item">
                                <a href="<?= base_url('dashboard'); ?>" style="color: #0052CC; text-decoration: none;">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page" style="color: #696cff;">
                                Customer History
                            </li>
                        </ol>
                    </nav>
                </div>
 
            </div>
 
        </div>   
             
      </div>
    </div>

 
<!-- Content wrapper -->
<div class="content-wrapper">
    <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="container">
            <?php  
        // Getting customer first name from session
        $Customer_name = $this->session->userdata('Customer_fname');
        // print_r($Customer_name);die;
        $name = substr($Customer_name, 0, 2); // first 2 letters
 
        // Fetching timestamp from $clientData['querySingle']['datetime']
        $timestamp = $clientData['querySingle']['datetime'];
        $date = new DateTime($timestamp);
        $currentDate = new DateTime();
        $diff = $currentDate->diff($date); // difference between now and the ticket date
    ?>
            <div class="row">
                <div class="col-lg-4">
                    <!-- Section Title -->
                     <?php if (!empty($queryDone)) { ?>
                        <div class="bg-primary p-2 rounded shadow-sm">
                            <h6 class="mb-0 text-white">Order By</h6>
                        </div>
                   <?php } ?>
                  
                   
 
                    <!-- List Group -->
                    <div class="list-group mt-3">
                        <?php foreach ($queryDone as $querys): ?>
                        <?php  
                            $Customer_name = $customer['fname'];
                            $name = substr($Customer_name, 0, 2);
                            $timestamp = $querys['datetime'];
                            $date = new DateTime($timestamp);
                        ?>
 
                        <!-- Query Card -->
                        <div class="list-group-item list-group-item-action demo-btn active mb-3 p-3 border-0"
                            data-tab="<?= $querys['id']; ?>"
                            style="cursor: pointer; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); transition: all 0.3s ease;">
 
                            <!-- Top Row: Summary & Date -->
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold text-dark"><?= $querys['summary']; ?></h6>
                                <span class="text-muted" style="font-size: 13px;"><?= $date->format('d-m-Y') ?></span>
                            </div>
 
                            <!-- Bottom Row -->
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if (in_array($querys['status'], ['Cancel', 'Resolved', 'Closed'])): ?>
                                    <span class="text-decoration-line-through text-primary fw-semibold">
                                        <?= $querys['querykey']; ?>
                                    </span>
                                    <?php else: ?>
                                    <span class="text-primary fw-semibold"><?= $querys['querykey']; ?></span>
                                    <?php endif; ?>
                                </div>
 
                                <div class="d-flex align-items-center">
                                    <button type="button"
                                        class="btn btn-sm rounded-pill px-3 me-2 shadow-sm
                                    <?= in_array($querys['status'], ['Cancel', 'Resolved', 'Closed']) ? 'btn-outline-primary' : 'btn-danger'; ?>">
                                        <span class="fw-semibold"><?= $querys['status']; ?></span>
                                    </button>
                                    <!-- <i class="fas fa-user-circle fs-4 text-secondary"></i> -->
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
 
                </div>
 
                <div class="col-lg-8 col-md-6 col-sm-12 col-12 d-lg-flex justify-content-lg-between" id="tab-content">
                    <!-- Main Content Section -->
                    <?php if (!empty($querySingle)) { ?>
                    <div class="col-lg-12" id="singleData">
                        <div class="shadow-sm p-3 content-box">
                            <div>
                                <div class="border rounded p-4 shadow-sm">
                                    <h2><?= $querySingle['querykey']; ?></h2>
                                    <p><?= $querySingle['summary']; ?></p>
 
                                    <div class="col-12">
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start justify-content-between">
                                                    <div class="content-left">
                                                        <div class="avatar-wrapper d-flex align-items-center">
                                                            <div class="avatar me-3">
                                                                <?php
                                                                            $Customer_name = $customer['fname'];
                                                                            $name = substr($Customer_name, 0, 2);
 
                                                                            $timestamp = $clientData['datetime'];
                                                                            $date = new DateTime($timestamp);
                                                                            $currentDate = new DateTime();
                                                                            $diff = $currentDate->diff($date);
                                                                           
                                                                            ?>
                                                                <span
                                                                    class="avatar-initial rounded-circle bg-label-danger">
                                                                    <?= $name ?>
                                                                </span>
                                                            </div>
                                                            <div class="ms-2">
                                                                <span class="text-dark fw-bold d-block"><?= $Customer_name; ?></span>
                                                                
                                                                
                                                                <span class="text-muted d-block">
                                                                    <?php
                                                                                    if ($diff->days == 0) {
                                                                                        echo "Today " . $date->format('g:i A');
                                                                                    } else {
                                                                                        // echo $date->format('Y-m-d H:i:s');  
                                                                                        echo "<small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                                                                    }
                                                                                ?>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <p class="font-bold text-dark mt-2">Description</p>
                                                        <!-- Description (Initially visible) -->
                                                        <small class="mb-0 description"
                                                            style="font-size:1rem;"><?= $querySingle['description']; ?></small>
                                                    </div>
                                                    <div>
                                                        <!-- Toggle button -->
                                                        <h6 class="text-primary" id="toggle-details"
                                                            style="cursor: pointer;">Hide</h6>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
 
                                    <!-- Display File Image -->
                                    <div class="col-12 mt-4">
                                        
                                          <?php
                                        $files = $querySingle['file'] ?? '';
                                        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                                    
                                        if ($files) {
                                            $extension = strtolower(pathinfo($files, PATHINFO_EXTENSION));
                                            if (in_array($extension, $imageExtensions)) {
                                        ?>
                                        
                                       
                                        <h5>Attachment</h5>
                                        <div class="card">
                                            <div class="card-body">
                                                <!-- Clickable image to trigger modal -->
                                                <a href="#" data-bs-toggle="modal" data-bs-target="#imagePopupModal">
                                                    <img class="img-fluid"
                                                        src="<?= base_url('uploads/' .$files); ?>"
                                                        alt="Image" width="20%" style="cursor: zoom-in;">
                                                </a>
                                            </div>
                                        </div>
                                   
 
 
                                    <!-- Image Popup Modal -->
                                    <div class="modal fade" id="imagePopupModal" tabindex="-1"
                                        aria-labelledby="imagePopupLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-xl">
                                            <div class="modal-content bg-transparent border-0">
                                                <div class="modal-body text-center p-0">
                                                    <img src="<?= base_url('uploads/' . $files); ?>"
                                                        class="img-fluid rounded shadow" alt="Full Size Image"
                                                        width="100%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                        
                                        
                                        
                                        
                        
                                        
                                         <?php
                                            }
                                        }
                                        ?>
                                    </div> <br>
 
                                    <!-- Messages Section -->
 
                                    <?php foreach ($querySingleMsg as $querysmsg): ?>
                                    <div class="d-flex align-items-start mb-4">
                                        <div class="avatar-wrapper me-3">
                                            <?php 
                                            
                                            if (!empty($querysmsg['user_info'])) {
                                                // Admin case: 'name' key
                                              $admin_name = $querysmsg['user_info']['name'];
                                              $Amin_name = substr($admin_name, 0, 2);
                                                   
                                            }
                                            
                                                
                                            ?>
                                
                                            <div class="avatar">
                                                <span class="avatar-initial rounded-circle bg-label-danger">
                                                    
                                                    <?php if ($querysmsg['admin_id'] == '0') { ?>
                                                         <?= $name; ?>
                                                    <?php } else { ?>
                                                        <?= $Amin_name; ?>
                                                     <?php } ?>
                                             
                                                   
                                                </span>
                                            </div>
                                        </div>
                                        <div>
                                            
                                             <?php if ($querysmsg['admin_id'] == '0') { ?>
                                                <strong><?= $Customer_name; ?></strong>
                                            <?php } else { ?>
                                                <strong><?= $admin_name; ?></strong>
                                             <?php } ?>
                                             
                                             
                                            <!--<strong><?= $Customer_name; ?></strong>-->
 
                                            <?php
 
                                                                    $timestamp = $querysmsg['datetime'];
                                                                    $date = new DateTime($timestamp);
                                                                    $currentDate = new DateTime();
                                                                    $diff = $currentDate->diff($date);
 
                                                                    if ($diff->days == 0) {
                                                                    echo ", Today " . $date->format('g:i A');
                                                                    } else {
                                                                    echo ", <small class='text-muted'>" . $date->format('d F Y, g:i A') . "</small>";
                                                                    }
                                                                ?>
 
                                            <p class="mb-1"><?= $querysmsg['message']; ?></p>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
 
 
                                    <?php if ($querySingle['status'] == "Resolved" || $querySingle['status'] == "Cancel" || $querySingle['status'] == "Closed") { ?>
 
                                    <?php }else{ ?>
                                    <h5>Reply to Customer test</h5>
                                    <form action="#" id="commantform" enctype="multipart/form-data">
                                        <input type="hidden" id="query_id" name="query_id"
                                            value="<?=$querySingle['id']; ?>">
                                        <div class="card mb-4">
                                            <div class="card-body">
                                                <div class="form-group">
                                                    <textarea id="summary" name="summary" class="form-control" rows="4"
                                                        placeholder="Add a comment"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <button id="saveButton" class="btn btn-primary mb-2">Send</button>
                                    </form>
                                    <?php } ?>
 
 
 
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
 
                </div>
            </div>
 
 
 
 
        </div>
 
    </div>
</div>
<!-- / Content -->
 
 
 
 
 
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
 
 
 
 
<script>
    document.addEventListener('DOMContentLoaded', () => {
    const defaultTab = document.querySelector('.demo-btn');
    if (defaultTab) defaultTab.classList.add('active');
    })
    document.querySelectorAll('.demo-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.demo-btn').forEach(el => el.classList.remove('active'));
            this.classList.add('active');
 
            const tabNumber = this.getAttribute('data-tab');
            loadTabContent(tabNumber);
        });
    });
    function loadTabContent(tabNumber) {
    $.ajax({
        url: "<?php echo base_url('Ui_Controller/fetch_custhistory'); ?>",
        type: 'POST',
        data: { tabNumber: tabNumber },
        dataType: 'json',
        success: function(response) {
            const contentDiv = document.getElementById('tab-content');
 
            if (!response || response.error) {
                contentDiv.innerHTML = `<p>${response.error || 'No data found for this tab.'}</p>`;
                return;
            }
 
            const data = response.data;
            const querySingleMsg = response.querySingleMsg;
 
            const customer = response.customer || 'NA';
            const cust_name = customer.fname;
            const name = cust_name.substring(0, 2);
            const customerName = cust_name || 'NA';
 
            $("#singleData").hide();
            $("#statushide").hide();
 
            // Format date
            const datetime = data.datetime;
            let formattedDate = 'No Date';
            if (datetime) {
                const dateObj = new Date(datetime);
                const options = {
                    month: 'short',
                    day: '2-digit',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: true
                };
                formattedDate = dateObj.toLocaleString('en-US', options);
            }
            
            
             const files = data.file;
                    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    
                    let attachmentHtml = '';
                    if (files) {
                        const extension = files.split('.').pop().toLowerCase();
                        if (imageExtensions.includes(extension)) {
                            
                            attachmentHtml = `
                            
                            <div class="col-12 mt-4">
                         
                                        
                                <h5>Attachment</h5>
                                <div class="card">
                                    <div class="card-body">
                                     <a href="#" data-bs-toggle="modal"
                                                        data-bs-target="#imagePopupModal">
                                        <img class="img-fluid"
                                                        src="uploads/${files}"
                                                            alt="Image" width="20%" style="cursor: zoom-in;">
                                                            </a>
                                    </div>
                                </div>
                            
                                
                            </div>
                            
                                     
                                    <!-- Image Popup Modal -->
                                    <div class="modal fade" id="imagePopupModal" tabindex="-1"
                                        aria-labelledby="imagePopupLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered modal-lg">
                                            <div class="modal-content bg-transparent border-0">
                                                <div class="modal-body text-center p-0">
                                                    <img src="uploads/${files}"
                                                        class="img-fluid rounded shadow" alt="Full Size Image" width="100%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            `;
                            
                            
                            
                                   
                        }
                    }
 
            // Main content
            contentDiv.innerHTML = `
                <div class="col-lg-12 col-sm-12">
                    <div class="shadow-sm p-3 content-box">
                        <div class="border rounded p-4 shadow-sm">
                            <h2>${data.querykey}</h2>
                            <p>${data.summary}</p>
 
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start justify-content-between">
                                            <div class="content-left">
                                                <div class="avatar-wrapper d-flex align-items-center">
                                                    <div class="avatar me-3">
                                                        <span class="avatar-initial rounded-circle bg-label-danger">${name}</span>
                                                    </div>
                                                    <div class="ms-2">
                                                        <span class="text-dark fw-bold d-block">${customerName} ${formattedDate}</span>
                                                    </div>
                                                </div>
                                                <p class="font-bold text-dark mt-2">Description</p>
                                                <small class="mb-0 description">${data.description || 'No description available.'}</small>
                                            </div>
                                            <div>
                                                <h6 class="text-primary" id="toggle-details" style="cursor: pointer;">Hide</h6>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
 
                            
                            
                            
                            
                            
                             ${attachmentHtml}
                            
 
                            <div id="queryMessages"></div>
 
                            ${ (data.status !== 'Resolved' && data.status !== 'Cancel' && data.status !== 'Closed')
                                ? `
                                <h5>Reply to Customer</h5>
                                <form action="#" id="commantform" enctype="multipart/form-data">
                                    <input type="hidden" id="query_id" name="query_id" value="${data.id}">
                                    <div class="card mb-4">
                                        <div class="card-body">
                                            <div class="form-group">
                                                <textarea id="summary" name="summary" class="form-control" rows="4" placeholder="Add a comment"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <button id="saveButton" class="btn btn-primary mb-2">Send</button>
                                </form>`
                                : ''
                            }
                        </div>
                    </div>
                </div>
            `;
 
            // Append query messages
            let messageHtml = '';
            querySingleMsg.forEach(function(msg) {
                const datetime = msg.datetime;
                let formattedDatemsg = 'No Msg Date';
                
                
                if (datetime) {
                    const dateObjmsg = new Date(datetime);
                    const optionsmsg = {
                        month: 'short',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: true,
                    };
                    formattedDatemsg = dateObjmsg.toLocaleString('en-US', optionsmsg);
                }

                const isAdmin = msg.admin_id !== "0";
                        const senderName = isAdmin 
                            ? msg.user_info?.name || 'Unknown' 
                            : msg.user_info?.fname || 'Unknown';

                        const senderInitials = senderName.slice(0, 2).toUpperCase();
                        const displayName = `<strong>${senderName}</strong>`;
 
                messageHtml += `
                    <div class="col-lg-12 mt-3">
                        <div class="card">
                            <div class="card-body d-flex align-items-start">
                                <div class="avatar me-3">
                                    <span class="avatar-initial rounded-circle bg-label-danger">${senderInitials}</span>
                                </div>
                                <div>${displayName} 
                                    <strong>${formattedDatemsg}</strong>
                                    <p class="mb-1">${msg.message || 'No Messages available.'}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
 
            $('#queryMessages').html(messageHtml);

            $("#saveButton").click(function(e) {
                            e.preventDefault();
                            var formdata = new FormData($("#commantform")[0]);
                            $.ajax({
                                url: "<?= base_url('Ui_Controller/save_comment'); ?>",
                                method: 'POST',
                                contentType: false,
                                processData: false,
                                dataType: 'json',
                                data: formdata,
                                success: function(response) {
                                    if (response.status === 'error') {
                                    if (response.errors.summary) {
                                        $('#summeryError').html(response.errors.summary);
                                    }
            
                                    } else if (response.status === 'success') {
                                    // alert('test');
                                        // $('#reportform')[0].reset();
                                        toastr.success('Message Send Successfully');
                                        window.location.reload();
                                    }
            
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    toastr.error('An error occurred: ' + textStatus);
                                }
                            });
                    });



                    const toggleButton = document.getElementById('toggle-details');
                    const description = document.querySelector('.description');
                    
                    toggleButton.addEventListener('click', function() {
                        if (description.style.display === 'none') {
                            description.style.display = 'block';
                            toggleButton.textContent = 'Hide';
                        } else {
                            description.style.display = 'none';
                            toggleButton.textContent = 'Show';
                        }
                    });
        },
 
        error: function(xhr, status, error) {
            console.error('AJAX request failed: ', status, error);
            alert('Failed to load content. Please try again later.');
        }
    });
}
 
</script>


<script>
    // Select the toggle button and the description element
    const toggleButton = document.getElementById('toggle-details');
    const description = document.querySelector('.description');

    // Event listener to toggle visibility
    toggleButton.addEventListener('click', function() {
        // Check if description is visible
        if (description.style.display === 'none') {
            // Show description
            description.style.display = 'block';
            toggleButton.textContent = 'Hide';  
        } else {
            // Hide description
            description.style.display = 'none';
            toggleButton.textContent = 'Show';  
        }
    });

    $(document).ready(function() {

        $("#saveButton").click(function(e) {
                  e.preventDefault();
                  var formdata = new FormData($("#commantform")[0]);
                  // formdata.append('description', desc_problem);  
                  $.ajax({
                      url: "<?= base_url('Ui_Controller/save_comment'); ?>",
                      method: 'POST',
                      contentType: false,
                      processData: false,
                      dataType: 'json',
                      data: formdata,
                      success: function(response) {
                        if (response.status === 'error') {
                          if (response.errors.summary) {
                            $('#summeryError').html(response.errors.summary);
                          }
 
                        } else if (response.status === 'success') {
                        //   alert('test');
                            // $('#reportform')[0].reset();
                            toastr.success('Message Send Successfully');
                            window.location.reload();
                        }
 
                      },
                      error: function(jqXHR, textStatus, errorThrown) {
                          toastr.error('An error occurred: ' + textStatus);
                      }
                  });
        });

    });

    
</script>

 
