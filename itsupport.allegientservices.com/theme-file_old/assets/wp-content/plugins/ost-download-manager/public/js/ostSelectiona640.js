var pluginUrl = WPURLS.pluginUrl;
var ajaxurl = WPURLS.ajaxurl;
var ostCustomLang, ostCustomPlugin = []; // arrays for osticket custom section
var ostLang = []; // array for osticket language section
var ostPlugin = []; // array for osticket plugin section
var downloadedTab = []; // array for tabs that have done a download this session
var dType = ''; // download type (core, lang, plugin)
var ostCustomCore, langName, pluginName; // global variables to get specific list item names
var langCheckCount = 0; // default set to 0
var pluginCheckCount = 0; // default set to 0
var selectedTab = ''; // this is to know which download tab is opened
var downloadsNonce = ''; // store download nonce to secure the download
var $ = jQuery;


jQuery(document).ready(function($) {
    $(".ui.dropdown").dropdown();
    // unchecks all check boxes
    $('.ostLangCheckbox, .ostPluginCheckbox').prop('checked', false);

    /*********** OST CUSTOMIZATION SELECTION **********/
    $(".ostCore").click(function() {
        var nonce = $('.ostCore').attr("data-nonce");
        $(".ostCore").removeClass("coreSelected")
        $(this).addClass("coreSelected");

        var version = $(this).attr("version");
        var data = {
                    'version': version,
                    'trimDesc': 1,
                    '_ajax_nonce': nonce,
                    'action': 'pluginNames',
                  };

        $.ajax({
            type: "POST",
            url: ajaxurl,
            data: data,
            success: function(data) {
              var res = $.parseJSON(data);

              if (res && res.length > 0) {
                  $('#downloadStep3').find(".pickList_sourceList").empty();
                  $('#downloadStep3').find(".pickList_targetList").empty();
                  var select = $('#downloadStep3').find(".pickList_sourceList");

                  $.each(res, function(i,item) {
                      var listItem = `<li data-value="`+item.hash +`" label="`+ item.description +`" class="pickList_listItem">`
                                     +item.description+`</li>`;
                      select.append(listItem);
                  });
                  $('#downloadStep3').find(".pickList_addAll").prop('disabled', false);
              }
          },
          error:function(XMLHttpRequest, textStatus, errorThrown) {
          },
        });

        var langNonce = $('.langList').attr("data-nonce");

        var data = {
                    'version': version,
                    'trimDesc': 1,
                    '_ajax_nonce': langNonce,
                    'action': 'langNames',
                  };

        $.ajax({
            type: "POST",
            url: ajaxurl,
            data: data,
            success: function(data) {
              var res = $.parseJSON(data);
              if (res && res.length > 0) {
                  $('#downloadStep2').find(".pickList_sourceList").empty();
                  $('#downloadStep2').find(".pickList_targetList").empty();
                  var select = $('#downloadStep2').find(".pickList_sourceList");

                  $.each(res, function(i,item) {
                      var listItem = `<li data-value="`+item.hash +`" label="`+ item.description +`" class="pickList_listItem">`
                                     +item.description+`</li>`;
                      select.append(listItem);
                  });
                  $('#downloadStep2').find(".pickList_addAll").prop('disabled', false);
              }
          },
          error:function(XMLHttpRequest, textStatus, errorThrown) {
          },
        });

        // get download nonce to secure the download
        downloadsNonce = $('.coreDownload').attr("data-nonce");
        //use hash instead of file name
        var ostCoreHash = $(this).attr("data-value");
        // set unique id to global variable
        ostCustomCore = ostCoreHash;
        // return the value to global variable
        return ostCustomCore;
    });

     $(".nextStep").click(function() {
        var currentStep = $(this).parent().parent().attr("id");

        if (currentStep == "downloadStep1") {
            $(".ostCore").each(function() {
                if ($(this).attr("class") == "ostCore coreSelected") {
                    $(".d-steps").fadeOut();
                    $("#downloadStep2").delay("slow").fadeIn();
                    $("#firstStep").removeClass("active").addClass("completed");
                    $("#secondStep").addClass("active");
                }
            });
        }

        if (currentStep == "downloadStep2") {
            $(".d-steps").fadeOut();
            $("#downloadStep3").delay("slow").fadeIn();
            $("#secondStep").removeClass("active").addClass("completed");
            $("#thirdStep").addClass("active");
        }

        if (currentStep == "downloadStep3") {
            $(".popUpErrors").empty();
            // display popup and dark background
            $(".popUpBackground, .ostDPopup").fadeIn();
            // disables document scrolling
            document.body.style.overflow = "hidden";

            $("#thirdStep").removeClass("active").addClass("completed");
            $("#finalStep").addClass("active");
        }

    });

    $(".backStep").click(function() {
        var currentStep = $(this).parent().parent().attr("id");

        if (currentStep == "downloadStep2") {
            $(".d-steps").fadeOut();
            $("#downloadStep1").delay("slow").fadeIn();
            $("#secondStep").removeClass("active");
            $("#firstStep").addClass("active");
        }

        if (currentStep == "downloadStep3") {
            $(".d-steps").fadeOut();
            $("#downloadStep2").delay("slow").fadeIn();
            $("#thirdStep").removeClass("active");
            $("#secondStep").addClass("active");
        }

    });

    $(".ostDSubmit, #ostDNoThx").click(function() {
         if (selectedTab == '#customize') {
             $(".d-steps").fadeOut();
             $("#downloadFinalStep").delay("slow").fadeIn();
             $("#thirdStep").removeClass("active");
             $("#finalStep").addClass("completed active");
             $("#downloadSection").fadeIn(1);
        }
    });

    $("#downloadStep2").find(".nextStep").click(function() {
        // empty the array
        ostCustomLang = [];
        // iterate through the selected list to get updated selection
        $("#downloadStep2").find(".pickList_targetList").find(".pickList_listItem").each(function() {
            // push the selected list items into the ostCustomLang array
            ostCustomLang.push($(this).attr("data-value"));
        });
    });

    $("#downloadStep3").find(".nextStep").click(function() {
        // empty the array
        ostCustomPlugin = [];
        // iterate through the selected list to get updated selection
        $("#downloadStep3").find(".pickList_targetList").find(".pickList_listItem").each(function() {
            // push the selected list items into the ostCustomPlugin array
            ostCustomPlugin.push($(this).attr("data-value"));
        });
    });
    //make sure the lang/plugin selection box is not shown initially
    $(".langPluginSelectBox").css("visibility", "hidden");

    /*********** OST LANGUAGES SELECTION *********/
    $("#langVersions").change(function() {
        var nonce = $('.langList').attr("data-nonce");
        var version = $(this).val();

        if (version) {
            $("#langSelectionList").removeClass("d-steps");
            var data = {
                        'version': version,
                        'trimDesc': 0,
                        '_ajax_nonce': nonce,
                        'action': 'langNames',
                      };

            $.ajax({
                type: "POST",
                url: ajaxurl,
                data: data,
                success: function(data) {
                    var res = $.parseJSON(data);

                    $('#langDownloadList').empty();
                    var select = $('#langDownloadList');

                    if (res.length > 0) {
                        $.each(res, function(i,item) {
                            var listItem = `
                            <li>
                                <div class="langListSection">
                                     <input type="checkbox" class="ostLangCheckbox" data-value="`+ item.hash + `" name="`+ item.name + `"version="`+ item.version + `" data-nonce="`+ item.nonce + `"/>
                                </div>
                                <div><p class="lead"> ` + item.description + `</p></div>
                            </li>
                            `;
                            select.append(listItem);
                        });
                    }

              },
              error:function(XMLHttpRequest, textStatus, errorThrown) {
              },
            });
        } else
            $("#langSelectionList").addClass("d-steps");
    });

    // query through every ost lang checkbox to see if the checkbox is checked on page launch
    $(".ostLangCheckbox").each(function() {
        // if the checkbox is checked
        if ($(this).is(':checked')) {
            // increment integer to the count
            langCheckCount = langCheckCount + 1;
            langName = $(this).parent().find(".lead").attr("name");
            ostLang = [];
            ostLang.push(langName);
        }
    });

    // detect changes from ost lang checkbox
     $(document).on("change", "input[class='ostLangCheckbox']", function () {
        // set counts back to 0
        langCheckCount = 0;
        // query through every ost lang checkbox to see if the checkbox is checked
        $(".ostLangCheckbox").each(function() {
            // if the checkbox is checked
            if ($(this).is(':checked')) {
                // increment integer to the count
                langCheckCount = langCheckCount + 1;
                // this will fetch the name of the plugins selected
                langName = $(this).parent().find(".lead").attr("name");
                // refresh the osticket plugin array
                ostLang = [];
                // push the updated plugin names into the array
                ostLang.push(langName);
            }
        });

        //Determine how many languages are selected, if any
        checkUrl();
    });

    /*********** OST PLUGIN SELECTION *********/
    $("#pluginVersions").change(function() {
        var nonce = $('.pluginList').attr("data-nonce");
        var version = $(this).val();

        if (version) {
            $("#pluginSelectionList").removeClass("d-steps");
            var data = {
                        'version': version,
                        'trimDesc': 0,
                        '_ajax_nonce': nonce,
                        'action': 'pluginNames',
                      };

            $.ajax({
                type: "POST",
                url: ajaxurl,
                data: data,
                success: function(data) {
                    var res = $.parseJSON(data);

                    $('#pluginDownloadList').empty();
                    var select = $('#pluginDownloadList');

                    if (res.length > 0) {
                        $.each(res, function(i,item) {
                            var listItem = `
                            <li>
                                <div class="pluginListSection">
                                     <input type="checkbox" class="ostPluginCheckbox" data-value="`+ item.hash + `" name="`+ item.name + `"version="`+ item.version + `" data-nonce="`+ item.nonce + `"/>
                                </div>
                                <div> <p class="lead" ` + item.description + `</h2></p> </div>
                                <div class="pluginListSection">
                                     <a href="//github.com/osTicket/core-plugins" target="_blank">
                                         <button class="ui icon blue button pluginRepo">
                                             <i class="fa fa-github-alt" aria-hidden="true"></i>
                                         </button>
                                     </a>
                                </div>
                            </li>
                            `;
                            select.append(listItem);
                        });
                    }

              },
              error:function(XMLHttpRequest, textStatus, errorThrown) {
              },
            });
        } else
            $("#pluginSelectionList").addClass("d-steps");
    });

    // query through every ost plugin checkbox to see if the checkbox is checked on page launch
    $(".ostPluginCheckbox").each(function() {
        // if the checkbox is checked
        if ($(this).is(':checked')) {
            // increment integer to the count
            pluginCheckCount = pluginCheckCount + 1;

            pluginName = $(this).parent().find(".lead").attr("name");
            ostPlugin = [];
            ostPlugin.push(pluginName);
        }
    });

    // detect changes from ost plugin dynamic checkbox
    $(document).on("change", "input[class='ostPluginCheckbox']", function () {
        // set counts back to 0
        pluginCheckCount = 0;
        // query through every ost plugin checkbox to see if the checkbox is checked
        $(".ostPluginCheckbox").each(function() {
            // if the checkbox is checked
            if ($(this).is(':checked')) {
                // increment integer to the count
                pluginCheckCount = pluginCheckCount + 1;
                // this will fetch the name of the plugins selected
                pluginName = $(this).parent().find(".lead").attr("name");
                // refresh the osticket plugin array
                ostPlugin = [];
                // push the updated plugin names into the array
                ostPlugin.push(pluginName);
            }
        });

        //Determine how many plugins are selected, if any
        checkUrl();
    });

    // detects which downloads tab is open
    $(".download_sections").find("ul li a").click(function() {
        var currentTab = $(this).attr('href');

        downloadedTab.includes(currentTab) ? $("#downloadSection").show() : $("#downloadSection").hide();
        //update selectedTab
        selectedTab = currentTab;
    });

    //checks to see which download tab is selected and displays appropriate info
    //the selected tab is determined by the url
    function checkUrl() {
        if (langCheckCount <= 0 || pluginCheckCount <= 0)
            $(".langPluginSelectBox").css("visibility", "hidden");
        switch (selectedTab) {
            case '#language-packs':
                $(".langPluginCount").text(langCheckCount);
                (langCheckCount > 1) ? $(".langPluginName").text("languages") : $(".langPluginName").text("language");

                if (downloadedTab.includes(selectedTab))
                    $(".langPluginSelectBox").css("visibility", "hidden");

                if (langCheckCount > 0 && !downloadedTab.includes(selectedTab) && $(".ostDPopup").is(":hidden"))
                    $(".langPluginSelectBox").css("visibility", "visible");
            break;
            case '#plugins':
                $(".langPluginCount").text(pluginCheckCount);
                (pluginCheckCount > 1) ? $(".langPluginName").text("plugins") : $(".langPluginName").text("plugin");

                if (downloadedTab.includes(selectedTab))
                    $(".langPluginSelectBox").css("visibility", "hidden");

                if (pluginCheckCount > 0 && !downloadedTab.includes(selectedTab) && $(".ostDPopup").is(":hidden"))
                    $(".langPluginSelectBox").css("visibility", "visible");
                break;
            default:
                $(".langPluginSelectBox").css("visibility", "hidden");
        }
    }

    /******** Continuous url checking timer *******/
    // used to keep calling the checkUrl function every 500 milliseconds
    var seconds = 0, t;

    function add() {
        // increment seconds
        seconds++;
        // checks the url
        checkUrl();
        // calls the timer function to loop the timer
        timer();
    }
    function timer() {
        // calls the add function every 0.5 seconds
        t = setTimeout(add, 500);
    }

    // if the user is in the downloads page, then...
    if (window.location.href.indexOf("download") > -1) {
        // call the timer functions
        timer();
    }


    /********** Lang Plugin Download Button ************/
    $(".langPluginDLBtn").click(function() {
        $(".popUpErrors").empty();
        // display popup and dark background
        $(".popUpBackground").fadeIn();
        $(".ostDPopup").fadeIn();
        $(".langPluginSelectBox").css("visibility", "hidden");

        // disables document scrolling
        document.body.style.overflow = "hidden";
    });
}); // END OF document function

