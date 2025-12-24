<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Classroom;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classroom')->latest()->get();

        return view('students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::with('classroom')->findOrFail($id);

        return view('students.details', compact('student'));
    }

    public function create()
    {
        $classrooms = Classroom::all();

        return view('students.create', compact('classrooms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'hometown' => ['required', 'string', 'max:255'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'math' => ['required', 'numeric', 'between:0,10'],
            'physics' => ['required', 'numeric', 'between:0,10'],
            'chemistry' => ['required', 'numeric', 'between:0,10'],
        ]);

        $data['average'] = round(($data['math'] + $data['physics'] + $data['chemistry']) / 3, 2);

        Student::create($data);

        return redirect('/students')->with('status', 'Đã thêm sinh viên mới.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classrooms = Classroom::all();

        return view('students.edit', compact('student', 'classrooms'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'hometown' => ['required', 'string', 'max:255'],
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'math' => ['required', 'numeric', 'between:0,10'],
            'physics' => ['required', 'numeric', 'between:0,10'],
            'chemistry' => ['required', 'numeric', 'between:0,10'],
        ]);

        $data['average'] = round(($data['math'] + $data['physics'] + $data['chemistry']) / 3, 2);

        Student::where('id', $id)->update($data);

        return redirect('/students')->with('status', 'Đã cập nhật thông tin.');
    }

    public function destroy($id)
    {
        Student::destroy($id);

        return redirect('/students')->with('status', 'Đã xóa sinh viên.');
    }

    public function byClass(Request $request)
    {
        $classrooms = Classroom::all();
        $students = collect();
        $selectedClassroomId = $request->input('classroom_id');

        if ($selectedClassroomId) {
            $students = Student::with('classroom')
                ->where('classroom_id', $selectedClassroomId)
                ->latest()
                ->get();
        }

        return view('students.by_class', compact('classrooms', 'students', 'selectedClassroomId'));
    }

    public function statistics()
    {
        $passStudents = Student::where('average', '>=', 5)->orderByDesc('average')->get();
        $excellentStudents = Student::where(function ($query) {
            $query->where('math', 10)
                ->orWhere('physics', 10)
                ->orWhere('chemistry', 10);
        })->orderBy('name')->get();

        return view('students.statistics', compact('passStudents', 'excellentStudents'));
    }
}
