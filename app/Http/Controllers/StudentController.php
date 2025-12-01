<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    // 1) Saare students DB se lao
    $students = \App\Models\Student::all();

    // 2) View 'student.index' ko $students variable ke sath bhejo
    return view('student.index', compact('students'));
}
  

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'mobile' => 'required|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'sub1' => 'required|integer|min:0|max:100',
            'sub2' => 'required|integer|min:0|max:100',
            'sub3' => 'required|integer|min:0|max:100',
            'sub4' => 'required|integer|min:0|max:100',
            'sub5' => 'required|integer|min:0|max:100',
        ]);

        // compute
        $marks = [$data['sub1'],$data['sub2'],$data['sub3'],$data['sub4'],$data['sub5']];
        $total = array_sum($marks);
        $percentage = ($total / 500) * 100;
        $result = $percentage >= 33 ? 'Pass' : 'Fail';
        $grade = $this->calculateGrade($percentage);

        $data['total'] = $total;
        $data['percentage'] = round($percentage, 2);
        $data['result'] = $result;
        $data['grade'] = $grade;

        Student::create($data);

        return redirect()->route('students.index')->with('success', 'Student created!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
{
    return view('student.show', ['student' => $student]);
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('student.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
         $data = $request->validate([
            // similar rules, but email unique ignore current id
            'name' => 'required|string|max:255',
            'email' => "required|email|unique:students,email,{$student->id}",
            'mobile' => 'required|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'sub1' => 'required|integer|min:0|max:100',
            'sub2' => 'required|integer|min:0|max:100',
            'sub3' => 'required|integer|min:0|max:100',
            'sub4' => 'required|integer|min:0|max:100',
            'sub5' => 'required|integer|min:0|max:100',
             ]);

        // compute again
        $marks = [$data['sub1'],$data['sub2'],$data['sub3'],$data['sub4'],$data['sub5']];
        $total = array_sum($marks);
        $percentage = ($total / 500) * 100;
        $result = $percentage >= 33 ? 'Pass' : 'Fail';
        $grade = $this->calculateGrade($percentage);

        $data['total'] = $total;
        $data['percentage'] = round($percentage,2);
        $data['result'] = $result;
        $data['grade'] = $grade;

        $student->update($data);

        return redirect()->route('students.index')->with('success', 'Student created!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        $student->delete();
        return back()->with('success','Student deleted!');
    }
     private function calculateGrade($percentage)
    {
        if($percentage >= 75) return 'A';
        if($percentage >= 60) return 'B';
        if($percentage >= 50) return 'C';
        if($percentage >= 33) return 'D';
        return 'F';
    }
}
