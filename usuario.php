<?php
require_once 'classes/bancoDeDados.php';
require_once 'modelos/Usuario.php';

/**
 * Rota repsonsável por fazer o cadastro completo do usuário, inclusive a empresa primero
 */
router_add('cadastro_usuario_completo', function(){
    $objeto_usuario = new Usuario();

    echo json_encode((array) ['status' => (bool) $objeto_usuario->cadastro_usuario_completo($_REQUEST)], JSON_UNESCAPED_UNICODE);
});

/**
 * Rota responsável por fazer o login no sistema
 */
router_add('login_sistema', function(){
    session_start();

    $objeto_usuario = new Usuario();

    $retorno_login = (array) $objeto_usuario->login_sistema($_REQUEST);

    if($retorno_login['status'] == true){
        $_SESSION['codigo_usuario'] = (int) intval($retorno_login['usuario']['codigo_usuario'], 10);
        $_SESSION['codigo_empresa'] = (int) intval($retorno_login['usuario']['codigo_empresa'], 10);
        $_SESSION['nome_usuario'] = (string) $retorno_login['usuario']['nome_usuario'];
        $_SESSION['email_usuario'] = (string) $retorno_login['usuario']['email_usuario'];
        $_SESSION['funcao_usuario'] = (string) $retorno_login['usuario']['funcao_usuario'];
        $_SESSION['avatar_usuario'] = (string) $retorno_login['usuario']['avatar_usuario'];

        header('Location: system_dashboard');
    }else{
        header('Location: index');
    }
});

router_add('index', function () {
    ?>

    <!DOCTYPE html>
    <html lang="pt">

    <head>

        <!-- <base href="../"> -->

        <!-- begin::NexLink Meta Basic -->
        <meta charset="utf-8">
        <meta name="theme-color" content="#5955D1">
        <meta name="robots" content="index, follow">
        <meta name="author" content="Rodolfo Angelo Vieira Fonseca">
        <meta name="format-detection" content="telephone=no">
        <!-- <meta name="keywords"
            content="Bootstrap Admin Template, CRM Dashboard, Admin Panel, Bootstrap 5 Dashboard, Project Management, Analytics Template, Responsive Admin">
        <meta name="description"
            content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages."> -->
        <!-- end::NexLink Meta Basic -->

        <!-- begin::NexLink Meta Social -->
        <!-- <meta property="og:url" content="https://nexlink.layoutdrop.com/demo/">
        <meta property="og:site_name" content="NexLink | CRM Admin Dashboard Template">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="en_US">
        <meta property="og:title" content="NexLink | CRM Admin Dashboard Template">
        <meta property="og:description"
            content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages.">
        <meta property="og:image" content="https://nexlink.layoutdrop.com/demo/preview.png"> -->
        <!-- end::NexLink Meta Social -->

        <!-- begin::NexLink Meta Twitter -->
        <!-- <meta name="twitter:card" content="summary">
        <meta name="twitter:url" content="https://nexlink.layoutdrop.com/demo/">
        <meta name="twitter:creator" content="@layoutdrop">
        <meta name="twitter:title" content="NexLink | CRM Admin Dashboard Template">
        <meta name="twitter:description"
            content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages."> -->
        <!-- end::NexLink Meta Twitter -->

        <!-- begin::NexLink Website Page Title -->
        <title>GM | Gerenciador de marketplace</title>
        <!-- end::NexLink Website Page Title -->

        <!-- begin::NexLink Mobile Specific -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- end::NexLink Mobile Specific -->

        <!-- begin::NexLink Favicon Tags -->
        <link rel="icon" type="image/ico" href="img/icone.ico">
        <!-- <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png"> -->
        <!-- end::NexLink Favicon Tags -->

        <!-- begin::NexLink Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap"
            rel="stylesheet">
        <!-- end::NexLink Google Fonts -->

        <!-- begin::NexLink Required Stylesheet -->
        <link rel="stylesheet" href="assets/libs/flaticon/css/all/all.css">
        <link rel="stylesheet" href="assets/libs/lucide/lucide.css">
        <link rel="stylesheet" href="assets/libs/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="assets/libs/simplebar/simplebar.css">
        <link rel="stylesheet" href="assets/libs/node-waves/waves.css">
        <link rel="stylesheet" href="assets/libs/bootstrap-select/css/bootstrap-select.min.css">
        <!-- end::NexLink Required Stylesheet -->

        <!-- begin::NexLink CSS Stylesheet -->
        <link rel="stylesheet" href="assets/css/styles.css">
        <!-- end::NexLink CSS Stylesheet -->



    </head>

    <body>
        <div class="page-layout">

            <div class="auth-wrapper min-vh-100 px-2">
                <div class="row g-0 min-vh-100">
                    <div class="col-xl-5 col-lg-6 ms-auto px-sm-4 align-self-center py-4 d-none d-lg-block">
                        <img src="assets/images/auth/vector2.svg" alt="" class="img-fluid">
                    </div>
                    <div class="col-xl-5 col-lg-6 ms-auto px-sm-4 align-self-center py-4">
                        <div class="card card-body p-4 p-sm-5 maxw-450px m-auto rounded-4">
                            <!-- <div class="mb-4 text-center">
                                <a href="/" aria-label="NexLink logo">
                                    <img class="visible-light" src="img/icone_40x40.ico" alt="GM logo">
                                </a>
                            </div> -->
                            <div class="text-center mb-4">
                                <h5 class="mb-1">Gerenciador de Marketplaces</h5>
                                <p>Login para acessar suas vendas</p>
                            </div>
                            <form action="login_sistema" method="POST">
                                <div class="mb-4">
                                    <label class="form-label" for="loginEmail">Email do usuário</label>
                                    <input type="email" class="form-control" id="loginEmail" placeholder="info@example.com" name="email_usuario">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label" for="loginPassword">Senha</label>
                                    <div class="password-wrapper">
                                        <input type="password" class="form-control password-input" id="loginPassword"
                                            placeholder="********" name="senha_usuario">
                                        <button type="button" id="togglePassword" class="toggle-password"
                                            aria-pressed="false" aria-label="Show password" title="Show password">
                                            <i class="close fi fi-rr-eye-crossed" aria-hidden="true"></i>
                                            <i class="open fi fi-rr-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between">
                                        <div class="form-check mb-0">
                                            <input class="form-check-input" type="checkbox" id="rememberMe">
                                            <label class="form-check-label" for="rememberMe"> Lembrar Senha</label>
                                        </div>
                                        <a href="authentication/forgot-password-basic.html">Esqueci a senha</a>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" value="Submit"
                                        class="btn btn-primary waves-effect waves-light w-100">Entrar no sistema</button>
                                </div>
                                <p class="mb-5 text-center">Não possui conta? <a
                                        href="authentication/register-basic.html">Cadastrar-se</a>
                                </p>
                                <!-- <div class="border-bottom position-relative my-4 text-center">
                                    <span class="px-3 position-absolute translate-middle top-50 start-50 bg-body">Or
                                        Continue With</span>
                                </div>
                                <button type="submit" class="btn btn-light waves-effect waves-light w-100">
                                    <img src="assets/images/icons/google.svg" alt="" class="me-1"> Login with Google
                                </button> -->
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- begin::NexLink Page Scripts -->
        <script src="assets/libs/global/global.min.js"></script>
        <script src="assets/js/appSettings.js"></script>
        <script src="assets/js/main.js"></script>
        <!-- end::NexLink Page Scripts -->
    </body>

    </html>
    <?php
});
?>