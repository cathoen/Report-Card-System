<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Kelas;

class AttendanceController extends Controller
{

    public function updateHadir(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $student->update([
            'sakit' => $request->input('sakit'),
            'izin' => $request->input('izin'),
            'alpha' => $request->input('alpha'),
        ]);
        return response()->json(['success' => true]);
    }
}
