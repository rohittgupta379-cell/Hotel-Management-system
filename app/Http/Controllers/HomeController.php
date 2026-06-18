<?php

namespace App\Http\Controllers;

use App\Models\Booking;

use App\Models\Gallary;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contact;

class HomeController extends Controller
{
    public function room_details($id)
    {
        $room = Room::find($id);

        return view('home.room_details', compact('room'));
    }

    //  booking
    public function add_booking(Request $request, $id)
    {
        if (! Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please login first to book a room.');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Check Out Date must be after Check In Date. Same date is not allowed.',
            'start_date.after_or_equal' => 'Past dates are not allowed.',
        ]);

        $booking = new Booking();

        $booking->room_id = $id;
        $booking->name = $request->name;
        $booking->email = $request->email;
        $booking->phone = $request->phone;

        $startdate = $request->start_date;
        $enddate = $request->end_date;
        $isBooked = Booking::where('room_id', $id)
        ->where('start_date', '<=', $enddate)
        ->where('end_date', '>=', $startdate)
        ->exists();

        if ($isBooked) {
            return redirect()->back()
                ->with('error', 'Room is already booked for selected dates.');
        }

         $booking->start_date = $request->start_date;
        $booking->end_date = $request->end_date;

        $booking->save();

        return redirect()->back()->with('success', 'Room booked successfully!');
    }






    public function contact(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'message' => 'required',
    ]);

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Message Sent Successfully');
}

public function our_rooms()
{
    $room = Room::all();

    return view('home.our_rooms', compact('room'));
}


public function hotel_gallary()
{
    $gallary = Gallary::all();

    return view('home.hotel_gallary', compact('gallary'));
}
public function contact_us()
{
    

    return view('home.contact_us');
}

public function about_us()
{
    

    return view('home.about_us');
}


}
