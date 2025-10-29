<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath;
      ?>
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/header.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
 
<style type="text/css" id="wp-custom-css">
            /*
You can add your own CSS here.
 
Click the help icon above to learn more.
*/
.header .primary-menu #menu-item-3154 a {
     background-color: #3db879;
     padding: 10px;
     color: white;
     border-radius: 5px;
     text-decoration: none;
}
 
.header .primary-menu #menu-item-3154 a:hover {
     background-color: #3f9c35;
}
 
.header .primary-menu #menu-item-3154 a:before, .header .primary-menu #menu-item-3154 a:after {
     border: none;
}
 
@media only screen and (max-width: 1023px) {
     .header .primary-menu #menu-item-3154 a {
          text-align: center;
          margin-top: 10px;
     }
}
 
.popUpBackground {
    background-color: rgba(0,0,0, .8);
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    z-index: 9998;
    display: none;
}
 
.signUpPopup {
    width: 100%;
    max-width:600px;
    height: auto;
    position:fixed;
    left:50%;
    top:42%;
    margin-left:-300px;
    margin-top:-250px;
    background-color: white;
    display: none;
      z-index: 9999;
    border-radius: 10px;
}
 
.ostDPopup {
    width: 100%;
    max-width:600px;
    height: 615px;
    position:fixed;
    left:50%;
    top:42%;
    margin-left:-300px;
    margin-top:-250px;
    background-color: white;
    display: none;
      z-index: 9999;
    border-radius: 10px;
}
 
.popUpHeader {
    width: 100%;
    height: 30px;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    padding: 7px;
}
 
.popUpTitle {
    text-align: center;
    margin-top: -10px;
    margin-bottom: 10px;
    line-height: 30px;
}
 
.popUpHeader .closePopup {
    float: right;
}
 
.popUpHeader .closePopup:hover {
    cursor: pointer;
    color: #094b76;
}
 
.popUpErrors {
  color: red;
}
 
.popUpContent {
    width: 100%;
    height: auto;
    padding: 20px 20px 0 20px;
}
 
.ostDPopup .popUpContent {
    height: 515px;
}
 
.ostDPopup .popUpContent p {
    text-align: left;
}
.ostDPopup .popUpContent .lead {
    text-align: center;
}
 
.ostDPopup .popUpContent {
    overflow-y: scroll;
}
 
.popUpContent form {
    margin-top: 20px;
}
 
#finalDForm input {
    padding-left: 10px;
}
 
.popUpFooter {
    width: 100%;
    height:55px;
    border-top: 1px solid #f3f3f4;
    padding: 10px;
}
 
.popUpFooter p {
    font-family: ChewedPenBB;
    color: orange;
    font-size: 30px;
    float: left;
    margin-top: 5px;
}
 
.oArrow {
    background-image: url("images/arrow-orange-1.html");
    background-repeat: no-repeat;
    background-size: 100px 40px;
    width: 100px;
    height: 40px;
    float: left;
    margin-left: 10px;
}
 
.popUpFooter button {
    width: 160px;
    height: auto;
    border-radius: 5px;
    border: none;
    padding: 10px 15px;
    float: right;
}
 
.ostDPopup .popUpFooter p {
    color: gray;
    text-decoration: none;
    margin-top: 10px !important;
    margin-left: 15px;
    font-family: inherit;
    font-size: 12px;
}
 
.ostDPopup .popUpFooter p:hover {
    color: orange;
    cursor: pointer;
}
 
.ostDSubmit {
    background: #0085ba;
    color: white;
}
 
.signUpBtn {
    float: right;
    background-color: #3cb879;
    color: white;
}
 
.signUpBtn:hover {
    cursor: pointer;
    background-color: #37A970;
}
 
.getStartedBtn {
    float: center;
}
 
.clear {
    clear: both;
}
 
