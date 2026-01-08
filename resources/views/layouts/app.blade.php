<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos (FontAwesome) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css')}}">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark header-bg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#" ><i class="fas fa-calendar-check me-2"></i>Eventos Infotec</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('eventos')}}" >Eventos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active"  href="{{route('ponentes')}}" >Ponentes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" i href="{{route('asistentes')}}">Asistentes</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('contenido')
</body>
</html>