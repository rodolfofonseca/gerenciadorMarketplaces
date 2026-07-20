<?php
require_once 'classes/bancoDeDados.php';

router_add('cadastro_usuario', function () {
    ?>

    <!doctype html>
    <html class="fixed">

    <head>
        <meta charset="UTF-8">
        <meta name="keywords" content="GM Gerenciador de marktplaces" />
        <meta name="description" content="GM - Gerenciador Marktplaces">
        <meta name="author" content="rodolfofonseca01@gmail.com">
        <link rel="shortcut icon" type="image/x-icon" href="img/icone.ico">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light"
            rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
        <link rel="stylesheet" href="vendor/animate/animate.compat.css">
        <link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
        <link rel="stylesheet" href="vendor/boxicons/css/boxicons.min.css" />
        <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
        <link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
        <link rel="stylesheet" href="css/theme.css" />
        <link rel="stylesheet" href="css/custom.css">
        <script src="vendor/modernizr/modernizr.js"></script>
        <script src="master/style-switcher/style.switcher.localstorage.js"></script>
    </head>

    <body>
        <section class="body-sign">
            <div class="center-sign">
                <a class="logo float-start">
                    <img src="img/logo.png" height="70" alt="GM" />
                </a>
                <div class="panel card-sign">
                    <div class="card-title-sign mt-3 text-end">
                        <h2 class="title text-uppercase font-weight-bold m-0"><i
                                class="bx bx-user-circle me-1 text-6 position-relative top-5"></i> Cadastre-se</h2>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label>Nome</label>
                            <input type="text" class="form-control form-control-lg" id="nome_usuario" />
                        </div>
                        <div class="form-group mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control form-control-lg" id="email_usuario" />
                        </div>
                        <div class="form-group mb-0">
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label>Senha</label>
                                    <input type="password" class="form-control form-control-lg" id="senha_usuario" />
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label>Confirme a senha</label>
                                    <input type="password" class="form-control form-control-lg"
                                        id="senha_usuario_confirmacao" />
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="checkbox-custom checkbox-default">
                                    <input id="termos_uso" name="agreeterms" type="checkbox" />
                                    <label for="termos_uso">Eu aceito <a href="#">os termos de uso</a></label>
                                </div>
                            </div>
                            <div class="col-sm-4 text-end">
                                <button type="submit" class="btn btn-primary mt-2">Cadastrar</button>
                            </div>
                        </div>
                        <p class="text-center">Já possui uma conta? <a href="pages-signin.html">Login!</a></p>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 mb-3">&copy; Copyright 2026. Todos os direitos reservados.</p>
            </div>
        </section>
        <script src="vendor/jquery/jquery.js"></script>
        <script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
        <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
        <script src="master/style-switcher/style.switcher.js"></script>
        <script src="vendor/popper/umd/popper.min.html"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="vendor/common/common.js"></script>
        <script src="vendor/nanoscroller/nanoscroller.js"></script>
        <script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
        <script src="vendor/jquery-placeholder/jquery.placeholder.js"></script>
        <script src="js/theme.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/theme.init.js"></script>
    </body>

    </html>
    <?php
});

router_add('index', function () {
    ?>

    <!doctype html>
    <html class="fixed">

    <head>
        <meta charset="UTF-8">
        <meta name="keywords" content="GM Gerenciador de marktplaces" />
        <meta name="description" content="GM - Gerenciador Marktplaces">
        <meta name="author" content="rodolfofonseca01@gmail.com">
        <link rel="shortcut icon" type="image/x-icon" href="img/icone.ico">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no" />
        <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800|Shadows+Into+Light"
            rel="stylesheet" type="text/css">
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
        <link rel="stylesheet" href="vendor/animate/animate.compat.css">
        <link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
        <link rel="stylesheet" href="vendor/boxicons/css/boxicons.min.css" />
        <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
        <link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
        <link rel="stylesheet" href="css/theme.css" />
        <link rel="stylesheet" href="css/custom.css">
        <script src="vendor/modernizr/modernizr.js"></script>
        <script src="master/style-switcher/style.switcher.localstorage.js"></script>
    </head>

    <body>
        <section class="body-sign">
            <div class="center-sign">
                <a class="logo float-start">
                    <img src="img/logo.png" height="70" alt="GM" />
                </a>
                <div class="panel card-sign">
                    <div class="card-title-sign mt-3 text-end">
                        <h2 class="title text-uppercase font-weight-bold m-0"><i
                                class="bx bx-user-circle me-1 text-6 position-relative top-5"></i> Login</h2>
                    </div>
                    <div class="card-body">
                            <div class="form-group mb-3">
                                <label>Email</label>
                                <div class="input-group">
                                    <input type="email" class="form-control form-control-lg" id="email_usuario"/>
                                    <span class="input-group-text">
                                        <i class="bx bx-user text-4"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <div class="clearfix">
                                    <label class="float-start">Senha</label>
                                    <a href="pages-recover-password.html" class="float-end">Esqueceu a senha?</a>
                                </div>
                                <div class="input-group">
                                    <input type="password" class="form-control form-control-lg" id="senha_usuario"/>
                                    <span class="input-group-text">
                                        <i class="bx bx-lock text-4"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="checkbox-custom checkbox-default">
                                        <input id="RememberMe" name="rememberme" type="checkbox" />
                                        <label for="RememberMe">Lembrar Credenciais</label>
                                    </div>
                                </div>
                                <div class="col-sm-4 text-end">
                                    <button type="submit" class="btn btn-secondary mt-2">Logar</button>
                                </div>
                            </div>
                            <p class="text-center">Não possui conta? <a >Cadastre-se!</a></p>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 mb-3">&copy; Copyright 2026. Todos os direitos reservados.</p>
            </div>
        </section>
        <script src="vendor/jquery/jquery.js"></script>
        <script src="vendor/jquery-browser-mobile/jquery.browser.mobile.js"></script>
        <script src="vendor/jquery-cookie/jquery.cookie.js"></script>
        <script src="master/style-switcher/style.switcher.js"></script>
        <script src="vendor/popper/umd/popper.min.html"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/bootstrap-datepicker/js/bootstrap-datepicker.js"></script>
        <script src="vendor/common/common.js"></script>
        <script src="vendor/nanoscroller/nanoscroller.js"></script>
        <script src="vendor/magnific-popup/jquery.magnific-popup.js"></script>
        <script src="vendor/jquery-placeholder/jquery.placeholder.js"></script>
        <script src="js/theme.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/theme.init.js"></script>
    </body>

    </html>
    <?php
});
?>