<?php

use App\Models\Memory;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $students = Student::all();
    return view('welcome', compact('students'));
})->name('home');

Route::get('/archive/{year}', function ($year) {
    $memories = Memory::where('year', $year)->latest()->get();
    return view('archive', ['year' => $year, 'memories' => $memories]);
});

Route::post('/archive/upload', function (Request $request) {
    $request->validate([
        'year' => 'required|integer',
        'caption' => 'required|string',
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
    ]);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('img/archive'), $filename);

        Memory::create([
            'year' => $request->year,
            'caption' => $request->caption,
            'image_path' => 'img/archive/' . $filename,
        ]);
    }

    return back()->with('success', 'Memory archived successfully!');
})->name('archive.upload');

// Student Routes
Route::get('/students/create', [App\Http\Controllers\StudentController::class, 'create'])->name('students.create');
Route::post('/students', [App\Http\Controllers\StudentController::class, 'store'])->name('students.store');
Route::get('/students/{student}/edit', [App\Http\Controllers\StudentController::class, 'edit'])->name('students.edit');
Route::put('/students/{student}', [App\Http\Controllers\StudentController::class, 'update'])->name('students.update');
Route::delete('/students/{student}', [App\Http\Controllers\StudentController::class, 'destroy'])->name('students.destroy');