.popUpFinePrint {
    margin-top: 20px;
    width: 100%;
    min-height: 30px;
    border-bottom-left-radius: 10px;
    border-bottom-right-radius: 10px;
    background-color: #f7f9f9;
    color: #B8B8B8;
    padding: 0 10px;
    font-size: 12px;
    text-align: left;
}
 
.popUpFinePrint p {
    float: left;
}
 
@media only screen and (max-width: 660px) {
    .signUpPopup, .ostDPopup {
        max-width: 90%;
        margin-left: -290px;
    }
}
 
@media only screen and (max-width: 650px) {
    .oArrow {
        background-size: 60px 40px;
        width: 60px;
    }
}
 
@media only screen and (max-width: 630px) {
    .signUpPopup, .ostDPopup {
        max-width: 90%;
        margin-left: -280px;
    }
}
 
@media only screen and (max-width: 600px) {
    .signUpPopup, .ostDPopup {
        max-width: 90%;
        margin-left: -270px;
    }
 
    .oArrow {
        display: none;
    }
}
 
@media only screen and (max-width: 580px) {
    .signUpPopup, .ostDPopup {
        margin-left: -260px;
    }
}
 
@media only screen and (max-width: 560px) {
    .signUpPopup, .ostDPopup {
        margin-left: -250px;
    }
}
 
@media only screen and (max-width: 540px) {
    .signUpPopup, .ostDPopup {
        margin-left: -240px;
    }
 
    .popUpFooter p {
        font-size: 25px;
    }
}
 
@media only screen and (max-width: 510px) {
    .signUpPopup, .ostDPopup {
        margin-left: -230px;
    }
}
 
@media only screen and (max-width: 490px) {
    .signUpPopup, .ostDPopup {
        margin-left: -220px;
    }
}
 
@media only screen and (max-width: 470px) {
    .signUpPopup, .ostDPopup {
        margin-left: -210px;
        margin-top: -270px;
        height: 520px;
        top: 50%;
    }
 
    .popUpContent {
        height: 410px;
        overflow-x: scroll;
    }
 
    .signUpPopup .popUpFooter p {
        display: none;
    }
 
    .signUpPopup .popUpFooter button {
        width: 100%;
    }
 
    .popUpFinePrint {
        margin-top: 7px;
    }
 
    .ostDPopup .popUpContent {
        height: 420px;
    }
}
 
@media only screen and (max-width: 450px) {
    .signUpPopup, .ostDPopup {
        margin-left: -200px;
    }
 
}
 
@media only screen and (max-width: 430px) {
    .signUpPopup, .ostDPopup {
        margin-left: -190px;
    }
}
 
@media only screen and (max-width: 410px) {
    .signUpPopup, .ostDPopup {
        margin-left: -180px;
    }
}
 
@media only screen and (max-width: 390px) {
    .signUpPopup, .ostDPopup {
        margin-left: -170px;
    }
}
 
@media only screen and (max-width: 370px) {
    .signUpPopup, .ostDPopup {
        margin-left: -160px;
    }
}
 
@media only screen and (max-width: 350px) {
    .signUpPopup, .ostDPopup {
        margin-left: -150px;
    }
}
 
@media only screen and (max-width: 330px) {
    .signUpPopup, .ostDPopup {
        margin-left: -140px;
    }
}
 
@media only screen and (max-width: 320px) {
    .signUpPopup, .ostDPopup {
        margin-left: -145px;
        height: 450px;
        top: 60%;
    }
 
    .popUpContent {
        height: 310px;
    }
 
}
 
#signUpCompUrl {
    border-top-right-radius: 0;
    border-bottom-right-radius: 0;
    width: 67%;
    float: left;
    text-align: right;
    padding-right: 0;
    border-right: 0 !important;
}
 
#signUpCompUrlLabel {
    width: 33%;
    height: 45px;
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
    float: right;
    box-sizing: border-box;
    -moz-box-sizing: border-box;
    -webkit-box-sizing: border-box;
    padding: 13px 10px;
    color: gray;
    text-align: left;
    border: 1px solid lightgray;
    padding-left: 0;
    border-left: 0 !important;
    margin-top: 30px;
}
 
