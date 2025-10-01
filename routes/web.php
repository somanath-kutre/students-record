<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeachersController;
use App\Http\Controllers\RegisterController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
    Route::get('/user', function(){
            return view('students_info');
    });
    
});
Route::middleware(['auth'])->group(function () {
    Route::controller(StudentController::class)->prefix('Students')->name('students.')->group(function () {
        
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::get('/view_indoor_prize', 'view_indoor_prize')->name('indoor.prize');
            Route::get('/view_outdoor_prize', 'view_outdoor_prize')->name('outdoor.prize');
            Route::get('/view_First_IA_Marks', 'First_IA_Marks')->name('First.IA.Marks');
            Route::get('/view_Second_IA_Marks', 'Second_IA_Marks')->name('Second.IA.Marks');
            Route::get('/view_Final_Exam_Marks', 'Final_Exam_Marks')->name('Final.Exam.Marks');
            Route::get('/Prints/First_ia_print', 'print_first_ia')->name('print.first.ia');
            Route::get('/Prints/Second_ia_print', 'print_second_ia')->name('print.second.ia');
            Route::get('/Prints/Final_mark_print', 'print_final_exam')->name('print.final_exam');
            Route::get('/Question_paper', 'question_paper')->name('question.paper');
            
            


            
            Route::get('/create', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::controller(TeachersController::class)->prefix('teachers')->name('teachers.')->group(function () {
            
            Route::get('/dashboard', 'index')->name('dashboard');
            Route::get('/students_info', 'info')->name('info.show');
            Route::post('/student_info', 'Add')->name('info.store');
            Route::get('/subjects','subjects')->name('subjects');
            Route::post('/subjects','subjectsstore')->name('subjectsadd');
            Route::get('/IA_exams', 'create')->name('IA.view');
            Route::post('/IA_exams', 'store')->name('IA.store');
            Route::get('/second_IA_exams', 'second_ia')->name('second.IA.view');
            Route::post('/second_IA_exams', 'second_ia_store')->name('second.IA.store');
            Route::get('/Final_exam', 'Final')->name('exam.show');
            Route::post('/Final_exam', 'Final_store')->name('exam_store');
            Route::get('/Indoor_sporsts','indoor')->name('indoor.show');
            Route::post('/Indoor_sporsts','indoor_store')->name('indoor.store');
            Route::get('/Outdoor_games','outdoor')->name('outdoor.show');
            Route::post('/Outdoor_games','outdoor_store')->name('outdoor.store');
            Route::get('/Student_info','student_info')->name('student.info.show');
            Route::get('/edit_student_info/{id}','edit_student_info')->name('edit.student.info.show');
            Route::post('/edit_student_info/{id}','update_student_info')->name('update.student.info');  
            Route::delete('/delete_student_info/{id}','delete_student_info')->name('delete.student.info'); 

            Route::get('/Student_FirstIA_info','student_first_IA')->name('student.FirstIA.show');
            Route::get('/Student_SecondIA','student_Second_IA')->name('student.SecondIA.show');
            Route::get('/Final_exam_marks','student_Final_exam')->name('student.Final.exam.show');
            Route::get('/view_indoor_games_prize','students_indoor_prize')->name('students.indoor.prize');
            Route::get('/view_outdoor_game_prize','students_outdoor_prize')->name('students.outdoor.prize');
            Route::get('/Add_queston_paper', 'qustion_paper')->name('qustion.paper');
            Route::post('/Add_queston_paper', 'add_qustion_paper')->name('add.qustion.paper');
           


            Route::get('/{id}', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
});


require __DIR__.'/auth.php';
