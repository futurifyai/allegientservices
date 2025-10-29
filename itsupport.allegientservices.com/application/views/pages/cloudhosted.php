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
}		</style>



<div class="content-wrapper">
	<div id="primary" class="page-builder-wrap">
		<div class="row ">
			<div class="col-lg-12 col-md-12 col-sm-12">
				<main id="main" class="site-main content-main-full" >

					
<div id="page-2244">
		<div class="entry-content">	<div class="kc_clfw"></div><section id="hosting-services-splash" class="kc-elm kc-css-423651 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-807332 kc_col-sm-12 kc_column col-md-12"><div class="kc-col-container"><div class="kc-elm kc-css-377152 kc_text_block hosting-services-splash-content"><h1 style="box-sizing: border-box; font-size: 48px; margin: 0px 0px 15px; text-align: center;">Introducing <span style="box-sizing: border-box; margin-bottom: 0px;"><span style="box-sizing: border-box; color: #fc9c3b;">Support</span><span style="box-sizing: border-box; margin-bottom: 0px; color: #2f699f;">System</span></span></h1>
<p class="lead" style="box-sizing: border-box; margin: 0px; line-height: 1.4; font-size: 21px; text-align: center;">The <span style="box-sizing: border-box; font-weight: bold;"><span style="box-sizing: border-box; margin-bottom: 0px; color: orange;">power</span></span>, <span style="box-sizing: border-box; font-weight: bold;"><span style="box-sizing: border-box; margin-bottom: 0px; color: orange;">flexibility</span></span> and <span style="box-sizing: border-box; font-weight: bold;"><span style="box-sizing: border-box; margin-bottom: 0px; color: orange;">ease</span></span> of osTicket; the <span style="box-sizing: border-box; font-weight: bold;"><span style="box-sizing: border-box; margin-bottom: 0px; color: #2f699f;">security</span></span> and <span style="box-sizing: border-box; font-weight: bold; margin-bottom: 0px;"><span style="box-sizing: border-box; margin-bottom: 0px; color: #2f699f;">reliability</span></span> of managed cloud-hosting</p>
</div></div></div></div></div></section><section class="kc-elm kc-css-548268 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-826797 kc_col-sm-6 kc_column col-md-6 col-sm-12"><div class="kc-col-container">
<header class="kc-elm kc-css-228846 crumina-module crumina-heading align-center ">
    <div class="title-text-wrap"><h3 class=" heading-title">
		SupportSystem is osTicket at its best</h3>
	    </div>
	</header><div class="kc-elm kc-css-355621 kc_text_block"><p>
A successful solution goes beyond great software; it includes correct implementation with reliable and effective on-going maintenance and support. With SupportSystem’s turnkey infrastructure, you get osTicket at its best, leaving you free to focus on your customers without the burden of making sure the application is stable, maintained, and secure.</p>
</div></div></div><div class="kc-elm kc-css-14566 kc_col-sm-6 kc_column col-md-6 col-sm-12"><div class="kc-col-container"><div class="kc-elm kc-css-83093 crumina-module single-image">
            <img src="../wp-content/uploads/2021/03/ss-logo-text-vertical-large-300x94.png" class="aligncenter" alt="" />
        </div>

<div class="kc-elm kc-css-365993 crumina-module crum-button align-center">
    <a class="btn btn-medium btn--breez icon-left  getStartedTrial" href="#" onclick="">
		<i class="sl-like"></i><span class="text">Try it free for 30-days</span>        <span class="semicircle"></span>
        <span class="semicircle"></span>
    </a>
