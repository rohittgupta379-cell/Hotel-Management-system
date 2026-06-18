<!DOCTYPE html>
<html>

<head>
    <base href="/">
    @include('admin.css')
</head>

<body>

    @include('admin.header')
    @include('admin.sidebar')

    <div class="page-content">
        <div class="page-header">
            <div class="container-fluid">

                <div class="card">
                    <center>
                        <div class="card-header">

                            <h3 style="font-size:30px; font-weight:bold;">
                                Mail send to {{ $data->name }}
                            </h3>
                        </div>
                    </center>

                    <div class="card-body">

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif


                        <form action="{{ url('mail',$data->id) }}" method="POST">

                            @csrf

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" placeholder="Enter Email"
                                    required>
                            </div>


                            <div class="form-group">
                                <label>Subject</label>
                                <input type="text" name="subject" class="form-control" placeholder="Enter Subject"
                                    required>
                            </div>


                            <div class="form-group">
                                <label>Message</label>
                                <textarea name="message" class="form-control" rows="5" required></textarea>
                            </div>


                            <button type="submit" class="btn btn-primary">
                                Send Mail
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
