


        <!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  
  <div class="app-brand demo ">
    <a href="<?php echo base_url('BaseController'); ?>" class="app-brand-link">
      <span class="app-brand-logo demo mb-3">
          <img src="<?= base_url('new-crm-assets/assets/img/pages/Allegient.png'); ?>" alt="company_logo" style="max-height: 40px;">
      <span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="bx bx-chevron-left bx-sm d-flex align-items-center justify-content-center"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  
  
  <ul class="menu-inner py-1">
    <!-- Dashboards -->

    <li class="menu-item <?php echo ($this->uri->segment(1) == 'BaseController') ? 'active' : ''; ?>">

      <a href="<?php echo base_url('BaseController'); ?>" class="menu-link ">
        <i class="menu-icon tf-icons bx bx-home-smile"></i>
        <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
        <!-- <span class="badge rounded-pill bg-danger ms-auto">5</span> -->
      </a>

    </li>
      
    <li class="menu-item <?php echo ($this->uri->segment(1) == 'GetStarted') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('GetStarted'); ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-rocket"></i>
      <div class="text-truncate" data-i18n="Get Started">Get Started</div>
      </a>
    </li>

    <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx bx-layer"></i>
            <div class="text-truncate" data-i18n="Queues">Queues</div>
          </a>

          <ul class="menu-sub">
            <?php  $type = $this->session->userdata('user_type');
            if ($type == "superadmin") { ?>
               <li class="menu-item <?php echo ($this->uri->segment(1) == 'queuenew') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('queuenew'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="All Queues"> All Queues </div>
                </a>
              </li>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Assigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Assigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Assigned">Assigned </div>
                </a>
              </li>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Unassigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Unassigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Unassigned">Unassigned</div>
                </a>
              </li>
             
           <?php }else if ($type == "admin"){ ?>
            
              <li class="menu-item <?php echo ($this->uri->segment(1) == 'queuenew') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('queuenew'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="All Queues"> All Queues </div>
                </a>
              </li>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Assigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Assigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Assigned">Assigned </div>
                </a>
              </li>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Unassigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Unassigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Unassigned">Unassigned</div>
                </a>
              </li>

          <?php }else{ ?>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'queuenew') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('queuenew'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="All Queues"> All Queues </div>
                </a>
              </li>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Assigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Assigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Assigned">Assigned </div>
                </a>
              </li>

           <?php }
            ?>
           
          </ul>
    </li>


    <!-- <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Query List">Query List</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'productList') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('productList'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Product List">Product List</div>
                </a>
            </li>

            <li class="menu-item <?php echo ($this->uri->segment(1) == 'variantlist') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('variantlist'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Product Variant"> Product Variant</div>
                </a>
            </li>
                    
        </ul>
    </li> -->




    <!-- <li class="menu-item <?php echo ($this->uri->segment(1) == 'Queues') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('Queues'); ?>" class="menu-link">
      <svg width="24" height="24" viewBox="0 0 24 24" role="presentation"><path fill="currentcolor" d="M19 5h.006C20.107 5 21 5.895 21 6.994v12.012A1.995 1.995 0 0 1 19.006 21H6.994A1.995 1.995 0 0 1 5 19.006V19h13c.555 0 1-.448 1-1zM3 5.006C3 3.898 3.897 3 5.006 3h9.988C16.102 3 17 3.897 17 5.006v9.988A2.005 2.005 0 0 1 14.994 17H5.006A2.005 2.005 0 0 1 3 14.994zM5 5v10h10V5zm1 3c0-.552.453-1 .997-1h6.006c.55 0 .997.444.997 1 0 .552-.453 1-.997 1H6.997A.996.996 0 0 1 6 8m0 3c0-.552.453-1 .997-1h6.006c.55 0 .997.444.997 1 0 .552-.453 1-.997 1H6.997A.996.996 0 0 1 6 11"></path></svg>
      &nbsp; &nbsp;<div class="text-truncate" data-i18n="Queues">Queues</div>
      </a>
    </li> -->

    <!-- <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Category">Category</div>
        </a>
        <ul class="menu-sub">
          
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'categoryList') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('categoryList'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Category List">Category List</div>
                </a>
            </li>         
        </ul>
    </li> -->
  
    <!-- <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Customer">Customer</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'orderlist') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('orderlist'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Customer List"> Customer List</div>
                </a>
            </li>       
                    
        </ul>
    </li>  -->

    <!-- <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Channels">Channels</div>
          </a>
          <ul class="menu-sub">
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'portal') ? 'active' : ''; ?>">
              <a href="<?php echo base_url('portal'); ?>" class="menu-link">
                <div class="text-truncate" data-i18n="Customers"> Channel</div>
              </a>
            </li>
          </ul>
    </li>  -->


      <li class="menu-item ">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-group"></i>
              <div class="text-truncate" data-i18n="Customers"> Customers </div>
          </a>
          <ul class="menu-sub">
            
    
              <li class="menu-item <?php echo ($this->uri->segment(1) == 'userList') ? 'active' : ''; ?>">
                  <a href="<?php echo base_url('userList'); ?>" class="menu-link">
                      <div class="text-truncate" data-i18n="Customer List">Customer List</div>
                  </a>
              </li>         
          </ul>
      </li>
      
      
       <li class="menu-item ">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
              <i class="menu-icon tf-icons bx bx-message-square-detail"></i>
              <div class="text-truncate" data-i18n="Query"> Query </div>
          </a>
          <ul class="menu-sub">
              <li class="menu-item <?php echo ($this->uri->segment(1) == 'queryList') ? 'active' : ''; ?>">
                  <a href="<?php echo base_url('queryList'); ?>" class="menu-link">
                      <div class="text-truncate" data-i18n="Query List">Query List</div>
                  </a>
              </li>         
          </ul>
      </li>





      

      <!-- <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Banner">Banner</div>
        </a>
        <ul class="menu-sub">
          

            <li class="menu-item <?php echo ($this->uri->segment(1) == 'bannerList') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('bannerList'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Banner List">Banner List</div>
                </a>
            </li>         
        </ul>
      </li> -->

       
      <!-- <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Blog">Blog</div>
        </a>
        <ul class="menu-sub">
          
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'blog') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('blog'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Blog List">Blog List</div>
                </a>
            </li>         
        </ul>
      </li> 


      <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Services"> Services </div>
        </a>
        <ul class="menu-sub">
          
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'memberships') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('memberships'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Service List">Service List</div>
                </a>
            </li>         
        </ul>
      </li>  -->




 
        <li class="menu-item <?php echo ($this->uri->segment(1) == 'AdminUser') ? 'active' : ''; ?>">
          <a href="<?php echo base_url('AdminUser'); ?>" class="menu-link">
            <i class="menu-icon tf-icons bx bx-chat"></i>
            <div class="text-truncate" data-i18n="User List"> User List</div>
          </a>
        </li>
    

    
     


   
    



    <!-- <li class="menu-item <?php echo ($this->uri->segment(1) == 'manageReviews') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('manageReviews'); ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-chat"></i>
        <div class="text-truncate" data-i18n="Manage Reviews">Manage Reviews</div>
      </a>
    </li>

     <li class="menu-item <?php echo ($this->uri->segment(1) == 'referrals') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('referrals'); ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-chat"></i>
        <div class="text-truncate" data-i18n="Referrals">Referrals</div>
      </a>
    </li>


    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Settings">Settings</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'storeDetails') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('storeDetails'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Store Details ">Store Details  </div>
                </a>
            </li>       

            <li class="menu-item <?php echo ($this->uri->segment(1) == 'payments') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('payments'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Payments ">Payments </div>
                </a>
            </li>

             <li class="menu-item <?php echo ($this->uri->segment(1) == 'checkout') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('checkout'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Checkout ">Checkout </div>
                </a>
            </li>

             <li class="menu-item <?php echo ($this->uri->segment(1) == 'shippingdelivery') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('shippingdelivery'); ?>" class="menu-link">
                    <div class="text-truncate" data-i18n="Shipping & Delivery ">Shipping & Delivery </div>
                </a>
            </li>

            
                    
        </ul>
    </li>  -->

 
   
  </ul>
  
  

</aside>
<!-- / Menu -->










     