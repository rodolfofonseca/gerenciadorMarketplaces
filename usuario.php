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
    $objeto_usuario = new Usuario();

    echo json_encode(['dados' => (array) $objeto_usuario->login_sistema($_REQUEST)]);
});

/**
 * Rota que é executada sempre que o ususário será cadastrado do zero, gerando até uma nova empresa.
 */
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
        <title>Gerenciador de Marktplace</title>
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.css" />
        <link rel="stylesheet" href="vendor/animate/animate.compat.css">
        <link rel="stylesheet" href="vendor/font-awesome/css/all.min.css" />
        <link rel="stylesheet" href="vendor/boxicons/css/boxicons.min.css" />
        <link rel="stylesheet" href="vendor/magnific-popup/magnific-popup.css" />
        <link rel="stylesheet" href="vendor/bootstrap-datepicker/css/bootstrap-datepicker3.css" />
        <link rel="stylesheet" href="css/theme.css" />
        <link rel="stylesheet" href="css/custom.css">
        <link rel="stylesheet" href="css/alerta_css.css">
        <link rel="stylesheet" href="css/estilo.css">
        <script src="vendor/modernizr/modernizr.js"></script>
        <script src="master/style-switcher/style.switcher.localstorage.js"></script>
        <script src="js/sistema.js"></script>
        <script src="js/alerta.js"></script>
        <script src="js/userJs.js"></script>
    </head>

    <body>
    <div class="loader-modal" id="loader">
			<div class="spinner-grow text-light m-2" role="status">
				<span class="visually-hidden">Carregando...</span>
			</div>
		</div>
		<div class="main-wrapper">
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
                                <button type="submit" class="btn btn-primary mt-2" onclick="cadastro();">Cadastrar</button>
                            </div>
                        </div>
                        <p class="text-center">Já possui uma conta? <a onclick="pagina_login();" style="cursor: pointer;">Login!</a></p>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 mb-3">&copy; Copyright 2026. Todos os direitos reservados.</p>
            </div>
        </section>
        <script>
            /**
             * Função responsável por validar os dados e realizar o cadastro do usuário no sistema
             */
            function cadastro(){
                let nome_usuario = document.querySelector('#nome_usuario').value;
                let email_usuario = document.querySelector('#email_usuario').value;
                let senha_usuario = document.querySelector('#senha_usuario').value;
                let re_digite_senha = document.querySelector('#senha_usuario_confirmacao').value;

                if(senha_usuario != re_digite_senha){
                    Swal.fire({'title':'Senha Não Confere', 'text':'As senhas digitadas não são iguais.', 'icon':'error'});
                    return;
                }

                if(email_usuario == ''){
                    Swal.fire({'title':'Campo Vazio', 'text':'O email não pode ser vazio!', 'icon':'error'});
                    return;
                }

                sistema.request.post('/cadastro_usuario_completo', {'nome_usuario':nome_usuario, 'email_usuario':email_usuario, 'senha_usuario':senha_usuario}, function(retorno){
                    validar_retorno(retorno, '/');
                });
            }

            /**
             * Função que redireciona para o login do sistema.
             */
            function pagina_login(){
                window.location.href = sistema.url('/');
            }
        </script>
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
        <script>
            document.querySelector("#loader").style.display = "none";
        </script>
    </body>

    </html>
    <?php
});

/**
 * Primeira rota executada no sistema, 
 */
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

        <title>Gerenciador de Marktplace</title>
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
        <script src="js/sistema.js"></script>
        <script src="js/sistema.js"></script>
        <script src="js/alerta.js"></script>
        <script src="js/userJs.js"></script>
    </head>

    <body>
    <div class="loader-modal" id="loader">
			<div class="spinner-grow text-light m-2" role="status">
				<span class="visually-hidden">Carregando...</span>
			</div>
		</div>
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
                                <input type="email" class="form-control form-control-lg" id="email_usuario" />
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
                                <input type="password" class="form-control form-control-lg" id="senha_usuario" />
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
                                <button type="submit" class="btn btn-secondary mt-2" onclick="login_usuario();">Logar</button>
                            </div>
                        </div>
                        <p class="text-center">Não possui conta? <a onclick="cadastro();"
                                style="cursor: pointer;">Cadastre-se!</a></p>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 mb-3">&copy; Copyright 2026. Todos os direitos reservados.</p>
            </div>
        </section>
        <script>
            /**
             * Função responsável por abrir o formulário para cadastro de novos usuários no sistema
             */
            function cadastro() {
                window.location.href = sistema.url('/cadastro_usuario');
            }

            /**
             * Função responsável por realizar o login no sistema
             */
            function login_usuario(){
                let email_usuario = document.querySelector('#email_usuario').value;
                let senha_usuario = document.querySelector('#senha_usuario').value;

                if(email_usuario == '' || senha_usuario == ''){
                    Swal.fire({'icon': 'error', 'title':'Erro', 'text':'Informe o email ou senha para continuar o login.'});
                    return;
                }

                sistema.request.post('/login_sistema', {'email_usuario':email_usuario, 'senha_usuario':senha_usuario}, function(retorno){

                console.log(retorno);

                    if(retorno.dados.status == true){
                        sistema.request.post('/dashboard', {'usuario':retorno.usuario, 'empresa':retorno.empresa});
                    }
                });
            }
        </script>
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
        <script>
            document.querySelector("#loader").style.display = "none";
        </script>
    </body>

    </html>
    <?php
});
?>