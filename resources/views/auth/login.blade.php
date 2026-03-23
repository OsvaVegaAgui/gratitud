<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Login | Proyectos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Login del sistema" name="description">
    <meta content="Tu proyecto" name="author">

    <link rel="shortcut icon" href="{{ asset('admin/assets/images/favicon2.ico') }}">

    <link href="{{ asset('admin/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('admin/css/app.min.css') }}" rel="stylesheet" type="text/css">
</head>

<body>
    <div id="preloader">
        <div id="status">
            <div class="spinner"></div>
        </div>
    </div>

    <div class="accountbg"></div>
    <div class="account-pages mt-5 pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5 col-xl-4">
                    <div class="card">
                        <div class="card-body">

                            <div class="d-flex p-3">
                                <div>
                                    <a href="#" class="">
                                        <img src="{{ asset('admin/assets/images/escudo.png') }}" alt="" height="100" class="auth-logo logo-dark">
                                        <img src="{{ asset('admin/assets/images/escudo.png') }}" alt="" height="100" class="auth-logo logo-light">
                                    </a>
                                </div>
                                <div class="ms-auto text-end">
                                    <h4 class="font-size-18">¡Bienvenido!</h4>
                                    <p class="text-muted mb-0">Ingresa tus datos.</p>
                                </div>
                            </div>

                            <div class="p-3">
                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                @if (session('status'))
                                    <div class="alert alert-success">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label" for="email">Correo</label>
                                        <input
                                            type="email"
                                            class="form-control"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            placeholder="Ingresa tu correo"
                                            required
                                            autofocus
                                        >
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="password">Contraseña</label>
                                        <input
                                            type="password"
                                            class="form-control"
                                            id="password"
                                            name="password"
                                            placeholder="Ingresa tu contraseña"
                                            required
                                        >
                                    </div>

                                    <div class="row mt-4">
                                        <div align="center">
                                            <button class="btn btn-primary w-md waves-effect waves-light" type="submit">
                                                Iniciar sesión
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>

                    <div class="mt-5 text-center position-relative">
                        <p class="text-white-50">
                            © <script>document.write(new Date().getFullYear())</script> Foxia.
                            Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesbrand
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('admin/libs/metismenu/metisMenu.min.js') }}"></script>
    <script src="{{ asset('admin/libs/simplebar/simplebar.min.js') }}"></script>
    <script src="{{ asset('admin/libs/node-waves/waves.min.js') }}"></script>
    <script src="{{ asset('admin/js/app.js') }}"></script>
</body>
</html>