#signUpCompUrlLabel p {
    font-size: 16px;
    margin-top: -5px;
}
 
@media only screen and (max-width: 630px) {
    #signUpCompUrl {
        width: 64%;
    }
 
    #signUpCompUrlLabel {
        width: 36%;
    }
}
 
@media only screen and (max-width: 575px) {
    #signUpCompUrl {
        width: 58%;
    }
 
    #signUpCompUrlLabel {
        width: 42%;
    }
 
}
 
@media only screen and (max-width: 515px) {
    #signUpCompUrl {
        width: 54%;
    }
 
    #signUpCompUrlLabel {
        width: 46%;
    }
}
 
@media only screen and (max-width: 465px) {
    #signUpCompUrl {
        width: 50%;
    }
 
    #signUpCompUrlLabel {
        width: 50%;
    }
}
 
@media only screen and (max-width: 425px) {
    #signUpCompUrl {
        width: 40%;
    }
 
    #signUpCompUrlLabel {
        width: 60%;
    }
}
 
@media only screen and (max-width: 370px) {
    #signUpCompUrlLabel {
        font-size: 14px;
    }
}
 
#popUpLoading {
    width: 23px;
    height: 23px;
    margin: 0 auto;
}
 
#ostDLSection {
    text-align: center;
    display: none;
}
 
#signUpLoading {
    display: none;
    text-align: center;
}
 
.ostSubSubmit {
    background: #55AA3C;
    color: white;
    display: none;
}
 
@media only screen and (max-width: 570px) {
    .header .logo img {
          width: 98px !important;
          height: 40px !important;
    }
   
    .header .primary-menu #menu-icon-trigger {
          margin-top: -10px;
    }
}       </style>
        <script type="text/javascript"></script><style type="text/css" id="kc-css-general">.kc-off-notice{display: inline-block !important;}/***************************************
  PRICE TABLE SIDE COLUMN - LIST
****************************************/
 
.ptcl-crpt-exo .pt-cols-side .pt-list-block{
  margin-bottom:30px;
  padding-right:10px;
}
 
.ptcl-crpt-exo .pt-cols-side .pt-list-item{
  background:#f7f7f7;
  padding:10px;
  text-align:center;
  font-size:12px;
  border-left:1px solid #e8e8e8;
  border-bottom:0;
}
 
.ptcl-crpt-exo .pt-cols-side .pt-list-item:nth-child(even){
  background:#f0f0f0;
}
 
.ptcl-crpt-exo .pt-cols-side .pt-list-item:first-child{
  background:transparent;
  border:0;
}
 
.ptcl-crpt-exo .pt-cols-side .pt-list-item:nth-child(2){
  border-top-left-radius:5px;
  border-top:1px solid #e8e8e8;
}
 
.ptcl-crpt-exo .pt-cols-side .pt-list-item:last-child{
  border-bottom-left-radius:5px;
  border-bottom:1px solid #e8e8e8;
}
 
/***************************************
  PRICE TABLE MAIN COLUMN
****************************************/
 
