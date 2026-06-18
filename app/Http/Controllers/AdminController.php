<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Contact;
use App\Models\Gallary;
use App\Models\Room;
use App\Models\User;
use App\Notifications\SendEmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class AdminController extends Controller
{
    public function index()
    {
        if (Auth::id()) {
            $usertype = Auth::user()->usertype;

            if ($usertype == 'user') {
                $room = Room::all();
                $gallary = Gallary::all();

                return view('home.index', compact('room', 'gallary'));
            } elseif ($usertype == 'admin') {
                $room = Room::count();
                $booking = Booking::count();
                $user = User::count();
                $contact = Contact::count();

                return view('admin.index', compact(
                    'room',
                    'booking',
                    'user',
                    'contact'
                ));
            } else {
                return redirect()->back();
            }
        }

        return redirect('/login');
    }

     public function home()
     {
         $room = Room::all();
         $gallary = Gallary::all();

         return view('home.index', compact('room', 'gallary'));
     }

      public function create_room()
      {
          return view('admin.create_room');
      }

     public function add_room(Request $request)
     {
         $data = new Room();

         $data->room_title = $request->room_title;
         $data->description = $request->description;
         $data->price = $request->price;
         $data->wifi = $request->wifi;
         $data->room_type = $request->room_type;

         if ($request->hasFile('image')) {
             $image = $request->file('image');

             $imageName = time().'.'.$image->getClientOriginalExtension();

             $image->move(public_path('uploads/rooms'), $imageName);

             $data->image = $imageName; // <-- yahan $data
         }

         $data->save();

         return redirect('/view_room')->with('success', 'Room Added Successfully');
     }

public function view_room()
{
    $rooms = Room::all();

    return view('admin.view_room', compact('rooms'));
}

// delete room
public function delete_room($id)
{
    $room = Room::find($id);

    if ($room) {
        // Image delete
        if ($room->image && file_exists(public_path('uploads/rooms/'.$room->image))) {
            unlink(public_path('uploads/rooms/'.$room->image));
        }

        $room->delete();
    }

    return redirect()->back()->with('success', 'Room Deleted Successfully');
}

public function edit_room($id)
{
    $room = Room::find($id);

    return view('admin.edit_room', compact('room'));
}

public function update_room(Request $request, $id)
{
    $room = Room::find($id);

    $room->room_title = $request->room_title;
    $room->description = $request->description;
    $room->price = $request->price;
    $room->wifi = $request->wifi;
    $room->room_type = $request->room_type;

    if ($request->hasFile('image')) {
        // Old image delete
        if ($room->image && file_exists(public_path('uploads/rooms/'.$room->image))) {
            unlink(public_path('uploads/rooms/'.$room->image));
        }

        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();

        $image->move(public_path('uploads/rooms'), $imageName);

        $room->image = $imageName;
    }

    $room->save();

    return redirect('/view_room')->with('success', 'Room Updated Successfully');
}

// bookings
public function bookings()
{
    $bookings = Booking::latest()->paginate(10);

    return view('admin.booking', compact('bookings'));
}

// delete

public function deleteBooking($id)
{
    $booking = Booking::findOrFail($id);

    $booking->delete();

    return redirect()->back()
        ->with('success', 'Booking deleted successfully');
}

public function approve_booking($id)
{
    $booking = Booking::find($id);

    if ($booking) {
        $booking->status = 'Approved';
        $booking->save();

        return back()->with('success', 'Booking Approved Successfully');
    }

    return back()->with('error', 'Booking Not Found');
}

public function reject_booking($id)
{
    $booking = Booking::find($id);

    if ($booking) {
        $booking->status = 'Rejected';
        $booking->save();

        return back()->with('error', 'Booking Rejected Successfully');
    }

    return back()->with('error', 'Booking Not Found');
}

public function upload_gallary(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $image = $request->image;

    $imagename = time().'.'.$image->getClientOriginalExtension();

    $image->move(public_path('gallery'), $imagename);

    $gallary = new Gallary();

    $gallary->image = $imagename;

    $gallary->save();

    return back()->with('success', 'Image Uploaded Successfully');
}

public function view_gallary()
{
    $gallary = Gallary::all();

    return view('admin.gallary', compact('gallary'));
}

public function delete_gallary($id)
{
    $gallary = Gallary::find($id);

    if ($gallary) {
        $image_path = public_path('gallery/'.$gallary->image);

        if (file_exists($image_path)) {
            unlink($image_path);
        }

        $gallary->delete();

        return back()->with('success', 'Image Deleted Successfully');
    }

    return back()->with('error', 'Image Not Found');
}

// all message
public function all_message()
{
    $messages = Contact::all();

    return view('admin.all_message', compact('messages'));
}

// send mail
public function send_mail($id)
{
    $data = Contact::find($id);

    return view('admin.send_mail', compact('data'));
}

public function mail($id)
{
    $data = Contact::find($id);

    if (! $data) {
        return redirect()->back()->with('error', 'Contact not found');
    }

    $details = [
        'email' => $data->email,
        'subject' => $data->subject,
        'message' => $data->message,
    ];

    Notification::send($data, new SendEmailNotification($details));

    return redirect()->back()->with('success', 'Mail sent successfully');
}
}