/*********** ZIP FILES SECTION FOR LANGUAGE AND PLUGINS **************/

// this function will initialize downloads for language packs and plugin packs
function zipFiles(name) {
    // if the name is language, then...
    if (name == "lang") {
        // this variable is used to count the loop
        var langIteration = 0;
        var lang;
        // resets the ostLang array
        ostLang = [];
        // query through every ost lang checkbox to see if the checkbox is checked on page launch
        $(".ostLangCheckbox").each(function() {
            // if the checkbox is checked
            if ($(this).is(':checked')) {
                //use lang hash instead of file name
                langHash = $(this).attr("data-value");
                ostLang.push(langHash);

               // increment the variable to know when will be the last loop later on
               langIteration++;

               // if langIteration is equal to the length of the langCheckCount, then...
               if (langIteration == langCheckCount) {
                   // initiate the downloader
                   lang = ostLang[0];

                   for (var i = 1; i < ostLang.length; i++)
                       lang += ',' + ostLang[i];

                   var nonce = $('.ostLangCheckbox').attr("data-nonce");

                   var data = {
                               'dType': 'lang',
                               'ostLang': lang,
                               '_ajax_nonce': nonce,
                               'action': 'zipfiles'
                             };

                   finalizeZip(data);
               }
            }// END OF if (ischecked) statement
        });// END OF .ostLangCheckbox function

    } else if (name == "plugin") { // the name is plugin, then...
        // this variable is used to count the loop
        var pluginIteration = 0;
        var plugins = {};

        // query through every ost lang checkbox to see if the checkbox is checked on page launch
        $(".ostPluginCheckbox").each(function() {
            // if the checkbox is checked
            if ($(this).is(':checked')) {
                pluginHash = $(this).attr("data-value");

                // get the name of the chosen plugin
                pluginName = $(this).attr("name");

                plugins[pluginName] = pluginHash;
                pluginIteration++;

               // if j is equal to the length of the pluginCheckCount, then...
               if (pluginIteration == pluginCheckCount) {
                    var nonce = $('.ostPluginCheckbox').attr("data-nonce");

                    var data = {
                                'dType': 'plugin',
                                'plugins': plugins,
                                '_ajax_nonce': nonce,
                                'action': 'zipfiles'
                              };
                    finalizeZip(data);
               }
            } // END OF if statement
        }); // END OF .ostPluginCheckbox function
    } // END OF else if statement
} // END OF zipFiles function

