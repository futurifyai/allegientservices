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
 
<style>
   .home-gray {
      background-image: radial-gradient(circle, #0f141a, #000000);
 
   
}
.font34{
  font-size: 34px;
}
.font20{
  font-size: 3.5rem;
}
.margin-top{
    margin-top: 7rem;
  }
  @media (max-width: 991px) {
    .margin-top{
    margin-top: 0rem;
  }
  .font20{
    font-size: 2rem;
  }
  }
 
 
</style>
 <section class="margin-top">
    <div class="container-fluid home-gray d-flex justify-content-between align-items-center text-white mx-auto" style="min-height: 38vh;">
        <div class="row  mx-auto">
            <!-- Text Section -->
            <div class="col-12 col-md-8 mb-4 mb-md-0 text-center text-md-start mt-4 sm-mt-4 "> <!-- Add text-center for small screens -->
            <h1 class="font20">Join Allegient Prime Membership</h1>
            <p class="fs-4" style="font-weight:300;">Allegient Prime Membership is your fast lane to get priority technical support along with numerous other exclusive member-only benefits.</p>
          </div>
 
 
            <!-- Card Section -->
            <div class="col-12 col-md-4 sm-mb-4 mb-4 md-mb-0 lg-mb-0">
                <div class="text-start  p-1" style="box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px; border-radius:6px; min-height:205px;">
                    <h5 class="text-center text-light fw-bold py-3" style="background: #8a2959; border-radius:2px;">STARTS ONLY AT</h5>
                    <div class="container">
                        <div class="icons-social mt-4 text-center text-light fw-bold">
                            <i class="fa fa-inr" aria-hidden="true" style="font-size: 1.8rem;"></i> <span style="font-size: 4rem;">100</span><small class="font34">/mo.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
 <section class="container-fluid " style="background:#fff;box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px;">
        <div class="row p-4">
            <div class="col-lg-6">
                <div class="container-fluid p-4">
                   <div class="row text-start p-3">
                    <h2 style="color:#232f3e">Elevate your Customer Status with Allegient Prime</h2>
                    <p style="color:#606060; font-size:1.1rem;">Embrace true exclusivity with Allegient Prime membership – enjoy priority treatment and a host of other benefits!</p>
                   </div>  
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?= base_url('theme-file/assets/customer-service.svg')?>" alt="service" width="60" height="60" loading="lazy" title="Customer Service">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Priority Support</span></h5>
                          <p style="color:#323F7C">Experience expedited query resolution and dedicated assistance from our support team, ensuring your needs are met promptly and efficiently.</p>
                      </div>
                    </div>
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?= base_url('theme-file/assets/knowledgebase-2.svg')?>" alt="knowledgebase" width="60" height="60" loading="lazy" title="Knowledgebase">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Early Access to New Products</span></h5>
                          <p style="color:#323F7C">Be at the forefront of innovation with exclusive access to our latest products and services before they are made available to the general public</p>
                      </div>
                    </div>
                  <div class="row text-start p-3 ">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?= base_url('theme-file/assets/support-services-home.svg')?>" alt="support-services" width="60" height="60" loading="lazy" title="Support Service">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Access to Exclusive Reports and Resources</span></h5>
                          <p style="color:#323F7C">Gain insider knowledge and industry insights with privileged access to a wealth of reports, GTM resources, and expert content tailored for Prime Members</p>
                      </div>
                    </div>
                    <div class="row text-start p-3">
                      <div class="col-2 d-flex justify-content-center align-items-center">
                          <img src="<?= base_url('theme-file/assets/uptime-guarantee-2.svg')?>" alt="uptime-guarantee" width="60" height="60" loading="lazy" title="Guarantee">
                      </div>
                      <div class="col-10">
                          <h5 style="color:#232f3e"><span class="fw-bold">Mention as Prime Member</span></h5>
                          <p style="color:#323F7C">We’ll proudly showcase you as a Prime Member, which will help you distinguish yourself as part of an elite community, and enjoy recognition for your commitment to excellence.</p>
                      </div>
                    </div>
             </div>
          </div>
            <div class="col-lg-6 mt-4  p-2">
           
                            <h2 style="color: #232f3e;" class="p-3 text-center">Get Your Allegient Prime Plan</h2>
                            <div class="col-12 col-md-7 sm-mb-4 mb-4 md-mb-0 lg-mb-0 mx-auto" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                              <div class="text-start p-1" style=" min-height: 120px; background: #0155AD;">
                                <h5 class="text-center text-light fw-bold py-2" style="border-radius: 2px;">Allegient Prime Membership</h5>
                                <p class="text-center text-light">Enjoy Exclusive Benefits!</p>
                                <div class="container">
                                    <div class="icons-social mt-2 text-center text-light fw-bold">
                                        <i class="fa fa-inr" aria-hidden="true" style="font-size: 1.8rem;"></i> <span style="font-size: 3rem;"> <span id ="memberprice"></span> </span><small class="font34"> /mo.</small>
                                       
                                    </div>
                                </div>
                              </div>
 
                              <div class="text-center  p-1 bg-light" style="min-height:170px;">
                                <ul style="list-style: none;" class="text-start mt-4">
               
                                  <li class="margin-topbotom10"><i class="fa-solid fa-check" style="color:#0155AD;font-size: 0.7rem;"></i> <span style="font-weight: 500;">Priority</span> Support</li>
                               
                                  <li class="margin-topbotom10"><i class="fa-solid fa-check" style="color:#0155AD; font-size: 0.7rem;"></i> <span style="font-weight: 500;">Access to </span> Exclusive Resources</li>
 
                                  <li class="margin-topbotom10"><i class="fa-solid fa-check" style="color:#0155AD; font-size: 0.7rem;"></i> <span style="font-weight: 500;">Distinction as  </span> Prime Member</li>
                                </ul>

                               

                                <select class="form-select" aria-label="Default select example" id="subscriptionSelect">
                                    <?php foreach($membershipPrime as $index => $membershipPrimes): ?>
                                        <option value="<?php echo $membershipPrimes['total_prices']; ?>:<?php echo $membershipPrimes['id']; ?>" 
                                                <?php echo ($index == 0) ? 'selected' : ''; ?>>
                                            <?php echo $membershipPrimes['total_prices']; ?> - <?php echo $membershipPrimes['planetype']; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <a href="javascript:void(0);">
                                    <button class="btn btn-primary mt-2 mb-2" id="savemembership">Order Now test</button>
                                </a>

                                <div id="memberprice"></div> 


                              </div>
                            </div>

                            <script>
                                   
                               // Get the select element and the memberprice element
                                const selectElement = document.getElementById('subscriptionSelect');
                                const memberPriceElement = document.getElementById('memberprice');
                                const saveMembershipButton = document.getElementById('savemembership');

                                // Function to handle the change event
                                function handleSelectChange(event) {
                                    // Get the selected value (price:id)
                                    const selectedValue = event.target.value;
                                    
                                    // Split the value by colon to separate price and ID
                                    const [price, id] = selectedValue.split(':');
                                    
                                    // Update the content of the memberprice element with the price and ID
                                    $('#memberprice').html(`${price}`);

                                    // Store the selected ID to the button's data-id attribute
                                    saveMembershipButton.setAttribute('data-id', id);
                                }

                                // Set the initial price when the page loads (default selected value)
                                const initialValue = selectElement.value;
                                const [initialPrice, initialId] = initialValue.split(':');
                                memberPriceElement.innerHTML = `${initialPrice}`;

                                // Set the button's initial data-id attribute to the default selected ID
                                saveMembershipButton.setAttribute('data-id', initialId);

                                // Add event listener for change event
                                selectElement.addEventListener('change', handleSelectChange);

                                // Handle the button click to send the ID in the URL
                                saveMembershipButton.addEventListener('click', function() {
                                    const id = saveMembershipButton.getAttribute('data-id'); // Get the selected ID
                                    
                                    // Redirect to the URL with the selected ID in the query string
                                    window.location.href = `<?= base_url('membership'); ?>?id=${id}`;
                                });


                                    
                            </script>
                           
            </div>  
        </div>
</section>
 
<section class="mt-4">
    <div class="container d-flex flex-column justify-content-center" style="min-height: 38vh;">
        <div class="container mx-auto" style="position: relative;z-index: 1;">
            <p class="text-center text-primary h1">
                Trusted by 500+ Companies
            </p>
 
            <div class="mx-auto mt-4 text-center mb-4" style="max-width: 100%; width: 75%; padding-left: 15px; padding-right: 15px; font-size:1.2rem; display: flex; justify-content: center; align-items: center; gap: 15px; font-weight:600; color: #7a7373;">
                More than 10,000+ teams are using Software
            </div>
 
            <div class="row justify-content-center mb-4">
                <div class="col-xl-10">
                    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4 justify-content-center">
                        <!-- Using img-fluid for responsive images -->
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".2s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-1.png" class="lazyloaded img-fluid" alt="brand_inner_1" src="<?php echo base_url('');?>theme-file/assets/brand-inner-1.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".4s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-2.png" class="lazyloaded img-fluid" alt="brand_inner_2" src="<?php echo base_url('');?>theme-file/assets/brand-inner-2.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".6s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-3.png" class="lazyloaded img-fluid" alt="brand_inner_3" src="<?php echo base_url('');?>theme-file/assets/brand-inner-3.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".8s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-4.png" class="lazyloaded img-fluid" alt="brand_inner_4" src="<?php echo base_url('');?>theme-file/assets/brand-inner-4.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay=".9s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-5.png" class="lazyloaded img-fluid" alt="brand_inner_5" src="<?php echo base_url('');?>theme-file/assets/brand-inner-5.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-6.png" class="lazyloaded img-fluid" alt="brand_inner_6" src="<?php echo base_url('');?>theme-file/assets/brand-inner-6.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.1s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-7.png" class="lazyloaded img-fluid" alt="brand_inner_7" src="<?php echo base_url('');?>theme-file/assets/brand-inner-7.png"  title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.2s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-8.png" class="lazyloaded img-fluid" alt="brand_inner_8" src="<?php echo base_url('');?>theme-file/assets/brand-inner-8.png" title="Brand Inner">
                            </div>
                        </div>
                        <div class="col wow tpfadeUp" data-wow-duration=".9s" data-wow-delay="1.3s">
                            <div class="ab-brand-item mb-25 text-center">
                                <img data-src="<?php echo base_url('');?>theme-file/assets/brand-inner-9.png" class="lazyloaded img-fluid" alt="brand_inner_9" src="<?php echo base_url('');?>theme-file/assets/brand-inner-9.png"  title="Brand Inner">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
 
 
        <?php
   $base = realpath(__DIR__);
   $componentPath =$base.'/../component/footer.php';;
   
   if (file_exists($componentPath)) {
       include_once $componentPath;
   } else {
       echo 'Error: header.php file not found.';
   }
   ?>
 
<!-- Start link for ajax -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 
<!-- Start link for toster -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
 
 
    <script>
 
   $(document).ready(function () {
   
       
        $("#addform").on("submit", function (e) {
 
 
        e.preventDefault(); // Prevent default form submission
        console.log('Button clicked'); // Debugging statement
       
        var formdata = new FormData($("#addform")[0]);
       
        $.ajax({
            url: '<?= base_url('Ui_Controller/save_message'); ?>',
            method: 'POST',
            contentType: false,
            processData: false,
            dataType: 'json',
            data: formdata,
            success: function (resp) {
                if (resp.success === true) {
                    $("#addform")[0].reset();
                    toastr.success('Message sent successfully');
                } else {
                    toastr.error(resp.message);
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                console.error('AJAX Error:', textStatus, errorThrown);
                toastr.error('An error occurred: ' + textStatus);
            }
        });
    });
});
 
</script>