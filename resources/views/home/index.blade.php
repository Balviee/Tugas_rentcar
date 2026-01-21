<!DOCTYPE html>
<html lang="en">

<head>
    <title>CarRental &mdash; Free Website Template by Colorlib</title>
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
                            <a href="index.html"><strong>Car Rental</strong></a>
                        </div>
                    </div>

                    <div class="col-9 text-right">
                        <span class="d-inline-block d-lg-none"><a href="#"
                                class="site-menu-toggle js-menu-toggle py-5"><span
                                    class="icon-menu h3 text-black"></span></a></span>

                        <nav class="site-navigation text-right ml-auto d-none d-lg-block" role="navigation">
                            <ul class="site-menu main-menu js-clone-nav ml-auto">
                                <li class="active">
                                    <a href="index.html" class="nav-link">Home</a>
                                </li>
                                <li><a href="listing.html" class="nav-link">Daftar Mobil</a></li>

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

        <div class="hero" style="background-image: url('frontend/images/hero_1_a.jpg')">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-lg-10">
                        <div class="row mb-5">
                            <div class="col-lg-7 intro">
                                <h1><strong>Sewa Mobil</strong> Dengan Satu Sentuhan.</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="site-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-7 text-center order-lg-2">
                        <div class="img-wrap-1 mb-5">
                            <img src="{{ asset('frontend/images/feature_01.png') }}" alt="Image"
                                class="img-fluid" />
                        </div>
                    </div>
                    <div class="col-lg-4 ml-auto order-lg-1">
                        <h3 class="mb-4 section-heading">
                            <strong>Kami berkomitmen untuk memberikan pelayanan terbaik</strong>
                        </h3>
                        <p class="mb-5">
                            Kami menyediakan layanan rental mobil yang aman, nyaman, dan terpercaya untuk memenuhi
                            kebutuhan perjalanan Anda. Dengan pilihan armada yang terawat, harga yang transparan, serta
                            proses pemesanan yang mudah, kami siap menjadi solusi terbaik untuk perjalanan pribadi,
                            bisnis, maupun liburan Anda. Kepuasan dan kenyamanan pelanggan adalah prioritas utama kami
                            dalam setiap layanan yang kami berikan.
                        </p>

                        <p><a href="#" class="btn btn-primary">Kontak Kami</a></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="site-section bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-lg-7">
                        <h2 class="section-heading"><strong>Daftar Mobil</strong></h2>
                        <p class="mb-5">
                            Pilih mobil terbaik sesuai kebutuhan Anda. Kami menyediakan berbagai pilihan mobil dengan
                            harga kompetitif dan layanan terbaik.
                    </div>
                </div>
                <div class="row">
                    @forelse($mobils as $mobil)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="listing d-block align-items-stretch">
                                <div class="listing-img h-100 mr-4">
                                    <img src="{{ $mobil->foto ? asset('storage/mobil/' . $mobil->foto) : asset('frontend/images/car_5.jpg') }}"
                                        alt="{{ $mobil->merk }}" class="img-fluid" />
                                </div>
                                <div class="listing-contents h-100">
                                    <h3>{{ $mobil->merk }}</h3>
                                    <div class="rent-price">
                                        <strong>Rp {{ number_format($mobil->harga ?? 0, 0, ',', '.') }}</strong><span
                                            class="mx-1">/</span>day
                                    </div>
                                    <div class="d-block d-md-flex mb-3 border-bottom pb-3">
                                        <div class="listing-feature pr-4">
                                            <span class="number">{{ $mobil->kapasitas }}</span>
                                        </div>
                                        <div class="listing-feature pr-4">
                                            <span class="caption">Jenis: {{ ucfirst($mobil->jenis) }}</span>
                                            <span class="caption">No. Polisi: {{ $mobil->nopolisi }}</span>
                                        </div>
                                        <div class="listing-feature pr-4">

                                        </div>
                                    </div>
                                    <div>
                                        <p>
                                            <a href="{{ route('mobil.show', $mobil->id) }}"
                                                class="btn btn-primary btn-sm">Rent Now</a>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p>Tidak ada data mobil tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <footer class="site-footer">
            <div class="container">
                <div class="row pt-0 mt-0 text-center">
                    <div class="col-md-12">
                        <div class="border-top pt-0">
                            <p>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                                Copyright &copy;
                                <script>
                                    document.write(new Date().getFullYear());
                                </script>
                                All rights reserved | This template is made with
                                <i class="icon-heart text-danger" aria-hidden="true"></i> by
                                <a href="https://colorlib.com" target="_blank">Colorlib</a>
                                <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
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

    <script src="{{ asset('frontend/js/main.js') }}"></script>
</body>

</html>
