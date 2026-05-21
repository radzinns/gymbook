<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $bookings = $user->bookings()
        ->with('gymClass.category')
        ->orderByDesc('created_at')
        ->paginate(10);

    return view('bookings.index', compact('bookings'));
}

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
        ]);

        $gymClass = GymClass::findOrFail($request->class_id);

        $alreadyBooked = Booking::where('user_id', Auth::id())
            ->where('class_id', $gymClass->id)
            ->where('status', 'confirmed')
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', __('messages.already_booked'));
        }

        if (!$gymClass->hasAvailableSpots()) {
            return back()->with('error', __('messages.class_full'));
        }

        Booking::create([
            'user_id'  => Auth::id(),
            'class_id' => $gymClass->id,
            'status'   => 'confirmed',
        ]);

        return redirect()->route('bookings.index')
                         ->with('success', __('messages.booking_confirmed'));
    }

    public function destroy(Booking $booking)
    {
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('bookings.index')
                         ->with('success', __('messages.booking_cancelled'));
    }
}