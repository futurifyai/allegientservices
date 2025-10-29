


        <!-- Menu -->

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  
  <div class="app-brand demo ">
    <a href="<?php echo base_url('BaseController'); ?>" class="app-brand-link">
      <span class="app-brand-logo demo">

        <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
          <defs>
            <path d="M13.7918663,0.358365126 L3.39788168,7.44174259 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2305145 1.09562888,17.7872135 3.12357076,19.2293357 C3.8146334,19.7207684 5.32369333,20.3834223 7.65075054,21.2172976 L7.59773219,21.2525164 L2.63468769,24.5493413 C0.445452254,26.3002124 0.0884951797,28.5083815 1.56381646,31.1738486 C2.83770406,32.8170431 5.20850219,33.2640127 7.09180128,32.5391577 C8.347334,32.0559211 11.4559176,30.0011079 16.4175519,26.3747182 C18.0338572,24.4997857 18.6973423,22.4544883 18.4080071,20.2388261 C17.963753,17.5346866 16.1776345,15.5799961 13.0496516,14.3747546 L10.9194936,13.4715819 L18.6192054,7.984237 L13.7918663,0.358365126 Z" id="path-1"></path>
            <path d="M5.47320593,6.00457225 C4.05321814,8.216144 4.36334763,10.0722806 6.40359441,11.5729822 C8.61520715,12.571656 10.0999176,13.2171421 10.8577257,13.5094407 L15.5088241,14.433041 L18.6192054,7.984237 C15.5364148,3.11535317 13.9273018,0.573395879 13.7918663,0.358365126 C13.5790555,0.511491653 10.8061687,2.3935607 5.47320593,6.00457225 Z" id="path-3"></path>
            <path d="M7.50063644,21.2294429 L12.3234468,23.3159332 C14.1688022,24.7579751 14.397098,26.4880487 13.008334,28.506154 C11.6195701,30.5242593 10.3099883,31.790241 9.07958868,32.3040991 C5.78142938,33.4346997 4.13234973,34 4.13234973,34 C4.13234973,34 2.75489982,33.0538207 2.37032616e-14,31.1614621 C-0.55822714,27.8186216 -0.55822714,26.0572515 -4.05231404e-15,25.8773518 C0.83734071,25.6075023 2.77988457,22.8248993 3.3049379,22.52991 C3.65497346,22.3332504 5.05353963,21.8997614 7.50063644,21.2294429 Z" id="path-4"></path>
            <path d="M20.6,7.13333333 L25.6,13.8 C26.2627417,14.6836556 26.0836556,15.9372583 25.2,16.6 C24.8538077,16.8596443 24.4327404,17 24,17 L14,17 C12.8954305,17 12,16.1045695 12,15 C12,14.5672596 12.1403557,14.1461923 12.4,13.8 L17.4,7.13333333 C18.0627417,6.24967773 19.3163444,6.07059163 20.2,6.73333333 C20.3516113,6.84704183 20.4862915,6.981722 20.6,7.13333333 Z" id="path-5"></path>
          </defs>
          <g id="g-app-brand" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
            <g id="Brand-Logo" transform="translate(-27.000000, -15.000000)">
              <g id="Icon" transform="translate(27.000000, 15.000000)">
                <g id="Mask" transform="translate(0.000000, 8.000000)">
                  <mask id="mask-2" fill="white">
                    <use xlink:href="#path-1"></use>
                  </mask>
                  <use fill="#696cff" xlink:href="#path-1"></use>
                  <g id="Path-3" mask="url(#mask-2)">
                    <use fill="#696cff" xlink:href="#path-3"></use>
                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-3"></use>
                  </g>
                  <g id="Path-4" mask="url(#mask-2)">
                    <use fill="#696cff" xlink:href="#path-4"></use>
                    <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-4"></use>
                  </g>
                </g>
                <g id="Triangle" transform="translate(19.000000, 11.000000) rotate(-300.000000) translate(-19.000000, -11.000000) ">
                  <use fill="#696cff" xlink:href="#path-5"></use>
                  <use fill-opacity="0.2" fill="#FFFFFF" xlink:href="#path-5"></use>
                </g>
              </g>
            </g>
          </g>
        </svg>

    </span>
      <span class="app-brand-text demo menu-text fw-bold ms-2">Allegient</span>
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
      <svg width="24" height="24" viewBox="0 0 24 24" role="presentation">
        <g fill="currentcolor" fill-rule="evenodd"><path fill-rule="nonzero" d="M12 19a7 7 0 1 0 0-14 7 7 0 0 0 0 14m0 2a9 9 0 1 1 0-18 9 9 0 0 1 0 18"></path>
        <path d="m10.86 10.186 3.896-1.948c1.11-.555 1.562-.108 1.005 1.006l-1.948 3.896c-.126.251-.426.55-.673.673l-3.897 1.948c-1.11.556-1.561.11-1.004-1.006l1.947-3.896c.126-.25.426-.55.673-.673M12 13a1 1 0 1 0 0-2 1 1 0 0 0 0 2"></path></g></svg>
      &nbsp; &nbsp;<div class="text-truncate" data-i18n="Get Started">Get Started</div>
      </a>
    </li>

    <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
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

          <?php }else{ ?>

              <li class="menu-item <?php echo ($this->uri->segment(1) == 'Assigned') ? 'active' : ''; ?>">
                <a href="<?php echo base_url('Assigned'); ?>" class="menu-link">
                  <div class="text-truncate" data-i18n="Assigned">Assigned </div>
                </a>
              </li>

           <?php }
            ?>
           
          </ul>
    </li>


    <!-- <li class="menu-item <?php echo ($this->uri->segment(1) == 'Queues') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('Queues'); ?>" class="menu-link">
      <svg width="24" height="24" viewBox="0 0 24 24" role="presentation"><path fill="currentcolor" d="M19 5h.006C20.107 5 21 5.895 21 6.994v12.012A1.995 1.995 0 0 1 19.006 21H6.994A1.995 1.995 0 0 1 5 19.006V19h13c.555 0 1-.448 1-1zM3 5.006C3 3.898 3.897 3 5.006 3h9.988C16.102 3 17 3.897 17 5.006v9.988A2.005 2.005 0 0 1 14.994 17H5.006A2.005 2.005 0 0 1 3 14.994zM5 5v10h10V5zm1 3c0-.552.453-1 .997-1h6.006c.55 0 .997.444.997 1 0 .552-.453 1-.997 1H6.997A.996.996 0 0 1 6 8m0 3c0-.552.453-1 .997-1h6.006c.55 0 .997.444.997 1 0 .552-.453 1-.997 1H6.997A.996.996 0 0 1 6 11"></path></svg>
      &nbsp; &nbsp;<div class="text-truncate" data-i18n="Queues">Queues</div>
      </a>
    </li> -->


    <!-- <li class="menu-item ">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Product">Product</div>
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

    <!-- <li class="menu-item">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div class="text-truncate" data-i18n="Customer test">Customer test</div>
          </a>
          <ul class="menu-sub">
            <li class="menu-item <?php echo ($this->uri->segment(1) == 'allcustomers') ? 'active' : ''; ?>">
              <a href="<?php echo base_url('allcustomers'); ?>" class="menu-link">
                <div class="text-truncate" data-i18n="Customers"> Customers</div>
              </a>
            </li>
          </ul>
    </li>  -->


      <li class="menu-item ">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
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

       
      <li class="menu-item ">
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
      </li> 


      <li class="menu-item <?php echo ($this->uri->segment(1) == 'AdminUser') ? 'active' : ''; ?>">
      <a href="<?php echo base_url('AdminUser'); ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-chat"></i>
        <div class="text-truncate" data-i18n="Create Admin User">Create Admin User</div>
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










     