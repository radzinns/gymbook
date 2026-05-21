<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\User;
use App\Models\Category;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'      => User::count(),
            'total_classes'    => GymClass::count(),
            'total_bookings'   => Booking::where('status', 'confirmed')->count(),
            'total_categories' => Category::count(),
        ];

        $upcomingClasses = GymClass::with('category')
            ->where('schedule_at', '>', now())
            ->orderBy('schedule_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'upcomingClasses'));
    }

    public function users()
    {
        $users = User::with('role')->orderBy('name')->paginate(15);
        return view('admin.users', compact('users'));
    }

    public function bookings()
    {
        $bookings = Booking::with('user', 'gymClass')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.bookings', compact('bookings'));
    }

    public function classes()
    {
        $classes = GymClass::with('category')
            ->orderBy('schedule_at')
            ->paginate(15);

        return view('admin.classes', compact('classes'));
    }
}
