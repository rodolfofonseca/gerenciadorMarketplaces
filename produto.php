<?php
require_once 'classes/bancoDeDados.php';

/**
 * Rota responsável por listar todos os produtos
 */
router_add('listar_produtos', function () {
    require_once 'includes/head.php';
    ?>
    <script>
        /**
         * Função responsável por abrir o formulário para o cadastro de produtos
         */
        function cadastrar_produto(){
            window.location.href = sistema.url('/cadastro_produtos');
        }
    </script>
    <main class="app-wrapper">
        <div class="container-fluid">
            <div class="app-page-head d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/system_dashboard">
                                <i class="fi fi-rr-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Produtos</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Produtos</h6>

                                    <button class="btn btn-primary" onclick="cadastrar_produto();">
                                        <i class="fi fi-rr-plus"></i> Cadastro
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-border-bottom-0 mb-0">
                                            <thead>
                                                <tr>
                                                    <th class="minw-200px">Client Name</th>
                                                    <th class="minw-200px">Company</th>
                                                    <th class="minw-100px">Leads</th>
                                                    <th class="minw-150px">Deals</th>
                                                    <th class="minw-150px">Revenue</th>
                                                    <th class="minw-100px">Follow Ups</th>
                                                    <th class="minw-100px">Status</th>
                                                    <th class="text-end">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center mw-175px">
                                                            <div class="avatar avatar-xxs rounded-circle">
                                                                <img src="assets/images/avatar/avatar1.webp" alt="">
                                                            </div>
                                                            <div class="ms-2 me-auto">James Anderson</div>
                                                        </div>
                                                    </td>
                                                    <td>TechSoft Ltd.</td>
                                                    <td>15</td>
                                                    <td>8</td>
                                                    <td>
                                                        <span class="fw-semibold">$12,500</span>
                                                    </td>
                                                    <td>3</td>
                                                    <td>
                                                        <span class="badge bg-primary-subtle text-primary">Active</span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group float-end">
                                                            <button
                                                                class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="fi fi-rr-menu-dots"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Edit</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center mw-175px">
                                                            <div class="avatar avatar-xxs rounded-circle">
                                                                <img src="assets/images/avatar/avatar2.webp" alt="">
                                                            </div>
                                                            <div class="ms-2 me-auto">William Johnson</div>
                                                        </div>
                                                    </td>
                                                    <td>GlobalCorp</td>
                                                    <td>10</td>
                                                    <td>6</td>
                                                    <td>
                                                        <span class="fw-semibold">$9,200</span>
                                                    </td>
                                                    <td>2</td>
                                                    <td>
                                                        <span class="badge bg-success-subtle text-success">Converted</span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group float-end">
                                                            <button
                                                                class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="fi fi-rr-menu-dots"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Edit</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center mw-175px">
                                                            <div class="avatar avatar-xxs rounded-circle">
                                                                <img src="assets/images/avatar/avatar3.webp" alt="">
                                                            </div>
                                                            <div class="ms-2 me-auto">Benjamin Martinez</div>
                                                        </div>
                                                    </td>
                                                    <td>InnoWare</td>
                                                    <td>8</td>
                                                    <td>2</td>
                                                    <td>
                                                        <span class="fw-semibold">$2,500</span>
                                                    </td>
                                                    <td>5</td>
                                                    <td>
                                                        <span class="badge bg-danger-subtle text-danger">Lost</span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group float-end">
                                                            <button
                                                                class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="fi fi-rr-menu-dots"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Edit</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center mw-175px">
                                                            <div class="avatar avatar-xxs rounded-circle">
                                                                <img src="assets/images/avatar/avatar4.webp" alt="">
                                                            </div>
                                                            <div class="ms-2 me-auto">Michael Davis</div>
                                                        </div>
                                                    </td>
                                                    <td>PixelWorks</td>
                                                    <td>20</td>
                                                    <td>12</td>
                                                    <td>
                                                        <span class="fw-semibold">$18,400</span>
                                                    </td>
                                                    <td>1</td>
                                                    <td>
                                                        <span
                                                            class="badge bg-secondary-subtle text-secondary">Pending</span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group float-end">
                                                            <button
                                                                class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="fi fi-rr-menu-dots"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Edit</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center mw-175px">
                                                            <div class="avatar avatar-xxs rounded-circle">
                                                                <img src="assets/images/avatar/avatar5.webp" alt="">
                                                            </div>
                                                            <div class="ms-2 me-auto">Matthew Taylor</div>
                                                        </div>
                                                    </td>
                                                    <td>NextGen IT</td>
                                                    <td>12</td>
                                                    <td>9</td>
                                                    <td>
                                                        <span class="fw-semibold">$7,600</span>
                                                    </td>
                                                    <td>4</td>
                                                    <td>
                                                        <span class="badge bg-warning-subtle text-warning">Follow Up</span>
                                                    </td>
                                                    <td>
                                                        <div class="btn-group float-end">
                                                            <button
                                                                class="btn btn-white btn-sm btn-shadow btn-icon waves-effect dropdown-toggle"
                                                                type="button" data-bs-toggle="dropdown"
                                                                aria-expanded="false">
                                                                <i class="fi fi-rr-menu-dots"></i>
                                                            </button>
                                                            <ul class="dropdown-menu dropdown-menu-end">
                                                                <li>
                                                                    <a class="dropdown-item" href="#">View</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Edit</a>
                                                                </li>
                                                                <li>
                                                                    <a class="dropdown-item" href="#">Delete</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php
    require_once 'includes/footer.php';
});

router_add('cadastro_produtos', function(){
    require_once 'includes/head.php';
    ?>
    <main class="app-wrapper">
        <div class="container-fluid">
            <div class="app-page-head d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/system_dashboard">
                                <i class="fi fi-rr-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="/listar_produtos">
                            <i class="fi fi-rr-box"></i> Produtos
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Cadastro Produtos</li>
                    </ol>
                </nav>
            </div>
            <div class="row">
                <div class="col-xxl-12 col-lg-12">
                    <div class="row">
                        <div class="col-lg-12 col-sm-12">
                            <div class="card overflow-hidden">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="card-title mb-0">Cadastro Produtos</h6>
                                </div>
                                <div class="card-body">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php
    require_once 'includes/footer.php';
});
?>