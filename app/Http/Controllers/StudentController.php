<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\first_ia_Exam;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
            // $userEmail = Auth::user()->email;

             $student =DB::table('student_info')
             ->where('email', Auth::user()->email)
             ->get(); 

            if (!$student) {
                return redirect()->back()->with('error', 'Student record not found.');
            }
     return view('students.dashboard',compact('student'));
    }
public function view_indoor_prize(){
    $email = Auth::user()->email;

    $studentindoorgames = DB::table('student_info')
    ->join('indoor_games', 'student_info.regno', '=', 'indoor_games.regno')
    ->select(
        'student_info.regno',
        'student_info.name',
        'student_info.email',
        'indoor_games.chess',
        'indoor_games.carrom',
        'indoor_games.tt',
        'indoor_games.ludo'
    )
    ->where('student_info.email', $email)
    ->first();
    if(!$studentindoorgames){
        return redirect()->back()->with('error', 'Data not found.');
    }
    return view('students.view_indoor_prize',compact('studentindoorgames'));
}
public function view_outdoor_prize(){
    $email = Auth::user()->email;

    $studentoutdoorgames = DB::table('student_info')
    ->join('outdoor_games', 'student_info.regno', '=', 'outdoor_games.regno')
    ->select(
        'student_info.regno',
        'student_info.name',
        'student_info.email',
        'outdoor_games.cricket',
        'outdoor_games.football',
        'outdoor_games.vollyball',
        'outdoor_games.hand_ball',
        'outdoor_games.hundred',
        'outdoor_games.four_hundred',
        'outdoor_games.sexteen_hundred',
        'outdoor_games.relay',
    )
    ->where('student_info.email', $email)
    ->first();
    if(!$studentoutdoorgames){
        return redirect()->back()->with('error', 'Data not found.');
    }
        return view('students.view_outdoor_prize',compact('studentoutdoorgames'));
}
public function First_IA_Marks(){
    $email = Auth::user()->email;

$first_ia_data = DB::table('student_info')
    ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
    ->join('first_ia__exams', 'student_info.regno', '=', 'first_ia__exams.regno')
    ->select(
        'student_info.name',
        'student_info.email',
        'student_info.regno',
        'subjects.strem',
        'subjects.subject1',
        'subjects.subject2',
        'subjects.subject3',
        'subjects.subject4',
        'subjects.subject5',
        'subjects.subject6',
        'first_ia__exams.marks1',
        'first_ia__exams.marks2',
        'first_ia__exams.marks3',
        'first_ia__exams.marks4',
        'first_ia__exams.marks5',
        'first_ia__exams.marks6'
    )
    ->where('student_info.email', $email)
    ->first();

if (!$first_ia_data) {
    return redirect()->back()->with('error', 'Data not found.');
}

return view('students.view_First_IA_Marks', compact('first_ia_data'));
    
}


public function Second_IA_Marks(){
    $email = Auth::user()->email;

$second_ia_data = DB::table('student_info')
    ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
    ->join('second_ia__exams', 'student_info.regno', '=', 'second_ia__exams.regno')
    ->select(
        'student_info.name',
        'student_info.email',
        'student_info.regno',
        'subjects.strem',
        'subjects.subject1',
        'subjects.subject2',
        'subjects.subject3',
        'subjects.subject4',
        'subjects.subject5',
        'subjects.subject6',
        'second_ia__exams.marks1',
        'second_ia__exams.marks2',
        'second_ia__exams.marks3',
        'second_ia__exams.marks4',
        'second_ia__exams.marks5',
        'second_ia__exams.marks6'
    )
    ->where('student_info.email', $email)
    ->first();

if (!$second_ia_data) {
    return redirect()->back()->with('error', 'Data not found.');
}

return view('students.view_Second_IA_Marks', compact('second_ia_data'));
}

public function Final_Exam_Marks(){
    $email = Auth::user()->email;

$final_exam_data = DB::table('student_info')
    ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
    ->join('_final_exam', 'student_info.regno', '=', '_final_exam.regno')
    ->select(
        'student_info.name',
        'student_info.email',
        'student_info.regno',
        'subjects.strem',
        'subjects.subject1',
        'subjects.subject2',
        'subjects.subject3',
        'subjects.subject4',
        'subjects.subject5',
        'subjects.subject6',
        '_final_exam.marks1',
        '_final_exam.marks2',
        '_final_exam.marks3',
        '_final_exam.marks4',
        '_final_exam.marks5',
        '_final_exam.marks6'
    )
    ->where('student_info.email', $email)
    ->first();

if (!$final_exam_data) {
    return redirect()->back()->with('error', 'Data not found.');
}

return view('students.view_Final_Exam_Marks', compact('final_exam_data'));
}
public function print_first_ia(){
    $email = Auth::user()->email;

    $first_ia_data = DB::table('student_info')
        ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
        ->join('first_ia__exams', 'student_info.regno', '=', 'first_ia__exams.regno')
        ->select(
            'student_info.name',
            'student_info.email',
            'student_info.regno',
            'subjects.strem',
            'subjects.subject1',
            'subjects.subject2',
            'subjects.subject3',
            'subjects.subject4',
            'subjects.subject5',
            'subjects.subject6',
            'first_ia__exams.marks1',
            'first_ia__exams.marks2',
            'first_ia__exams.marks3',
            'first_ia__exams.marks4',
            'first_ia__exams.marks5',
            'first_ia__exams.marks6'
        )
        ->where('student_info.email', $email)
        ->first();

    return view('students.Prints.First_ia_print', compact('first_ia_data'));
}
public function print_second_ia(){
    $email = Auth::user()->email;

$second_ia_data = DB::table('student_info')
    ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
    ->join('second_ia__exams', 'student_info.regno', '=', 'second_ia__exams.regno')
    ->select(
        'student_info.name',
        'student_info.email',
        'student_info.regno',
        'subjects.strem',
        'subjects.subject1',
        'subjects.subject2',
        'subjects.subject3',
        'subjects.subject4',
        'subjects.subject5',
        'subjects.subject6',
        'second_ia__exams.marks1',
        'second_ia__exams.marks2',
        'second_ia__exams.marks3',
        'second_ia__exams.marks4',
        'second_ia__exams.marks5',
        'second_ia__exams.marks6'
    )
    ->where('student_info.email', $email)
    ->first();

if (!$second_ia_data) {
    return redirect()->back()->with('error', 'Data not found.');
}

return view('students.Prints.Second_ia_print', compact('second_ia_data'));
}
public function print_final_exam(){
    $email = Auth::user()->email;

$final_exam_data = DB::table('student_info')
    ->join('subjects', 'student_info.regno', '=', 'subjects.regno')
    ->join('_final_exam', 'student_info.regno', '=', '_final_exam.regno')
    ->select(
        'student_info.name',
        'student_info.email',
        'student_info.regno',
        'subjects.strem',
        'subjects.subject1',
        'subjects.subject2',
        'subjects.subject3',
        'subjects.subject4',
        'subjects.subject5',
        'subjects.subject6',
        '_final_exam.marks1',
        '_final_exam.marks2',
        '_final_exam.marks3',
        '_final_exam.marks4',
        '_final_exam.marks5',
        '_final_exam.marks6'
    )
    ->where('student_info.email', $email)
    ->first();

if (!$final_exam_data) {
    return redirect()->back()->with('error', 'Data not found.');
}

return view('students.Prints.Final_mark_print', compact('final_exam_data'));
}
public function question_paper()
{
    return view('students.Question_paper');
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
