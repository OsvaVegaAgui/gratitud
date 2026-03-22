<!-- offcanvas area start -->
<div class="offcanvas__area offcanvas__style-brown">
    <div class="offcanvas__wrapper">
        <div class="offcanvas__close">
            <button class="offcanvas__close-btn offcanvas-close-btn">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 1L1 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M1 1L11 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        <div class="offcanvas__content">
            <div class="offcanvas__top mb-70 d-flex justify-content-between align-items-center">
                <div class="offcanvas__logo logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('web/assets/img/logo/logo_movil.png') }}" alt="logo">
                    </a>
                </div>
            </div>

            <div class="tp-main-menu-mobile fix mb-40"></div>

            <div class="offcanvas__btn">
                <a href="{{ url('contactenos') }}" class="tp-btn-2 tp-btn-border-2">Contáctanos</a>
            </div>
        </div>
    </div>
</div>
<div class="body-overlay"></div>
<!-- offcanvas area end -->

<!-- cart mini area start -->
<div class="cartmini__area cartmini__style-brown tp-header-sticky has-dark-logo">
    <div class="cartmini__wrapper d-flex justify-content-between flex-column">
        @include('web.partials.cartmini')
    </div>
</div>
<!-- cart mini area end -->

<!-- header area start -->
<header>
    <div class="tp-header-area tp-header-style-primary tp-header-height">

        <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky">
            <div class="container">
                <div class="tp-mega-menu-wrapper p-relative">
                    <div class="row align-items-center">

                        <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
                            <div class="logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('web/assets/img/logo/logo.png') }}" width="150px" alt="logo">
                                </a>
                            </div>
                        </div>

                        <div class="col-xl-5 d-none d-xl-block">
                            <div class="main-menu menu-style-2">
                                <nav class="tp-main-menu-content">
                                  <ul>
                                     <li><a href="{{ url('/') }}">Inicio</a></li>
                                     <li><a href="{{ route('productos', ['accion' => 'lista']) }}">Productos</a></li>
                                     <li><a href="{{ route('gratitudms') }}">Gratitud MS</a></li>
                                     <li><a href="{{ route('blogs', ['accion' => 'lista']) }}">Blogs</a></li>
                                     <li><a href="{{ route('contactenos') }}">Contactenos</a></li>
                                   </ul>
                                </nav>
                            </div>
                        </div>

                        <div class="col-xl-5 col-lg-7 col-md-7 col-sm-8 col-6">
                            <div class="tp-header-bottom-right d-flex align-items-center justify-content-end pl-30">
                                <div class="tp-header-action d-flex align-items-center ml-30">

                                    <div class="tp-header-action-item">
                                        <button type="button"
                                                class="tp-header-action-btn cartmini-open-btn"
                                                title="Carrito de Compras"
                                                onclick="actualizaListaCarrito()">

                                            <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6.48626 20.5H14.8341C17.9004 20.5 20.2528 19.3924 19.5847 14.9348L18.8066 8.89359C18.3947 6.66934 16.976 5.81808 15.7311 5.81808H5.55262C4.28946 5.81808 2.95308 6.73341 2.4771 8.89359L1.69907 14.9348C1.13157 18.889 3.4199 20.5 6.48626 20.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M6.34902 5.5984C6.34902 3.21232 8.28331 1.27803 10.6694 1.27803V1.27803C11.8184 1.27316 12.922 1.72619 13.7362 2.53695C14.5504 3.3477 15.0081 4.44939 15.0081 5.5984V5.5984" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M7.70365 10.1018H7.74942" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M13.5343 10.1018H13.5801" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>

                                            <span class="tp-header-action-badge" id="num_cart">{{ $numCart ?? 0 }}</span>
                                        </button>
                                    </div>

                                    <div class="tp-header-action-item d-lg-none">
                                        <button type="button" class="tp-offcanvas-open-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="16" viewBox="0 0 30 16">
                                                <rect x="10" width="20" height="2" fill="currentColor"/>
                                                <rect x="5" y="7" width="25" height="2" fill="currentColor"/>
                                                <rect x="10" y="14" width="20" height="2" fill="currentColor"/>
                                            </svg>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- header area end -->