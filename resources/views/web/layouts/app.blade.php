<!doctype html>
<html class="no-js" lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'Gratitud MS')</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('web/assets/img/logo/favicon1.png') }}">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('web/assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/swiper-bundle.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/font-awesome-pro.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/flaticon_shofy.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/spacing.css') }}">
    <link rel="stylesheet" href="{{ asset('web/assets/css/main.css') }}">

    @yield('styles')
</head>

<body>
    <!-- back to top start -->
    <div class="back-to-top-wrapper">
        <button id="back_to_top" type="button" class="back-to-top-btn">
            <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
    <!-- back to top end -->

    @include('web.partials.header')

    <main>
        @yield('content')
    </main>

    @include('web.partials.footer')

    <!-- JS here -->
    <script src="{{ asset('web/assets/js/vendor/jquery.js') }}"></script>
    <script src="{{ asset('web/assets/js/vendor/waypoints.js') }}"></script>
    <script src="{{ asset('web/assets/js/bootstrap-bundle.js') }}"></script>
    <script src="{{ asset('web/assets/js/meanmenu.js') }}"></script>
    <script src="{{ asset('web/assets/js/swiper-bundle.js') }}"></script>
    <script src="{{ asset('web/assets/js/slick.js') }}"></script>
    <script src="{{ asset('web/assets/js/range-slider.js') }}"></script>
    <script src="{{ asset('web/assets/js/magnific-popup.js') }}"></script>
    <script src="{{ asset('web/assets/js/nice-select.js') }}"></script>
    <script src="{{ asset('web/assets/js/purecounter.js') }}"></script>
    <script src="{{ asset('web/assets/js/countdown.js') }}"></script>
    <script src="{{ asset('web/assets/js/wow.js') }}"></script>
    <script src="{{ asset('web/assets/js/isotope-pkgd.js') }}"></script>
    <script src="{{ asset('web/assets/js/imagesloaded-pkgd.js') }}"></script>
    <script src="{{ asset('web/assets/js/ajax-form.js') }}"></script>
    <script src="{{ asset('web/assets/js/main.js') }}"></script>

    <script>
        function actualizaListaCarrito() {
            const url = "{{ url('/lista-carrito') }}";
            fetch(url)
                .then(r => r.text())
                .then(html => {
                    // En tu HTML original cargas dentro de .cartmini__wrapper
                    document.querySelector('.cartmini__wrapper').innerHTML = html;
                });
        }

        function guardarCorreo(){
            const url = "{{ route('suscripcion_guardar') }}";
            const correo = document.getElementById('emailSus').value;

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ correo })
            })
            .then(r => r.json())
            .then(response => {
                if (response === 'ok') {
                    document.getElementById('emailSus').value = '';
                    document.getElementById('mensaje2').style.display = 'block';
                    setTimeout(() => { document.getElementById('mensaje2').style.display = 'none'; }, 4000);
                } else {
                    alert(response);
                }
            });
        }
    </script>

    @yield('scripts')
</body>
</html>