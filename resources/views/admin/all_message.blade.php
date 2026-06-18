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
                <table class="table table-bordered">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Message</th>
                        <th>Send Email</th>
                    </tr>

                    @foreach ($messages as $message)
                        <tr>
                            <td>{{ $message->name }}</td>
                            <td>{{ $message->email }}</td>
                            <td>{{ $message->phone }}</td>
                            <td>{{ $message->message }}</td>
                            <td>
                                <a class="btn btn-success" href="{{ url('send_mail',$message->id) }}">Send Mail</a>
                            </td>
                        </tr>
                    @endforeach

                </table>

            </div>
        </div>
    </div>
    @include('admin.footer')
</body>

</html>