// this function is for the osticket custom downloader
function zipCustomFiles() {
    // variable that will be incremented for every file added into the zip folder
    var l = 0;

    //make sure this is a download (not just newsletter subscription)
    if (Array.isArray(ostCustomLang)) {
      // get the total number of files altogether
      var customCount = ostCustomLang.length + ostCustomPlugin.length + 1;
    }
    else
      return false;

    // increment file count
    l++;
    // call function to check to see if it is ready for download
    checkDownloadCount();

    $.each(ostCustomLang, function (index, value) {

       // increment file count
       l++;
       // call function to check to see if it is ready for download
       checkDownloadCount();

    }); // END OF ostCustomLang array loop

    $.each(ostCustomPlugin, function(index, value) {
       // increment the file count
       l++;
       // call function to check to see if it is ready for download
       checkDownloadCount();

    }); // END OF ostCustomPlugin array loop

    // function that will initiate downloader
    function checkDownloadCount() {
        // if the file count is equal to the total number of files selected, then...
        if (l == customCount) {
            var core = ostCustomCore;
            var lang, plugin;

            if (ostCustomLang.length > 0)
              lang = ostCustomLang[0];

            if (ostCustomPlugin.length > 0)
              plugin = ostCustomPlugin[0];

            for (var i = 1; i < ostCustomLang.length; i++)
              lang += ',' + ostCustomLang[i];

            for (var j = 1; j < ostCustomPlugin.length; j++)
              plugin += ',' + ostCustomPlugin[j];

            var data = {
                        'dType': 'core',
                        'ostCustomCore': core,
                        'ostCustomLang': lang,
                        'ostCustomPlugin': plugin,
                        '_ajax_nonce': downloadsNonce,
                        'action': 'zipfiles'
                      };

            finalizeZip(data);
        }
        // return file count to global variable
        return l;
    } // END OF checkDownloadCount function
} // END OF zipCustomFiles function

function finalizeZip(zip_data) {
  $.ajax({
      type: "POST",
      url: ajaxurl,
      data: zip_data,
      error:function(XMLHttpRequest, textStatus, errorThrown) {
      },
      success: function(data) {
        downloadedTab.push(selectedTab);
        //set the redownload button
        $("#redownloadSection").show();
        dType = zip_data.dType;
        $("#downloadframesection").append('<iframe id="'+dType+'Iframe" src="'+data+'"></iframe>');
      }
  });
}

jQuery(document).ready(function($) {
    selectedTab = $(".download_sections").find("ul li a").attr("href");

    $("#ostDLButton").click(function() {
        $('#'+dType+'Iframe').attr('src', function ( i, val ) { return val; });
    });
});

jQuery(function($) {
   $("#langPacks, #pluginPacks").pickList();
 });
