<!DOCTYPE html>
<html lang="en">
    <head>
        <base href="<?php echo base_url(); ?>">
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="">
        <meta name="author" content="Rizvi">
        <meta name="keyword" content="Php, Hospital, Clinic, Management, Software, Php, CodeIgniter, Hms, Accounting">
        <link rel="shortcut icon" href="uploads/favicon.png">

        <title>Login - 
            <?php
            $this->db->where('hospital_id', 'superadmin');
            echo $this->db->get('settings')->row()->system_vendor;
            ?>
        </title>

        <!-- Bootstrap core CSS -->
        <link href="common/css/bootstrap.min.css" rel="stylesheet">
        <link href="common/css/bootstrap-reset.css" rel="stylesheet">
        <!--external css-->
        <link href="common/assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
        <!-- Custom styles for this template -->
        <link href="common/css/style.css" rel="stylesheet">
        <link href="common/css/style-responsive.css" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:600&display=swap" rel="stylesheet">

        <!-- HTML5 shim and Respond.js IE8 support of HTML5 tooltipss and media queries -->
        <!--[if lt IE 9]>
        <script src="js/html5shiv.js"></script>
        <script src="js/respond.min.js"></script>
        <![endif]-->

        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            *:after,
            *:before {
                box-sizing: border-box;
            }

            body.login-body {
                margin: 0;
                color: #6a6f8c;
                background: #c8c8c8;
                font-family: 'Open Sans', sans-serif;
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .container {
                width: 100%;
                max-width: 525px;
                margin: auto;
            }

            .modern-login-wrap {
                width: 100%;
                min-height: 670px;
                position: relative;
                background: url('<?php echo base_url(); ?>uploads/login.jpg') no-repeat center;
                background-size: cover;
                box-shadow: 0 12px 15px 0 rgba(0, 0, 0, .24), 0 17px 50px 0 rgba(0, 0, 0, .19);
                border-radius: 10px;
                overflow: hidden;
                transition: background-image 0.5s ease-in-out;
            }

            .login-overlay {
                width: 100%;
                min-height: 670px;
                padding: 90px 70px 50px 70px;
                background: rgba(40, 57, 101, .9);
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .branding-header {
                text-align: center;
                margin-bottom: 35px;
            }

            .branding-title {
                font-size: 22px;
                color: #fff;
                font-weight: 600;
                text-transform: uppercase;
                margin: 0 0 10px 0;
                letter-spacing: 2px;
                padding-bottom: 5px;
                line-height: 1.3;
            }

            .branding-separator {
                width: 80px;
                height: 2px;
                background: #1161ee;
                margin: 10px auto 10px auto;
                border-radius: 2px;
            }

            .branding-subtitle {
                font-size: 12px;
                color: #aaa;
                margin: 10px 0 0 0;
                font-weight: 400;
                letter-spacing: 1px;
            }

            .form-signin {
                padding: 0;
                border: none;
                margin: 0;
                background: transparent;
            }

            .login-wrap {
                margin-top: 0;
            }

            .form-label {
                color: #aaa;
                font-size: 12px;
                font-weight: 400;
                text-transform: uppercase;
                margin-bottom: 5px;
                display: block;
                letter-spacing: 0.5px;
            }

            .login-wrap .form-control {
                width: 100%;
                color: #fff !important;
                background: rgba(255, 255, 255, .1);
                border: none;
                padding: 15px 20px;
                border-radius: 25px;
                margin-bottom: 15px;
                transition: all 0.3s ease;
                font-size: 14px;
                font-weight: 400;
            }

            .login-wrap .form-control:focus {
                background: rgba(255, 255, 255, .2);
                outline: none;
                box-shadow: none;
                color: #fff !important;
            }

            .login-wrap .form-control::placeholder {
                color: rgba(255, 255, 255, 0.5);
                font-weight: 400;
            }

            /* Ensure password text is visible */
            input[type="password"].form-control {
                color: #fff !important;
                -webkit-text-security: disc;
                text-security: disc;
            }

            input[type="password"].form-control:focus {
                color: #fff !important;
            }

            .login-wrap p {
                text-align: center;
                margin: 15px 0 20px 0;
            }

            .login-wrap p a {
                color: #aaa;
                text-decoration: none;
                font-size: 13px;
                transition: color 0.3s ease;
                font-weight: 400;
            }

            .login-wrap p a:hover {
                color: #1161ee;
            }

            .btn-login {
                width: 100%;
                background: #1161ee !important;
                border: none;
                padding: 15px 20px;
                border-radius: 25px;
                color: #fff !important;
                font-weight: 600;
                text-transform: uppercase;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 0;
                font-size: 14px;
                letter-spacing: 1px;
            }

            .btn-login:hover {
                background: #0d4ec2 !important;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(17, 97, 238, 0.4);
            }

            .btn-login:active {
                transform: translateY(0);
            }

            #infoMessage {
                text-align: center !important;
                margin-bottom: 20px !important;
                color: #ffffff !important;
                padding: 12px 15px !important;
                border-radius: 8px !important;
                background: rgba(220, 38, 38, 0.95) !important;
                background-color: rgba(220, 38, 38, 0.95) !important;
                font-size: 13px !important;
                font-weight: 600 !important;
                display: none !important;
                border: 1px solid rgba(255, 255, 255, 0.3) !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3) !important;
            }

            #infoMessage:not(:empty) {
                display: block !important;
            }

            /* Override any alert/success classes that might be applied */
            #infoMessage.alert,
            #infoMessage.alert-success,
            #infoMessage.alert-danger,
            #infoMessage.alert-warning,
            #infoMessage.alert-info {
                color: #ffffff !important;
                background: rgba(220, 38, 38, 0.95) !important;
                background-color: rgba(220, 38, 38, 0.95) !important;
                border-color: rgba(255, 255, 255, 0.3) !important;
            }

            /* Hide the old heading but keep for PHP */
            .form-signin-heading {
                display: none !important;
            }

            /* Modal Improvements */
            .modal-header {
                background: #1161ee;
                color: white;
                border-radius: 5px 5px 0 0;
                padding: 15px 20px;
            }

            .modal-header h4 {
                font-weight: 600;
                margin: 0;
                font-size: 18px;
            }

            .modal-header .close {
                color: white;
                opacity: 1;
                font-size: 28px;
                font-weight: 300;
            }

            .modal-header .close:hover {
                opacity: 0.8;
            }

            .modal-body {
                padding: 20px;
            }

            .modal-body p {
                color: #374151;
                margin-bottom: 15px;
                font-size: 14px;
            }

            .modal-footer {
                padding: 15px 20px;
            }

            /* Responsive */
            @media (max-width: 576px) {
                .login-overlay {
                    padding: 60px 40px 40px 40px;
                }
                
                .branding-title {
                    font-size: 20px;
                    letter-spacing: 1.5px;
                }

                .modern-login-wrap {
                    min-height: 600px;
                }

                .login-overlay {
                    min-height: 600px;
                }
            }
        </style>
    </head>

    <body class="login-body">

        <div class="container">
            <div class="modern-login-wrap" id="loginBackground">
                <div class="login-overlay">
                    <div class="branding-header">
                        <div class="branding-title">
                            <?php
                            $this->db->where('hospital_id', 'superadmin');
                            echo $this->db->get('settings')->row()->title;
                            ?>
                        </div>
                        <div class="branding-separator"></div>
                        <div class="branding-subtitle">Sistema de Gestión Hospitalaria</div>
                    </div>

                    <form class="form-signin" method="post" action="auth/login">
                        <div id="infoMessage"><?php echo $message; ?></div>
                        <div class="login-wrap">
                            <label class="form-label">Email de Usuario</label>
                            <input type="text" class="form-control" name="identity" placeholder="Ingrese su email" autofocus>
                            
                            <label class="form-label">Contraseña</label>
                            <input type="password" class="form-control" name="password" placeholder="Ingrese su contraseña">

                            <p><a data-toggle="modal" href="#myModal">¿Olvidaste tu contraseña?</a></p>

                            <button class="btn btn-lg btn-login btn-block" type="submit">Iniciar Sesión</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            // Rotate background images randomly on each page load
            (function() {
                var baseUrl = '<?php echo base_url(); ?>';
                var images = [
                    baseUrl + 'uploads/login.jpg',
                    baseUrl + 'uploads/loginalt.jpg',
                    baseUrl + 'uploads/login.avif'
                ];
                var randomImage = images[Math.floor(Math.random() * images.length)];
                var loginBg = document.getElementById('loginBackground');
                if (loginBg) {
                    loginBg.style.backgroundImage = 'url(' + randomImage + ')';
                }
            })();
        </script>









        <div aria-hidden="true" aria-labelledby="myModalLabel" role="dialog" tabindex="-1" id="myModal" class="modal fade">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post" action="auth/forgot_password">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title">Forgot Password ?</h4>
                        </div>

                        <div class="modal-body">
                            <p>Enter your e-mail address below to reset your password.</p>
                            <input type="text" name="email" placeholder="Email" autocomplete="off" class="form-control placeholder-no-fix">

                        </div>
                        <div class="modal-footer">
                            <button data-dismiss="modal" class="btn btn-default" type="button">Cancel</button>
                            <input class="btn btn-success" type="submit" name="submit" value="submit">
                        </div>
                    </form>
                </div>
            </div>
        </div>



        <!-- js placed at the end of the document so the pages load faster -->
        <script src="common/js/jquery.js"></script>
        <script src="common/js/bootstrap.min.js"></script>


    </body>
</html>
