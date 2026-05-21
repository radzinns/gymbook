<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GymClass;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request)
    {
        $query = GymClass::with('category')->orderBy('schedule_at');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $classes    = $query->paginate(9);
        $categories = Category::all();

        return view('classes.index', compact('classes', 'categories'));
    }

    public function show(GymClass $class)
    {
        $class->load('category', 'bookings');
        return view('classes.show', compact('class'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('classes.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'instructor'  => 'required|string|max:255',
            'schedule_at' => 'required|date|after:now',
            'capacity'    => 'required|integer|min:1|max:100',
        ]);

        GymClass::create($data);

        return redirect()->route('admin.classes.index')
                         ->with('success', __('messages.class_created'));
    }

    public function edit(GymClass $class)
    {
        $categories = Category::all();
        return view('classes.edit', compact('class', 'categories'));
    }

    public function update(Request $request, GymClass $class)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'instructor'  => 'required|string|max:255',
            'schedule_at' => 'required|date',
            'capacity'    => 'required|integer|min:1|max:100',
        ]);

        $class->update($data);

        return redirect()->route('admin.classes.index')
                         ->with('success', __('messages.class_updated'));
    }

    public function destroy(GymClass $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')
                         ->with('success', __('messages.class_deleted'));
    }
}
