<?php $base = realpath(__DIR__);
        $componentPath = $base . '/../component/headLinks.php';
        include_once $componentPath; 
      ?>
<?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/membership_header.php';;
   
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

					
<div id="page-2357">
		<div class="entry-content">	<div class="kc_clfw"></div><section class="kc-elm kc-css-547986 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-151192 kc_col-sm-12 kc_column col-md-12"><div class="kc-col-container">
<header class="kc-elm kc-css-428970 crumina-module crumina-heading align-center medium-section">
    <div class="title-text-wrap"><h1 class=" heading-title">
		Commercial Support</h1>
	    </div>
	        <h5 class="heading-text">Our commercial support services are geared towards helping you have the best osTicket experience possible. We provide custom support packages tailored to your business needs and budget. Having our osTicket team on-hand ensures you will get the most out of your help desk system.</h5>
	</header></div></div></div></div></section><section class="kc-elm kc-css-313062 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-838277 kc_col-sm-12 kc_column col-md-12"><div class="kc-col-container"><div class="kc-elm kc-css-318392 kc_row kc_row_inner"><div class="kc-elm kc-css-718281 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-521727 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-security-data"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title"><a href="https://docs.osticket.com/en/latest/" target="_self" title="Documentation">osTicket Documentation</a></h5>
                            <div class="info-box-text">Our comprehensive documentation gives you all the knowledge you need to setup, configure, and get the most out of osTicket.</div>
                <a class="read-more" href="https://docs.osticket.com/en/latest/" target="_self" title="Documentation">Documentation<i class="seoicon-right-arrow"></i></a>    </div>
</div></div></div><div class="kc-elm kc-css-176732 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-372409 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-viral-marketing"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title"><a href="https://forum.osticket.com/" target="_self" title="Forum">Community Forum</a></h5>
                            <div class="info-box-text">Come on in! Learn from your peers in the osTicket Community Forum. This is the place to ask questions, learn, and help other osTicket users.</div>
                <a class="read-more" href="https://forum.osticket.com/" target="_self" title="Forum">Forum<i class="seoicon-right-arrow"></i></a>    </div>
</div></div></div></div></div></div></div></div></section><section class="kc-elm kc-css-612570 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-228796 kc_col-sm-12 kc_column col-md-12 Support Levels"><div class="kc-col-container"><div class="kc-elm kc-css-576522 kc_row kc_row_inner"><div class="kc-elm kc-css-553673 kc_col-sm-12 kc_column_inner col-md-12 col-sm-12 Support Levels"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-735669 kc_text_block"><p>Commercial Support Levels:</p>
</div><div class="kc-elm kc-css-838905 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="et-chat"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Premium Support: $12,500/year</h5>
                            <div class="info-box-text">osTicket Premium Support provides the same level of service as our Standard Support but with unlimited phone and email support between 9:00a - 5:00p Central Time</div>
                    </div>
</div><div class="kc-elm kc-css-189098 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-cloud-network"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Enterprise Support: $25,000/year</h5>
                            <div class="info-box-text">osTicket Enterprise Support provides Standard Business level support as well as 24/7 on-call developer support. This includes support with hosting infrastructure.
</div>
                    </div>
</div></div></div></div></div></div></div></div></section><section id="leverage-experience-section" class="kc-elm kc-css-350427 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-320825 kc_col-sm-12 kc_column col-md-12 col-sm-12"><div class="kc-col-container"><div class="kc-elm kc-css-610572 kc_row kc_row_inner"><div class="kc-elm kc-css-938988 kc_col-sm-7 kc_column_inner col-md-7 col-sm-12"><div class="kc_wrapper kc-col-inner-container">
<header class="kc-elm kc-css-456003 crumina-module crumina-heading align-left leverage-experience-section-content">
    <div class="title-text-wrap"><h1 class=" heading-title">
		Leverage Our Experience</h1>
	    </div>
	        <h5 class="heading-text">Contact us today to get more information about our commercial support packages</h5>
	</header></div></div><div class="kc-elm kc-css-992184 kc_col-sm-5 kc_column_inner col-md-5 col-sm-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-781769" style="height: 15px; clear: both; width:100%;"></div>
<div class="kc-elm kc-css-199579 crumina-module crum-button align-center">
    <a class="btn btn-medium btn--orange icon-left " href="../contact-us/index.html" target="_self" title="Contact Us" onclick="">
		<span class="text">Contact Us</span>        <span class="semicircle"></span>
        <span class="semicircle"></span>
    </a>
</div></div></div></div></div></div></div></div></section><section class="kc-elm kc-css-847913 kc_row"><div class="kc-row-container  kc-container"><div class="kc-wrap-columns"><div class="kc-elm kc-css-523479 kc_col-sm-12 kc_column col-md-12"><div class="kc-col-container"><div class="kc-elm kc-css-193459 kc_row kc_row_inner"><div class="kc-elm kc-css-32835 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-483892 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-mail-send"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Production and Operational Support</h5>
                            <div class="info-box-text">Our professional staff can help you get the most out of osTicket by answering all of your “how-to” questions and providing instruction on best practices, usage, and implementation.</div>
                    </div>
</div><div class="kc-elm kc-css-828276 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-bug"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Issue Resolution – Unlimited Incidents</h5>
                            <div class="info-box-text">As a commercial support customer, you’re not limited to a certain number of support incidents per month. Our services are always available, any time you need them.</div>
                    </div>
</div><div class="kc-elm kc-css-10806 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-megaphone"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Proactive Updates and Patches Support</h5>
                            <div class="info-box-text">We’ll keep you up to date with the latest updates and patches for osTicket.</div>
                    </div>
</div></div></div><div class="kc-elm kc-css-480248 kc_col-sm-6 kc_column_inner col-md-6 col-sm-12"><div class="kc_wrapper kc-col-inner-container"><div class="kc-elm kc-css-749232 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-statistics"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Best Practices and Performance Audits</h5>
                            <div class="info-box-text">We’ll review your hosting environment and make settings recommendations for managing and optimizing your resources, ensuring your osTicket installation runs smoothly, efficiently, and securely.</div>
                    </div>
</div><div class="kc-elm kc-css-90599 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-pie-chart"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Access to Core Development Team</h5>
                            <div class="info-box-text">Best of all, you’ll be working directly with osTicket developers, and not third party support agents. Meaning you’ll be receiving the absolute best support possible.</div>
                    </div>
</div><div class="kc-elm kc-css-368888 crumina-module crumina-info-box info-box--modern">
    <div class="info-box-image">
        <i class="seosight-telephone"></i>    </div>
    <div class="info-box-content">
                    <h5 class="info-box-title">Priority Response Times</h5>
                            <div class="info-box-text">You get guaranteed response times based on service-level agreement, tailored to your needs and budget.</div>
                    </div>
</div></div></div></div></div></div></div></div></section></div><!-- .entry-content -->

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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  
    $(document).ready(function() {
        
        
    });
</script>