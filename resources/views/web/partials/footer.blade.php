<!-- footer area start -->
<footer>
    <div class="tp-footer-area tp-footer-style-2 tp-footer-style-3 tp-footer-style-4" data-bg-color="#F5F5F5">
        <div class="tp-footer-top pt-95 pb-40">
            <div class="container">
                <div class="row">

                    <div class="col-xl-3 col-lg-3 col-md-4 col-sm-6">
                        <div class="tp-footer-widget footer-col-4-1 mb-50">
                            <div class="tp-footer-logo">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('web/assets/img/logo/logo_movil.png') }}" alt="logo">
                                </a>
                            </div>
                            <div class="tp-footer-widget-content">
                                <div class="tp-footer-talk mb-20">
                                    <span>Conctáctanos al:</span>
                                    <h4><i class="fa-brands fa-whatsapp"></i>
                                        <a href="https://wa.me/88060923" target="_blank"> 8806-0923</a>
                                    </h4>
                                </div>

                                <div class="tp-footer-contact">
                                    <div class="tp-footer-contact-item d-flex align-items-start">
                                        <div class="tp-footer-contact-icon">
                                            <span>
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M1 5C1 2.2 2.6 1 5 1H13C15.4 1 17 2.2 17 5V10.6C17 13.4 15.4 14.6 13 14.6H5" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M13 5.40039L10.496 7.40039C9.672 8.05639 8.32 8.05639 7.496 7.40039L5 5.40039" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M1 11.4004H5.8" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M1 8.19922H3.4" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </span>
                                        </div>
                                        <div class="tp-footer-contact-content">
                                            <p><a href="mailto:informacion@gratitudms.com">informacion@gratitudms.com</a></p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                        <div class="tp-footer-widget footer-col-4-2 mb-50">
                            <h4 class="tp-footer-widget-title">Menu</h4>
                            <div class="tp-footer-widget-content">
                                <ul>
                                    <li><a href="{{ url('/') }}">Inicio</a></li>
                                    <li><a href="{{ route('productos', ['accion' => 'lista']) }}">Productos</a></li>
                                    <li><a href="{{ route('gratitudms') }}">Gratitud MS</a></li>
                                    <li><a href="{{ route('blogs', ['accion' => 'lista']) }}">Blogs</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-3 col-lg-2 col-md-4 col-sm-5">
                        <div class="tp-footer-widget footer-col-4-3 mb-50">
                            <h4 class="tp-footer-widget-title">Infomación</h4>
                            <div class="tp-footer-widget-content">
                                <ul>
                                    <li><a href="#">Políticas de Privacidad</a></li>
                                    <li><a href="#">Terminos & Condiciones</a></li>
                                    <li><a href="{{ url('contactenos') }}">Contactenos</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-7">
                        <div class="tp-footer-widget footer-col-4-4 mb-50">
                            <h4 class="tp-footer-widget-title">Suscripciones.</h4>
                            <div class="tp-footer-widget-content">
                                <div class="tp-footer-subscribe">
                                    <p>Nuestra conversación apenas comienza.</p>

                                    <div class="tp-footer-subscribe-form mb-30">
                                        <div class="tp-footer-subscribe-input">
                                            <input type="email" id="emailSus" placeholder="Ingrese su correo">
                                            <button type="button" onclick="guardarCorreo()">Suscríbete</button>
                                            <br/><br/>
                                            <div style="display:none" class="alert alert-warning" role="alert" id="mensaje2">Suscrito</div>
                                        </div>
                                    </div>

                                    <div class="tp-footer-social-4 tp-footer-social">
                                        <h4 class="tp-footer-social-title-4">Siguenos en nuestra redes:</h4>
                                        <a href="https://www.facebook.com/gratitudms/" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
                                        <a href="https://www.instagram.com/gratitud_ms/" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                                        <a href="https://www.tiktok.com/@gratitudms?lang=es" target="_blank"><i class="fa-brands fa-tiktok"></i></a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="tp-footer-bottom">
            <div class="container">
                <div class="tp-footer-bottom-wrapper">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="tp-footer-copyright">
                                <p>© {{ date('Y') }} Todos los Derechos Reservados  |  Gratitud MS</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="tp-footer-payment text-md-end">
                                <p>
                                    <img src="{{ asset('web/assets/img/footer/footer-pay-2.png') }}" alt="">
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</footer>
<!-- footer area end -->