<div class="header">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-3 col-md-3 col-sm-12 logo_section">
                <div class="logo">
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo">
                    </a>
                </div>
            </div>

            <div class="col-lg-9 col-md-9 col-sm-12">
                <nav class="navigation navbar navbar-expand-md navbar-dark">

                    <button class="navbar-toggler" type="button"
                        data-toggle="collapse"
                        data-target="#navbarsExample04">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarsExample04">

                        <ul class="navbar-nav mx-auto">

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/') }}">Home</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('about_us') }}">About</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('our_rooms') }}">
                                    Our Rooms
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('hotel_gallary') }}">
                                    Gallery
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('contact_us') }}">
                                    Contact Us
                                </a>
                            </li>

                        </ul>

                        @if (Route::has('login'))
                            @auth

                                <div class="ml-3">
                                    <x-app-layout />
                                </div>

                            @else

                                <a class="btn btn-success mr-2"
                                    href="{{ route('login') }}">
                                    Login
                                </a>

                                @if (Route::has('register'))
                                    <a class="btn btn-primary"
                                        href="{{ route('register') }}">
                                        Register
                                    </a>
                                @endif

                            @endauth
                        @endif

                    </div>

                </nav>
            </div>

        </div>
    </div>
</div>