</div></div></div></div></div></section><section class="kc-elm kc-css-875260 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-665635 kc_col-sm-12 kc_column col-md-12 col-sm-12"><div class="kc-col-container">
<header class="kc-elm kc-css-134976 crumina-module crumina-heading align-center ">
    <div class="title-text-wrap"><h3 class=" heading-title">
		Why Choose SupportSystem?</h3>
	    </div>
	</header><div class="kc-elm kc-css-483203 kc_row kc_row_inner"><div class="kc-elm kc-css-118495 kc_col-sm-3 kc_column_inner col-md-3 col-sm-6 col-xs-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-41571 crumina-module crumina-info-box info-box--standard-centered">
    <div class="info-box-image">
        <img src="../wp-content/uploads/2016/11/1457824553_67_-_Targets.svg" alt="">    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Rock-Solid Infrastructure</h5>
                            </div>
</div></div></div><div class="kc-elm kc-css-631156 kc_col-sm-3 kc_column_inner col-md-3 col-sm-6 col-xs-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-556727 crumina-module crumina-info-box info-box--standard-centered">
    <div class="info-box-image">
        <img src="../wp-content/uploads/2016/11/1456953423_service-05.svg" alt="">    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">99.9% Guaranteed Uptime</h5>
                            </div>
</div></div></div><div class="kc-elm kc-css-170715 kc_col-sm-3 kc_column_inner col-md-3 col-sm-6 col-xs-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-356211 crumina-module crumina-info-box info-box--standard-centered">
    <div class="info-box-image">
        <img src="../wp-content/uploads/2016/11/1459380637_office-06.svg" alt="">    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Reliable Support</h5>
                            </div>
</div></div></div><div class="kc-elm kc-css-239820 kc_col-sm-3 kc_column_inner col-md-3 col-sm-6 col-xs-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-381680 crumina-module crumina-info-box info-box--standard-centered">
    <div class="info-box-image">
        <img src="../wp-content/uploads/2016/11/1457815288_business_3-02.svg" alt="">    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Affordable Pricing</h5>
                            </div>
</div></div></div></div></div></div></div></div></section><section id="get-started-section" class="kc-elm kc-css-577836 kc_row scrollme"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-415396 kc_col-sm-2 kc_column col-md-2 col-sm-6 col-xs-12"><div class="kc-col-container"></div></div><div class="kc-elm kc-css-324606 kc_col-sm-8 kc_column col-md-8 col-sm-12"><div class="get-started-section-content kc-col-container">
<header class="kc-elm kc-css-25092 crumina-module crumina-heading align-center ">
    <div class="title-text-wrap"><h1 class=" heading-title">
		Try it free for 30-days!</h1>
	    </div>
	        <h5 class="heading-text">No Credit Card or Commitment Required</h5>
	</header><div class="kc-elm kc-css-856941 kc_row kc_row_inner"><div class="kc-elm kc-css-289703 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12 get-started-section-get-started-btn"><div class="kc_wrapper kc-col-inner-container">
<div class="kc-elm kc-css-314257 crumina-module crum-button align-right">
    <a class="btn btn-medium btn--breez icon-left " href="../editions/index.html" target="_self" title="Editions" onclick="">
		<i class="sl-like"></i><span class="text">GET STARTED</span>        <span class="semicircle"></span>
        <span class="semicircle"></span>
    </a>
</div></div></div><div class="kc-elm kc-css-244500 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12 get-started-section-visit-website"><div class="kc_wrapper kc-col-inner-container">
<div class="kc-elm kc-css-431536 crumina-module crum-button align-left">
    <a class="btn btn-medium btn--orange icon-right " href="http://supportsystem.com/" target="_blank" title="" onclick="">
		<span class="text">Visit Website</span><i class="sl-share-alt"></i>        <span class="semicircle"></span>
        <span class="semicircle"></span>
    </a>
</div></div></div></div></div></div><div class="kc-elm kc-css-601151 kc_col-sm-2 kc_column col-md-2 col-sm-6 col-xs-12"><div class="kc-col-container"></div></div></div></div></section></div><!-- .entry-content -->

</div><!-- #post-## -->

				</main><!-- #main -->
			</div>
					</div><!-- #row -->
	</div><!-- #primary -->

</div><!-- ! .content-wrapper Close -->



  <?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
 
