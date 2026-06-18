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
                        <h3 class="text-white">
                            All Bookings
                        </h3>
                    </div>


                    <div class="card-body">


                        @if (session('success'))
                            <div class="alert alert-success" id="success-alert">
                                {{ session('success') }}
                            </div>


                            <script>
                                setTimeout(function() {
                                    document.getElementById('success-alert').style.display = 'none';
                                }, 5000);
                            </script>
                        @endif

                        @if (session('error'))
                            <div id="error-alert" class="alert alert-danger">
                                {{ session('error') }}
                            </div>

                            <script>
                                setTimeout(function() {
                                    document.getElementById('error-alert').style.display = 'none';
                                }, 5000);
                            </script>
                        @endif



                        <table class="table table-bordered table-striped text-center">


                            <thead>

                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Room ID</th>

                                    <th>Room Title</th>
                                    <th>Price</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                    <th>Delete</th>
                                    <th>Status Update</th>
                                </tr>

                            </thead>



                            <tbody>


                                @forelse($bookings as $booking)
                                    <tr>

                                        <td>
                                            {{ $booking->id }}
                                        </td>


                                        <td>
                                            {{ $booking->name }}
                                        </td>


                                        <td>
                                            {{ $booking->email }}
                                        </td>


                                        <td>
                                            {{ $booking->phone }}
                                        </td>


                                        <td>
                                            {{ $booking->room_id }}
                                        </td>







                                        <td>
                                            {{ $booking->room->room_title ?? 'N/A' }}
                                        </td>



                                        <td>
                                            ₹ {{ $booking->room->price ?? '0' }}
                                        </td>



                                        <td>
                                            {{ $booking->start_date }}
                                        </td>



                                        <td>
                                            {{ $booking->end_date }}
                                        </td>



                                        <td>


                                            @if ($booking->status == 'Approved')
                                                <span class="badge bg-success text-white">
                                                    {{ $booking->status }}
                                                </span>
                                            @elseif($booking->status == 'Pending')
                                                <span class="badge bg-warning text-dark">
                                                    {{ $booking->status }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger text-white">
                                                    {{ $booking->status }}
                                                </span>
                                            @endif


                                        </td>

                                        <td>
                                            <form action="{{ url('delete_booking/' . $booking->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this booking?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>

                                            </form>
                                        </td>

                                        <td>
                                            <a href="{{ url('approve_booking/' . $booking->id) }}"
                                                class="btn btn-success btn-sm my-2">
                                                Approve
                                            </a>

                                            <a href="{{ url('reject_booking/' . $booking->id) }}"
                                                class="btn btn-warning btn-sm ">
                                                Rejected
                                            </a>
                                        </td>



                                    </tr>


                                @empty


                                    <tr>

                                        <td colspan="11">
                                            No Bookings Found
                                        </td>

                                    </tr>
                                @endforelse


                            </tbody>


                        </table>




                        <!-- Pagination -->

                        <div class="d-flex justify-content-center mt-4">

                            {{ $bookings->links() }}

                        </div>



                    </div>

                </div>


            </div>

        </div>

    </div>



    @include('admin.footer')


</body>

</html>
