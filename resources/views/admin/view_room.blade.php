<!DOCTYPE html>
<html>

<head>
    @include('admin.css')
</head>

<body>
    @include('admin.header')

    @include('admin.sidebar')
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="container-fluid">


                    <div class="mb-4">
                        <h2 class="text-white d-inline">All Rooms</h2>

                        <a href="{{ url('create_room') }}" class="btn btn-success" style="float:right;">
                            + Add Room
                        </a>
                    </div>

                    <div style="clear:both;"></div>


                    {{-- delete message --}}
                    @if (session('success'))
                        <div id="success-alert" class="alert alert-success">
                            {{ session('success') }}
                        </div>

                        <script>
                            setTimeout(function() {
                                let alertBox = document.getElementById('success-alert');
                                if (alertBox) {
                                    alertBox.style.display = 'none';
                                }
                            }, 5000);
                        </script>
                    @endif
                    {{-- delete message end here --}}

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Room Title</th>
                                    <th>Image</th>
                                    <th>Description</th>
                                    <th>Price</th>
                                    <th>Wifi</th>
                                    <th>Room Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($rooms as $room)
                                    <tr>
                                        <td>{{ $room->id }}</td>
                                        <td>{{ $room->room_title }}</td>

                                        <td>
                                            @if ($room->image)
                                                <img src="{{ asset('uploads/rooms/' . $room->image) }}" width="100"
                                                    height="80" style="object-fit:cover;border-radius:5px;">
                                            @else
                                                No Image
                                            @endif
                                        </td>

                                        <td>{{ $room->description }}</td>
                                        <td>₹{{ $room->price }}</td>
                                        <td>{{ $room->wifi }}</td>
                                        <td>{{ $room->room_type }}</td>

                                        <td>
                                            <a href="{{ url('edit_room', $room->id) }}" class="btn btn-primary btn-sm">
                                                Edit
                                            </a>

                                            <a href="{{ url('delete_room', $room->id) }}" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this room?')">
                                                Delete
                                            </a>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            No Rooms Found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>

    @include('admin.footer')
</body>

</html>
