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
	<div id="primary" class="container">
		<div class="row medium-padding120">
			<div class="col-lg-8 col-md-8 col-sm-12">
				<main id="main" class="site-main content-main-sidebar" >

					

<article id="post-3415" class="post-standard post-3415 post type-post status-publish format-standard hentry category-osticket category-releases tag-osticket tag-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-18-2-v1-17-6-available/index.html" rel="bookmark">osTicket v1.18.2/v1.17.6 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2025-02-06T21:20:24+00:00">February 6, 2025</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.18.2 has been released and includes changes that you should make sure are added to your helpdesk. This release includes important security fixes, bug fixes, and support for PHP 8.3 and 8.4. We have also updated all of the plugins and language packs. For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.2-8.4.</p>


<p><div class="more-link"><a href="../osticket-v1-18-2-v1-17-6-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3396" class="post-standard post-3396 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-18-1-v1-17-5-available/index.html" rel="bookmark">osTicket v1.18.1/v1.17.5 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-10-25T15:56:09+00:00">October 25, 2023</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.18.1 has been released and includes important fixes that you should make sure are added to your helpdesk. We have also updated the language packs and plugins!</p>



<p>For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.0-8.2, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store email passwords locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our&nbsp;<a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.0-8.2.</p>


<p><div class="more-link"><a href="../osticket-v1-18-1-v1-17-5-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3341" class="post-standard post-3341 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-4-v1-18-available/index.html" rel="bookmark">osTicket v1.18.0/v1.17.4 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-06-12T19:35:31+00:00">June 12, 2023</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.18.0 has been released and includes important fixes that you should make sure are added to your helpdesk. We have also updated the language packs and plugins!</p>



<p>For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.0-8.2, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store email passwords locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our <a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.0-8.2.</p>


<p><div class="more-link"><a href="../osticket-v1-17-4-v1-18-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3332" class="post-standard post-3332 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-16-6-v1-17-3-available/index.html" rel="bookmark">osTicket v1.16.6/v1.17.3 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-03-08T21:39:10+00:00">March 8, 2023</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.17.3 has been released and includes important fixes that you should make sure are added to your helpdesk. We have also updated the plugins!</p>



<p>For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.0-8.1, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store email passwords locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our <a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.0-8.1.</p>


<p><div class="more-link"><a href="../osticket-v1-16-6-v1-17-3-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3318" class="post-standard post-3318 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-2-available/index.html" rel="bookmark">osTicket v1.16.5/v1.17.2 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-11-14T22:28:29+00:00">November 14, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.17.2 has been released and includes important fixes that you should make sure are added to your helpdesk!</p>



<p>For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.x, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store email passwords locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our&nbsp;<a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.x.</p>


<p><div class="more-link"><a href="../osticket-v1-17-2-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3310" class="post-standard post-3310 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-1-available/index.html" rel="bookmark">osTicket v1.17.1 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-11-09T21:52:07+00:00">November 9, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>osTicket v1.17.1 has been released and includes important fixes that you should make sure are added to your helpdesk!</p>



<p>For a complete list of improvements, fixes, and changes please check our&nbsp;<a rel="noreferrer noopener" href="https://github.com/osTicket/osTicket/releases" target="_blank">release notes</a>.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.x, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store email passwords locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our&nbsp;<a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.x.</p>


<p><div class="more-link"><a href="../osticket-v1-17-1-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3298" class="post-standard post-3298 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-available/index.html" rel="bookmark">osTicket v1.17 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-09-30T17:31:56+00:00">September 30, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>We have officially released the first stable version of osTicket v1.17! This version of osTicket includes important features that may need to be set up<strong>&nbsp;</strong>in order to ensure emails in your helpdesk continue to work properly.</p>



<h2 class="has-vivid-red-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>Microsoft and Google are phasing out Basic Authentication (username + password) for Modern Authentication (OAuth2). These changes will require setting up version 1.17+, upgrading to PHP 8.x, and installing the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a> which will eliminate the need to store the password locally and will instead redirect you directly to the provider to login. Detailed <a href="https://docs.osticket.com/en/latest/Guides/OAuth2 Guide.html">guides</a> for setting up the plugin can be found on our <a href="https://docs.osticket.com/en/latest/">documentation</a> website.</p>



