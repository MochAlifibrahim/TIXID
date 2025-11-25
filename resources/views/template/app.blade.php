<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tix.id</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <!-- Container wrapper -->
        <div class="container">
            <!-- Navbar brand -->
            <a class="navbar-brand me-2" href="">
                <img src="data:image/jpeg;base64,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"
                    alt="MDB Logo" loading="lazy" style="margin-top: -1px; height: 3rem" />
            </a>

            <!-- Toggle button -->
            <button data-mdb-collapse-init class="navbar-toggler" type="button" data-mdb-target="#navbarButtonsExample"
                aria-controls="navbarButtonsExample" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Collapsible wrapper -->
            <div class="collapse navbar-collapse" id="navbarButtonsExample">
                <!-- Left links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if (Auth::check() && Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a href="" class="nav-link">Dasboard</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#"
                                id="navbarDropdownMenuLink" role="button" aria-expanded="false">
                                Data Master
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li>
                                    <a class="dropdown-item" href="{{route('admin.cinemas.index')}}">Bioskop</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{route('admin.movies.index')}}">Film</a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{route('admin.users.istaf')}}">Petugas</a>
                                </li>
                            </ul>
                        </li>
                    @elseif (Auth::check() && Auth::user()->role == 'staff')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('staff.schedule.index') }}">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('staff.promo.index')}}">Promo</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cinemas.list')}}">Bioskop</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{route('tickets.index')}}">Tiket</a>
                        </li>
                    @endif
                </ul>
                <!-- Left links -->

                <div class="d-flex align-items-center">
                    @if (Auth::check())
                        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                    @else
                        <a class="btn px-3 me-2" data-mdb-ripple-init href="{{ route('auth.login') }}" role="button">
                            Login
                        </a>
                        <a class="btn text-white bg-primary px-3 me-2" data-mdb-ripple-init
                            href="{{ route('auth.signup') }}" role="button">Sign Up
                        </a>
                    @endif
                </div>
            </div>
            <!-- Collapsible wrapper -->
        </div>
        <!-- Container wrapper -->
    </nav>
    <!-- Navbar -->

    @yield('content')

    {{-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
        integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous">
    </script> --}}
    <!-- MDB -->
    
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.2.0/mdb.umd.min.js"
></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 
@stack('script')
</body>

</html>
