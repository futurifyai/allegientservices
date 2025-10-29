var ajaxurl = WPURLS.ajaxurl;
var template = WPURLS.template;
var TRIAL_CREATED = WPURLS.TRIAL_CREATED;
var TRIAL_ACCEPTED = WPURLS.TRIAL_ACCEPTED;
var TRIAL_FAILED = WPURLS.TRIAL_FAILED;
var TRIAL_AVAILABLE = WPURLS.TRIAL_AVAILABLE;
var TRIAL_UNAVAILABLE = WPURLS.TRIAL_UNAVAILABLE;
var plan = 'standard';
var nonce = WPURLS.nonce;

function validateEmail(email) {
      var re = /^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
      return re.test(email);
    }

    function validate(email) {
      if (validateEmail(email)) {
        return true;
      } else {
        return false;
      }
      return false;
    }

function signUpLoading() {
    $(".signUpPopup").find("#signUpFormSection").hide();
    $(".signUpPopup").find(".popUpContent").css("overflow-y", "scroll");
    $(".popUpContent").css({'height': '450px'});
    $(".signUpPopup").find("#signUpLoading").show();
    $(".signUpPopup").find(".popUpFooter")
     .empty()
     .append("<img id='spinner' src='" +template+"/images/FhHRx-Spinner.gif' />")
     .append("  Creating your trial...")
     .css({'color': 'orange', 'font-size': '30px', 'text-align': 'center'});
}

