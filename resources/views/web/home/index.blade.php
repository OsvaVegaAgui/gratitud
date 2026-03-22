@extends('web.layouts.app')

@section('title', 'GratitudMS | Inicio')

@section('styles')
<style>
   .slide-chat {
      transition: opacity 1s ease-in-out;
   }

   .fade5 {
      opacity: 0.5;
   }

   .slide-chat:first-child {
      opacity: 1;
   }

   .slider-container-chat {
      position: relative;
      width: 100%;
      overflow: hidden;
   }

   .slider-chat {
      display: flex;
      width: 300%;
   }

   .slide-chat {
      flex: 0 0 33.33%;
      box-sizing: border-box;
   }

   .slide-chat img {
      width: 100%;
      height: 100%;
      object-fit: cover;
   }
</style>
@endsection

@section('content')

<!-- slider area start -->
<section class="tp-slider-area p-relative z-index-1 fix">
   <div class="slider-container-chat">
      <div class="slider-chat">
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/1.jpg') }}" alt="Imagen 1"></div>
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/2.jpg') }}" alt="Imagen 2"></div>
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/3.jpg') }}" alt="Imagen 3"></div>
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/4.jpg') }}" alt="Imagen 4"></div>
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/5.jpg') }}" alt="Imagen 5"></div>
         <div class="slide-chat"><img src="{{ asset('web/assets/img/slider/6.jpg') }}" alt="Imagen 6"></div>
      </div>
   </div>
</section>
<!-- slider area end -->

<!-- feature area start -->
<section class="tp-feature-area tp-feature-border-3 tp-feature-style-2 pb-40 pt-45">
   <div class="container">
      <div class="row">
         <div class="col-xl-12">
            <div class="tp-feature-inner-2 d-flex flex-wrap align-items-center justify-content-between">
               <div class="tp-feature-item-2 d-flex align-items-start mb-40">
                  <div class="tp-feature-icon-2 mr-10">
                     <img src="{{ asset('web/assets/img/slider/meditacion_icon.png') }}" />
                  </div>
                  <div class="tp-feature-content-2">
                     <h3 style="margin-top: 20px;" class="tp-feature-title-2">Conectá con tu ser.</h3>
                  </div>
               </div>

               <div class="tp-feature-item-2 d-flex align-items-start mb-40">
                  <div class="tp-feature-icon-2 mr-10">
                     <img src="{{ asset('web/assets/img/slider/gratitud_icon.png') }}" />
                  </div>
                  <div class="tp-feature-content-2">
                     <h3 style="margin-top: 20px;" class="tp-feature-title-2">Agradecé todo en tu vida.</h3>
                  </div>
               </div>

               <div class="tp-feature-item-2 d-flex align-items-start mb-40">
                  <div class="tp-feature-icon-2 mr-10">
                     <img src="{{ asset('web/assets/img/slider/books_icon.png') }}" />
                  </div>
                  <div class="tp-feature-content-2">
                     <h3 style="margin-top: 20px;" class="tp-feature-title-2">Organizá tu proyectos y metas.</h3>
                  </div>
               </div>

            </div>
         </div>
      </div>
   </div>
</section>
<!-- feature area end -->

