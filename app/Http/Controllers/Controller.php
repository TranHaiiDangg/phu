<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;


abstract class Controller
{
    public function byClass(Request $request) {
    $classrooms = Classroom::all();
    $students = [];

    if ($request->classroom_id) {
        $students = Student::where('classroom_id', $request->classroom_id)->get();
    }

    return view('students.by_class', compact('classrooms','students'));
}

}
