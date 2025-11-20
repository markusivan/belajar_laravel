<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        return "Ini string dari Controller Student";
    }
    public function show($id)
    {
        return "ID Siswa: " . $id;
    }
    public function showSubject($student_id, $subject_id)
    {
        return "ID Siswa: " . $student_id . ", ID Mata Pelajaran: " . $subject_id;
    }
}
