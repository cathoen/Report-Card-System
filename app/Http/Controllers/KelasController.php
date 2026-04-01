<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function CheckKelas()
    {
        $teacherId = Auth::user()->id;
        $kelas = Kelas::where('wali_kelas', $teacherId)->get();
        return view('teacher.siswa', compact('kelas'));
    }
}
