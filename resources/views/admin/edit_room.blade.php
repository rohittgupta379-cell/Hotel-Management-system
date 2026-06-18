<!DOCTYPE html>
<html>

<head>

    <base href="/public">
    @include('admin.css')
</head>

<body>
    @include('admin.header')

    @include('admin.sidebar')
    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h4>Edit Room</h4>
                    </div>

                    <div class="card-body">
                        
                        <form action="{{ url('edit_room', $room->id) }}" method="POST" enctype="multipart/form-data">

                            @csrf

                          

                            <div class="mb-3">
                                <label>Room Title</label>
                                <input type="text" name="room_title" class="form-control"
                                    value="{{ $room->room_title }}">
                            </div>

                            <div class="mb-3">
                                <label>Current Image</label><br>
                                @if ($room->image)
                                    <img src="{{ asset('uploads/rooms/' . $room->image) }}" width="150" height="100"
                                        style="object-fit:cover;">
                                @endif
                            </div>

                            <div class="mb-3">
                                <label>New Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4">{{ $room->description }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>Price</label>
                                <input type="text" name="price" class="form-control" value="{{ $room->price }}">
                            </div>

                            <div class="mb-3">
                                <label>Wifi</label>
                                <select name="wifi" class="form-control">
                                    <option value="yes" {{ $room->wifi == 'yes' ? 'selected' : '' }}>Yes</option>
                                    <option value="no" {{ $room->wifi == 'no' ? 'selected' : '' }}>No</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Room Type</label>
                                <select name="room_type" class="form-control">
                                    <option value="Single" {{ $room->room_type == 'Single' ? 'selected' : '' }}>Single
                                    </option>
                                    <option value="Double" {{ $room->room_type == 'Double' ? 'selected' : '' }}>Double
                                    </option>
                                    <option value="Deluxe" {{ $room->room_type == 'Deluxe' ? 'selected' : '' }}>Deluxe
                                    </option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-success">
                                Update Room
                            </button>

                            <a href="{{ url('view_room') }}" class="btn btn-secondary">
                                Back
                            </a>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>


    @include('admin.footer')
</body>


</html>
