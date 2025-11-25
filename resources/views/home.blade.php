@extends('template.app')
@section('content')
    @if (Session::get('succes'))
        <div class="alert alert-success w-100">{{ Session::get('succes') }} <b>Selamat Datang {{ Auth::user()->name }}</b>
        </div>
    @endif
    @if (Session::get('logout'))
        <div class="alert alert-warning w-100">{{ Session::get('logout') }}</div>
    @endif
    <div class="dropdown">
        <button class="btn btn-light dropdown-toggle d-flex align-items-center w-100" type="button" data-bs-toggle="dropdown"
            aria-expanded="false"><i class="fas fa-location-dot me-2"></i>
            Bogor
        </button>
        <ul class="dropdown-menu w-100" aria-labelledby="dropdownMenuButton">
            <li><a class="dropdown-item" href="#">Bogor</a></li>
            <li><a class="dropdown-item" href="#">Jakarta</a></li>
            <li><a class="dropdown-item" href="#">Bandung</a></li>
        </ul>
    </div>
    <div id="carouselExampleCaptions" class="carousel slide" data-mdb-ride="carousel" data-mdb-carousel-init>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://asset.tix.id/microsite_v2/2e71513b-00b2-4c2f-ae86-e62abb3dd24e.webp" class="d-block w-100"
                    alt="Wild Landscape" />
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/d2b394a8-caae-4e0b-b455-7fdb2139ec29.webp" class="d-block w-100"
                    alt="Camera" />
            </div>
            <div class="carousel-item">
                <img src="https://asset.tix.id/microsite_v2/d4667343-7f16-4b9b-9e22-e16507bb8b81.webp" class="d-block w-100"
                    alt="Exotic Fruits" />
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-mdb-target="#carouselExampleCaptions"
            data-mdb-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-mdb-target="#carouselExampleCaptions"
            data-mdb-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container my-3">
        <div class="d-flex justify-content-between align-items-center w-100">
            <div class="mt-3">
                <h5>
                    <i class="fa-solid fa-clapperboard"> Sedang Tayang</i>
                </h5>
            </div>
            <div><a href="" class="btn btn-warning rounded-pill">Semua</a></div>
        </div>
        <div class="d-flex ny-3 gap-3">
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px 1 important"><small>Semua Film</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px 1 important"><small>XXI</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px 1 important"><small>CGV</small></a>
            <a href="" class="btn btn-outline-primary rounded-pill"
                style="padding: 5px 10px 1 important"><small>CINEPOLIS</small></a>
        </div>
    </div>
    <div class="d-flex justify-content-center gap-3 my-3">
        @foreach ($movies as $movie)
        <div class="card" style="width: 13rem;">
            <img src="{{asset('storage/'.$movie->poster) }}" class="card-img-top" alt=" 
            {{$movie->title }}" style="height: 300px; object-fit cover;"/>
            <div class="card-body" style="padding: 0 |important">
                <p class="card-text text-center bg-primary py-2"><a href="{{ route
                ('schedules.detail', $movie->id) }}" class="text-warning"><b>Beli Tiket</b></a></p>
            </div>
        </div>
            
        @endforeach
    </div>
    <footer class="bg-body-tertiary text-center text-lg-start">
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.05);">
            &copy; 2025 Copyright:
            <a class="text-body" href="#">Tix.id</a>
        </div>
    </footer>
@endsection
