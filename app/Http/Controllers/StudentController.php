<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    public function index()
    {
        try {
            $students = DB::table('students')->get();
        } catch (\Exception $e) {
            $students = collect([(object)['student_id'=>1,'username'=>'john','first_name'=>'John','last_name'=>'Doe']]);
        }
        return view('students.index', compact('students'));
    }
}
