<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DetailGrade;
use App\Models\DetailSubjectClass;
use App\Models\Grade;
use App\Models\Period;
use App\Models\Student;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SumatifController extends Controller
{
    public function createSumatif($id) {
        $detailSubjectClass = DetailSubjectClass::with('kelas')->find($id);
    
        if (!$detailSubjectClass || !$detailSubjectClass->kelas) {
            return back()->with('error', 'Detail Subject Class atau Kelas tidak ditemukan.');
        }

        $kelas = $detailSubjectClass->kelas;
        $period_id = $kelas->period_id;
    
        $activePeriod = Period::where('id', $period_id)->where('default', 1)->first();

        if (!$activePeriod) {
            return back()->with('error', 'Periode aktif tidak ditemukan untuk kelas ini.');
        }
    
        $sumatifCount = DetailGrade::where('detail_subject_class_id', $id)
            ->count();
    
        $newSumatifName = "Sumatif " . $sumatifCount;
    
        $grade = Grade::where('nama', 'LIKE', "%$newSumatifName%")->first();

        if (!$grade) {
            return back()->with('error', 'Grade not found for the new sumatif.');
        }

        $newSumatifId = Str::uuid();
        $sumatif = new DetailGrade;
        $sumatif->id = $newSumatifId;
        $sumatif->detail_subject_class_id = $id;
        $sumatif->grade_id = $grade->id;
        $sumatif->save();
    
        return back()->with('success', 'Sumatif berhasil dibuat.');
    }
    

    public function updateGrade(Request $request)
    {
        $request->validate([
            'detail_grades_id' => 'required|exists:detail_grades,id',
            'student_id' => 'required|exists:students,id',
            'grade' => 'required|numeric|min:0|max:100'
        ]);

        $detailGradesId = $request->input('detail_grades_id');
        $studentId = $request->input('student_id');
        $grade = $request->input('grade');

        $activePeriod = Period::where('default', 1)->first();

        $studentGrade = StudentGrade::updateOrCreate(
            [
                'detail_grades_id' => $detailGradesId,
                'student_id' => $studentId
            ],
            [
                'grade' => $grade
            ]
        );

        return response()->json(['success' => true, 'message' => 'Grade berhasil diperbarui atau ditambahkan']);
    }

    public function deleteGrade(Request $request) {
        $request->validate([
            'detail_grades_id' => 'required|exists:detail_grades,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $detailGradesId = $request->input('detail_grades_id');
        $studentId = $request->input('student_id');

        $studentGrade = StudentGrade::where('detail_grades_id', $detailGradesId)
                                    ->where('student_id', $studentId)
                                    ->first();

        if ($studentGrade) {
            $studentGrade->delete();
            return response()->json(['success' => true, 'message' => 'Grade berhasil dihapus']);
        }

        return response()->json(['success' => false, 'message' => 'Grade tidak ditemukan']);
    }


    public function delete($id) {
        $detailGrade = DetailGrade::find($id);
        
        $studentGrades = StudentGrade::where('detail_grades_id', $id)->exists();

        if ($detailGrade->grade->name == 'SAS' || $studentGrades) {
            return response()->json(['success' => false, 'message' => 'Tidak dapat menghapus sumatif ini.']);
        }

        $detailGrade->delete();

        return response()->json(['success' => true]);
    }
}
