<?php

namespace App\Http\Controllers;

use App\Models\GymClass;
use Illuminate\Http\Request;

class GymClassController extends Controller
{
    // Display all classes
    public function index()
    {
        $classes = GymClass::orderBy('created_at', 'desc')->paginate(10);
        return view('classes.index', compact('classes'));
    }

    // Show form to create a new class
    public function create()
    {
        return view('classes.create');
    }

    // Store new class
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'trainer' => 'nullable|string|max:255',
            'schedule' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        GymClass::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    // Show form to edit class
    public function edit(GymClass $class)
    {
        return view('classes.edit', compact('class'));
    }

    // Update class
    public function update(Request $request, GymClass $class)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'trainer' => 'nullable|string|max:255',
            'schedule' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:active,inactive',
        ]);

        $class->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Class updated successfully.');
    }

    // Delete class
    public function destroy(GymClass $class)
    {
        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
