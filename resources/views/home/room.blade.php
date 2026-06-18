<div class="our_room">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="titlepage">
                    <h2>Our Room</h2>
                    <p>Available Hotel Rooms</p>
                </div>
            </div>
        </div>

        <div class="row">

            @foreach ($room as $rooms)
                <div class="col-md-4 col-sm-6 mb-4">
                    <div id="serv_hover" class="room">

                        <div class="room_img">
                            <figure>
                                <img src="{{ asset('uploads/rooms/' . $rooms->image) }}" alt="{{ $rooms->room_title }}"
                                    style="height:250px;width:100%;object-fit:cover;">
                            </figure>
                        </div>

                        <div class="bed_room">
                            <h3>{{ $rooms->room_title }}</h3>

                            <p>{{ \Illuminate\Support\Str::limit($rooms->description, 80) }}</p>
                            <a href="{{ url('room_details', $rooms->id) }}" class="btn btn-primary mt-2">
                                Room Details
                            </a>



                        </div>

                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
