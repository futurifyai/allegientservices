<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.22/css/dataTables.bootstrap4.min.css">
        <!-- Fontawesome CSS -->
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
        <!-- owl carousel css -->
        <link rel="stylesheet" href="<?= base_url('assets/css/owl.carousel.min.css');?>">
        <link rel="stylesheet" href="<?= base_url('assets/css/owl.theme.default.min.css');?>">
        <!-- Custom CSS -->
        <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/style.css');?>">

        <title>Web Store | Allegient</title>
    </head>
    <body>
        <!-- logo/cart -->
        <div class="logo_section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-4 col-4">
                        <div class="logo">
                            <a href="<?= base_url('');?>"><img src="<?= base_url('assets/img/logo-allegient.png');?>" class="img-fluid" width=""></a>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-8 col-sm-8 col-8">
                         <?php $name=$this->session->userdata('uname');?>
                        <div class="login">
                            <?php  if(isset($name)){ ?> 
                            <a href="<?= base_url('buy_now');?>" style="border-right: 2px solid #000;padding-right: 12px;"><i class="fas fa-shopping-cart"></i></a>
                           <?php }else{ ?>
                           <a href="<?= base_url('#slip');?>" style="border-right: 2px solid #000;padding-right: 12px;"><i class="fas fa-shopping-cart"></i></a>
                           <?php } if(isset($name)){ ?> 
                         
                          <a href="<?= base_url('profile');?>" style="border-right: 2px solid #000;padding-right: 12px;"><?php  echo $this->session->userdata('uname');?></a>
                     <?php  ?>
                           <a href="<?= base_url('home/logout');?>">Logout</a>
                  <?php }else{ ?>
                           <a href="#" data-toggle="modal" data-target="#modalLRForm" id="clkLogn">Register / Login for customer</a>
                   <?php }  ?>
                   
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- logo/cart -->