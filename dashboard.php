<?php
require_once 'classes/bancoDeDados.php';

router_add('system_dashboard', function () {
    require_once 'includes/head.php';
    ?>

    <main class="app-wrapper">

        <div class="container-fluid">

            <div class="app-page-head d-flex align-items-center justify-content-between">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="index.html">
                                <i class="fi fi-rr-home"></i> Home
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                    </ol>
                </nav>
            </div>

            <div class="row">

                <div class="col-xxl-6 col-lg-8">
                    <div class="row">

                        <div class="col-xxl-6 col-md-6">
                            <div class="card">
                                <div class="card-header d-flex align-items-center justify-content-between border-0 pb-0">
                                    <div class="clearfix">
                                        <h6>Total Contacts</h6>
                                    </div>
                                    <div class="btn-group">
                                        <button class="btn btn-action-primary btn-sm btn-icon waves-effect dropdown-toggle"
                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fi fi-bs-menu-dots"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <a class="dropdown-item" href="javascript:void(0);">Edit</a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="javascript:void(0);">Delete</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body py-0 d-flex align-items-start justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <h2 class="mb-0">5,758</h2>
                                        <span class="badge badge-sm bg-success-subtle text-success">+2.57%</span>
                                    </div>
                                    <div id="chartContacts" class="mb-n4 mt-n3"></div>
                                </div>
                                <div class="card-footer border-0 pt-0 mt-n1">
                                    <div class="border-top pb-2"></div>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <p class="mb-0">Vs last month: 1,195</p>
                                        <a href="javascript:void(0);" class="btn-link">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path opacity="0.5"
                                                    d="M3.33301 9.375C2.98783 9.375 2.70801 9.65483 2.70801 10C2.70801 10.3452 2.98783 10.625 3.33301 10.625V9.375ZM3.33301 10.625H16.6663V9.375H3.33301V10.625Z"
                                                    fill="var(--bs-primary)" />
                                                <path d="M11.667 5L16.667 10L11.667 15" stroke="var(--bs-primary)"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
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
?>