<p>If your helpdesk is using the &#8216;<a href="https://docs.osticket.com/en/latest/Plugins/Attachments in S3.html">Attachments in Amazon S3</a>&#8216; plugin, you will need to <a href="../download/index.html">download</a> the latest plugin and resave your credentials.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to use Modern Authentication for emails, you must use the <a rel="noreferrer noopener" href="../download/index.html" target="_blank">OAuth2 Plugin</a>. Please note that this version requires PHP 8.0.x.</p>


<p><div class="more-link"><a href="../osticket-v1-17-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3291" class="post-standard post-3291 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-rc4-available/index.html" rel="bookmark">osTicket v1.17 RC4 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-09-13T21:28:41+00:00">September 13, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>We have officially released osTicket v1.17 RC4. We are in the last stages of perfecting v1.17.</p>



<h2 class="has-pale-pink-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>This is a release candidate, and it should <strong>not</strong> be used in production. It should only be used for testing purposes.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to test external authorization, you must use the <a href="../download/index.html" target="_blank" rel="noreferrer noopener">OAuth2 Plugin</a>. Please note that this release candidate requires PHP 8.0.x and should only be used for testing OAuth functionality.</p>


<p><div class="more-link"><a href="../osticket-v1-17-rc4-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3281" class="post-standard post-3281 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-rc3-available/index.html" rel="bookmark">osTicket v1.17 RC3 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-08-05T15:09:02+00:00">August 5, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>We&#8217;re continuing down the path to perfect OAuth support! Today we have released osTicket v1.17 RC3.</p>



<h2 class="has-pale-pink-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>This is a release candidate, and it should <strong>not</strong> be used in production. It should only be used for testing purposes.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to test external authorization, you must use the <a href="../download/index.html">OAuth2 Plugin</a>. Please note that this release candidate requires PHP 8.0.x and should only be used for testing OAuth functionality.</p>


<p><div class="more-link"><a href="../osticket-v1-17-rc3-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>

<article id="post-3277" class="post-standard post-3277 post type-post status-publish format-standard hentry category-osticket category-releases">

    
    <div class="post__content">

        
        <div class="post__content-info">

            <h2 class="post__title entry-title"><a href="../osticket-v1-17-rc2-available/index.html" rel="bookmark">osTicket v1.17 RC2 Available</a></h2>
            <div class="post-additional-info">
                <span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2022-08-02T19:43:53+00:00">August 2, 2022</time></span><span class="category"><i class="seoicon-tags"></i><a href="../category/osticket/index.html" rel="category tag">osTicket</a>, <a href="../category/releases/index.html" rel="category tag">Releases</a></span>            </div>


            <div class="post__text">
                
<p>We&#8217;ve taken feedback from the community, ironed out some issues, and tested even more, and now we present to you, osTicket v1.17 Release Candidate 2.</p>



<h2 class="has-pale-pink-color has-text-color" id="release-highlights">!!IMPORTANT!!</h2>



<p>This is a release candidate, and it should <strong>not</strong> be used in production. It should only be used for testing purposes.</p>



<h2 id="release-highlights">Requirements</h2>



<p>In order to test external authorization, you must use the <a href="../download/index.html">OAuth2 Plugin</a>. Please note that this release candidate requires PHP 8.0.x and should only be used for testing OAuth functionality.</p>


<p><div class="more-link"><a href="../osticket-v1-17-rc2-available/index.html" class="btn btn-small btn--dark btn-hover-shadow"><span class="text">Continue Reading</span><i class="seoicon-right-arrow"></i></a></div></p>            </div>

            
        </div>
    </div>

</article>			<h5 class="screen-reader-text">Posts pagination</h5>
			<div class="row">
				<div class="col-lg-12">
					<nav class="navigation">
						<span aria-current="page" class="page-numbers current">1</span>
<a class="page-numbers" href="page/2/index.html">2</a>
<a class="page-numbers" href="page/3/index.html">3</a>
<a class="page-numbers" href="page/4/index.html">4</a>
<span class="page-numbers dots">&hellip;</span>
<a class="page-numbers" href="page/7/index.html">7</a>
<a class="next page-numbers" href="page/2/index.html"><svg class="btn-next"><use xlink:href="#arrow-right"></use></svg></a>					</nav>
				</div>
			</div>
			
				</main><!-- #main -->
			</div>
							<div class="col-lg-3 col-lg-offset-1 col-md-4 col-sm-12">
					
