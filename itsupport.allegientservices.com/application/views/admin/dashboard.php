<?php $this->load->view('admin/common/headlink');?>
<?php $this->load->view('admin/common/sidebar');?>
<?php $this->load->view('admin/common/header');?>



  <!-- Content wrapper -->
  <div class="content-wrapper">

        <!-- Content -->
    <div class="container-xxl flex-grow-1 container-p-y">

        <div class="row g-4">
            <!-- Left Column: Stats Cards -->
            <div class="col-12 col-xl-8">
                <div class="row g-4">
                    <!-- Number of Customers -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap">Number of Customers</h5>
                                    <a href="<?= base_url('userList'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Customers</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countUser; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- Number of Queries -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap">Number of Queries</h5>
                                    <a href="<?= base_url('queuenew'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Queries</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countAllQuery; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- Cancelled Queries -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap">Cancelled Queries</h5>
                                    <a href="<?= base_url('userList'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Cancellations</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countCancelQuery; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- Completed Queries -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap">Completed Queries</h5>
                                    <a href="<?= base_url('userList'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Completed</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countDoneQuery; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Closed Queries -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap">Number of Open Queries</h5>
                                    <a href="<?= base_url('queryList'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Open</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countOpenQuery; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Open Queries -->
                    <div class="col-sm-6">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-1 text-nowrap"> Number of Closed Queries</h5>
                                    <a href="<?= base_url('queryList'); ?>" class="btn btn-sm btn-primary mt-2">View
                                        Closed</a>
                                </div>
                                <div class="text-end">
                                    <h1 class="mb-0"><?= $countClosedQuery; ?></h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
 
            <!-- Right Column: Donut Chart -->
            <div class="col-12 col-xl-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-0">Query Ratio</h5>
                            <!-- <small class="text-muted">Spending on various categories</small> -->
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="donutChart"></div>
                    </div>
                </div>
            </div>
        </div>
 



          <div class="row mt-4">
             <!-- Customer Ratings -->
             <div class="col-md-6 col-xxl-4 mb-6">
              <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <h5 class="card-title m-0 me-2">Customer Ratings</h5>
                  <div class="dropdown">
                    <button class="btn p-0" type="button" id="customerRatings" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                      <i class="bx bx-dots-vertical-rounded bx-lg text-muted"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="customerRatings">
                      <a class="dropdown-item" href="javascript:void(0);">Featured Ratings</a>
                      <a class="dropdown-item" href="javascript:void(0);">Based on Task</a>
                      <a class="dropdown-item" href="javascript:void(0);">See All</a>
                    </div>
                  </div>
                </div>

                <div class="card-body pb-0">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <?php
                    $count = 0;
                    $total = 0;
                    $average_rate = 0;
                    if (!empty($rating)) {
                        foreach ($rating as $ratings) {
                            if (isset($ratings['rating']) && is_numeric($ratings['rating'])) {
                                $total += $ratings['rating'];
                                $count++;
                            }
                        }
                        if ($count > 0) {
                            $average_rate = $total / $count;
                        }
                    }

                    ?>
                    <h2 class="mb-0"><?= number_format($average_rate, 2); ?></h2>
                    <div class="ratings">
                        <?php
                          $fullStars = floor($average_rate); 
                          $halfStar = ($average_rate - $fullStars) >= 0.5 ? 1 : 0; 
                          $emptyStars = 5 - $fullStars - $halfStar;

                          for ($i = 0; $i < $fullStars; $i++) {
                              echo '<i class="bx bxs-star bx-lg text-warning"></i>';
                          }

                          if ($halfStar) {
                              echo '<i class="bx bxs-star-half bx-lg text-warning"></i>';
                          }

                          for ($i = 0; $i < $emptyStars; $i++) {
                              echo '<i class="bx bxs-star bx-lg text-lighter"></i>';
                          }
                        ?>
                    </div>

                    </div>

                 

                </div>
                <div id="customerRatingsChart"></div>
              </div>
            </div>
           <!--/ Customer Ratings -->

             <!-- Recent Activity Query -->
             <div class="col-md-6 col-xxl-8 mb-6">
              <div class="card h-100 p-3">
              <h5 class="card-title m-0 me-2"> Recent Customer Query : </h5>
                <div class="card-header d-flex align-items-center justify-content-between">
                <?php if (!empty($recentQuery)) { ?>
                  <div class="table-responsive">
                      <table class="table table-hover table-striped">
                          <thead>
                              <tr class ="bg-gray">
                                  <th class ="text-white" style = "white-space: nowrap">Query Key</th>
                                  <th class ="text-white" style = "white-space: nowrap"> Request Type</th>
                                  <th class ="text-white" style = "white-space: nowrap">Assigine Name</th>
                                  <!-- <th class = "text-white">Summary</th> -->
                                  <th class = "text-white">Status</th>
                                  <th class ="text-white" style = "white-space: nowrap">Current Date</th>
                                  <th class ="text-white" style = "white-space: nowrap">Action</th>
                              </tr>
                          </thead>
                          <tbody>
                            <?php foreach ($recentQuery as $query) { ?>
                              <tr>
                                <td><?= $query['querykey']; ?></td>
                                  <td> <?=$query['service_type']; ?></td> 
                                  <td> <?=$query['assigne_name']; ?></td> 
                                  <td>
                                    <?php
                                          $status = $query['status'];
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
                                        <?php $cdate = $query['currentdate']; 
                                        $c_date = date("d/m/Y",strtotime($cdate))
                                        ?>
                                  <td> <?=$c_date ?></td> 
                                  <td><a href="<?= base_url('BaseController/view_queue/'.$query['id']); ?>"> View </a></td>
                               
                              </tr>
                           <?php }?>
                              
                            
                          </tbody>


                      </table>
                  </div>
               <?php }else{ ?>
                  <tr> 
                    <td> No Query Found.</td>
                  </tr>
               <?php } ?>
                </div>
            </div>
           <!--/ Recent Activity Query -->
        </div>
          
    </div>

  </div>
          <!-- / Content -->
     
  <?php $this->load->view('admin/common/footer');?>
  <script>
   $(document).ready(function() {
    getdata();

    function getdata(){
                // alert('tet');
                $.ajax({
                    url: '<?= base_url('BaseController/get_donut_data'); ?>',
                    method: 'post',
                    dataType: 'json',
                    data: {},
                    success: function(response) {
                    const dataArray = response.data;

                    if (!Array.isArray(dataArray)) {
                        console.error("Expected an array but got:", dataArray);
                        return;
                    }

                    const statusLabels = ["In Progress", "Resolved", "Waiting for support", "Pending", "Cancel", "Escalate"];
                    const statusCounts = {
                        "In Progress": 0,
                        "Resolved": 0,
                        "Waiting for support": 0,
                        "Pending": 0,
                        "Cancel": 0,
                        "Escalate": 0
                    };

                        const totalRecolved = dataArray.length;
                        let resolvedCount = 0;

                        dataArray.forEach(item => {
                            const status = item.status?.trim();
                            if (status === "Resolved") {
                                resolvedCount++;
                            }
                        });
                        const resolvedPercent = parseFloat(((resolvedCount / totalRecolved) * 100).toFixed(2));
                        dataArray.forEach(item => {
                            const status = item.status?.trim();
                            if (statusCounts.hasOwnProperty(status)) {
                                statusCounts[status]++;
                            }
                        });

                        const total = dataArray.length;
                        const seriesData = statusLabels.map(status => {
                            const percent = (statusCounts[status] / total) * 100;
                            return parseFloat(percent.toFixed(2));
                        
                        });
                        console.log(seriesData)

                      const options = {
                      chart: { height: 390, type: "donut" },

                        labels: statusLabels,
                        series: seriesData,                     
                        colors: ['#fee802', '#33ff80', '#826bf8', '#3fd0bd', '#ff5733', '#F1F0F2'],
                      dataLabels: {
                          enabled: true,
                          formatter: function (val) {
                              return parseInt(val, 10) + "%";
                          }
                      },
                      legend: {
                          show: true,
                          position: "bottom"
                      },
                      plotOptions: {
                          pie: {
                              donut: {
                                  labels: {
                                      show: true,
                                      total: {
                                          show: true,
                                          label: "Resolved",
                                          formatter: () => resolvedPercent + "%"
                                      }
                                  }
                              }
                          }
                      }
                    };

                    new ApexCharts(document.querySelector("#donutChart"), options).render();
                           
                    }
                });
            }
    });

</script>