<!-- product area start -->
<section class="tp-product-area pt-115 pb-80">
   <div class="container">
      <div class="row align-items-end">
         <div class="col-xl-6 col-lg-6">
            <div class="tp-section-title-wrapper-4 mb-40 text-center text-lg-start">
               <span class="tp-section-title-pre-4">Nuestro Trabajo</span>
               <h3 class="tp-section-title-4">Descubre nuestros productos</h3>
            </div>
         </div>
      </div>

      <div class="row">
         @if(!empty($productosHome))
            @foreach($productosHome as $row)
               @php
                  $precio = ($row->precio - ($row->precio * ($row->descuento / 100)));
                  $token = hash_hmac('sha1', $row->id, config('app.key'));
                  $linkDetalleProducto = route('productos', ['accion' => 'detalle', 'id' => $row->id]) . '?token=' . $token;
               @endphp

               <div class="col-xl-3 col-lg-4 col-sm-6">
                  <div class="tp-product-item-4 p-relative mb-40">
                     <div class="tp-product-thumb-4 w-img fix">
                        <a href="{{ $linkDetalleProducto }}">
                           <img src="{{ asset('admin/' . $row->ruta) }}" alt="">
                        </a>

                        <div class="tp-product-action-3 tp-product-action-4 has-shadow tp-product-action-blackStyle tp-product-action-brownStyle">
                           <div class="tp-product-action-item-3 d-flex flex-column">

                              @if($row->inventario > 0)
                                 <button type="button" class="tp-product-action-btn-3 tp-product-add-cart-btn"
                                         onclick="agregarProducto({{ $row->id }}, '{{ $token }}')">
                                    <i class="fa fa-shopping-cart"></i>
                                    <span class="tp-product-tooltip">Agregar al carrito</span>
                                 </button>
                              @else
                                 <button type="button" class="tp-product-action-btn-3 tp-product-add-cart-btn">
                                    <span class="tp-product-tooltip">Producto Agotado</span>
                                 </button>
                              @endif

                              <a href="{{ $linkDetalleProducto }}">
                                 <button type="button" class="tp-product-action-btn-3 tp-product-quick-view-btn">
                                    <i class="fa fa-eye"></i>
                                    <span class="tp-product-tooltip">Ver producto</span>
                                 </button>
                              </a>

                           </div>
                        </div>
                     </div>

                     <div class="tp-product-content-4">
                        <h3 class="tp-product-title-4">
                           <a href="{{ $linkDetalleProducto }}">{{ $row->nombre }}</a>
                        </h3>

                        <div class="tp-product-info-4">
                           <p>{{ $row->des }}</p>
                        </div>

                        <div class="tp-product-price-inner-4">
                           <div class="tp-product-price-wrapper-4">
                              @if((int)$row->descuento === 0)
                                 <span class="tp-product-price-4">₡{{ number_format($precio, 2, '.', ',') }}</span>
                              @else
                                 <span class="tp-product-price-4 new-price">₡{{ number_format($precio, 2, '.', ',') }}</span>
                                 <span class="tp-product-price-4 old-price">₡{{ number_format($row->precio, 2, '.', ',') }}</span>
                              @endif
                           </div>

                           <div class="tp-product-price-add-to-cart">
                              @if($row->inventario > 0)
                                 <button class="tp-product-add-to-cart-4" onclick="agregarProducto({{ $row->id }}, '{{ $token }}')">
                                    Agregar al carrito
                                 </button>
                              @else
                                 <button class="tp-product-add-to-cart-4">
                                    Producto Agotado
                                 </button>
                              @endif
                           </div>
                        </div>

                     </div>
                  </div>
               </div>
            @endforeach
         @endif
      </div>
   </div>
</section>
<!-- product area end -->

<!-- category/blog area start -->
<section class="tp-category-area pt-40 pb-40 tp-category-plr-85" data-bg-color="#EAE4DE">
   <div class="container-fluid">
      <div class="row">
         <div class="col-xl-12">
            <div class="tp-section-title-wrapper-4 mb-60 text-center">
               <span class="tp-section-title-pre-4">Experiencias de Vida</span>
               <h3 class="tp-section-title-4">Disfruta de nuestros blogs.</h3>
            </div>
         </div>
      </div>

      <div class="row">
         @if(!empty($blogs))
            @foreach($blogs as $row)
               @php
                  $linkDetalleBlog = route('blogs', ['accion' => 'detalle', 'id' => $row->idBlog]);
               @endphp

               <div class="col-lg-4 col-md-6">
                  <div class="tp-blog-grid-item p-relative mb-30">
                     <div class="tp-blog-grid-thumb w-img fix mb-30">
                        <a href="{{ $linkDetalleBlog }}">
                           <img src="{{ asset('admin/' . $row->ruta) }}" alt="">
                        </a>
                     </div>
                     <div class="tp-blog-grid-content">
                        <div class="tp-blog-grid-meta">
                           <span>{{ $row->fecha }}</span>
                        </div>
                        <h3 class="tp-blog-grid-title">
                           <a href="{{ $linkDetalleBlog }}">{{ $row->titulo }}</a>
                        </h3>
                        <p>{{ $row->desc_corta }}</p>

                        <div class="tp-blog-grid-btn">
                           <a href="{{ $linkDetalleBlog }}" class="tp-link-btn-3">
                              Leer más
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            @endforeach
         @endif
      </div>
   </div>
</section>
<!-- category/blog area end -->

