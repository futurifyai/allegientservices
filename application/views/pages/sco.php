<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Landing Page - Allegient Services</title>
  <link rel="shortcut icon" type="image/x-icon" href="/theme-file/Assets/img/Allegient_a.png">
  


  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-9F5NPJN9ND"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-9F5NPJN9ND'); </script>
  
  
  <style>
    body {
      background-color: #f4f6f8;
    }

    .benefit-card {
      background-color: #f0f8ff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 4px 12px rgba(0, 64, 128, 0.1);
      transition: transform 0.3s ease;
      text-align: center;
    }

    .benefit-card:hover {
      transform: translateY(-5px);
    }

    .cta {
      background-color: #004080;
      color: white;
      padding: 40px 20px;
      text-align: center;
    }

    .testimonial {
      background-color: #f1f7ff;
      padding: 40px 20px;
      text-align: center;
    }

    .testimonial blockquote {
      font-style: italic;
    }

    footer {
      text-align: center;
      padding: 20px;
      font-size: 14px;
      color: #777;
    }
  </style>
</head>
<body>


<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KXZ7LLH"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->


  <!-- Header with Logo and Contact Info -->
  <div class="container py-4 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <img src="<?php echo base_url('');?>theme-file/Allegient.png" alt="Allegient Logo" height="50">
      <div>
        <div class="fw-bold">Call us: +91-9873550688</div>
        <div>Email: <a href="mailto:hello@allegientservices.com">hello@allegientservices.com</a></div>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="container bg-white py-5">
    <div class="row g-5">
      <!-- Left Column -->
      <div class="col-md-6">
          
        <!--<h1 class="text-primary mb-3">Get Microsoft Office 365 Business Basic at-: Rs 125</h1>-->
        
        <h1 style="font-size: 28px; font-weight: bold; color: #1d3557; margin-bottom: 12px;">
          Get <span style="color: #0078d4;">Microsoft Office 365 Business Basic</span> at –
        <span style="color: #e63946;">Rs 125 only!</span>
        </h1>
        
        <p>Perfect productivity suite for small businesses — collaborate, communicate, and grow your business with Office apps and cloud tools.</p>
        <ul class="list-unstyled">
          <li class="mb-2"><span class="text-success me-2">✔</span>Web versions of Word, Excel, PowerPoint</li>
          <li class="mb-2"><span class="text-success me-2">✔</span>1 TB OneDrive cloud storage per user</li>
          <li class="mb-2"><span class="text-success me-2">✔</span>Microsoft Teams for collaboration</li>
          <li class="mb-2"><span class="text-success me-2">✔</span>Business-class email with Outlook</li>
          <li class="mb-2"><span class="text-success me-2">✔</span>99.9% uptime guarantee</li>
        </ul>
        <img src="<?php echo base_url('');?>theme-file/m365-item.png" alt="Office 365" class="img-fluid mt-4">
      </div>

      <!-- Right Column -->
      <div class="col-md-6">
        <div class="bg-light p-4 rounded shadow-sm">
          <h2 class="mb-4 text-center text-primary">Get Started Now</h2>
          
        <form method="post" action="<?= base_url('AdminController/sco_save'); ?>">  
            <input type="text" name ="fname" id ="fname" class="form-control mb-3" placeholder="First Name" >
            <input type="text" name="lname" id ="lname" class="form-control mb-3" placeholder="Last Name" >
            <input type="email" name="email" id="email" class="form-control mb-3" placeholder="Work Email" >
            <input type="tel" name="phone" id ="phone" class="form-control mb-3" placeholder="Phone Number">
            <input type="text" name ="cname" id="cname" class="form-control mb-3" placeholder="Company Name(optional)">
            <select class="form-select mb-4" name ="country" id ="country">
              <option value="">Select Country</option>
              <option value="india" >India</option>

            </select>
            <button type="submit" class="btn btn-primary w-100">Get Office 365 Now</button>
            
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Features -->
  <div class="bg-body-secondary text-center py-5">
    <div class="container">
      <h2 class="text-primary mb-3">Why Choose Allegient?</h2>
      <p class="mx-auto" style="max-width: 800px;">We are a trusted Microsoft partner offering genuine licenses, full onboarding support, and fast activation — so your team can start working better, together.</p>
    </div>
  </div>

  <!-- Benefits -->
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="benefit-card">
          <h3 class="text-primary">+40% Productivity</h3>
          <p>Experience better workflows and communication.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="benefit-card">
          <h3 class="text-primary">24x7 Support</h3>
          <p>Allegient team is ready to assist anytime.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="benefit-card">
          <h3 class="text-primary">Easy Setup</h3>
          <p>We help you get started quickly and smoothly.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Call to Action -->
  <div class="cta">
    <h2>Let’s talk about how Allegient can grow your business</h2>
    <p>Talk to an expert: <strong>+91-9873550688</strong></p>
  </div>

  <!-- Testimonial -->
  <div class="testimonial">
    <blockquote class="blockquote">
      "Switching to Office 365 with Allegient was the best decision for our company. Everything just works."
    </blockquote>
    <footer class="blockquote-footer">Rahul Mehta, Founder at TechNova</footer>
  </div>

  <!-- Footer -->
  <footer class="bg-white">
    &copy; 2025 Allegient Services | Microsoft Office 365 Reseller
  </footer>
  
  <a
  href="https://wa.me/9873550688"
  target="_blank"
  style="
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25d366;
    color: white;
    border-radius: 50px;
    padding: 12px 16px;
    font-size: 16px;
    font-weight: bold;
    text-decoration: none;
    display: flex;
    align-items: center;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
    z-index: 9999;
  "
>
  <img
    src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
    alt="WhatsApp"
    style="width: 24px; height: 24px; margin-right: 8px;"
  />
  Chat with us
</a>

  <!-- Bootstrap JS (optional for features like dropdowns) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
