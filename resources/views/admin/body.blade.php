<div class="page-content">

    <div class="page-header">
        <div class="container-fluid">
            <h2 class="h5 no-margin-bottom">
                Dashboard
            </h2>
        </div>
    </div>


    <section class="no-padding-top">
        <div class="container-fluid">

            <div class="row g-4">


                <!-- Rooms -->
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-card room-card">

                        <div class="icon-box">
                            <i class="fa fa-bed"></i>
                        </div>

                        <div>
                            <h6>Total Rooms</h6>
                            <h2>{{ $room ?? 0 }}</h2>
                            <p>Available Rooms</p>
                        </div>

                    </div>
                </div>



                <!-- Booking -->
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-card booking-card">

                        <div class="icon-box">
                            <i class="fa fa-calendar-check-o"></i>
                        </div>

                        <div>
                            <h6>Total Bookings</h6>
                            <h2>{{ $booking ?? 0 }}</h2>
                            <p>Room Reservations</p>
                        </div>

                    </div>
                </div>



                <!-- Users -->
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-card user-card">

                        <div class="icon-box">
                            <i class="fa fa-users"></i>
                        </div>

                        <div>
                            <h6>Total Users</h6>
                            <h2>{{ $user ?? 0 }}</h2>
                            <p>Registered Users</p>
                        </div>

                    </div>
                </div>




                <!-- Messages -->
                <div class="col-md-3 col-sm-6">
                    <div class="dashboard-card message-card">

                        <div class="icon-box">
                            <i class="fa fa-envelope"></i>
                        </div>

                        <div>
                            <h6>Messages</h6>
                            <h2>{{ $contact ?? 0 }}</h2>
                            <p>Customer Messages</p>
                        </div>

                    </div>
                </div>



            </div>

        </div>
    </section>

</div>



<style>

.dashboard-card{

    background:white;
    border-radius:15px;
    padding:25px;
    display:flex;
    align-items:center;
    gap:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
    height:140px;

}


.dashboard-card:hover{

    transform:translateY(-8px);
    box-shadow:0 10px 30px rgba(0,0,0,.15);

}



.dashboard-card h6{

    color:#777;
    font-size:14px;
    margin-bottom:8px;

}


.dashboard-card h2{

    font-size:35px;
    margin:0;
    font-weight:700;

}


.dashboard-card p{

    margin:5px 0 0;
    color:#999;
    font-size:13px;

}



.icon-box{

    width:65px;
    height:65px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:28px;
    color:white;

}



.room-card .icon-box{

    background:#3498db;

}


.booking-card .icon-box{

    background:#2ecc71;

}


.user-card .icon-box{

    background:#f39c12;

}


.message-card .icon-box{

    background:#e74c3c;

}


</style>