<aside aria-label="sidebar" class="sidebar">
	<aside id="search-2" class="widget widget_search"><form method="get" action="https://osticket.com/" class="w-search">
		<label for="search-widget-input" class="screen-reader-text">Search</label>
		<input class="email search input-standard-grey" required="required" id="search-widget-input" name="s" placeholder="Search" value="" type="search">
		<button class="icon">
			<i class="seoicon-loupe"></i>
		</button>
</form>
</aside><aside id="seosight_categories-2" class="widget w-post-category"><div class="crumina-heading widget-heading"><h5 class="heading-title">Post Category</h5><div class="heading-decoration"><span class="first"></span><span class="second"></span></div></div>	<ul class="post-category-wrap">
					<li class="category-post-item">
									<span class="post-count">60</span>
								<a href="../category/osticket/index.html" alt="View all posts in osTicket"  class="category-title">osTicket <i class="seoicon-right-arrow"></i></a>			</li>
					<li class="category-post-item">
									<span class="post-count">1</span>
								<a href="../category/osticket-2-0/index.html" alt="View all posts in osTicket 2.0"  class="category-title">osTicket 2.0 <i class="seoicon-right-arrow"></i></a>			</li>
					<li class="category-post-item">
									<span class="post-count">29</span>
								<a href="../category/releases/index.html" alt="View all posts in Releases"  class="category-title">Releases <i class="seoicon-right-arrow"></i></a>			</li>
					<li class="category-post-item">
									<span class="post-count">25</span>
								<a href="../category/youtube-videos/index.html" alt="View all posts in YouTube Videos"  class="category-title">YouTube Videos <i class="seoicon-right-arrow"></i></a>			</li>
			</ul>
</aside><aside id="seosight_latest_news-2" class="widget w-latest-news"><div class="crumina-heading widget-heading"><h5 class="heading-title">Latest News</h5><div class="heading-decoration"><span class="first"></span><span class="second"></span></div></div>	<div class="latest-news-wrap" itemscope itemtype="http://schema.org/WebPage">
					<article class="latest-news-item">
				<header>
					<div class="post-additional-info">
						<span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2025-02-06T21:20:24+00:00">February 6, 2025</time></span>					</div>
					<h5 class="post__title entry-title" >
						<a href="../osticket-v1-18-2-v1-17-6-available/index.html" itemprop="relatedLink">osTicket v1.18.2/v1.17.6 Available</a>
					</h5>
				</header>
			</article>

					<article class="latest-news-item">
				<header>
					<div class="post-additional-info">
						<span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-10-25T15:56:09+00:00">October 25, 2023</time></span>					</div>
					<h5 class="post__title entry-title" >
						<a href="../osticket-v1-18-1-v1-17-5-available/index.html" itemprop="relatedLink">osTicket v1.18.1/v1.17.5 Available</a>
					</h5>
				</header>
			</article>

					<article class="latest-news-item">
				<header>
					<div class="post-additional-info">
						<span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-06-12T19:35:31+00:00">June 12, 2023</time></span>					</div>
					<h5 class="post__title entry-title" >
						<a href="../osticket-v1-17-4-v1-18-available/index.html" itemprop="relatedLink">osTicket v1.18.0/v1.17.4 Available</a>
					</h5>
				</header>
			</article>

					<article class="latest-news-item">
				<header>
					<div class="post-additional-info">
						<span class="post__date"><i class="seoicon-clock"></i><time class="entry-date  updated" datetime="2023-03-08T21:39:10+00:00">March 8, 2023</time></span>					</div>
					<h5 class="post__title entry-title" >
						<a href="../osticket-v1-16-6-v1-17-3-available/index.html" itemprop="relatedLink">osTicket v1.16.6/v1.17.3 Available</a>
					</h5>
				</header>
			</article>

					</div>
    <a href="#" class="btn btn-small btn--dark btn-hover-shadow">
		<span class="text">All News</span>
		<i class="seoicon-right-arrow"></i>
	</a>
</aside><aside id="seosight_tags-2" class="widget w-tags"><div class="crumina-heading widget-heading"><h5 class="heading-title">Popular Tags</h5><div class="heading-decoration"><span class="first"></span><span class="second"></span></div></div>	<div class="tags-wrap">
		<a href="../tag/osticket/index.html" class="tag-cloud-link tag-link-57 tag-link-position-1" style="font-size: 15px;">osTicket</a>
<a href="../tag/releases/index.html" class="tag-cloud-link tag-link-59 tag-link-position-2" style="font-size: 15px;">Releases</a>	</div>
</aside></aside>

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
