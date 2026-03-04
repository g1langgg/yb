<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('welcome', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'house' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'quote' => 'required|string',
            'stat_label' => 'required|string|max:255',
            'stat_value' => 'required|string|max:255',
            'core_skill' => 'required|string|max:255',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('students', 'public');
            $validated['photo'] = $path;
        }

        Student::create($validated);

        return redirect()->route('home')->with('success', 'Student berhasil ditambahkan!');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'house' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'quote' => 'required|string',
            'stat_label' => 'required|string|max:255',
            'stat_value' => 'required|string|max:255',
            'core_skill' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }
            $path = $request->file('photo')->store('students', 'public');
            $validated['photo'] = $path;
        }

        $student->update($validated);

        return redirect()->route('home')->with('success', 'Student berhasil diupdate!');
    }

    public function destroy(Student $student)
    {
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }
        $student->delete();

        return redirect()->route('home')->with('success', 'Student berhasil dihapus!');
    }
}
