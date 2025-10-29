var pluginUrl = WPURLS.pluginUrl;
var childUrl = WPURLS.childUrl;
var downloaded = false;

jQuery(document).ready(function($) {
    $(".ui.dropdown").dropdown();
    $('.ui.checkbox').checkbox();
    $("#downloadSection").fadeOut(1);

    // closes the popup x button
    $(".closePopup").click(function() {
        $(".popUpBackground, .ostDPopup").fadeOut();
        // clear all input field values in the popup form
        $(".finalDInput").val("");
        // enable document scrolling
        document.body.style.overflow = "visible";
    });

    //clear error messages once info is entered: (mailing list form)
    $("#ostDFName").on("input", function() {
        $("#ostDFNameError").empty();
    });
    $("#ostDLName").on("input", function() {
        $("#ostDLNameError").empty();
    });
    $("#ostDEmail").on("input", function() {
        $("#ostDEmailError").empty();
    });

    // make sure email address is valid (mailing list form)
    $("#ostDEmail").on("input", function() {
        var email = $("#ostDEmail").val();
        if (validate(email) == true)
            $("#ostDEmail").css({ "border": "1px solid green", "color": "green" });
        else
            $("#ostDEmail").css({ "border": "1px solid red", "color": "red" });
    });

    /******* Triggers function when the "no thanks" text is clicked **********/
    $("#ostDNoThx").click(function() {
       formData = {
          'action': 'dNoThx'
       };

       // if data was entered
       if (formData) {
         $.ajax({
           url: ajaxurl,
           data: formData,
           type: 'POST',
           success: function(response){
               // fade out popup and dark background
               $(".popUpBackground, .signUpPopup, .ostDPopup").fadeOut();
               // clear all input field values in the popup form
               $(".finalDInput").val("");
               // enable document scrolling
               document.body.style.overflow = "visible";
           },
           error: function(e){
           }
        });

         downloadFiles();

         // prevent the page from refreshing
         return false;
       }
    });

    /********* Triggers function when the popup form submit button is clicked *******/
    $(".ostDSubmit").click(function() {
      //clear existing errors
      $(".popUpErrors").empty();

      // get the values of the popup form input name and email
      // first name, last name, and email are required fields
      var ostDFName = $("#ostDFName").val();
      var ostDLName = $("#ostDLName").val();
      var ostDEmail = $("#ostDEmail").val();
      var finalDComp = $("#finalDComp").val();
      var finalDIndustry = $("#finalDIndustry").find(".text").text();

      formData = {
             firstname: ostDFName,
             lastname: ostDLName,
             email: ostDEmail,
             company: finalDComp,
             industry: finalDIndustry,
             'action': 'subscribeAndDownload'
      };

        // if data was entered
        if (formData) {
          $.ajax({
            url: ajaxurl,
            data: formData,
            type: 'POST',
            success: function(response){
              if (response)
                var res = $.parseJSON(response);
              if (res) {
                $("#ostDFNameError").text(res['firstname']);
                $("#ostDLNameError").text(res['lastname']);
                $("#ostDEmailError").text(res['email']);
              }
              else {
                // fade out popup and dark background
                $(".popUpBackground, .signUpPopup, .ostDPopup").fadeOut();
                // clear all input field values in the popup form
                $(".finalDInput").val("");
                // enable document scrolling
                document.body.style.overflow = "visible";
              }
            },
            error: function(e){
            }
         });

          downloadFiles();

          // prevent the page from refreshing
          return false;
        }
    });

    function downloadFiles() {
       var href = $(".ui-tabs-active").find('a').attr('href');

       if (href == "#language-packs") {
           if (downloaded == 'lang')
             return false;
           else
             downloaded = 'lang';
           downloadName = "langZip";
           // zip the files
           zipFiles("lang");
           $(".langSelectionList").fadeOut(1);
           $("#downloadSection").fadeIn(1);
           return downloadName;
        } else if (href == "#plugins") {
           if (downloaded == 'plugin')
             return false;
           else
             downloaded = 'plugin';
           downloadName = "pluginZip";
           // zip the files
           zipFiles("plugin");
           $(".pluginSelectionList").fadeOut(1);
           $(".pluginSectionHeader").fadeOut(1);
           $("#downloadSection").fadeIn(1);
           $(".pluginSectionHeader").attr("id", "triggered");
           return downloadName;
       }
       else {
           if (downloaded == 'custom')
             return false;
           else
             downloaded = 'custom';
           downloadName = "customZip";
           zipCustomFiles();
           return downloadName;
       }
    }

    /**************** Subscription Section ************/
    function validateEmail(email) {
      var re = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
      return re.test(email);
    }

    function validate(email) {
      if (validateEmail(email))
        return true;
      else
        return false;
      return false;
    }

      /* Triggers when subscribing to mailing list from footer */
      $(".ostSubSubmit").click(function() {
      //clear existing errors
      $(".popUpErrors").empty();

      // get the values of the popup form input name and email
      // first name, last name, and email are required fields
      var ostDFName = $("#ostDFName").val();
      var ostDLName = $("#ostDLName").val();
      var ostDEmail = $("#ostDEmail").val();
      var finalDComp = $("#finalDComp").val();
      var finalDIndustry = $("#finalDIndustry").find(".text").text();

      formData = {
             firstname: ostDFName,
             lastname: ostDLName,
             email: ostDEmail,
             company: finalDComp,
             industry: finalDIndustry,
             'action': 'subscribeMailing'
      };

        // if data was entered
        if (formData) {
          $.ajax({
            url: ajaxurl,
            data: formData,
            type: 'POST',
            success: function(response){
              if (response)
                var res = $.parseJSON(response);
              if (res) {
                $("#ostDFNameError").text(res['firstname']);
                $("#ostDLNameError").text(res['lastname']);
                $("#ostDEmailError").text(res['email']);
              }
              else {
                // fade out popup and dark background
                $(".popUpBackground, .signUpPopup, .ostDPopup").fadeOut();

                // clear all input field values in the popup form
                $(".finalDInput").val("");
                // enable document scrolling
                document.body.style.overflow = "visible";
              }
            },
            error: function(e){
            }
         });
          // prevent the page from refreshing
          return false;
        }
    });

    $(".manualDownloadLink").click(function() {
        if (downloadName == "customZip") {
            // zip the custom osticket files
            zipCustomFiles();
        }
        else if (downloadName == "langZip") {
            // zip the language files
            zipFiles("lang");
        }
        else if (downloadName == "pluginZip") {
            // zip the plugin files
            zipFiles("plugin");
        }
    });

});