.ptcl-crpt-exo .pt-cols-main .pt-col{
  padding:0 !important;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col .pt-block{
  box-shadow:0 0 20px #e3e3e3;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:hover, .ptcl-crpt-exo .pt-cols-main .pt-col:hover .pt-block, .ptcl-crpt-exo .pt-cols-main .pt-col:hover .pt-content{
  -webkit-box-shadow:none !important;
  -moz-box-shadow:none !important;
  box-shadow:none !important;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:first-child .pt-list{
 border-left:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(2) .pt-list{
  border:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(3) .pt-list{
 border-right:0;
}
 
/***************************************
  PRICE TABLE MAIN COLUMN - HEADER
****************************************/
 
.ptcl-crpt-exo .pt-header .pt-price-container{
  border:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:first-child .pt-header .pt-title{
  background:#f68d29;
  border-top-right-radius:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(2) .pt-header .pt-title{
  background:#4cc2bf;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(3) .pt-header .pt-title{
  background:#a23f3f;
  border-top-left-radius:0;
}
 
.ptcl-crpt-exo .pt-header .pt-title{
  font-size:20px;
  border-top-left-radius:5px;
  border-top-right-radius:5px;
  color:white;
}
 
.ptcl-crpt-exo .pt-btn-text{
  display:none !important;
}
 
.ptcl-crpt-exo .pt-price-container{
 padding:0 !important;
}
 
.ptcl-crpt-exo .pt-price-container .pt-sub{
  padding:8px 5px;
  background:gray;
  color:white !important;
  font-size:12px;
}
 
.ptcl-crpt-exo .pt-price-block{
  padding:20px 0;
  background:#f0f0f0;
}
 
.ptcl-crpt-exo .pt-price-main{
  font-size:14px !important;
  font-weight:none !important;
  color:gray;
}
 
.ptcl-crpt-exo .pt-price-main:hover{
  color:gray;
}
 
.ptcl-crpt-exo .pt-back{
  display:none !important;
}
 
/***************************************
  PRICE TABLE MAIN COLUMN - LIST
****************************************/
 
.ptcl-crpt-exo .pt-cols-main .pt-list{
  padding:0 20px;
  border:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-list-item{
  padding:10px;
  border-left:1px solid #e8e8e8;
  border-right:1px solid #e8e8e8;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(2) .pt-list-item{
  border:0 !important;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-list-item:nth-child(even){
  background:#f0f0f0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-list, .ptcl-crpt-exo .pt-cols-main .pt-list-item:first-child{
  padding-top:0;
}
 
/****************************************
  PRICE TABLE MAIN COLUMN - FOOTER
*****************************************/
 
.ptcl-crpt-exo .pt-cols-main .pt-footer{
  padding:20px;
  border:1px solid #e8e8e8;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-footer .pt-btn{
  font-size:15px;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-footer .pt-btn:before{
  border-radius:20px;
  background:#3398db;
  box-shadow:none;
}
 
#getStartedCH:before{
  background:#f68d29;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:first-child .pt-footer{
  border-bottom-right-radius:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(2) .pt-footer{
  border-left:0;
  border-right:0;
  border-bottom-left-radius:0;
  border-bottom-right-radius:0;
}
 
.ptcl-crpt-exo .pt-cols-main .pt-col:nth-child(3) .pt-footer{
  border-bottom-left-radius:0;
}
 
@media only screen and (max-width:768px){
  .crpt-exo .pt-cols-main .pt-col{
   width:100% !important;
  }
}
 
.signUpPopup .popUpTitle, .signUpPopup .popUpFooter p{
  font-size:25px;
}
 
.signUpPopup .popUpFinePrint{
  padding:7px 10px;
}
 
.signUpPopup .popUpFinePrint p{
  font-size:12px;
}.kc-container{max-width:1170px;}</style><style type="text/css" id="kc-css-render">@media only screen and (min-width:1000px) and (max-width:5000px){body.kc-css-system .kc-css-249467{width:20%;}body.kc-css-system .kc-css-171918{width:30%;}body.kc-css-system .kc-css-333161{width:30%;}body.kc-css-system .kc-css-269115{width:20%;}}
body.kc-css-system .kc-css-338537{
    background: transparent url(https://osticket.com/wp-content/uploads/2016/11/bg-boxed-red.jpg?action=kc_get_thumbn&amp;type=filter_url&amp;id=%2Fwp-content%2Fuploads%2F2016%2F11%2Fbg-boxed-red.jpg) 0% 0% / auto repeat scroll;;padding-top:70px;padding-bottom:70px;}body.kc-css-system .kc-css-670693 .heading-title{color:#ffffff;}body.kc-css-system .kc-css-670693 .heading-text{color:#ffffff;}body.kc-css-system .kc-css-212196{padding:0px 50px 0px 50px;}
body.kc-css-system .kc-css-692015{background:transparent url(https://osticket.com/wp-content/uploads/2016/12/bg-boxed-primary.jpg) 0% 0%/auto repeat scroll;padding-top:50px;padding-bottom:50px;}body.kc-css-system .kc-css-765196 .heading-title{color:#ffffff;}body.kc-css-system .kc-css-765196 .heading-text{color:#ffffff;}body.kc-css-system .kc-css-670766 .content .sub-title{color:#ffffff;}body.kc-css-system .kc-css-213049 .content .sub-title{color:#ffffff;}
</style>


</head>
 
 
 
 
 <div class="content-wrapper">
    <div id="primary" class="page-builder-wrap">
        <div class="row ">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <main id="main" class="site-main content-main-full" >
 
                   
                <div id="page-650">
                        <div class="entry-content"> 
                            <div class="kc_clfw"></div>

                            <section class="kc-elm kc-css-338537 kc_row">
                                <div class="kc-row-container  kc-container">
                                    <div class="kc-wrap-columns">
                                        <div class="kc-elm kc-css-40884 kc_col-sm-12 kc_column col-md-12">
                                            <div class="kc-col-container">
                                                <header class="kc-elm kc-css-670693 crumina-module crumina-heading align-center ">
                                                    <div class="title-text-wrap">
                                                        <h3 class=" heading-title">Editions</h3>
                                                    </div>
                                                        <h5 class="heading-text">We are committed to providing awesome help desk software to all users through our free edition and cloud hosted version, and through our full range of online resources, commercial support and professional services.</h5>
                                                </header>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <!-- <section class="kc-elm kc-css-212196 kc_row">
                                <div class="kc-row-container  kc-container">
                                    <div class="kc-wrap-columns">
                                        <div class="kc-elm kc-css-500537 kc_col-sm-12 kc_column col-md-12">
                                            <div class="kc-col-container">
                                                <div class="kc-elm kc-css-244891 kc-raw-code">
                                                    <div class="pt-content-loader ptcl-crpt-exo">
                                                            <div class="crpt-exo crpt-exo-cff8000 pt-animation-default pt-side-lg">
                                                                <div class="pt-cols pt-cols-3">
                                                                    <div class="pt-cols-side">
                                                                            <div class="pt-list-block">
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle"></span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Email Integration Supported</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Email & phone ongoing support</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Free Walk-through Session</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Managed Upgrades & Maintenance</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Rock-solid infrastructure, guaranteed uptime</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Daily Backups, Redundant Platform</span></span>                    
                                                                                </div>
                                                                                <div class="pt-list-item">
                                                                                    <span class="pt-lines-2"><span class="pt-line-middle">Customized to fit your business needs</span></span>                    
                                                                                </div>
                                                                            </div>
                                                                    </div>

                                                                        <div class="pt-cols-main">
                                                                                        <div class="pt-col">
                                                                                            <div class="pt-block">
                                                                                                <div class="pt-content">
                                                                                                        <a href="#" class="pt-header">
                                                                                                            <span class="pt-title">Open Source</span>
                                                                                                                <span class="pt-price-container">
                                                                                                                    <span class="pt-price-block">
                                                                                                                        <span class="pt-currency"></span>
                                                                                                                        <span class="pt-price-main">Free</span>
                                                                                                                    </span>
                                                                                                                </span>
                                                                                                                <span class="pt-btn-text">Download</span>
                                                                                                                <span class="pt-back"></span>
                                                                                                        </a>

                                                                                                        <div class="pt-list">
                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text"></div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">Community Support</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Email Integration Supported                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Email & phone ongoing support                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Free Walk-through Session                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Managed Upgrades & Maintenance                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Rock-solid infrastructure, guaranteed uptime                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Daily Backups, Redundant Platform                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>

                                                                                                                <div class="pt-list-item">
                                                                                                                    <div class="pt-text">
                                                                                                                        Customized to fit your business needs                                        
                                                                                                                    </div>
                                                                                                                    <div class="pt-value">
                                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                        </div>
                                                                                                        <div class="pt-footer">
                                                                                                                <a href="#" class="pt-btn"><span>Download</span></a>
                                                                                                        </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>



                                                                            <div class="pt-col">
                                                                                <div class="pt-block">
                                                                                    <div class="pt-content">
                                                                                            <a href="#" class="pt-header">
                                                                                                    <span class="pt-title">Cloud-hosted</span>
                                                                                                    <span class="pt-price-container pt-has-sub">
                                                                                                        <span class="pt-sub">No Installation Required. Get Started Fast!</span>
                                                                                                        <span class="pt-price-block">
                                                                                                            <span class="pt-currency"></span>
                                                                                                            <span class="pt-price-main">Starting at $12/agent/mo</span>
                                                                                                        </span>
                                                                                                    </span>
                                                                                                    <span class="pt-btn-text">Try it free for 30-days</span>
                                                                                                    <span class="pt-back"></span>
                                                                                            </a>

                                                                                                <div class="pt-list">
                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">                                           
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">Powered by SupportSystem</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Email Integration Supported                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Email & phone ongoing support                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>

                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Free Walk-through Session                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>
                                                                                                                                
                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Managed Upgrades & Maintenance                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>
                                                                                                                                
                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Rock-solid infrastructure, guaranteed uptime                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>
                                                                                                                                
                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Daily Backups, Redundant Platform                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>
                                                                                                                                
                                                                                                    <div class="pt-list-item">
                                                                                                        <div class="pt-text">
                                                                                                            Customized to fit your business needs                                        
                                                                                                        </div>
                                                                                                        <div class="pt-value">
                                                                                                            <span class="pt-lines-2"><span class="pt-line-middle">&#x2716;</span></span>                                        
                                                                                                        </div>
                                                                                                    </div>
                                                                                                                        
                                                                                                </div>
                                                                                                <div class="pt-footer">                                     
                                                                                                    <a href="#" class="pt-btn"><span>Try it free for 30-days</span></a>                              
                                                                                                </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            
                                                                            <div class="pt-col">
                                                                                <div class="pt-block">
                                                                                    <div class="pt-content">
                                                                                            <a href="#" class="pt-header">
                                                                                                    <span class="pt-title">Virtual Appliance</span>
                                                                                                    <span class="pt-price-container">
                                                                                                        <span class="pt-price-block">
                                                                                                            <span class="pt-currency"></span>
                                                                                                            <span class="pt-price-main">Contact us for pricing</span>
                                                                                                        </span>
                                                                                                    </span>
                                                                                                    <span class="pt-btn-text">LEARN MORE</span>
                                                                                                    <span class="pt-back"></span>
                                                                                            </a>
                                                                                                <div class="pt-list">
                                                                                                    <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">Powered by SupportSystem</span></span>                                        </div>
                                                                                                </div>

                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Email Integration Supported                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                                
                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Email & phone ongoing support                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Free Walk-through Session                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                                
                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Managed Upgrades & Maintenance                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                                                                
                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Rock-solid infrastructure, guaranteed uptime                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                                                                
                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Daily Backups, Redundant Platform                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                                                                
                                                                                                <div class="pt-list-item">
                                                                                                    <div class="pt-text">
                                                                                                        Customized to fit your business needs                                        
                                                                                                    </div>
                                                                                                    <div class="pt-value">
                                                                                                        <span class="pt-lines-2"><span class="pt-line-middle">&#x2714;</span></span>                                        
                                                                                                    </div>
                                                                                                </div>
                                                                                        </div>
                                                                                        <div class="pt-footer">
                                                                                            <a href="#" class="pt-btn"><span>LEARN MORE</span></a>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                </div>

                            


                                                            </div>                          
                                                    </div>

                                                    <div class="pt-content-loader-bar">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section> -->


                            <section class="kc-elm kc-css-212196 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-500537 kc_col-sm-12 kc_column col-md-12"><div class="kc-col-container"><div class="kc-elm kc-css-244891 kc-raw-code"><div class="pt-content-loader ptcl-crpt-exo">
                                <div class="crpt-exo crpt-exo-cff8000 pt-animation-default pt-side-lg">
    <div class="pt-cols pt-cols-3">
        <div class="pt-cols-side">
            <div class="pt-list-block">
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle"></span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Email Integration Supported</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Email &amp; phone ongoing support</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Free Walk-through Session</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Managed Upgrades &amp; Maintenance</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Rock-solid infrastructure, guaranteed uptime</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Daily Backups, Redundant Platform</span></span>                    </div>
                                    <div class="pt-list-item">
                        <span class="pt-lines-2"><span class="pt-line-middle">Customized to fit your business needs</span></span>                    </div>
                            </div>
        </div>
        <div class="pt-cols-main">
                            <div class="pt-col">
                    <div class="pt-block">
                        <div class="pt-content">
                                                                                        <a href="#" class="pt-header">
                                                                            <span class="pt-title">Open Source</span>
                                                                                                                <span class="pt-price-container">
                                                                                                                                        <span class="pt-price-block">
                                                    <span class="pt-currency"></span>
                                                    <span class="pt-price-main">Free</span>
                                                </span>
                                                                                    </span>
                                                                                                                <span class="pt-btn-text">Download</span>
                                                                        <span class="pt-back"></span>
                                </a>
                                                        <div class="pt-list">
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                                                                    </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">Community Support</span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email Integration Supported                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">
                                                <img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email &amp; phone ongoing support                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">
                                                <img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Free Walk-through Session                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">
                                                <img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Managed Upgrades &amp; Maintenance                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">
                                                <img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Rock-solid infrastructure, guaranteed uptime                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Daily Backups, Redundant Platform                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Customized to fit your business needs                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                            </div>
                            <div class="pt-footer">
                                                                    <button class="pt-btn" id="getStartedDownload"><span>Download</span></button>
                                                            </div>
                        </div>
                    </div>
                </div>
                            <div class="pt-col">
                    <div class="pt-block">
                        <div class="pt-content">
                                                                                        <a href="#" class="pt-header">
                                                                            <span class="pt-title">Cloud-hosted</span>
                                                                                                                <span class="pt-price-container pt-has-sub">
                                                                                            <span class="pt-sub">No Installation Required. Get Started Fast!</span>
                                                                                                                                        <span class="pt-price-block">
                                                    <span class="pt-currency"></span>
                                                    <span class="pt-price-main">Starting at $12/agent/mo</span>
                                                </span>
                                                                                    </span>
                                                                                                                <span class="pt-btn-text">Try it free for 30-days</span>
                                                                        <span class="pt-back"></span>
                                </a>
                                                        <div class="pt-list">
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                                                                    </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">Powered by SupportSystem</span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email Integration Supported                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email &amp; phone ongoing support                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Free Walk-through Session                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Managed Upgrades &amp; Maintenance                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Rock-solid infrastructure, guaranteed uptime                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Daily Backups, Redundant Platform                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Customized to fit your business needs                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✖" src="https://s.w.org/images/core/emoji/14.0.0/svg/2716.svg"></span></span>                                        </div>
                                    </div>
                                                            </div>
                            <div class="pt-footer">
                                                                    <button class="pt-btn" id="getStartedTrial"><span>Try it free for 30-days</span></button>
                                                            </div>
                        </div>
                    </div>
                </div>
                            <div class="pt-col">
                    <div class="pt-block">
                        <div class="pt-content">
                                                                                        <a href="#" class="pt-header">
                                                                            <span class="pt-title">Virtual Appliance</span>
                                                                                                                <span class="pt-price-container">
                                                                                                                                        <span class="pt-price-block">
                                                    <span class="pt-currency"></span>
                                                    <span class="pt-price-main">Contact us for pricing</span>
                                                </span>
                                                                                    </span>
                                                                                                                <span class="pt-btn-text">LEARN MORE</span>
                                                                        <span class="pt-back"></span>
                                </a>
                                                        <div class="pt-list">
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                                                                    </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle">Powered by SupportSystem</span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email Integration Supported                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Email &amp; phone ongoing support                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Free Walk-through Session                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Managed Upgrades &amp; Maintenance                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Rock-solid infrastructure, guaranteed uptime                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Daily Backups, Redundant Platform                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                                    <div class="pt-list-item">
                                        <div class="pt-text">
                                            Customized to fit your business needs                                        </div>
                                        <div class="pt-value">
                                            <span class="pt-lines-2"><span class="pt-line-middle"><img draggable="false" role="img" class="emoji" alt="✔" src="https://osticket.com/s.w.org/images/core/emoji/14.0.0/svg/2714.svg"></span></span>                                        </div>
                                    </div>
                                                            </div>
                            <div class="pt-footer">
                                                                    <button class="pt-btn" id="getStartedAppliance"><span>LEARN MORE</span></button>
                                                            </div>
                        </div>
                    </div>
                </div>
                    </div>
    </div>
</div>                </div>
<div class="pt-content-loader-bar"></div>
</div>
</div>
</div>
</div>
</div>
</section>



                            <section id="get-help-section" class="kc-elm kc-css-692015 kc_row">
                                <div class="kc-row-container  kc-container">
                                    <div class="kc-wrap-columns">
                                        <div class="kc-elm kc-css-102904 kc_col-sm-12 kc_column col-md-12">
                                            <div class="kc-col-container">
                                                <header class="kc-elm kc-css-765196 crumina-module crumina-heading align-center ">
                                                    <div class="title-text-wrap">
                                                        <h3 class=" heading-title">Having trouble choosing the right edition?</h3>
                                                    </div>
                                                        <h5 class="heading-text">Contact us today and we can help you</h5>
                                                </header>

                                                <div class="kc-elm kc-css-634344 kc_row kc_row_inner">
                                                    <div class="kc-elm kc-css-249467 kc_col-of-5 kc_column_inner kc_col-of-5">
                                                        <div class="kc_wrapper kc-col-inner-container">

                                                        </div>
                                                    </div>

                                                    <div class="kc-elm kc-css-171918 kc_col-sm-4 kc_column_inner col-md-4 col-sm-12 get-help-section-toll-free">
                                                        <div class="kc_wrapper kc-col-inner-container">
                                                            <div class="kc-elm kc-css-670766 crumina-module contacts-item">
                                                                <div class="icon">
                                                                    <img src="<?php echo base_url('theme-file/assets/wp-content/uploads/2016/11/1456266303_contact-09.svg'); ?>" alt=""/></div>    <div class="content">
                                                                                    <span class="h5 title">Toll-Free:</span>
                                                                                            <div class="sub-title">+1 (800) 927-0913</div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>


                                                    <div class="kc-elm kc-css-333161 kc_col-sm-4 kc_column_inner col-md-4 col-sm-12 get-help-section-email">
                                                        <div class="kc_wrapper kc-col-inner-container">
                                                            <div class="kc-elm kc-css-213049 crumina-module contacts-item">
                                                                <div class="icon">
                                                                    <img src="<?php echo base_url('theme-file/assets/wp-content/uploads/2016/11/1456940902_message-02.svg'); ?>" alt=""/>
                                                                </div>    
                                                                <div class="content">
                                                                    <span class="h5 title">Email:</span>
                                                                        <div class="sub-title">support@osticket.com</div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="kc-elm kc-css-269115 kc_col-of-5 kc_column_inner kc_col-of-5">
                                                        <div class="kc_wrapper kc-col-inner-container">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                        </div>
                
                </div>
 
                </main>
                <!-- #main -->
            </div>
        </div><!-- #row -->
    </div><!-- #primary -->
 
</div>
<!-- ! .content-wrapper Close -->
 
 
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>