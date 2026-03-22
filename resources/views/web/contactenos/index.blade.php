@extends('web.layouts.app')

@section('title', 'GratitudMS | Contactenos')

@section('content')

<!-- breadcrumb area start -->
<section class="breadcrumb__area include-bg text-center pt-95 pb-50">
   <div class="container">
      <div class="row">
         <div class="col-xxl-12">
            <div class="breadcrumb__content p-relative z-index-1">
               <h3 class="breadcrumb__title">Mantente en contacto con nosotros</h3>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- breadcrumb area end -->

<!-- contact area start -->
<section class="tp-contact-area pb-100">
   <div class="container">
      <div class="tp-contact-inner">
         <div class="row">
            <div class="col-xl-9 col-lg-8">
               <div class="tp-contact-wrapper">
                  <h3 class="tp-contact-title">Envianos un mensaje</h3>

                  @if(session('success'))
                     <div class="alert alert-success mb-4">
                        {{ session('success') }}
                     </div>
                  @endif

                  <div class="tp-contact-form">
                     <form id="contact-form" action="{{ route('contactenos_enviar') }}" method="POST">
                        @csrf

                        <div class="tp-contact-input-wrapper">
                           <div class="tp-contact-input-box">
                              <div class="tp-contact-input">
                                 <input name="name" id="name" type="text" placeholder="Digita tu nombre" value="{{ old('name') }}">
                              </div>
                              <div class="tp-contact-input-title">
                                 <label for="name">Tu nombre</label>
                              </div>
                              @error('name')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror
                           </div>

                           <div class="tp-contact-input-box">
                              <div class="tp-contact-input">
                                 <input name="email" id="email" type="email" placeholder="Digita tu correo" value="{{ old('email') }}">
                              </div>
                              <div class="tp-contact-input-title">
                                 <label for="email">Tu correo</label>
                              </div>
                              @error('email')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror
                           </div>

                           <div class="tp-contact-input-box">
                              <div class="tp-contact-input">
                                 <input name="subject" id="subject" type="text" placeholder="Digita el asunto" value="{{ old('subject') }}">
                              </div>
                              <div class="tp-contact-input-title">
                                 <label for="subject">Asunto</label>
                              </div>
                              @error('subject')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror
                           </div>

                           <div class="tp-contact-input-box">
                              <div class="tp-contact-input">
                                 <textarea id="message" name="message" placeholder="Digita tu mensaje aquí...">{{ old('message') }}</textarea>
                              </div>
                              <div class="tp-contact-input-title">
                                 <label for="message">Tu mensaje</label>
                              </div>
                              @error('message')
                                 <small class="text-danger">{{ $message }}</small>
                              @enderror
                           </div>
                        </div>

                        <div class="tp-contact-btn">
                           <button type="submit">ENVIAR</button>
                        </div>
                     </form>

                     <p class="ajax-response"></p>
                  </div>
               </div>
            </div>

            <div class="col-xl-3 col-lg-4">
               <div class="tp-contact-info-wrapper">
                  <div class="tp-contact-info-item">
                     <div class="tp-contact-info-icon">
                        <span>
                           <img src="{{ asset('web/assets/img/contact/correo_icon.png') }}" alt="">
                        </span>
                     </div>
                     <div class="tp-contact-info-content">
                        <p data-info="mail"><a href="mailto:informacion@gratitudms.com">informacion@gratitudms.com</a></p>
                        <p data-info="phone"><i class="fa-brands fa-whatsapp"></i><a href="https://wa.me/88060923" target="_blank"> 8806-0923</a></p>
                     </div>
                  </div>

                  <div class="tp-contact-info-item">
                     <div class="tp-contact-info-icon">
                        <span>
                           <img src="{{ asset('web/assets/img/contact/horario_icon.png') }}" alt="">
                        </span>
                     </div>
                     <div class="tp-contact-info-content">
                        <h4 class="tp-contact-social-title">Horario de atención</h4>
                        <p>
                           Lunes a Viernes 9am a 7pm <br/>
                           Sábados de 9am a 7pm
                        </p>
                     </div>
                  </div>

                  <div class="tp-contact-info-item">
                     <div class="tp-contact-info-icon">
                        <span>
                           <img src="{{ asset('web/assets/img/contact/social_icon.png') }}" alt="">
                        </span>
                     </div>
                     <div class="tp-contact-info-content">
                        <div class="tp-contact-social-wrapper mt-5">
                           <h4 class="tp-contact-social-title">Búscanos en redes</h4>

                           <div class="tp-contact-social-icon">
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
   </div>
