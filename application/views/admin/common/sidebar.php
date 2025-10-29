
<?php 
    $url = $this->uri->segment(1);

    // echo $url;
    // print_r($url);die;

    if($url == 'users') { 
        $title = 'Customer'; 
   
     }else{ 
            $title = 'User'; 
	    
	}

    if ($url == 'users' || $this->session->userdata('admin_logged_in') != 'End') {
    } else {
      redirect(base_url('admin'));
    }


    ?>

<div id="app">
        
        <div id="sidebar" class="active">
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <div class="d-flex justify-content-between">
                        <div class="logo">
                            <a href="<?php base_url('/') ?>users#"><img src="<?php base_url('') ?>new-crm-assets/images/logo/Allegient.png" alt="Logo" srcset="" style ="height: 2.3rem";
                            ></a>
                        </div>
                        <div class="toggler">
                            <a href="<?php base_url('/') ?>users#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                        </div>
                    </div>
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">
                        <!-- <li class="sidebar-title">Menu</li> -->
                        
                        <?php $user = $this->session->userdata('user_email'); 

                        if ($user) { ?>

                        <li class="sidebar-item active ">
                            <a href="<?php echo base_url()."users"; ?>#" class='sidebar-link'>
                            <svg style = "height: 1.5vw;"class="svg-inline--fa fa-user-alt fa-w-16 fa-fw select-all" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="user-alt" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" data-fa-i2svg="">
                                <path fill="currentColor" d="M256 288c79.5 0 144-64.5 144-144S335.5 0 256 0 112 64.5 112 144s64.5 144 144 144zm128 32h-55.1c-22.2 10.2-46.9 16-72.9 16s-50.6-5.8-72.9-16H128C57.3 320 0 377.3 0 448v16c0 26.5 21.5 48 48 48h416c26.5 0 48-21.5 48-48v-16c0-70.7-57.3-128-128-128z"></path>
                            </svg>

                                <span> Customers </span>
                            </a>
                        </li>
                            

                       <?php }
                        // echo $user;die
                        ?>

                        

                        <!-- <li class="sidebar-item ">
                            <a href="<?php base_url('') ?>adminbatches" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span>Batches </span>
                            </a>
                        </li>



                        <li class="sidebar-item ">
                            <a href="<?php base_url('') ?>adminmanu" class='sidebar-link'>
                                <i class="bi bi-grid-fill"></i>
                                <span> Manu-Master </span>
                            </a>
                        </li> -->



                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>






     