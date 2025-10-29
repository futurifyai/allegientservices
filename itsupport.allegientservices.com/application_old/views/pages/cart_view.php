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
   
   
    <section class="shoppping-cart mt-8">
    <div class="container-xxl ">
        <div class="top-best-seller text-center ">

        </div>
        <?php
        // echo "<pre>";
        // print_r($cart_items) ;  
        ?>

       <?php if (isset($cart_items) && !empty($cart_items)): ?> 
        <div class="row  d-flex flex-column gap-2">
                    <div class="col-lg-12">
                        <table class="table border-bottom">
                            <thead>
                            <tr class="text-start">
                                <th>Products</th>
                                <th>Actul Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($cart_items as $cart_item): ?>
                               
                                <tr id="cart-item-<?= htmlspecialchars($cart_item['variant_id']); ?>">
                                    <td>
                                        <div class="card mb-3 border-0">
                                            <div class="row g-0 border-0 d-flex">
                                                <div class="col-lg-4">
                                                    <img src="<?= base_url('uploads/' . htmlspecialchars($cart_item['product_img'])); ?>" 
                                                        class="img-fluid rounded-start" 
                                                        alt="<?= htmlspecialchars($cart_item['name']); ?>" 
                                                        width="200" height="200" title="<?php echo htmlspecialchars($cart_item['name']); ?>" loading="lazy">
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="card-body border-0">
                                                        <h6 class="card-title opacity-75 fs-6"><?= htmlspecialchars($cart_item['name']); ?> - <?=$cart_item['subscriptionPlanYear']; ?> Subscription</h6>
                                                        <button class="card-text border-0 cartRemove" data-id="<?= htmlspecialchars($cart_item['variant_id']); ?>">
                                                            <small class="text-muted">Remove</small>
                                                        </button>
                                                        <input type="hidden" name ="variant_id" id ="variant_id" value="<?= htmlspecialchars($cart_item['variant_id']); ?>"> 
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>


                                    <!-- ***************** price ********************* -->

                                     
                                       <td class="text-start"> 
                                        <p id="total_price_display_<?= $cart_item['variant_id']; ?>">₹<?= number_format($cart_item['price'], 2, '.', ','); ?></p>
                                        <input type="hidden" id="total_price_<?= $cart_item['variant_id']; ?>" name="total_price" value="<?= $cart_item['price']; ?>"/>
                                    </td>

                                    <td class="border-0">
                                        <div class="d-flex align-items-center justify-content-start gap-0">
                                            <button class="fs-6 border-0 m-0 btn btn-light" aria-label="Decrease" onclick="decrementQuantity(<?= $cart_item['variant_id']; ?>)"> - </button>
                                            <input type="text" class="form-control p-2 mx-2 border-0 text-white fw-semibold" id="quantity_<?= $cart_item['variant_id']; ?>" name="quantity" value="<?= htmlspecialchars($cart_item['quantity']); ?>" style="width: 60px; text-align: center; background-color: #163e69;"/>
                                            <button class="fs-6 border-0 m-0 btn btn-light" aria-label="Increase" onclick="incrementQuantity(<?= $cart_item['variant_id']; ?>)"> + </button>
                                        </div>
                                    </td>
  

                                
                                    <td>
                                        <p id="subtotal_with_quantity_display_<?= $cart_item['variant_id']; ?>">₹<?= number_format($cart_item['total_price'], 2, '.', ','); ?></p>
                                        <input type="hidden" id="subtotal_with_quantity_sub_<?= $cart_item['variant_id']; ?>" name="subtotal_with_quantity_sub" value="<?= $cart_item['total_price']; ?>"/>
                                    </td>

                                    <!-- *************** price ************************** -->
                                </tr>
                            <?php endforeach; ?>

                            <!-- Display and update subtotal -->
                             <!-- <tr>
                                <td class = "text-end">
                               
                                </td>
                            </tr> -->
                            </tbody>
                        </table>
                        <div class ="text-end">
                        <button type="button" class="btn text-white" style="background-color: #15314e;" id="updateCartButton">Update Cart</button>
                        </div>
                 
                    </div>
             
                <div class="col-12 col-md-6 col-lg-4 d-flex flex-column justify-content-end  w-100 mb-3">
        
                    <div class="card-body align-self-end" style=" width:100%; max-width: 28rem !important;">
                        <!-- <p> <button type="button" class="btn text-white w-50" style="background-color: #15314e;" onclick="addToCart()"> Update Cart </button> </p> -->
                    
                            <p>Cart Total</p>
                        <div class="card">

                            <div class="card-header d-flex justify-content-between border border-0">
                                <p>Total :</p>
                                    <?php $cart = $this->session->userdata('cart') ?: [];
                                    // $cart_count = 0;
                                    $total_Prices = 0;
                                    foreach ($cart as $item) {
                                        // $cart_count += $item['quantity'];
                                        $total_Prices += $item['total_price'];
                                    }
                                        // print_r($total_Price);die;
                                        ?>
                                    <p> ₹ <?= number_format($total_Prices, 2, '.', ',');?></p>
                            </div>
                                <?php 
                                    $gst_p = '18%';
                                    $gst = '18';
                                    $total_gst = $total_Prices * ($gst / 100);
                                    $total__with_gst = ($total_Prices + $total_gst);
                                ?>

                            <div class="card-header d-flex justify-content-between border border-0">
                                <p>GST@<?= $gst_p;?>:</p>
                                
                                <p> ₹ <?= number_format($total_gst, 2, '.', ',');?></p>
                                
                            </div>

                            <div class="card-header d-flex justify-content-between border border-top">
                                <p> SubTotal : </p>
                                
                                <p> ₹ <span class="fw-bold"><?= number_format($total__with_gst, 2, '.', ',');?></span></p>
                            </div>

                        
                        

                            <!-- <div class="card-header d-flex justify-content-between border border-0">
                                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewCCModal"> Add GST </button>

                            </div> -->

                            <div class="card-body ">
                            
                                    <div class="form-check fs-6">
                                       <input class="form-check-input bg-danger" type="checkbox" id="termsCheckbox">
                                    I agree with the terms and conditions
                                    </div>
 
                                <!-- Modal -->
                                <div class="modal fade" id="yourModal" tabindex="-1" aria-labelledby="yourModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="yourModalLabel">Terms and condition</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body" style="max-height: 650px; overflow-y: auto;">
                                    <section id="policies">
                                                        <div>
                                                            <p>THIS IS AN AGREEMENT BETWEEN YOU OR THE ENTITY THAT YOU REPRESENT (hereinafter “You” or “Your”) AND Clicknbuy. (hereinafter “Clicknbuy” or “Our” or “We” or “Us”) GOVERNING YOUR USE OF Clicknbuy Cloud software Services. This Agreement consists of the following terms and conditions (hereinafter the “Terms”).</p>
                                                            <p>Note: We periodically update these terms. If You have an active CST subscription, We will let You know when We update, via an email or in-app notification. You can find archived versions of the terms here.</p>
                                                        </div>
                                                        <div id="first-policy">
                                                            <h2>1. Definitions</h2>
                                                            <p>The following words and phrases have defined meanings:</p>
                                                            <ul>
                                                                <li>“Affiliate” means an entity that directly or indirectly Controls, is Controlled by or is under common Control with the subject entity.</li>
                                                                <li>“User Data” means information relating to a person using CST Services.</li>
                                                                <li>“Confidential Information” means all information disclosed by a party (“Disclosing Party”) to the other party (“Receiving Party”), whether orally or in writing, that is designated as confidential or that reasonably should be understood to be confidential given the nature of the information and the circumstances of disclosure.</li>
                                                                <li>
                                                                    “Customer Data” or “Your Data” means any data provided by Customer that CST processes on behalf of Customer as a Data Processor in the course of providing Services.
                                                                </li>
                                                                <li>“Customer Personal Data” means Customer Data relating to person or entity (where entity’s information receives the same protection as Personal Data under applicable Data Protection Laws and Regulations).</li>
                                                                <li>
                                                                    “Data Processing Addendum” (DPA) means the addendum governing the handling of customer data.
                                                                </li>
                                                                <li>“Documentation” means the online user guides, documentation, and help and training materials for the CST Services, as updated from time to time, accessible at https://clicknbuy.ai/ or other Websites designated by Us.</li>
                                                                <li>“Order Form” means an ordering document or online order or subscription activation specifying the Services to be provided hereunder that is entered into between You and Us or any of Our Affiliates, including any addenda and supplements thereto. By entering into an Order Form hereunder, an Affiliate agrees to be bound by the terms of this Agreement as if it Were an original party hereto.</li>
                                                                <li>“Processing” means any operation or set of operations which is performed upon Customer Data & Personal Data, whether or not by automatic means, such as collection, recording, organization, storage, adaptation or alteration, retrieval, consultation, use, disclosure by transmission, dissemination or otherwise making available, alignment or combination, blocking, erasure or destruction.</li>
                                                                <li>“Services” means the products and Services that are ordered by You under an Order Form or provided to You free of charge (as applicable) or under a free trial and made available online by Us, including associated offline and mobile components, as described in the Documentation. “Services” exclude Content and Third-party Applications.</li>
                                                                <li>“Sub-processor means any Processor engaged by CST, by a member of the CST Group or by another Subprocessor.</li>
                                                                <li>“Terms of Service” means this document.</li>
                                                                <li>“CST” means the CST Systems India Private Limited (“CST”), an Indian Corporation having its principal DLF Towers, DSM-231,2nd Floor, Najafgarh Rd, House Complex Market, Karampura Industrial Area, Karam Pura, New Delhi, Delhi 110015 ,India or an Affiliate of CST, as applicable.</li>
                                                            </ul>
                                                        </div>
                                
                                                        <div id="second-policy">
                                                            <h2>2. Acceptance of the Terms</h2>
                                                            <p>You must be of legal age to enter into a binding agreement in order to accept the Terms. If You do not agree to the Terms, do not use any of our Services. You can accept the Terms by checking a checkbox or clicking on a button indicating Your acceptance of the terms, or by actually using our Services. Employees or affiliates of businesses offering Services that directly compete with any of CST’s Services are expressly prohibited from accessing any CST Services for competitive research or related activities.</p>                            
                                                        </div>
                                
                                                        <div id="third-policy">
                                                            <h2>3. Services</h2>
                                                            <p class="fw-medium">Free Trial</p>
                                                            <p>We offer new clients a license to try our product for free (“Trial”) for a limited period. You are under no obligation to acquire a subscription to use any paid Service as a result of Your subscription to Trial.</p>
                                
                                                            <p class="fw-medium">Beta Services</p>
                                                            <p>We may offer certain Services as closed or open beta Services (“Beta Service” or “Beta Services”) for the purpose of testing and evaluation. You agree that We have the sole authority and discretion to determine the period for testing and evaluation of Beta Services. We will be the sole judge of the success of such testing and the decision, if any, to offer the Beta Services as commercial Services. You will be under no obligation to acquire a subscription to use any paid Service as a result of Your subscription to any Beta Service. We reserve the right to fully or partially discontinue, at any time and from time to time, temporarily or permanently, any of the Beta Services with or without notice to You. You agree that CST will not be liable to You or any third party for any harm related to, arising out of, or caused by the modification, suspension or discontinuance of any of the Beta Services for any reason.</p>
                                
                                                            <p class="fw-medium">Paid User Subscriptions</p>
                                                            <p>Unless otherwise specified (i) Services are purchased as User subscriptions and may be accessed by no more than the specified number of Users, (ii) additional User subscriptions may be added during the subscription term at the same pricing as that for the pre-existing subscriptions, prorated for the remainder of the subscription term in effect at the time the additional User subscriptions are added, and (iii) the added User subscriptions shall terminate on the same date as the pre-existing subscriptions. User subscriptions are for designated Users and cannot be shared or used by more than one User but may be reassigned to new Users replacing former Users who no longer require ongoing use of the Services.</p>
                                
                                                            <p class="fw-medium">Free Editions</p>
                                                            <p>We may offer free Services. Use of Free Services is subject to the terms and conditions of this Agreement. Please note that Free Services are provided to You without charge up to certain limits as described in the Documentation. Usage over these limits requires Your purchase of additional resources or Services. You agree that CST, in its sole discretion, may terminate Your access to the Free Services or any part thereof.</p>
                                                        </div>
                                
                                                        <div id="fourth-policy">
                                                            <h2>4. Restrictions on Use</h2>
                                                            <p>You shall not:</p>
                                                            <ul>
                                                                <li>Transfer or otherwise make available to any third party the Services</li>
                                                                <li>Provide any Service based on the Services without prior written permission</li>
                                                                <li>Use the third party links to sites without agreeing to their Website terms & conditions</li>
                                                                <li>Post links to third party sites or use their logo, company name, etc. without their prior written permission or</li>
                                                                <li>Use the Services for illegal purposes or for the transmission of material that is unlawful, defamatory, harassing, libelous, invasive of another’s privacy, abusive, threatening, harmful, vulgar, pornographic, obscene, or is otherwise objectionable, offends religious sentiments, promotes racism, contains viruses, or that which infringes or may infringe intellectual property or other rights of another.</li>
                                                                <li>Use the Services for the transmission of “junk mail”, “spam”, “chain letters”, “phishing” or unsolicited mass distribution of email.</li>
                                                            </ul>
                                                            <p>We reserve the right to terminate Your access to the Services if there are reasonable grounds to believe that You have used the Services for any illegal or unauthorized activity</p>
                                                        </div>
                                
                                                        <div id="fifth-policy">
                                                            <h2>5. Obligations of User</h2>
                                                            <p class="fw-medium">Prerequisites</p>
                                                            <p>You are responsible for obtaining access to the Internet and the respective equipment necessary to use the Services.</p>
                                
                                                            <p class="fw-medium">Sign up Obligations</p>
                                                            <p>You agree to:</p>
                                                            <ul>
                                                                <li>Provide true, accurate, current and complete information about Yourself as prompted by the signup process; and</li>
                                                                <li>Maintain and promptly update the information provided during sign up to keep it true, accurate, current, and complete.</li>
                                                            </ul>
                                                            <p>If You provide any information that is untrue, inaccurate, outdated, or incomplete, or if CST has reasonable grounds to suspect that such information is untrue, inaccurate, outdated, or incomplete, CST may terminate Your subscription and refuse current or future use of any or all of the Services.</p>
                                
                                                            <p class="fw-medium">Transmitted Content</p>
                                                            <p>You agree to be solely responsible for the contents of Your transmissions through the Services.</p>
                                
                                                            <p class="fw-medium">Use of Extensions</p>
                                                            <p>When You enable a CST extension that copies, modifies or displays Your data, when it can be reasonably inferred by You that this extension requires CST to access, copy, distribute, store, transmit, or reformat Your data in order to perform the function enabled by the extension, You grant CST rights to do so in order to provide You with the added functionality.</p>
                                
                                                            <p>When You enable a CST extension that connects to a third-party application or Service, You acknowledge that You agree to the third party’s terms of service, and grant CST permission to access, copy, reformat, transmit, and to make available to the third party in question, any data required by said third party to render Services to You. You further indemnify CST of any liability associated with the third-party’s access to, and use of data provided to it on Your behalf.</p>
                                
                                                            <p class="fw-medium">Privacy Policy</p>
                                                            <p>User Data You provide to CST through the Service is governed by CST Privacy Policy. Your election to use the Service indicates Your acceptance of the terms of the CST <a href="#">Privacy Policy</a></p>
                                
                                                            <p class="fw-medium">Secure use</p>
                                                            <p>You are responsible for the secure use of the Services. This includes securing Your account authentication credentials, protecting the security of Your data when in transit to and from the Services and taking any appropriate steps to securely encrypt or export any of Your data uploaded to the Services. You are additionally responsible for ensuring that You do not accidentally make any private content publicly available.</p>
                                                            <p>You agree to use commercially reasonable efforts to prevent unauthorized access to or use of Services, and notify us promptly of any such unauthorized access or use.</p>
                                
                                                            <p class="fw-medium">Legality of data</p>
                                                            <p>You shall be responsible for the accuracy, quality, and legality of Your Data and the means by which You acquired Your data.</p>
                                
                                                            <p class="fw-medium">Compliance with local laws</p>
                                                            <p>You agree to use Services only in accordance with the documentation and applicable laws and government regulations.</p>
                                
                                                            <p class="fw-medium">Other Users compliance</p>
                                                            <p>
                                                                If You are agreeing on behalf of Your business, You will be responsible for the compliance of other users on the account with this agreement.
                                                            </p>
                                                            <p>
                                                                If any users on Your subscription violate the terms of this agreement, CST may terminate Your subscription and refuse the current or future use of any or all of the Services.
                                                            </p>
                                                        </div>
                                
                                                        <div id="sixth-policy">
                                                            <h2>6. Obligations of CST</h2>
                                                            <p class="fw-medium">Security</p>
                                                            <p>CST will maintain administrative and technical safeguards for the protection of the security, confidentiality, and integrity of Your Data. Those safeguards will include, but are not limited to measures for preventing access, use, modification or disclosure of Your data by our personnel, except (a) to provide the Services and prevent or address service or technical problems, (b) as compelled by law in accordance with the “Confidentiality: Compelled Disclosure” section below, or (c) as expressly permitted in writing by You.</p>
                                
                                                            <p class="fw-medium">Privacy of User Data</p>
                                                            <p>CST commits to safeguarding the personal information relating to the individual users of the service and agrees to the terms defined in the Privacy Policy.</p>
                                
                                                            <p class="fw-medium">Privacy of Customer Data and Personal Data</p>
                                                            <p>Where Your use of Services includes the processing of Customer Personal Data as described in the DPA, the terms of the data processing addendum (“DPA”) shall apply to such processing (contact CST to sign DPA), and shall be incorporated into this Agreement from the date that You sign the DPA in accordance with the instructions therein.</p>
                                
                                                            <p class="fw-medium">Availability</p>
                                                            <p>We will use commercially reasonable efforts to make the online purchased Services available 24 hours a day, 7 days a Week, except for: (i) planned downtime (of which We shall give advance electronic notice), and (ii) any unavailability caused by circumstances beyond Our reasonable control, including, for example, an act of God, act of government, flood, fire, earthquake, civil unrest, act of terror, strike or other labor problem (other than one involving Our employees), Infrastructure or Internet service provider failure or delay, Non-CST Application, or denial of service attack.</p>
                                                        </div>
                                
                                                        <div id="seventh-policy">
                                                            <h2>7. Fees, Payments, Cancellations, & Refunds</h2>
                                                            <p class="fw-medium">Automatic renewal & Fee revision</p>
                                                            <p>If You activate the paid subscription after Your free trial period ends, and at the end of each CST Cloud subscription period, subscriptions are automatically renewed and payment is processed using the payment method entered in the CST Cloud Billing section. We reserve the right to modify subscription fees and to charge for the use of Services that are currently available free of charge.</p>
                                
                                                            <p class="fw-medium">Fees are non-refundable</p>
                                                            <p>You will pay all fees specified in Order Forms. Except as otherwise specified herein or in an Order Form, (i) fees are based on Services purchased and not actual usage, and (ii) payment obligations are non-cancelable and fees paid are non-refundable.</p>
                                
                                                            <p class="fw-medium">Invoicing and Payment Details</p>
                                                            <p>Fees will be invoiced monthly/annually in advance and otherwise in accordance with the relevant Order Form. Unless otherwise stated in the Order Form, fees are due net 30 days from the invoice date. You are responsible for providing complete and accurate billing and contact information to Us and notifying Us of any changes to such information.</p>
                                
                                                            <p class="fw-medium">Payment by credit card or PayPal</p>
                                                            <p>If You are paying by credit card or PayPal, You authorize us to charge Your credit card or bank account or PayPal account for all fees payable during the Subscription Term. You further authorize us to use a third party to process payments, and consent to the disclosure of Your payment information to such third party.</p>
                                
                                                            <p class="fw-medium">Refunds</p>
                                                            <p>For payments towards future periods, if a refund request is made within 10 days of payment, CST will offer a full refund. For payments made for past periods, refunds will not be issued. Payments towards migration Services, kickstart Services, training service fees are non-refundable after the service has started.</p>
                                
                                                            <p class="fw-medium">Payment Retries and Account Suspension</p>
                                                            <p>If CST is not able to process payment for an invoice, CST will retry for the next 14 days. If payment is not received within 14 days, CST will put the account in the suspended state, for the next 15 days. To re-activate Your account, You can simply pay the outstanding invoice(s). If Your account has not been activated within 75 days of suspension, Your instance will be deleted. An archive will be available for another 30 days.</p>
                                
                                                            <p class="fw-medium">Cancellations</p>
                                                            <p>You can discontinue this subscription at any time through the aforementioned Billing section. Cancellations that are made prior to the end of any subscription period will stop the automatic renewal of Your CST Cloud subscription at the end of the subscription period. Your account will remain active until the end of the subscription period that has already been paid for. You will not be charged for using any Service unless You have opted-in for a paid subscription plan.</p>
                                
                                                            <p class="fw-medium">Backup and Restoration</p>
                                                            <p>If Your paid account has been closed and if any archive is available, to restore from the archive, a 7500/- account restoration fee will apply in addition to any unpaid invoices.</p>
                                
                                                            <p class="fw-medium">Payment Disputes</p>
                                                            <p>CST will review and respond to payment disputes submitted to hello@clicknbuy.ai address. However, We will not exercise our rights under the “Payment Retries and Account Suspension” section above if You are disputing the applicable charges reasonably and in good faith and are cooperating diligently to resolve the dispute.</p>
                                
                                                            <p class="fw-medium">Sales Tax</p>
                                                            <p>All fees are exclusive of taxes, which We will charge as applicable. You agree to pay any taxes applicable to Your use of the subscription service and other Services.</p>
                                
                                                            <p class="fw-medium">Future Functionality</p>
                                                            <p>You agree that Your purchases are not contingent on the delivery of any future functionality or features, or dependent on any oral or written public comments made by us regarding future functionality or features.</p>
                                
                                                        </div>
                                
                                                        <div id="eigth-policy">
                                                            <h2>8. Subscription Term, Termination, & Suspension</h2>
                                                            <p class="fw-medium">Term and Renewal</p>
                                                            <p>Your initial subscription period will be specified in Your Order, and Your subscription will automatically renew for the shorter of the subscription period or one year. To prevent a renewal of the subscription, You must cancel the subscription. If You add products during the Subscription Term, the fees for these additional products will be prorated and they will renew along with Your subscription unless otherwise indicated in Your Order.</p>
                                                            <p class="fw-medium">Suspension and Termination of Paid Accounts</p>
                                                            <p>We may suspend Your user account or temporarily disable access to whole or part of any Service in the event of any suspected illegal activity, or requests by law enforcement or other government agencies. Objections to suspension or disabling of user accounts should be made to hello@clicknbuy.ai within thirty days of being notified about the suspension. We may terminate a suspended or disabled user account after thirty days. We will also terminate Your user account on Your request. In addition, We reserve the right to terminate Your user account and deny the Services upon reasonable belief that You have violated the Terms and to terminate Your access to any Beta Service in case of unexpected technical issues or discontinuation of the Beta Service. Termination of user account will include denial of access to all Services, deletion of information in Your user account such as Your e-mail address and password and deletion of all data in Your user account.</p>
                                
                                                            <p class="fw-medium">Suspension and Termination of Free Services</p>
                                                            <p>We may suspend, limit, or terminate Free Services that we provide at any time without notice. If you don't log into your account for 60 days, we deem your account "inactive" and reserve the right to terminate your account, and delete your users and data.</p>
                                
                                                        </div>
                                
                                                        <div id="ninth-policy">
                                                            <h2>9. Data Ownership</h2>
                                                            <p class="fw-medium">Data Ownership</p>
                                                            <p>We respect Your right to ownership of content and data created or stored by You. You own the content created or stored by You. Unless specifically permitted by You, Your use of the Services does not grant CST or any of its partners the license to use, reproduce, adapt, modify, publish or distribute the content created by You or stored in Your user account for CST’s commercial, marketing or any similar purpose. But You grant CST permission to access, copy, store, reformat, the content of Your user account solely as required for the purpose of providing the Services to You.</p>
                                
                                                            <p class="fw-medium">Sample files and Applications</p>
                                                            <p>CST may provide sample data and files for the purpose of demonstrating the possibility of using the Services effectively for specific purposes. The information contained in any such sample files and applications consists of random data. CST makes no warranty, either express or implied, as to the accuracy, usefulness, completeness or reliability of the information or the sample files and applications.</p>
                                
                                                        </div>
                                
                                                        <div id="tenth-policy">
                                                            <h2>10. Communications from CST</h2>
                                                            <p>The Service may include certain communications from CST, such as service announcements, administrative messages, and newsletters. You understand that these communications shall be considered part of using the Services. As part of our policy to provide You total privacy, We also provide You the option of opting out from receiving newsletters from us. However, You will not be able to opt-out from receiving service announcements and administrative messages.</p>
                                                        </div>
                                
                                                        <div id="eleventh-policy">
                                                            <h2>11. Confidentiality</h2>
                                                            <p class="fw-medium">Confidential Information</p>
                                                            <p>Your Confidential Information includes Your Data; Our Confidential Information includes our Services; and Confidential Information of each party includes the terms and conditions of this Agreement and all Order Forms (including pricing), as well as business and marketing plans, technology and technical information, product plans and designs, and business processes disclosed by such party. However, Confidential Information does not include any information that (i) is or becomes generally known to the public without breach of any obligation owed to the Disclosing Party, (ii) was known to the Receiving Party prior to its disclosure by the Disclosing Party without breach of any obligation owed to the Disclosing Party, (iii) is received from a third party without breach of any obligation owed to the Disclosing Party, or (iv) was independently developed by the Receiving Party.</p>
                                
                                                            <p class="fw-medium">Protection of Confidential Information</p>
                                                            <p>The Receiving Party will use the same degree of care that it uses to protect the confidentiality of its own confidential information of like kind (but not less than reasonable care) (i) not to use any Confidential Information of the Disclosing Party for any purpose outside the scope of this Agreement, and (ii) except as otherwise authorized by the Disclosing Party in writing, to limit access to Confidential Information of the Disclosing Party to those of its and its Affiliates’ employees and contractors who need that access for purposes consistent with this Agreement and who have signed confidentiality agreements with the Receiving Party containing protections no less stringent than those herein. Neither party will disclose the terms of this Agreement or any Order Form to any third party other than its Affiliates, legal counsel without the other party’s prior written consent, provided that a party that makes any such disclosure to its Affiliate, legal counsel or accountants will remain responsible for such Affiliate’s, legal counsel’s or accountant’s compliance with this “Confidentiality” section.</p>
                                
                                                            <p class="fw-medium">Compelled Disclosure</p>
                                                            <p>The Receiving Party may disclose Confidential Information of the Disclosing Party to the extent compelled by law to do so, provided the Receiving Party gives the Disclosing Party prior notice of the compelled disclosure (to the extent legally permitted) and reasonable assistance, at the Disclosing Party's cost, if the Disclosing Party wishes to contest the disclosure. If the Receiving Party is compelled by law to disclose the Disclosing Party’s Confidential Information as part of a civil proceeding to which the Disclosing Party is a party, and the Disclosing Party is not contesting the disclosure, the Disclosing Party will reimburse the Receiving Party for its reasonable cost of compiling and providing secure access to that Confidential Information.</p>
                                                        </div>
                                
                                                        <div id="twelveth-policy">
                                                            <h2>12. Customer Data Storage and Deletion Policy</h2>
                                                            <p>With respect to Customer Data, DPA which is hereby incorporated by reference shall apply and the parties agree to comply with terms defined in DPA. For the avoidance of doubt, CST is a Data Processor, which process the data on behalf of the Customer ("Data Controller").</p>
                                                            <p class="fw-medium">Trial Accounts</p>
                                                            <p>If a paid subscription is not created within 12 days after Your trial is completed, We reserve the right to delete the trial account and all associated trial data at or beyond the 12-day mark.</p>
                                
                                                            <p class="fw-medium">Paid Accounts</p>
                                                            <p>Data in Paid Accounts that are canceled or with payment overdue. If for any reason We are unable to successfully bill Your preferred payment method, We reserve the right to suspend access to Your account within 15 days of the failed billing attempt, and to delete Your account, users, and all associated data within 90 days of the first failed billing attempt.</p>
                                
                                                            <p class="fw-medium">Forever Free Accounts</p>
                                                            <p>If You don’t log in to Your account for 60 days or more, We reserve the right to treat Your account as “inactive” and permanently delete Your account and all data associated with it.</p>
                                                        </div>
                                
                                                        <div id="thirteenth-policy">
                                                            <h2>13. Referral Programs</h2>
                                                            <p>CST may make available, at its discretion, participation in referral programs that reward participants for referring clients to CST. By participating in these programs, You agree to keep confidential all program related materials, terms, details, and agreements, except where expressly granted by CST. Additionally, any referral links provided by CST for the purposes of this program may not be passed through any tools that shorten, modify, or track links in any way. Links may additionally not be transferred, sold, or made available to the general public unless expressly permitted by CST. If users are found to have engaged in behavior that violates these terms, CST may rescind access to the referral program, and revoke all rewards earned through the program.</p>
                                                        </div>
                                
                                                        <div id="fourteenth-policy">
                                                            <h2>14. Modification of Terms of Service</h2>
                                                            <p>We may modify the Terms upon notice to You at any time. You will be provided notice of any such modification by electronic mail or by publishing the changes on the Website terms-of-service. You may terminate Your use of the Services if the Terms are modified in a manner that substantially affects Your rights in connection with the use of the Services. Your continued use of the Service after notice of any change to the Terms will be deemed to be Your agreement to the amended Terms.</p>
                                                        </div>
                                
                                                        <div id="fifteenth-policy">
                                                            <h2>15. Trademark</h2>
                                                            <p>CST, CST logo, CST Cloud and CST Cloud logo are trademarks of Customer Success Technology Pvt Ltd. You agree not to display or use, in any manner, the CST trademarks, without CST’s prior consent.</p>
                                                        </div>
                                
                                                        <div id="sixteenth-policy">
                                                            <h2>16. Disclaimer of Warranties</h2>
                                                            <p>You expressly understand and agree that the use of the services is at your sole risk. The services are provided on an as-is-and-as-available basis. CST expressly disclaims all warranties of any kind, whether express or implied, including, but not limited to, the implied warranties of merchantability and fitness for a particular purpose. CST makes no warranty that the services will be uninterrupted, timely, secure, or virus-free. Use of any material downloaded or obtained through the use of the services shall be at your own discretion and risk and you will be solely responsible for any damage to your computer system, mobile telephone, wireless device or data that results from the use of the services or the download of any such material. No advice or information, whether written or oral, obtained by you from CST, its employees or representatives shall create any warranty not expressly stated in the terms.</p>
                                                        </div>
                                
                                                        <div id="seventeenth-policy">
                                                            <h2>17. Limitation of Liability</h2>
                                                            <p class="fw-medium">Limits to Liability</p>
                                                            <p>In no event shall the aggregate liability of CST and its affiliates to you and your affiliates in respect of any service, whether direct or indirect, exceed the fees paid by you towards such service in the twelve months preceding the first incident out of which the liability arose. The foregoing limitation will apply whether an action is in contract or tort and regardless of the theory of liability, but will not limit your and your affiliates’ payment obligations under the “fees and payment” section above.</p>
                                
                                                            <p class="fw-medium">Exclusion of Consequential and Related Damages</p>
                                                            <p>You agree that CST shall, in no event, be liable for any consequential, incidental, indirect, special, punitive, or other loss or damage whatsoever or for loss of business profits, business interruption, computer failure, loss of business information, or other loss arising out of or caused by your use of or inability to use the service, even if CST has been advised of the possibility of such damage. The foregoing disclaimer will not apply to the extent prohibited by law.</p>
                                                        </div>
                                
                                                        <div id="eighteenth-policy">
                                                            <h2>18. Indemnification</h2>
                                                            <p>You agree to indemnify and hold harmless CST, its officers, directors, employees, suppliers, and affiliates, from and against any losses, damages, fines and expenses (including attorney’s fees and costs) arising out of or relating to any claims that You have used the Services in violation of another party’s rights, in violation of any law, in violations of any provisions of the Terms, or any other claim related to Your use of the Services, except where such use is authorized by CST.</p>
                                                        </div>
                                
                                                        <div id="nineteenth-policy">
                                                            <h2>19. Governing Law, Jurisdiction, Arbitration, and Notices</h2>
                                
                                                            <p class="fw-medium">Governing Law and Jurisdiction</p>
                                                            <p>This Agreement will be governed by, construed and enforced in accordance with the laws of the State of Delhi, India. The parties agree that Delhi, India will be the venue of any dispute and will have jurisdiction over all parties.</p>
                                
                                                            <p class="fw-medium">Arbitration</p>
                                                            <p>If a dispute arises out of or relates to this Agreement or the breach thereof, and if the dispute cannot be settled through negotiation, the parties agree first to try in good faith to settle the dispute by mediation administered by any recognized Arbitration Association under its Commercial Mediation, and judgment on the award rendered by the arbitrator(s) may be entered in any court having jurisdiction thereof.</p>
                                
                                                            <p class="fw-medium">Manner of Giving Notice.</p>
                                                            <p>All notices, permissions, and approvals hereunder shall be in writing and shall be deemed to have been given upon: (i) personal delivery, (ii) the second business day after mailing, or (iii) the first business day after sending by email (provided email shall not be sufficient for notices of termination or an indemnifiable claim). Billing-related notices to You shall be addressed to the relevant billing contact designated by You. All other notices to You shall be addressed to the relevant administrators designated by You.</p>
                                                            <p>Notices should be sent to:</p>
                                                            <p>Billing Queries: <a href="mailto:hello@clicknbuy.ai">hello@clicknbuy.ai</a></p>
                                                            <p>General Counsel: <a href="mailto:hello@clicknbuy.ai">hello@clicknbuy.ai</a></p>
                                                            <p>Clicknbuy </p>
                                                            <p>66 2nd Floor South Patel Nagar, Near Metro Station, New Delhi, 110008</p>
                                                        </div>
                                
                                                        <div id="twenteeth-policy">
                                                            <h2>20. End of Terms of Service</h2>
                                                            <p>Contact us for any queries pertaining to this agreement. Reach us at hello@clicknbuy.ai</p>
                                                        </div>
                                                    </section>
                                    
                                    </div>
                                    
                                <div class="modal-footer">
                                <button type="button" class="btn btn-secondary border-0" data-bs-dismiss="modal" id="okButton">OK</button>
                                </div>

                                    </div>
                                </div>
                                </div>
 

                            
                                <div class="last-item d-flex gap-2 flex-column">
                                
                                    <a href="<?= base_url('checkOut') ?>" class="btn bg-black text-white border-black w-100" id="checkoutBtn" style="pointer-events: none; opacity: 0.5;">Check out</a>
                                    <div class="card-item-2nd-detail flex">
                                        
                                        <nav class="nav ">
                                            <a class="nav-link text-black w-100 text-center" aria-current="page" href="#"><i class="fa-solid fa-medal"></i> Guarantee Safe
                                            Checkout</a>
                                        </nav>
                                        
                                    </div>
                            
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
        </div>


        <?php else: ?>
            <!-- 404 Start -->
                <div class="container-fluid py-5">
                    <div class="container py-5 text-center">
                        <div class="row justify-content-center">
                            <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                                <i class="far fa-frown-open display-1 text-warning mb-4" style="width: 80px; height: 80px;"></i>
                                <!-- <h1 class="display-1">404</h1> -->
                                <h1 class="mb-4">No Cart found.</h1>
                                <!-- <p class="mb-4">We’re sorry, the page you have looked for does not exist in our website! Maybe go to our home page or try to use a search?</p> -->
                                <a class="btn btn-warning fw-semibold rounded-pill py-3 px-5" href="<?= base_url('');?>">Go Back To Home</a>
                            </div>
                        </div>
                    </div>
                </div>
       
           
        <?php endif; ?>

              


    
 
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

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>


    function incrementQuantity(productId) {
        const quantityElem = document.getElementById(`quantity_${productId}`);
        let currentQuantity = parseInt(quantityElem.value);
        currentQuantity = isNaN(currentQuantity) ? 1 : currentQuantity + 1;
        quantityElem.value = currentQuantity;

        // Get the base total price
        const baseTotalPrice = parseFloat(document.getElementById(`total_price_${productId}`).value);
        const calculatedSubtotal = currentQuantity * baseTotalPrice;

        // Update the subtotal display
        document.getElementById(`subtotal_with_quantity_display_${productId}`).innerText = `₹${calculatedSubtotal.toFixed(2)}`;
        document.getElementById(`subtotal_with_quantity_sub_${productId}`).value = calculatedSubtotal.toFixed(2);
    }

    function decrementQuantity(productId) {
        const quantityElem = document.getElementById(`quantity_${productId}`);
        let currentQuantity = parseInt(quantityElem.value);
        currentQuantity = isNaN(currentQuantity) ? 1 : currentQuantity - 1;

        // Ensure the quantity doesn't go below 1
        if (currentQuantity < 1) {
            currentQuantity = 1;
        }
        quantityElem.value = currentQuantity;

        // Get the base total price
        const baseTotalPrice = parseFloat(document.getElementById(`total_price_${productId}`).value);
        const calculatedSubtotal = currentQuantity * baseTotalPrice;

        // Update the subtotal display
        document.getElementById(`subtotal_with_quantity_display_${productId}`).innerText = `₹${calculatedSubtotal.toFixed(2)}`;
        document.getElementById(`subtotal_with_quantity_sub_${productId}`).value = calculatedSubtotal.toFixed(2);
    }

