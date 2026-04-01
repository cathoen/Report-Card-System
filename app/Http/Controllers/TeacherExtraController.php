<?php

namespace App\Http\Controllers;

use App\Models\Extracurricular;
use App\Models\Period;
use App\Models\Student;
use Illuminate\Http\Request;

class TeacherExtraController extends Controller
{
    public function viewExtra()
    {
        $teacher = auth()->user();
        $extras = Extracurricular::where('teacher_id', $teacher->id)->where('period_id', Period::getActivePeriodId())->get();
        $students = Student::with(['extracurriculars', 'kelas'])->whereHas('extracurriculars')->orderBy('no_induk')->get();

        return view('teacher.ekstra', [
            'title' => 'Data Ekstrakurikuler Siswa',
            'extras' => $extras,
            'students' => $students
        ]);
    }

    public function getDataFromPeriod($periodId)
    {
        $teacher = auth()->user();

        $extras = Extracurricular::with(['students'])
            ->where('teacher_id', $teacher->id)
            ->where('period_id', $periodId)
            ->get();

        if (count($extras) > 0) {
            return response()->json(['status' => 'success', 'data' => $extras]);
        }

        return response()->json(['status' => 'error', 'message' => 'No extra found in this period']);
    }

    public function updateExtra(Request $request, $id)
    {
        $validated = $request->validate([
            'grades' => 'required|array',
            'grades.*.id' => 'required|exists:extracurriculars,id',
            'grades.*.grade' => 'required|string|in:A,B,C,D',
        ]);

        $student = Student::findOrFail($id);

        foreach ($validated['grades'] as $gradeData) {
            $student->extracurriculars()->updateExistingPivot(
                $gradeData['id'],
                [
                    'grade' => $gradeData['grade'],
                    'updated_at' => now()
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Grade updated successfully.'
        ]);
    }
}
