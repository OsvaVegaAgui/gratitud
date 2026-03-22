@extends('web.layouts.app')

@section('title', 'GratitudMS | Detalle Blog')

@section('content')

@php
    $titulo = $blog->titulo ?? '';
    $des = $blog->larga ?? '';
    $fecha = $blog->fecha ?? '';
    $autor = $blog->autor ?? '';
    $ruta = $blog->ruta ?? '';
    $urlCompartir = request()->fullUrl();
@endphp

<!-- blog details area start -->
<section class="tp-postbox-details-area pb-120 pt-95">
   <div class="container">
      <div class="row">
         <div class="col-xl-9">
            <div class="tp-postbox-details-top">
               <h3 class="tp-postbox-details-title">{{ $titulo }}</h3>
               <div class="tp-postbox-details-meta mb-50">
                  <span data-meta="author">
                     <svg width="15" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.4104 8C9.33922 8 10.9028 6.433 10.9028 4.5C10.9028 2.567 9.33922 1 7.4104 1C5.48159 1 3.91797 2.567 3.91797 4.5C3.91797 6.433 5.48159 8 7.4104 8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13.4102 15.0001C13.4102 12.2911 10.721 10.1001 7.41016 10.1001C4.09933 10.1001 1.41016 12.2911 1.41016 15.0001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                     </svg>
                     Por <a href="#">{{ $autor }}</a>
                  </span>
                  <span>
                     <svg width="16" height="17" viewBox="0 0 16 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M15 8.5C15 12.364 11.864 15.5 8 15.5C4.136 15.5 1 12.364 1 8.5C1 4.636 4.136 1.5 8 1.5C11.864 1.5 15 4.636 15 8.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10.5972 10.7259L8.42721 9.43093C8.04921 9.20693 7.74121 8.66793 7.74121 8.22693V5.35693" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                     </svg>
                     {{ $fecha }}
                  </span>
               </div>
            </div>
         </div>
         <div class="col-xl-12">
            <div class="tp-postbox-details-thumb">
               <img src="{{ asset('admin/' . $ruta) }}" alt="">
            </div>
         </div>
      </div>

      <div class="row">
         <div class="col-xl-2 col-lg-2 col-md-2">
            <div class="tp-postbox-details-share-2">
               <span>Compartir</span>
               <ul>
                  <li><a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($urlCompartir) }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>
                  <li><a href="https://twitter.com/intent/tweet?url={{ urlencode($urlCompartir) }}" target="_blank"><i class="fa-brands fa-twitter"></i></a></li>
               </ul>
            </div>
         </div>

         <div class="col-xl-8 col-lg-8 col-md-10">
            <div class="tp-postbox-details-main-wrapper tp-postbox-style2">
               <div class="tp-postbox-details-content">

                  {!! $des !!}

                  <div class="tp-postbox-details-navigation d-none d-md-flex justify-content-between align-items-center">

                     @if($anterior)
                        <div class="tp-postbox-details-navigation-item d-flex align-items-center">
                           <div class="tp-postbox-details-navigation-icon mr-15">
                              <span>
                                 <a href="{{ route('blogs', ['accion' => 'detalle', 'id' => $anterior->idBlog]) }}">
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M0.999965 7.04891L15.939 7.04891" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                       <path d="M7.02588 1.04883L1.00048 7.04833L7.02588 13.0488" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                 </a>
                              </span>
                           </div>
                           <div class="tp-postbox-details-navigation-content">
                              <span>Blog Anterior</span>
                              <h3 class="tp-postbox-details-navigation-title">
                                 <a href="{{ route('blogs', ['accion' => 'detalle', 'id' => $anterior->idBlog]) }}">{{ $anterior->titulo }}</a>
                              </h3>
                           </div>
                        </div>
                     @else
                        <div></div>
                     @endif

                     @if($siguiente)
                        <div class="tp-postbox-details-navigation-item d-flex align-items-center text-end">
                           <div class="tp-postbox-details-navigation-content">
                              <span>Blog Siguiente</span>
                              <h3 class="tp-postbox-details-navigation-title">
                                 <a href="{{ route('blogs', ['accion' => 'detalle', 'id' => $siguiente->idBlog]) }}">{{ $siguiente->titulo }}</a>
                              </h3>
                           </div>
                           <div class="tp-postbox-details-navigation-icon ml-15">
                              <span>
                                 <a href="{{ route('blogs', ['accion' => 'detalle', 'id' => $siguiente->idBlog]) }}">
                                    <svg width="17" height="14" viewBox="0 0 17 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                       <path d="M15.939 7.00008L1 7.00008" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                       <path d="M9.91211 1L15.9375 6.9995L9.91211 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                 </a>
                              </span>
                           </div>
                        </div>
                     @endif

                  </div>

                  <div class="tp-postbox-details-author d-sm-flex align-items-start" data-bg-color="#F4F7F9">
                     <div class="tp-postbox-details-author-thumb">
                        <a href="#">
                           <img src="{{ asset('web/assets/img/users/user.jpg') }}" alt="">
                        </a>
                     </div>
                     <div class="tp-postbox-details-author-content">
                        <span>Escrito por:</span>
                        <h5 class="tp-postbox-details-author-title">
                           <a href="#">{{ $autor }}</a>
                        </h5>
                        <p>By defining and following internal and external processes, your team will have clarity on resources to attract and retain customers for your business.</p>

                        <div class="tp-postbox-details-author-social">
                           <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                           <a href="#"><i class="fa-brands fa-twitter"></i></a>
                           <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                           <a href="#"><i class="fa-brands fa-vimeo-v"></i></a>
                        </div>
                     </div>
                  </div>

               </div>
            </div>
         </div>
      </div>
   </div>
</section>
<!-- blog details area end -->

@endsection