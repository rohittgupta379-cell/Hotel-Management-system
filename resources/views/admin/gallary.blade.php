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

                <center>

                    <h1 style="font-size: 40px; font-weight: bold; color:white;">
                        Gallary
                    </h1>
                    <div class="row">

                        @foreach ($gallary as $item)
                            <div class="col-md-4 mb-3">

                                <img src="{{ asset('gallery/' . $item->image) }}" alt="Gallery Image" width="200"
                                    height="150">

                                <br><br>

                                <a class="btn btn-warning" href="{{ url('delete_gallary/' . $item->id) }}">
                                    Delete Image
                                </a>

                            </div>
                        @endforeach

                    </div>

                    <div class="card">
                        <div class="card-body">

                            @if (session('success'))
                                <div id="success-alert" class="alert alert-success">
                                    {{ session('success') }}
                                </div>

                                <script>
                                    setTimeout(function() {
                                        document.getElementById('success-alert').style.display = 'none';
                                    }, 5000);
                                </script>
                            @endif


                            <form action="{{ url('upload_gallary') }}" method="POST" enctype="multipart/form-data">

                                @csrf


                                <div class="mb-3">
                                    <label>Upload Image</label>

                                    <input type="file" name="image" class="form-control" required>
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    Add Image
                                </button>

                            </form>

                        </div>
                    </div>

                </center>

            </div>
        </div>
    </div>

    @include('admin.footer')

</body>

</html>