</section>
<!-- contact area end -->

<!-- map area start -->
<section class="tp-map-area pb-120">
   <div class="container">
      <div class="row">
         <div class="col-xl-12">
            <div class="tp-map-wrapper">
               <div class="tp-map-hotspot">
                  <span class="tp-hotspot tp-pulse-border">
                     <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="6" cy="6" r="6" fill="#821F40"/>
                     </svg>
                  </span>
               </div>
               <div class="tp-map-iframe">
                  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d251298.8613847867!2d-84.76880963906004!3d10.217579017950383!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8fa06aafed45c6a1%3A0x20129600d1791598!2sProvincia%20de%20Alajuela%2C%20San%20Ram%C3%B3n!5e0!3m2!1ses!2scr!4v1682522067933!5m2!1ses!2scr"></iframe>
               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- map area end -->

<!-- profile area start -->
<section class="profile__area pb-120">
   <h3 class="breadcrumb__title" align="center">Preguntas Frecuentes</h3><br/>
   <div class="container">
      <div class="profile__inner p-relative">
         <div class="profile__shape">
            <img class="profile__shape-1" src="{{ asset('web/assets/img/login/laptop.png') }}" alt="">
            <img class="profile__shape-2" src="{{ asset('web/assets/img/login/man.png') }}" alt="">
            <img class="profile__shape-3" src="{{ asset('web/assets/img/login/shape-1.png') }}" alt="">
            <img class="profile__shape-4" src="{{ asset('web/assets/img/login/shape-2.png') }}" alt="">
            <img class="profile__shape-5" src="{{ asset('web/assets/img/login/shape-3.png') }}" alt="">
            <img class="profile__shape-6" src="{{ asset('web/assets/img/login/shape-4.png') }}" alt="">
         </div>

         <div class="row">
            <div class="col-xl-6 col-lg-6">
               <div class="profile__tab mr-40">
                  <nav>
                     <div class="nav nav-tabs tp-tab-menu flex-column" id="profile-tab" role="tablist">
                        <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Cuáles métodos de pago brindan?</button>
                        <button class="nav-link" id="nav-information-tab" data-bs-toggle="tab" data-bs-target="#nav-information" type="button" role="tab" aria-controls="nav-information" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Los precios incluyen impuesto?</button>
                        <button class="nav-link" id="nav-address-tab" data-bs-toggle="tab" data-bs-target="#nav-address" type="button" role="tab" aria-controls="nav-address" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Cómo usar los cupones de descuento?</button>
                        <button class="nav-link" id="nav-order-tab" data-bs-toggle="tab" data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Tienen servicio de empacado de regalos o personalización?</button>
                        <button class="nav-link" id="nav-notification-tab" data-bs-toggle="tab" data-bs-target="#nav-notification" type="button" role="tab" aria-controls="nav-notification" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Cuentan con precios al por mayor?</button>
                        <button class="nav-link" id="nav-password-tab" data-bs-toggle="tab" data-bs-target="#nav-password" type="button" role="tab" aria-controls="nav-password" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Cuál es el costo de envío?</button>

                        <button class="nav-link" id="p1-tab" data-bs-toggle="tab" data-bs-target="#p1" type="button" role="tab" aria-controls="p1" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Cuál es el tiempo de entrega?</button>
                        <button class="nav-link" id="p2-tab" data-bs-toggle="tab" data-bs-target="#p2" type="button" role="tab" aria-controls="p2" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Se puede modificar o cancelar una orden?</button>
                        <button class="nav-link" id="p3-tab" data-bs-toggle="tab" data-bs-target="#p3" type="button" role="tab" aria-controls="p3" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Tienes problemas al realizar el pedido?</button>
                        <button class="nav-link" id="p4-tab" data-bs-toggle="tab" data-bs-target="#p4" type="button" role="tab" aria-controls="p4" aria-selected="false"><span><i class="fa-regular fa-block-question"></i></span>¿Recibiste un producto incorrecto?</button>
                        <span id="marker-vertical" class="tp-tab-line d-none d-sm-inline-block"></span>
                     </div>
                  </nav>
               </div>
            </div>

            <div class="col-xl-6 col-lg-6">
               <div class="profile__tab-content">
                  <div class="tab-content" id="profile-tabContent">

                     <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Cuáles métodos de pago brindan?</h3>
                              <p>
                                 <ul>
                                    <li>Aceptamos pagos con tarjeta de crédito o débito.</li>
                                    <li>Pagos por medio de SINPE MÓVIL al 8806-0923 (María Salazar Rojas)</li>
                                 </ul>
                              </p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="nav-information" role="tabpanel" aria-labelledby="nav-information-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Los precios incluyen impuesto?</h3>
                              <p>Sí, todos los precios incluyen los impuestos aplicables y se detallan en la descripción de cada producto.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="nav-address" role="tabpanel" aria-labelledby="nav-address-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Cómo usar los cupones de descuento?</h3>
                              <p>Al realizar tu pedido, verás una opción para ingresar un "código de descuento". Simplemente, introduce el código que hayas recibido dígito por dígito.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="nav-order" role="tabpanel" aria-labelledby="nav-order-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Tienen servicio de empacado de regalos o personalización?</h3>
                              <p>No ofrecemos servicios de empacado de regalos ni personalización. Nuestros productos se entregan tal como se describen en su empaque original.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="nav-notification" role="tabpanel" aria-labelledby="nav-notification-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Cuentan con precios al por mayor?</h3>
                              <p>Sí, ofrecemos descuentos a partir de la compra de 25 unidades. Para solicitar una cotización, contáctanos escribiendo a <a href="mailto:informacion@gratitudms.com">informacion@gratitudms.com</a></p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="nav-password" role="tabpanel" aria-labelledby="nav-password-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Cuál es el costo de envío?</h3>
                              <p>El costo de envío depende de la distancia</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="p1" role="tabpanel" aria-labelledby="p1-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Cuál es el tiempo de entrega?</h3>
                              <p>Las órdenes se entregan en un lapso de 3-5 días hábiles dentro de Costa Rica, por medio de Correos de CR o mensajería privada.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="p2" role="tabpanel" aria-labelledby="p2-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Se puede modificar o cancelar una orden?</h3>
                              <p>Una vez que se ha realizado la orden, NO es posible modificarla ni cancelarla. La garantía se aplica en casos específicos, como errores de calendario o impresión.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="p3" role="tabpanel" aria-labelledby="p3-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Tienes problemas al realizar el pedido?</h3>
                              <p>Si encuentras dificultades al hacer un pedido, te invitamos a comunicarse con nuestro servicio al cliente en nuestro WH 8806-0923, de lunes a viernes de 9am a 7pm y sábados de 9am a 2pm.</p>
                           </div>
                        </div>
                     </div>

                     <div class="tab-pane fade" id="p4" role="tabpanel" aria-labelledby="p4-tab">
                        <div class="profile__notification">
                           <div class="profile__notification-top mb-30">
                              <h3 class="profile__notification-title">¿Recibiste un producto incorrecto?</h3>
                              <p>Si recibes un producto incorrecto, por favor, comunica la situación a través de los medios de contacto mencionados en la sección de Atención al Cliente. Se tomarán medidas para resolver el problema y garantizar una entrega adecuada.</p>
                           </div>
                        </div>
                     </div>

                  </div>
               </div>
            </div>

         </div>
      </div>
   </div>
</section>
<!-- profile area end -->

@endsection