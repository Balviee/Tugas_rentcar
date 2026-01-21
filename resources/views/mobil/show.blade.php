<!DOCTYPE html>
<html lang="en">

<head>
    <title>{{ $mobil->merk ?? 'Detail Mobil' }} — Rent Car</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700;900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('frontend/fonts/icomoon/style.css') }}" />

    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap-datepicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.carousel.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/owl.theme.default.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/fonts/flaticon/font/flaticon.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/aos.css') }}" />

    <!-- MAIN CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
    @livewireStyles
</head>

<body>
    <div class="site-wrap" id="home-section">
        <div class="site-mobile-menu site-navbar-target">
            <div class="site-mobile-menu-header">
                <div class="site-mobile-menu-close mt-3">
                    <span class="icon-close2 js-menu-toggle"></span>
                </div>
            </div>
            <div class="site-mobile-menu-body"></div>
        </div>

        <header class="site-navbar site-navbar-target" role="banner">
            <div class="container">
                <div class="row align-items-center position-relative">
                    <div class="col-3">
                        <div class="site-logo">
                            <a href="{{ route('home') }}"><strong>Car Rental</strong></a>
                        </div>
                    </div>

                    <div class="col-9 text-right">
                        <span class="d-inline-block d-lg-none"><a href="#"
                                class="site-menu-toggle js-menu-toggle py-5"><span
                                    class="icon-menu h3 text-black"></span></a></span>

                        <nav class="site-navigation text-right ml-auto d-none d-lg-block" role="navigation">
                            <ul class="site-menu main-menu js-clone-nav ml-auto">
                                <li>
                                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                                </li>
                                <li><a href="{{ route('home') }}" class="nav-link">Daftar Mobil</a></li>
                                <div class="btn-group">
                                    <button type="button" class="btn dropdown-toggle arrow-btn" data-toggle="dropdown"
                                        data-display="static" aria-expanded="false">
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-lg-right">
                                        <li></li><a href="{{ route('login') }}" class="nav-link">Login</a></li>
                                        <li><a href="{{ route('login.keluar') }}" class="nav-link">Log Out</a></li>
                                    </div>
                                </div>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>

        <div class="site-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-7">
                        <div class="card mb-3">
                            <div class="row g-0">
                                <div class="col-md-5">
                                    <img src="{{ $mobil->foto ? asset('storage/mobil/' . $mobil->foto) : asset('frontend/images/car_5.jpg') }}"
                                        alt="{{ $mobil->merk }}" class="img-fluid rounded-start" />
                                </div>
                                <div class="col-md-7">
                                    <div class="card-body">
                                        <h3 class="card-title"><strong>{{ $mobil->merk }}</strong></h3>

                                        <p class="card-text"><strong>Harga:</strong> Rp
                                            {{ number_format($mobil->harga ?? 0, 0, ',', '.') }} / day</p>
                                        <p class="card-text"><strong>Kapasitas:</strong> {{ $mobil->kapasitas }}</p>
                                        <p class="card-text"><strong>Jenis:</strong> {{ ucfirst($mobil->jenis) }}</p>
                                        <p class="card-text"><strong>No. Polisi:</strong> {{ $mobil->nopolisi }}</p>

                                        <p class="mt-3">
                                            <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <!-- Inline sewa form powered by Livewire -->
                        <livewire:sewa-form :mobil_id="$mobil->id" :harga="$mobil->harga" inline />
                    </div>
                </div>
            </div>
        </div>

        <footer class="site-footer">
            <div class="container">
                <div class="row pt-2 mt-2 text-center">
                    <div class="col-md-12">
                        <div class="border-top pt-1">
                            <p>
                                Copyright &copy;
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                All rights reserved | This template is made with
                                <i class="icon-heart text-danger" aria-hidden="true"></i> by
                                <a href="https://colorlib.com" target="_blank">Colorlib</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <script src="{{ asset('frontend/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('frontend/js/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.animateNumber.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.fancybox.min.js') }}"></script>
    <script src="{{ asset('frontend/js/jquery.easing.1.3.js') }}"></script>
    <script src="{{ asset('frontend/js/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('frontend/js/aos.js') }}"></script>

    @livewireScripts

    <script src="{{ asset('frontend/js/main.js') }}"></script>
</body>

</html>
