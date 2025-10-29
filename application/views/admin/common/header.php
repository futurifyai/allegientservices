
<style>
      
 
        .nav {
            padding-left: 0;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            list-style: none; /* Remove default list styling */
        }
 
        .nav-item {
            margin: 0 0.5rem;
        }
 
        .nav-link {
            display: block;
            padding: 0.5rem 1rem;
            color: #007bff;
            text-decoration: none;
        }
 
        .nav-link.active {
            font-weight: bold;
        }
 
        .nav-link.disabled {
            color: #6c757d;
            pointer-events: none;
        }
 
        .dropdown {
            display: flex;
            align-items: center;
        }
 
        .dropdown img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 0.5rem;
        }
       
        .custom-dropdown-right {
            margin-left: 30px !important;
            margin-top: 25px !important;
        }
        .fixed-header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            background-color: #fff;
            padding: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
           
        }


        @media (min-width: 1200px) {
            .fixed-header {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 84%;
                    z-index: 1000;
                    background-color: #fff;
                    padding: 10px;
                    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                    margin-left: 19rem;
                }
        }
    </style>

<div id="main">

    <div class="page-heading">
                    <section class="section">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                <div class="card-body fixed-header">
                                    <div class="buttons d-flex justify-content-end">  
                                        <div class="dropdown">
                                            <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                                                <img src="https://github.com/mdo.png" alt="User Profile" width="32" height="32" class="rounded-circle">
                                            </a>
                                            <ul class="dropdown-menu dropdown-menu-end text-small custom-dropdown-right" aria-labelledby="dropdownUser1">
                                                <!--<li><a class="dropdown-item" href="#">New project...</a></li>-->
                                                <!--<li><a class="dropdown-item" href="#">Settings</a></li>-->
                                                <!--<li><a class="dropdown-item" href="#">Profile</a></li>-->
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item" href="<?php echo base_url('logout'); ?>">Sign out</a></li>
                                            </ul>
                                        </div> 
                                    </div>
                               </div>

                                </div>
                            </div>
                        </div>
                    </section>
    </div>

            <header class="mb-3">
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                   
                </a>

            </header>

            <!-- <div class="page-heading">
                <h3>Profile Statistics</h3>
            </div>  -->
   