jQuery(document).ready(function($) {

    /******* Top Nav Bar *******/
    $("#menu-item-1994").replaceWith($('<li><button id="getStartedNavBtn">' + 'Get Started' + '</button></li>'));
    $("#menu-item-1994").removeClass("menu-item menu-item-type-post_type menu-item-object-page menu-item-1994");

    $("#getStartedNavBtn").click(function() {
        $(".popUpBackground").fadeIn();
        $(".signUpPopup").fadeIn();
        document.body.style.overflow = "hidden";
    });

    // this class is in several get started buttons
    $(".getStartedBtn").click(function() {
        $(".popUpBackground").fadeIn();
        $(".signUpPopup").fadeIn();
        document.body.style.overflow = "hidden";
    });

    // closes the popup x button
    $(".closePopup").click(function() {
        $(".popUpBackground").fadeOut();
        $(".signUpPopup").fadeOut();
        document.body.style.overflow = "visible";
    });

    //clear error messages once info is entered:
    $("#signUpFName").on("input", function() {
        $("#signUpFNameError").empty();
    });
    $("#signUpLName").on("input", function() {
        $("#signUpLNameError").empty();
    });
    $("#signUpCompName").on("input", function() {
        $("#signUpCompNameError").empty();
    });
    $("#signUpCompUrl").on("input", function() {
        $("#signUpCompUrlError").empty();
    });
    $("#signUpEmail").on("input", function() {
        $("#signUpEmailError").empty();
    });

    $("#signUpCompUrl").focus(function() {
        $("#signUpCompUrlLabel").css({ "background-color": "white", "border": "1px solid orange", "border-left": "0" });
    });

    $("#signUpCompUrl").focusout(function() {
        $("#signUpCompUrlLabel").css({ "background-color": "#f7f9f9", "border": "1px solid lightgray", "border-left": "0" });
    });

    // this checks to see if the subdomain is available or taken
    var available = null;
    function checkUrl() {
        var subdomain = $("#signUpCompUrl").val();

        var data = {
                    'subdomain': subdomain,
                    'action': 'checkdomain',
                  };

        if (subdomain && subdomain.length >= 3 && subdomain.length < 32) {
          $.ajax({
              type: "POST",
              url: ajaxurl,
              data: data,
              dataType: 'json',
              error:function(XMLHttpRequest, textStatus, errorThrown) {
              },
              success: function(data) {
                if (data.statusCode == TRIAL_AVAILABLE) {
                  available = 'true';
                  $("#signUpCompUrl").css("box-shadow", "0px 0px 2px green").addClass("available");
                  $("#signUpCompUrlIcon").removeClass("linkify remove red").addClass("checkmark green");
                  $("#signUpCompUrlError").empty();
                }
                else
                  domainUnavailable();

              }
          });
        }
        else
          domainUnavailable();
    }

    function domainUnavailable() {
      available = 'false';
      $("#signUpCompUrl").css("box-shadow", "0px 0px 2px red").removeClass("available").addClass("taken");
      $("#signUpCompUrlIcon").removeClass("linkify green").addClass("remove red");
    }

    function signUpValidation() {
        var fname = $("#signUpFName").val();
        var lname = $("#signUpLName").val();
        var company = $("#signUpCompName").val();
        var domain = $("#signUpCompUrl").val();
        var email = $("#signUpEmail").val();

        //clear existing errors if any
        $(".popUpErrors").empty();

        var data = {
                    fname: fname,
                    lname: lname,
                    company: company,
                    domain: domain,
                    email: email,
                    plan: plan,
                    available: available,
                    'action': 'register',
                  };

        if (data) {
          $.ajax({
              type: "POST",
              url: ajaxurl,
              data: data,
              dataType: 'json',
              beforeSend: function (xhr) {
                  xhr.setRequestHeader('X-WP-Nonce', nonce); //prod
              },
              error:function(XMLHttpRequest, textStatus, errorThrown) {
              },
              success: function(data) {

                  //check installation status if no errors
                  if (data.statusCode == TRIAL_CREATED) {
                    //do another ajax call to check installation status
                    var install_data = {
                      installation: data.statusText,
                      'action': 'checkinstall',
                    };

                    //show the video while installing
                    signUpLoading();
                    checkInstallStatus(install_data);
                  }
                  else if (data.statusCode == TRIAL_ACCEPTED) {
                    $(".signUpPopup").find(".popUpFooter").empty().append(data.statusText)
                      .css({'color': 'black', 'font-size': '18px', 'text-align': 'center'});
                  }
                  else if (data.statusCode == TRIAL_FAILED) {
                    $("#signUpInstallationError").text(data.statusText);
                  }
                  else {
                    $(".popUpErrors").show();
                    $("#signUpFNameError").text(data.errors.firstname);
                    $("#signUpLNameError").text(data.errors.lastname);
                    $("#signUpCompNameError").text(data.errors.company);
                    $("#signUpCompUrlError").text(data.errors.subdomain);
                    $("#signUpEmailError").text(data.errors.email);
                  }
              }
          });

        }
    }

    function checkInstallStatus(install_data) {
      $.ajax({
          type: "POST",
          url: ajaxurl,
          data: install_data,
          dataType: 'json',
          error:function(XMLHttpRequest, textStatus, errorThrown) {
          },
          success: function(data) {
            if (data.statusCode == TRIAL_CREATED) {
              var confirmMessage = "<div style='text-align: center;' class='lead'>" + data.statusText + "</div>";
              showConfirmation();
              var counter = setInterval(openUrl, 5000); //1000 will  run it every 1 second
            }
            else {
              var confirmMessage = data.statusText;
              showConfirmation();
            }

            //counter ended, show confirmation message
            function showConfirmation() {
              $(".signUpPopup").find(".popUpFooter")
                .empty()
                .append(confirmMessage)
                .css({'color': 'black', 'font-size': '18px'});
              $("#acctURL").css({'color': '#51cfd6'});
              return;
            }

            function openUrl() {
              clearInterval(counter);
              var url = document.getElementById("acctURL").href;
              //open link in new window
              window.open(url);
              return;
            }
          }
       });
    }

    // make sure email address is valid (trial form)
    $("#signUpEmail").on("input", function() {
        var email = $("#signUpEmail").val();
        if (validate(email) == true) {
          $("#signUpEmail").css({ "border": "1px solid green", "color": "green" });
        } else {
          $("#signUpEmail").css({ "border": "1px solid red", "color": "red" });
        }
    });

    // detect changes from company name input and
    // add the values into the company url subdomain input
    $("#signUpCompName").on("input", function() {
        //characters that cant be in domain
        var name = $("#signUpCompName").val().replace(/[^a-zA-Z0-9_-]/g, '').toLowerCase();
        $("#signUpCompUrl").val(name);
        checkUrl();
    });

    // Active sign up company url subdomain input box when clicking on the
    // company url label in popup
    $("#signUpCompUrlLabel").click(function() {
        $("#signUpCompUrl").focus();
    });


    // Disables special characters, spaces, underscores in company url subdomain input box
    $('#signUpCompUrl').on('input', function() {
        var c = this.selectionStart,
            r = /[^a-zA-Z0-9_-]/g,
            v = $(this).val();

        // converts uppercase to lowercase
        var lastChar = $('#signUpCompUrl').val().substr($('#signUpCompUrl').val().length - 1);
        if(lastChar.match('[A-Z]'))
        {
            $('#signUpCompUrl').val($('#signUpCompUrl').val().toLowerCase());
        }

        // checks for any special characters and replace it with nothing
        if(r.test(v)) {
            $(this).val(v.replace(r, '').toLowerCase());
            c--;
        }

        this.setSelectionRange(c, c);

        checkUrl();
    });

    $(".ptcl-crpt-exo .pt-col").each(function() {
        var btn = $(this).find('.pt-btn');
        var btnContent = $(this).find('.pt-btn').html();
        btn.replaceWith('<button class="pt-btn">' + btnContent + '</button>');
    });

    $(".ptcl-crpt-exo .pt-col:first-child .pt-footer .pt-btn").attr('id', 'getStartedDownload');
    $(".ptcl-crpt-exo .pt-col:nth-child(2) .pt-footer .pt-btn").attr('id', 'getStartedTrial');
    $(".ptcl-crpt-exo .pt-col:nth-child(3) .pt-footer .pt-btn").attr('id', 'getStartedAppliance');

    // Editions Page
    /******* Download Button *******/
    $("#getStartedDownload").click(function() {
        window.location.replace("../download/");
    });

    /******* Try it Free For 30 Days *******/
    $("#getStartedTrial, .getStartedTrial").click(function(e) {
        e.preventDefault();
        plan = 'basic';
        $(".popUpBackground, .signUpPopup").fadeIn();
        document.body.style.overflow = "hidden";
        return false;
    });

    /******* Learn More *******/
    $("#getStartedAppliance").click(function() {
        window.location.replace("../appliance/");
    });

    /********* FORM VALIDATION CHECK *********/
    $("#signUpForm").submit(function(e) {
        if ($("#signUpCompUrl").attr('class') == "taken") {
            $("#signUpCompUrl").css("box-shadow", "0px 0px 2px red");
          }
          else {
            $("#signUpCompUrl").css("box-shadow", "none");
          }
        signUpValidation();
        e.preventDefault();
        e.stopPropagation();
    });
});
