<?php
require_once 'classes/bancoDeDados.php';

require_once 'categoria_produto.php';
require_once 'dashboard.php';
require_once 'usuario.php';
require_once 'produto.php';
require_once 'anuncio.php';
require_once 'plataforma.php';

/**
 * Rota resposável por apresentar a mensagem de erro 4004 quando alguma rota não está pronta
 */
router_add('error_404', function () {
    ?>
    <!DOCTYPE html>
    <html lang="pt-br">

    <head>
        <base href="../">
        <meta charset="utf-8">
        <meta name="theme-color" content="#5955D1">
        <meta name="robots" content="index, follow">
        <meta name="author" content="Rodolfo Angelo Vieira Fonseca">
        <meta name="format-detection" content="telephone=no">
        <!-- <meta name="keywords" content="Bootstrap Admin Template, CRM Dashboard, Admin Panel, Bootstrap 5 Dashboard, Project Management, Analytics Template, Responsive Admin">
  <meta name="description" content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages.">
  <meta property="og:url" content="https://nexlink.layoutdrop.com/demo/">
  <meta property="og:site_name" content="NexLink | CRM Admin Dashboard Template">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="en_US">
  <meta property="og:title" content="NexLink | CRM Admin Dashboard Template">
  <meta property="og:description" content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages.">
  <meta property="og:image" content="https://nexlink.layoutdrop.com/demo/preview.png">
  <meta name="twitter:card" content="summary">
  <meta name="twitter:url" content="https://nexlink.layoutdrop.com/demo/">
  <meta name="twitter:creator" content="@layoutdrop">
  <meta name="twitter:title" content="NexLink | CRM Admin Dashboard Template">
  <meta name="twitter:description" content="NexLink is a modern Bootstrap 5 CRM Admin Dashboard Template designed for managing sales, analytics, projects, and team performance with clean UI, responsive layout, and prebuilt pages."> -->
        <title>GM | Gerenciador Marktplaces</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="img/icone.ico">
        <!-- <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png"> -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap"
            rel="stylesheet">
        <link rel="stylesheet" href="assets/libs/flaticon/css/all/all.css">
        <link rel="stylesheet" href="assets/libs/lucide/lucide.css">
        <link rel="stylesheet" href="assets/libs/fontawesome/css/all.min.css">
        <link rel="stylesheet" href="assets/libs/simplebar/simplebar.css">
        <link rel="stylesheet" href="assets/libs/node-waves/waves.css">
        <link rel="stylesheet" href="assets/libs/bootstrap-select/css/bootstrap-select.min.css">
        <link rel="stylesheet" href="assets/css/styles.css">
    </head>

    <body>
        <div class="page-layout">
            <div class="error-full-wrapper">
                <div class="row g-xl-7 g-5 justify-content-center">
                    <div class="col-md-5">
                        <div class="pe-lg-5">
                            <div id="error001"></div>
                        </div>
                    </div>
                    <div class="col-md-6 align-self-center">
                        <h2 class="error-heading mb-3">Algo
                            <br> deu errado
                        </h2>
                        <p class="error-text mb-5">Desculpe, não conseguimos encontrar essa página</p>
                        <a href="/system_dashboard" class="btn btn-primary waves-effect waves-light">
                            <i class="fi fi-rr-arrow-small-left scale-4x me-1"></i> Voltar ao Painel
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <script src="assets/libs/global/global.min.js"></script>
        <script src="assets/libs/lottiefiles/lottie.min.js"></script>
        <script src="assets/js/lottie.js"></script>
        <script src="assets/js/appSettings.js"></script>
        <script src="assets/js/main.js"></script>
    </body>

    </html>
    <?php
});
?>