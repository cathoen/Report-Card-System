<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\DetailGrade;
use App\Models\Period;
use Illuminate\Http\Request;

class DescriptionController extends Controller
{
    public function desc() {
        $teacher = auth()->user();
    
        $detailGrades = DetailGrade::with(['detailSubjectClass.kelas', 'detailSubjectClass.detailSubject.subject', 'grade'])
            ->whereHas('detailSubjectClass.detailSubject', function($query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            })
            ->whereHas('detailSubjectClass.kelas', function($query) {
                $query->where('period_id', Period::getActivePeriodId());
            })
            ->join('detail_subject_class', 'detail_grades.detail_subject_class_id', '=', 'detail_subject_class.id')
            ->join('detail_subjects', 'detail_subject_class.detail_subject_id', '=', 'detail_subjects.id')
            ->join('subjects', 'detail_subjects.subject_id', '=', 'subjects.id')
            ->join('grades', 'detail_grades.grade_id', '=', 'grades.id')
            ->join('kelas', 'detail_subject_class.kelas_id', '=', 'kelas.id')
            ->select('detail_grades.*', 'subjects.name as subject_name', 'kelas.kelas as class_name', 'grades.nama as grade_name')
            ->orderBy('class_name') 
            ->orderBy('subject_name')
            ->orderBy('grade_name')
            ->get();
    
        $uniqueGrades = [];
    
        foreach ($detailGrades as $detailGrade) {
            $key = $detailGrade->detailSubjectClass->kelas->kelas . '|' . 
                   $detailGrade->detailSubjectClass->detailSubject->subject->name . '|' . 
                   $detailGrade->grade->nama;
    
            if (!array_key_exists($key, $uniqueGrades)) {
                $uniqueGrades[$key] = [
                    'kelas' => $detailGrade->detailSubjectClass->kelas->kelas,
                    'subject' => $detailGrade->detailSubjectClass->detailSubject->subject->name,
                    'grade' => $detailGrade->grade->nama,
                    'low_description' => $detailGrade->low_description,
                    'high_description' => $detailGrade->high_description,
                    'detail_grade_id' => $detailGrade->id,
                ];
            }
        }
    
        return view('teacher.desc', ['uniqueGrades' => $uniqueGrades, 'detailGrades' => $detailGrades, 'title' => 'Deskripsi Mata Pelajaran']);
    }

    public function fetchDesc($id)
    {
        $detailGrade = DetailGrade::find($id);

        if ($detailGrade) {
            return response()->json([
                'low_description' => $detailGrade->low_description,
                'high_description' => $detailGrade->high_description
            ]);
        } else {
            return response()->json([
                'low_description' => '',
                'high_description' => ''
            ], 404);
        }
    }

    public function createDesc(Request $request) {
        $validated = $request->validate([
            'detail_grades_id' => 'required|exists:detail_grades,id',
            'low_description' => 'required|string|max:255',
            'high_description' => 'required|string|max:255',
        ]);

        $detailGrade = DetailGrade::with(['detailSubjectClass.kelas', 'detailSubjectClass.detailSubject', 'grade'])
                    ->find($request->detail_grades_id);
        
        $matchingDetailGrades = DetailGrade::whereHas('detailSubjectClass', function($query) use ($detailGrade) {
            $query->whereHas('kelas', function($subQuery) use ($detailGrade) {
                $subQuery->where('kelas', $detailGrade->detailSubjectClass->kelas->kelas);
            })->whereHas('detailSubject', function($subQuery) use ($detailGrade) {
                $subQuery->where('subject_id', $detailGrade->detailSubjectClass->detailSubject->subject->id);
            });
        })->where('grade_id', $detailGrade->grade->id)
            ->get();
    
        foreach ($matchingDetailGrades as $matchingDetailGrade) {
            $matchingDetailGrade->low_description = $request->low_description;
            $matchingDetailGrade->high_description = $request->high_description;
            $matchingDetailGrade->save();
        }

        return redirect()->route('teacher.desc')->with('success', 'Sumatif berhasil dibuat.');
    }
}