<!-- about area start -->
<section class="tp-about-area pt-125 pb-180">
   <div class="container">
      <div class="row">
         <div class="col-xl-5 col-lg-6">
            <div class="tp-about-thumb-wrapper p-relative mr-35">
               <div class="tp-about-thumb m-img">
                  <img src="{{ asset('web/assets/img/home/m3.jpg') }}" alt="">
               </div>
               <div class="tp-about-thumb-2">
                  <img src="{{ asset('web/assets/img/home/m1.jpg') }}" alt="">
               </div>
            </div>
         </div>
         <div class="col-xl-7 col-lg-6">
            <div class="tp-about-wrapper pl-80 pt-75 pr-60">
               <div class="tp-section-title-wrapper-4 mb-50">
                  <span class="tp-section-title-pre-4">Un propósito</span>
                  <h3 class="tp-section-title-4 fz-50">Gratitud MS nace con un propósito claro</h3>
               </div>
               <div class="tp-about-content pl-120">
                  <p>Mi propósito es ayudar a las personas a encontrar un equilibrio en sus vidas a través de la gratitud.</p>
                  <p>La gratitud es una poderosa herramienta que nos permite transformar nuestras vidas de manera positiva. Al enfocarnos en las cosas por las que estamos agradecidos, podemos crear un equilibrio interno que nos brinda una mayor paz, alegría y satisfacción.</p>
                  <p>Aprecia cada día como una oportunidad para crecer y aprender, y descubre cómo la gratitud puede ser la clave para alcanzar la armonía en todas las áreas de tu vida</p>

                  <div class="tp-about-btn">
                     <a href="{{ route('gratitudms') }}" class="tp-btn">
                        Conóceme más
                        <svg width="17" height="15" viewBox="0 0 17 15" fill="none" xmlns="http://www.w3.org/2000/svg">
                           <path d="M16 7.49976L1 7.49976" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                           <path d="M9.9502 1.47541L16.0002 7.49941L9.9502 13.5244" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                     </a>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- about area end -->

<!-- testimonial area start -->
<section class="tp-testimonial-area grey-bg-7 pt-130 pb-135" data-bg-color="#EAE4DE">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-xl-12">
            <div class="tp-testimonial-slider p-relative z-index-1">
               <div class="tp-testimonial-shape">
                  <span class="tp-testimonial-shape-gradient"></span>
               </div>
               <h3 class="tp-testimonial-section-title text-center">Nuestros Clientes Viven la Gratitud</h3>

               <div class="row justify-content-center">
                  <div class="col-xl-8 col-lg-8 col-md-10">
                     <div class="tp-testimonial-slider-active swiper-container">
                        <div class="swiper-wrapper">

                           @if(!empty($comentarios))
                              @foreach($comentarios as $row)
                                 <div class="tp-testimonial-item text-center mb-20 swiper-slide">
                                    <div class="tp-testimonial-rating">
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                    </div>
                                    <div class="tp-testimonial-content">
                                       <p>“{{ $row->comentario }}”</p>
                                    </div>
                                    <div class="tp-testimonial-user-wrapper d-flex align-items-center justify-content-center">
                                       <div class="tp-testimonial-user d-flex align-items-center">
                                          <div class="tp-testimonial-avater mr-10">
                                             <img src="{{ asset('web/assets/img/users/user-2.jpg') }}" alt="">
                                          </div>
                                          <div class="tp-testimonial-user-info tp-testimonial-user-translate">
                                             <h3 class="tp-testimonial-user-title">{{ $row->autor }}</h3>
                                             <span class="tp-testimonial-designation">Clienta</span>
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              @endforeach
                           @endif

                        </div>
                     </div>
                  </div>
               </div>

               <div class="tp-testimonial-arrow d-none d-md-block">
    
    <!-- Flecha izquierda -->
    <button class="tp-testimonial-slider-button-prev">
        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.061 6.99959L16 6.99959" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M7.08618 1L1.06079 6.9995L7.08618 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <!-- Flecha derecha -->
    <button class="tp-testimonial-slider-button-next">
        <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M15.939 6.99959L1 6.99959" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9.91382 1L15.9392 6.9995L9.91382 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

</div>

               <div class="tp-testimonial-slider-dot tp-swiper-dot text-center mt-30 tp-swiper-dot-style-darkRed d-md-none"></div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- testimonial area end -->

@endsection

@section('scripts')
<script>
   let slideIndex = 0;
   showSlides();

   function showSlides() {
      const slides = document.getElementsByClassName("slide-chat");
      for (let i = 0; i < slides.length; i++) {
         slides[i].style.display = "none";
      }
      slideIndex++;
      if (slideIndex > slides.length) { slideIndex = 1; }
      slides[slideIndex - 1].style.display = "block";

      slides[slideIndex - 1].classList.add('fade5');
      setTimeout(() => {
         slides[slideIndex - 1].classList.remove('fade5');
      }, 50);

      setTimeout(showSlides, 5000);
   }

   function agregarProducto(id, token) {
      const url = "{{ route('carrito_agregar') }}";
      const formData = new FormData();
      formData.append('id', id);
      formData.append('token', token);

      fetch(url, {
         method: 'POST',
         body: formData,
         headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
         }
      })
      .then(r => r.json())
      .then(data => {
         if (data.ok) {
            document.getElementById('num_cart').innerHTML = data.numero;
            if (typeof actualizaListaCarrito === 'function') {
               actualizaListaCarrito();
            }
         }
      });
   }
</script>
@endsection