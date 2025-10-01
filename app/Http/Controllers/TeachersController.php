<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\studentinfo;
use App\Models\first_ia_Exam;
use App\Models\subjects;
use App\Models\second_ia_student_marks;
use App\Models\Final_exam;
use App\Models\second_ia_Exam;
use Illuminate\Contracts\Support\ValidatedData;
use App\Models\indoor_games;
use Symfony\Contracts\Service\Attribute\Required;
use App\Models\Outdoor_Games;
use Illuminate\Support\Facades\DB;
use App\Models\QuestionPaper;

use function Laravel\Prompts\alert;

class TeachersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function dashboard(){
        $studentCount = Studentinfo::count(); 
        // return view('teachers.dashboard', compact('studentCount'));
        return view('teachers.dashboard', ['studentCount' => $studentCount]);
    }
    public function index()
    {
        return view('teachers.dashboard');
    }
    
    public function info()
    {
        return view('teachers.students_info');
    }
    public function Add(Request $request)
    {
        $request->validate([
            'regno'=> 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:student_info,email',
            'dob' => 'required|date',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|digits:10',
            'address' => 'nullable|string',
        ]);

        studentinfo::create($request->all());

        return redirect()->route('teachers.info.show')->with('success', 'Student information saved successfully!');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function subjects(){
        return view('teachers.IA_exams');
    }
    public function subjectsstore(Request $request){
        $request->validate([
            'regno'=> 'required',
            'strem'=>'required|string|max:255',
            'subject1' => 'required|string|max:255',
            'subject2' => 'required|string|max:255',
            'subject3' => 'required|string|max:255',
            'subject4' => 'required|string|max:255',
            'subject5' => 'required|string|max:255',
            'subject6' => 'required|string|max:255',
            
        ]);

        subjects::create($request->all());

        return redirect()->route('teachers.subjects')->with('success', 'Student information saved successfully!');
    }


    public function create()
    {
        return view('teachers.IA_exams');
           
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'regno' => 'required|unique:first_ia__exams,regno',
            'name' => 'required|string|max:255',
            'marks1' => 'nullable|integer|min:0|max:100',
            'marks2' => 'nullable|integer|min:0|max:100',
            'marks3' => 'nullable|integer|min:0|max:100',
            'marks4' => 'nullable|integer|min:0|max:100',
            'marks5' => 'nullable|integer|min:0|max:100',
            'marks6' => 'nullable|integer|min:0|max:100',
        ]);

        // Store Data
        first_ia_Exam::create($request->all());

        // Redirect with success message
        return redirect()->back()->with('success', 'Exam details saved successfully.');
    }

    public function second_ia(){
        return view('teachers.IA_exams');
    }

    public function second_ia_store(Request $request){
        // Log::info('Received Data:', $request->all());
        // dd($request->all()); // Stops execution and prints the received data
        
        $request->validate([
            'regno' => 'required|unique:second_ia__Exams,regno',
            'name' => 'required|string|max:255',
            'marks1' => 'nullable|integer|min:0|max:100',
            'marks2' => 'nullable|integer|min:0|max:100',
            'marks3' => 'nullable|integer|min:0|max:100',
            'marks4' => 'nullable|integer|min:0|max:100',
            'marks5' => 'nullable|integer|min:0|max:100',
            'marks6' => 'nullable|integer|min:0|max:100',
        ]);

        // Store Data
        second_ia_Exam::create($request->all());

        // Redirect with success message
        return redirect()->back()->with('success', 'Exam details saved successfully.');
    }
    public function Final(){
        return view('teachers.Final_exam');
    }
    public function Final_store(Request $request){
        $validatedData = $request->validate([
            'regno' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'marks1' => 'required|integer|min:0|max:100',
            'marks2' => 'required|integer|min:0|max:100',
            'marks3' => 'required|integer|min:0|max:100',
            'marks4' => 'required|integer|min:0|max:100',
            'marks5' => 'required|integer|min:0|max:100',
            'marks6' => 'required|integer|min:0|max:100',
        ]);

        // Insert data into the database
        Final_exam::create($validatedData);

        // Redirect with success message
        return redirect()->back()->with('success', 'Marks submitted successfully!');
    }
    public function indoor(){
        alert("indoor sports");
        return view('teachers.Indoor_sporsts');
    }
    /**
     * Display the specified resource.
     */
    public function indoor_store(Request $request)
    {
        $ValidatedData=  $request->validate([
            'regno' => 'required|unique:indoor_games,regno',
            'name' => 'required|string|max:255',
            'chess' => 'required|string|max:255',
            'carrom' => 'required|string|max:255',
            'tt' => 'required|string|max:255',
            'Ludo' => 'required|string|max:255',

        ]);
        indoor_games::create($ValidatedData);
        return redirect()->back()->with('success', 'sports details submitted successfully!');
    }
    public function outdoor(){
        return view('teachers.Outdoor_games');
    }
    public function outdoor_store(Request $request)
    {
         $request->validate([
            'regno' => 'required|unique:outdoor_games,regno',
            'name' => 'required|string|max:255',
            'cricket' => 'required|string|max:255',
            'football' => 'required|string|max:255',
            'vollyball' => 'required|string|max:255',
            'hand_ball' => 'required|string|max:255',
            'hundred' => 'required|string|max:255',
            'four_hundred' => 'required|string|max:255',
            'sixteen_hundred' => 'required|string|max:255',
            'relay' => 'required|string|max:255',
        ]);
    
        Outdoor_Games::create($request->all());
    
        return redirect()->back()->with('success', 'Sports details submitted successfully!');
    }
    public function student_info(){
        // return view('teachers.Student_info');
        $students = studentinfo::all(); // Fetch all students from the database
        return view('teachers.Student_info', compact('students'));
    }
    public function edit_student_info($id){
        // return view('teachers.Student_info');
        $student = StudentInfo::findOrFail($id);
        return view('teachers.edit_student_info', compact('student'));
    }
    public function update_student_info(Request $request, $id){
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'address' => 'nullable|string',
            // Add any other validation rules as needed
        ]);
    
        $student = studentinfo::findOrFail($id);
        $student->update($request->all());
    
        return redirect()->back()->with('success', ' details submitted successfully!');
    }
    public function delete_student_info($id)
{
    $student = StudentInfo::findOrFail($id);
    $student->delete();

    return redirect()->back()->with('success', ' details delitted successfully!');
}

    public function student_first_IA(){

        $data = DB::table('subjects')
        ->join('first_ia__exams', 'subjects.regno', '=', 'first_ia__exams.regno')
        ->select('subjects.*', 'first_ia__exams.*')
        ->whereNotNull('subjects.regno') // Avoid NULL condition
        ->get()
        ->groupBy('strem')
        ->toArray();

        if (!$data) {
            return redirect()->back()->with('error', 'No records found for this Register Number.');
        }

        return view('teachers.Student_FirstIA_info', compact('data'));
    }
    public function student_Second_IA(){
        $data = DB::table('subjects')
        ->join('second_ia__exams', 'subjects.regno', '=', 'second_ia__exams.regno')
        ->select('subjects.*', 'second_ia__exams.*')
        ->whereNotNull('subjects.regno') // Avoid NULL condition
        ->get()
        ->groupBy('strem')
        ->toArray();

        if (!$data) {
            return redirect()->back()->with('error', 'No records found for this Register Number.');
        }


        return view('teachers.Student_SecondIA', compact('data'));

    }
    public function student_Final_exam(){
        $data = DB::table('subjects')
        ->join('_final_exam', 'subjects.regno', '=', '_final_exam.regno')
        ->select('subjects.*', '_final_exam.*')
        ->whereNotNull('subjects.regno') // Avoid NULL condition
        ->get()
        ->groupBy('strem')
        ->toArray();

        if (!$data) {
            return redirect()->back()->with('error', 'No records found for this Register Number.');
        }

        return view('teachers.Final_exam_marks',compact('data'));
    }
    public function students_indoor_prize(){
        $indoor_games=indoor_games::all();
        return view('teachers.view_indoor_games_prize',compact('indoor_games'));
    }
    public function students_outdoor_prize(){
        $Outdoor_Games = Outdoor_Games::all();
        return view('teachers.view_outdoor_game_prize',compact('Outdoor_Games'));
    }
    public function qustion_paper(){
        return view('teachers.Add_queston_paper');
    }
    public function add_qustion_paper(Request $request){
        $request->validate([
            'file_name' => 'required|string|max:255',
            'strem' => 'required|string|max:255',
            'pdf_files.*' => 'required|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('pdf_files')) {
            foreach ($request->file('pdf_files') as $index => $file) {
                // Store the PDF
                $filePath = $file->store('question_papers', 'public/pdf');

                // Save to the database
                QuestionPaper::create([
                    'file_name' => 'required|string|max:255',
                    'strem' => 'required|string|max:255',
                    'pdf_file_1' => 'required|file|mimes:pdf',
                    'pdf_file_2' => 'required|file|mimes:pdf',
                    'pdf_file_3' => 'required|file|mimes:pdf',
                    'pdf_file_4' => 'required|file|mimes:pdf',
                    'pdf_file_5' => 'required|file|mimes:pdf',
                    'pdf_file_6' => 'required|file|mimes:pdf',
                ]);
            }
        }

        return redirect()->back()->with('success', 'All question papers uploaded successfully!');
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
