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
                <div class="card">
                    <div class="card-header">
                        <h4>Add Room</h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ url('add_room') }}" method="POST" enctype="multipart/form-data">
                            @csrf


                            @if (session('success'))
                                <div id="success-alert" class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <script>
                                setTimeout(function() {
                                    let alert = document.getElementById('success-alert');
                                    if (alert) {
                                        alert.style.transition = "opacity 0.5s";
                                        alert.style.opacity = "0";

                                        setTimeout(() => {
                                            alert.remove();
                                        }, 500);
                                    }
                                }, 5000);
                            </script>

                            <div class="mb-3">
                                <label class="form-label">Room Title</label>
                                <input type="text" name="room_title" class="form-control"
                                    placeholder="Enter Room Title">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Room Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" rows="5" class="form-control" placeholder="Enter Room Description"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="text" name="price" class="form-control"
                                    placeholder="Enter Room Price">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">WiFi</label>
                                <select name="wifi" class="form-control">
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Room Type</label>
                                <select name="room_type" class="form-control">
                                    <option value="">Select Room Type</option>
                                    <option value="Single">Single</option>
                                    <option value="Double">Double</option>
                                    <option value="Deluxe">Deluxe</option>
                                    <option value="Suite">Suite</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Save Room
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>


    @include('admin.footer')
</body>


</html>
