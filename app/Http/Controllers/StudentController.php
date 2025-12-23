<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;

class StudentController extends Controller
{
public function index() {
    $students = Student::with('classroom')->get();
    return view('students.index', compact('students'));
}

public function show($id) {
    $student = Student::findOrFail($id);
    return view('students.details', compact('student'));
}

public function create() {
    $classrooms = Classroom::all();
    return view('students.create', compact('classrooms'));
}

public function store(Request $request) {
    $avg = ($request->math + $request->physics + $request->chemistry) / 3;

    Student::create([
        'name'=>$request->name,
        'hometown'=>$request->hometown,
        'classroom_id'=>$request->classroom_id,
        'math'=>$request->math,
        'physics'=>$request->physics,
        'chemistry'=>$request->chemistry,
        'average'=>$avg
    ]);

    return redirect('/students');
}

public function edit($id) {
    $student = Student::findOrFail($id);
    $classrooms = Classroom::all();
    return view('students.edit', compact('student','classrooms'));
}

public function update(Request $request, $id) {
    $avg = ($request->math + $request->physics + $request->chemistry) / 3;

    Student::where('id',$id)->update([
        'name'=>$request->name,
        'hometown'=>$request->hometown,
        'classroom_id'=>$request->classroom_id,
        'math'=>$request->math,
        'physics'=>$request->physics,
        'chemistry'=>$request->chemistry,
        'average'=>$avg
    ]);

    return redirect('/students');
}

public function destroy($id) {
    Student::destroy($id);
    return redirect('/students');
}


}
