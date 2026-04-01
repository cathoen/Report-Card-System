<?php

namespace App\Http\Controllers;

use App\Models\DetailSubject;
use App\Models\DetailSubjectClass;
use App\Models\Extracurricular;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    public function evaluation($id)
    {
        $data = DetailSubjectClass::with(
            [
                'kelas',
                'kelas.period',
                'kelas.students',
                'detail_subject',
                'detail_subject.teacher',
                'detail_subject.subject',
                'detailGrades' => function ($query) {
                    $query->orderBy('grade_id');
                },
                'detailGrades.student_grades',
                'detailGrades.grade'
            ]
        )->where('id', $id)
            ->first();

        return view('admin.classes.evaluation', [
            'title' => $data?->detail_subject->subject->name . ' ' . $data?->kelas->kelas . '-' . $data?->kelas->paralel,
            'data' => $data
        ]);
    }

    public function extraEvaluation($id) {
        $data = Extracurricular::with(['students', 'teacher', 'period'])->where('id', $id)->first();

        return view('admin.extra-evaluation', [
            'title' => $data->name,
            'data' => $data
        ]);
    }
}