</script>

<script>
  
    $(document).ready(function() {
        
        
        $(".cartRemove").click(function(e) {
            e.preventDefault(); 

            var variant_id = $(this).data('id');
            // alert(variant_id) 
            alert('Are you sure to Remove this Cart Product?'); 

            $.ajax({
                url: '<?= site_url("CartController/remove_from_cart"); ?>', 
                method: 'POST', 
                data: {variant_id: variant_id }, 
                dataType: 'json', 
                success: function(response) {
                    if (response.success === true) {
                        location.reload(); 
                        
                        // $('#cart-item-' + product_id).remove();
                        // $('#total-price').text(response.total_price);
                        // $('#total-items').text(response.total_items);
                     
                        alert(response.message);
                    
                    } else {
                        toastr.error(response.message); 
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    toastr.error('An error occurred: ' + textStatus); 
                }
            });
        });



        
        document.getElementById('updateCartButton').addEventListener('click', function() {
            addToCart();
        });

        function addToCart() {
            let cartData = [];
          
            // Loop through all cart items
            document.querySelectorAll("tr[id^='cart-item-']").forEach((row) => {
                
                const variant_id = row.id.replace('cart-item-', ''); 
                const quantity = document.getElementById(`quantity_${variant_id}`).value;
                const totalPrice = document.getElementById(`total_price_${variant_id}`).value;
                const total = document.getElementById(`subtotal_with_quantity_sub_${variant_id}`).value;
                // alert(total);
                console.log(total);
                // Add the data to the cartData array
                cartData.push({
                    variant_id: variant_id,
                    quantity: quantity,
                    total_price: totalPrice,
                    total_with_quantity: total
                });
                  
               
            });
            $.ajax({
                url: '<?= base_url('CartController/add_to_cart') ?>', 
                method: 'POST',
                data: { cart_data: cartData }, 
                dataType: 'json', 
                success: function(response) {
                    console.log('Test: Updating the cart');
                    if (response.success === true) { 
                        console.log('Cart updated successfully');
                        toastr.success('Cart updated successfully'); 
                        alert(response.message); 
                        location.reload(); 
                    } else {
                        alert(response.message || 'Error updating the cart'); 
                    }
                },
                error: function(xhr, status, error) {
                    console.error('AJAX Error Occurred');
                    console.error('Status:', status); 
                    console.error('Error:', error); 
                    console.error('Response:', xhr.responseText); 
                }
            });

        }


    });
</script>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script> -->
<!-- JavaScript for opening the modal -->

<script>
    const termsCheckbox = document.getElementById('termsCheckbox');
    const modal = new bootstrap.Modal(document.getElementById('yourModal'));
 
    termsCheckbox.addEventListener('change', function () {
        if (termsCheckbox.checked) {
            modal.show();  
        } else {
            modal.hide();  
        }
    });
</script>

<script>

document.getElementById('okButton').addEventListener('click', function() {
    if (document.getElementById('termsCheckbox').checked) {
        document.getElementById('checkoutBtn').style.pointerEvents = 'auto';
        document.getElementById('checkoutBtn').style.opacity = '1';
    }
});
 

document.getElementById('termsCheckbox').addEventListener('change', function() {
    if (!document.getElementById('termsCheckbox').checked) {
        document.getElementById('checkoutBtn').style.pointerEvents = 'none';
        document.getElementById('checkoutBtn').style.opacity = '0.5';
    }
});

</script>
