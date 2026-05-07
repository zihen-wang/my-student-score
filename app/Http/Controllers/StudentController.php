<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|max:50|unique:students,student_id',
            'score' => 'required|integer|min:0|max:100',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')
                         ->with('success', '学生信息添加成功！');
    }

    public function show(string $id)
    {
        return redirect()->route('students.index');
    }

    public function edit(string $id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'student_id' => 'required|string|max:50|unique:students,student_id,' . $id,
            'score' => 'required|integer|min:0|max:100',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')
                         ->with('success', '学生信息更新成功！');
    }

    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', '学生信息删除成功！');
    }
}
