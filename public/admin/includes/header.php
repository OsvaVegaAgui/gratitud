<?php
ini_set('display_errors',1);
error_reporting(0);
session_start();
?>

<!-- Loader -->
        <div id="preloader"><div id="status"><div class="spinner"></div></div></div>

        <!-- Begin page -->
        <div id="layout-wrapper">

            <header id="page-topbar">
    <div class="d-flex">
        <div class="navbar-brand-box text-center">
            <a href="main.php" class="logo logo-light">
                <span class="logo-sm">
                    <img src="assets/images/otras/logo.png" alt="" height="32">
                </span>
                <span class="logo-lg">
                    <img src="assets/images/otras/logo.png" alt="" height="50">
                </span>
            </a>
            <a href="main.php" class="logo logo-dark">
                <span class="logo-sm">
                    <img src="assets/images/escudo.png" alt="" height="22">
                </span>
                <span class="logo-lg">
                    <img src="assets/images/escudo.png" alt="" height="32">
                </span>
            </a>
        </div>

        <div class="navbar-header">    
            <button type="button" class="button-menu-mobile waves-effect" id="vertical-menu-btn">
                <i class="mdi mdi-menu"></i>
            </button> 
            <div class="d-flex ms-auto">
                <!-- Search input -->
                <div class="search-wrap" id="search-wrap">
                    <div class="search-bar">
                        <input class="search-input form-control" placeholder="Search">
                        <a href="#" class="close-search toggle-search" data-target="#search-wrap">
                            <i class="mdi mdi-close-circle"></i>
                        </a>
                    </div>
                </div>

                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="rounded-circle header-profile-user me-2" src="assets/images/users/avatar-1.jpg" alt="Header Avatar"> 
                        <span class="d-none d-md-inline-block ms-1"><?php echo $_SESSION['nombreUsuario'] ?><i class="mdi mdi-chevron-down"></i> </span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->
                       
                        <a class="dropdown-item text-danger" href="index.php"><i class="dripicons-power-off font-size-16 align-middle me-1 text-danger"></i> Logout</a>
                    </div>
                </div>

                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">
                        <i class="mdi mdi-spin mdi-cog"></i>
                    </button>
                </div>

            </div>
        </div>    
    </div>    
</header>

            <!-- ========== Left Sidebar Start ========== -->
            <div class="vertical-menu">

                <div data-simplebar class="h-100">

                    <!--- Sidemenu -->
                    <div id="sidebar-menu">
                        <!-- Left Menu Start -->
                        <ul class="metismenu list-unstyled" id="side-menu">

                            <li class="menu-title">Control de Ventas</li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="dripicons-card"></i>
                                    <span>Ventas</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="lista-reservas.php">Lista de ventas</a></li>
                                    <li><a href="reportes.php">Reporte de ventas</a></li>
                                </ul>
                            </li>

                            <li class="menu-title">Administración de productos</li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="dripicons-shopping-bag"></i>
                                    <span>Productos</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="crear-producto.php">Crear Productos</a></li>
                                    <li><a href="lista-productos.php">Lista de Productos</a></li>
                                </ul>
                            </li>

                            <li class="menu-title">Administración de los Blogs</li>

                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="dripicons-blog"></i>
                                    <span>Blogs</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="false">
                                    <li><a href="crear-blog.php">Crear Blog</a></li>
                                    <li><a href="lista-blogs.php">Lista de Blogs</a></li>
                                </ul>
                            </li>

                        </ul>
                    </div>
                    <!-- Sidebar -->
                </div>
            </div>
            <!-- Left Sidebar End -->

