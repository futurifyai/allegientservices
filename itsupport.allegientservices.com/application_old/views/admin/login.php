<!DOCTYPE html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr"
      data-theme="theme-default"
      data-assets-path="<?= base_url('new-crm-assets/assets/'); ?>"
      data-template="vertical-menu-template"
      data-style="light">
 
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>Login Cover</title>
 
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= base_url('new-crm-assets/assets/img/favicon/favicon.ico'); ?>" />
   

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/boxicons.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/fontawesome.css') ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/fonts/flag-icons.css') ?>" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/rtl/core.css'); ?>" />
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/rtl/theme-default.css'); ?>" />
 
    <!-- Page CSS -->
    <link rel="stylesheet" href="<?= base_url('new-crm-assets/assets/vendor/css/pages/page-auth.css'); ?>" />
 
    <!-- Helpers -->
    <script src="<?= base_url('new-crm-assets/assets/vendor/js/helpers.js'); ?>"></script>
    <script src="<?= base_url('new-crm-assets/assets/js/config.js'); ?>"></script>


    <script>
                // Get the password input and the toggle icon
        const togglePassword = document.getElementById('toggle-password');
        const passwordField = document.getElementById('password');

        // Toggle password visibility
        togglePassword.addEventListener('click', function () {
            // Check if the password field is of type password or text
            if (passwordField.type === 'password') {
                passwordField.type = 'text'; // Show password
                togglePassword.innerHTML = '<i class="bx bx-show"></i>'; // Change icon to eye open
            } else {
                passwordField.type = 'password'; // Hide password
                togglePassword.innerHTML = '<i class="bx bx-hide"></i>'; // Change icon to eye closed
            }
        });

    </script>
</head>
 
<body>
    <div class="authentication-wrapper authentication-cover">
        <a href="<?= base_url(); ?>" class="app-brand auth-cover-brand gap-2">
            <span class="app-brand-logo demo">
                <svg width="25" viewBox="0 0 25 42" xmlns="http://www.w3.org/2000/svg">
                    <!-- SVG Path for logo here -->
                </svg>
            </span>
            <span class="app-brand-text demo text-heading fw-bold"></span>
        </a>
 
        <div class="authentication-inner row m-0">
            <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center p-5">
                <div class="w-100 d-flex justify-content-center">
                    <img src="<?= base_url('new-crm-assets/assets/img/illustrations/boy-with-rocket-light.png'); ?>"
                         class="img-fluid" alt="Login image" width="700"
                         data-app-dark-img="illustrations/boy-with-rocket-dark.png"
                         data-app-light-img="illustrations/boy-with-rocket-light.png">
                </div>
            </div>
 
            <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg p-sm-12 p-6">
                <div class="w-px-400 mx-auto">
                    <h4 class="mb-2">Welcome to Allegient! 👋</h4>
                    <p class="mb-4">Please sign-in to your account</p>
 
                    <form id="formAuthentication" class="mb-3"  method="post" autocomplete="off" action="<?= base_url('LoginController/userlogin'); ?>">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email or Username</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email or username" autofocus>
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" name="password" class="form-control" name="password" placeholder="********" aria-describedby="password" />
                                <!-- <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span> -->
                            </div>
                        </div>
                        <div class="mb-3 d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me">
                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                            </div>
                            <a href="<?= base_url('auth/forgot_password'); ?>">Forgot Password?</a>
                        </div>
                        <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                    </form>
                    <!-- <form id="formAuthentication" class="mb-3" method="post" autocomplete="off" action="<?= base_url('LoginController/userlogin'); ?>">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email or Username</label>
                            <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email or username" autofocus>
                        </div>
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" name="password" class="form-control" placeholder="********" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer" id="toggle-password">
                                    <i class="bx bx-hide"></i> 
                                </span>
                            </div>
                        </div>
                        <div class="mb-3 d-flex justify-content-between">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember-me">
                                <label class="form-check-label" for="remember-me"> Remember Me </label>
                            </div>
                            <a href="<?= base_url('auth/forgot_password'); ?>">Forgot Password?</a>
                        </div>
                        <button class="btn btn-primary d-grid w-100" type="submit">Sign in</button>
                   </form> -->

                </div>
            </div>
        </div>
    </div>
</body>
</html>