<!DOCTYPE html>
<html lang="en">

<head>

    <base href="/public">

    <title>{{ $room->room_title }}</title>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    @include('home.css')


    <style>
        body {
            background: #f5f6fa;
        }


        .room-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            background: white;
        }


        .room-image {
            width: 100%;
            height: 550px;
            object-fit: cover;
        }


        .room-title {
            font-size: 35px;
            font-weight: 700;
        }


        .price {
            font-size: 30px;
            color: #198754;
            font-weight: bold;
        }


        .detail-box {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 17px;
        }


        .description-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            line-height: 1.8;
            font-size: 16px;
        }



        .booking-card {

            border: none;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 120px;
            background: white;

        }


        .booking-title {

            text-align: center;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;

        }


        .form-control {

            height: 50px;
            border-radius: 10px;

        }


        .book-btn {

            height: 50px;
            border-radius: 10px;
            font-size: 18px;
            font-weight: bold;

        }



        @media(max-width:991px) {

            .booking-card {

                position: static;
                margin-top: 25px;

            }


            .room-image {

                height: 350px;

            }

        }
    </style>


</head>



<body class="main-layout">



    <!-- Loader -->

    <div class="loader_bg">

        <div class="loader">

            <img src="images/loading.gif" alt="Loading">

        </div>

    </div>



    <!-- Header -->

    <header>

        @include('home.header')

    </header>





    <div class="container-fluid px-5 py-5">


        <div class="row g-4">



            <!-- LEFT ROOM DETAILS -->

            <div class="col-lg-8">


                <div class="card room-card">


                    @if (!empty($room->image))
                        <img src="{{ asset('uploads/rooms/' . $room->image) }}" class="room-image">
                    @endif



                    <div class="card-body p-5">


                        <h1 class="room-title">
                            {{ $room->room_title }}
                        </h1>



                        <div class="price mt-3 mb-4">

                            ₹{{ $room->price }} / Night

                        </div>




                        <div class="row">


                            <div class="col-md-6">

                                <div class="detail-box">

                                    <strong>📶 Wifi</strong>

                                    <br>

                                    {{ $room->wifi ?? 'Available' }}

                                </div>

                            </div>



                            <div class="col-md-6">

                                <div class="detail-box">

                                    <strong>🏨 Room Type</strong>

                                    <br>

                                    {{ $room->room_type }}

                                </div>

                            </div>


                        </div>




                        <h4 class="mt-4 mb-3">
                            Room Description
                        </h4>


                        <div class="description-box">

                            {{ $room->description }}

                        </div>



                    </div>


                </div>


            </div>






            <!-- RIGHT BOOKING FORM -->


            <div class="col-lg-4">



                <div class="booking-card">





                    <h3 class="booking-title">

                        Book This Room

                    </h3>


                    @if (session('error'))
                        <div id="error-alert" class="alert alert-danger">
                            {{ session('error') }}
                        </div>

                        <script>
                            setTimeout(function() {

                                let alertBox = document.getElementById('error-alert');

                                if (alertBox) {
                                    alertBox.style.transition = "0.5s";
                                    alertBox.style.opacity = "0";

                                    setTimeout(() => {
                                        alertBox.remove();
                                    }, 500);
                                }

                            }, 5000); // 5 seconds
                        </script>
                    @endif




                    <form action="{{ url('add_booking', $room->id) }}" method="POST">

                        @csrf
                        @if (session('success'))
                            <div id="success-alert" class="alert alert-success">
                                {{ session('success') }}
                            </div>

                            <script>
                                setTimeout(function() {

                                    let alertBox = document.getElementById('success-alert');

                                    if (alertBox) {
                                        alertBox.style.transition = "0.10s";
                                        alertBox.style.opacity = "0";

                                        setTimeout(() => {
                                            alertBox.remove();
                                        }, 500);
                                    }

                                }, 5000); // 5 seconds
                            </script>
                        @endif




                        <div class="mb-3">
                            <label>Check In Date</label>
                            <input type="date" id="start_date" name="start_date" class="form-control" required>
                        </div>




                        <div class="mb-3">
                            <label>Check Out Date</label>

                            <input type="date" id="end_date" name="end_date" class="form-control" required>

                            @error('end_date')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>




                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input type="email" name="email"
                                value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                                class="form-control" placeholder="Enter your email" required>

                        </div>




                        <div class="mb-3">
                            <label>Your Name</label>

                            <input type="text" name="name"
                                value="{{ auth()->check() ? auth()->user()->name : old('name') }}" class="form-control"
                                placeholder="Enter your name" required>
                        </div>




                        <div class="mb-3">

                            <label>
                                Phone Number
                            </label>


                            <input type="tel" name="phone" class="form-control"
                                placeholder="Enter 10 digit phone number" maxlength="10"
                                oninput="this.value=this.value.replace(/[^0-9]/g,'')" required>


                        </div>





                        <button class="btn btn-success w-100 book-btn">

                            Confirm Booking

                        </button>



                    </form>


                </div>


            </div>



        </div>


    </div>





    @include('home.footer')



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>



</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        let today = new Date().toISOString().split('T')[0];

        let startDate = document.getElementById('start_date');
        let endDate = document.getElementById('end_date');

        startDate.min = today;
        endDate.min = today;

        startDate.addEventListener('change', function() {
            endDate.min = this.value;

            if (endDate.value < this.value) {
                endDate.value = '';
            }
        });

    });
</script>

</html>
