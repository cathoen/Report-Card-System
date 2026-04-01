<?php

namespace App\Http\Controllers;

use App\Models\DetailExtracurricular;
use App\Models\DetailGrade;
use App\Models\DetailSubjectClass;
use App\Models\Extracurricular;
use App\Models\Kelas;
use App\Models\Period;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WaliKelasController extends Controller
{
    public function students(Request $request)
    {
        $teacher = auth()->user();
        $classes = Kelas::where('wali_kelas', $teacher->id)->get();
        $kelas_id = $request->query('kelas_id', null);
        $students = Student::whereIn(
            'kelas_id',
            count($classes->where('period_id', Period::getActivePeriodId())) > 0 ?
                $classes->where('period_id', Period::getActivePeriodId())->first() : $classes->where('period_id', Period::getActivePeriodId())
        )
            ->orderBy('no_absen')
            ->get();

        return view('teacher.wali.kehadiran', [
            'title' => 'Data Siswa Kelas ' . $classes[0]->kelas . '-' . $classes[0]->paralel,
            'classes' => $classes,
            'kelas_id' => $kelas_id,
            'students' => $students
        ]);
    }

    public function getStudentsFromPeriod($periodId)
    {
        // Find kelas which teacher is wk
        $teacher = auth()->user();
        $kelas = Kelas::where('period_id', $periodId)->where('wali_kelas', $teacher->id)->first();

        if (!$kelas)
            return response()->json(['status' => 'error', 'message' => 'Guru tidak menjadi wali kelas pada periode ini']);

        $students = Student::where('kelas_id', $kelas->id)->get();

        return response()->json(['status' => 'success', 'students' => $students]);
    }


    public function extras()
    {
        $teacher = auth()->user();

        $class = Kelas::where('wali_kelas', $teacher->id)->where('period_id', Period::getActivePeriodId())->first();
        $students = Student::with('extracurriculars')->where('kelas_id', $class?->id)->orderBy('no_absen')->get();
        return view('teacher.wali.extra', [
            'title' => 'Nilai Ekstrakurikuler kelas ' . $class?->kelas . '-' . $class?->paralel,
            'students' => $students
        ]);
    }

    public function getExtrasFromPeriod($periodId)
    {
        $teacher = auth()->user();
        $kelas = Kelas::where('wali_kelas', $teacher->id)->where('period_id', $periodId)->first();

        if (!$kelas)
            return response()->json(['status' => 'error', 'message' => 'Guru tidak menjadi wali kelas pada periode ini']);

        $students = Student::with('extracurriculars')->where('kelas_id', $kelas->id)->orderBy('no_absen')->get();

        return response()->json(['status' => 'success', 'students' => $students]);
    }

    public function subjects()
    {
        return view('teacher.wali.subjects', ['period' => Period::find(Period::getActivePeriodId()), 'title' => 'Data mata pelajaran kelas ']);
    }

    public function getSubjectsFromPeriod($periodId)
    {
        $teacher = auth()->user();
        $kelas = Kelas::where('wali_kelas', $teacher->id)->where('period_id', $periodId)->first();

        if (!$kelas)
            return response()->json(['status' => 'error', 'message' => 'Guru tidak menjadi wali kelas pada periode ini']);

        $subjects = DetailSubjectClass::with(['detail_subject.subject', 'kelas'])->where('kelas_id', $kelas->id)->get();

        return response()->json(['status' => 'success', 'subjects' => $subjects, 'kelas' => $kelas]);
    }

    public function subjectGrades($subjectId, $kelasId)
    {
        $activePeriod = Period::where('default', 1)->first();

        $detailSubjectClass = DetailSubjectClass::with(['detail_subject', 'detail_subject.subject', 'kelas'])
            ->where('detail_subject_id', $subjectId)
            ->where('kelas_id', $kelasId)
            ->first();

        $sumatifs = DetailGrade::where('detail_subject_class_id', $detailSubjectClass->id)
            ->with('grade')
            ->join('grades', 'detail_grades.grade_id', '=', 'grades.id')
            ->orderByRaw("CASE WHEN grades.nama = 'SAS' THEN 1 ELSE 0 END, grades.nama ASC")
            ->select('detail_grades.*')
            ->get();

        $students = Student::with(['studentGrades' => function ($query) use ($sumatifs) {
            $query->whereIn('detail_grades_id', $sumatifs->pluck('id'));
        }])
            ->where('kelas_id', $detailSubjectClass->kelas_id)
            ->orderBy('no_absen')
            ->get();

        $studentsNP = [];

        foreach ($students as $student) {
            $totalGrades = 0;
            $sumCount = -1;
            $sasGrade = null;

            foreach ($sumatifs as $sumatif) {
                $studentGrade = $student->studentGrades->firstWhere('detail_grades_id', $sumatif->id);
                $gradeValue = $studentGrade ? $studentGrade->grade : 0;

                $sumCount++;

                if ($sumatif->grade->nama == 'SAS') {
                    $sasGrade = $gradeValue;
                } else {
                    if ($gradeValue > 0) {
                        $totalGrades += $gradeValue;
                    }
                }
            }

            $average = $sumCount > 0 ? $totalGrades / $sumCount : 0;

            if ($sasGrade !== null) {
                $np = ($average + $sasGrade) / 2;
                $np = $np - floor($np) >= 0.5 ? ceil($np) : floor($np);
            } else {
                $np = 0;
            }

            $studentsNP[] = [
                'student' => $student,
                'np' => $np,
            ];
        }

        return view('teacher.wali.grades', [
            'title' => 'Siswa Kelas ' . $detailSubjectClass->kelas->kelas . $detailSubjectClass->kelas->paralel  . ' - ' .  $detailSubjectClass->detail_subject->subject->name,
            'sumatifs' => $sumatifs,
            'students' => $students,
            'studentsNP' => $studentsNP,
            'detailSubjectClass' => $detailSubjectClass,
            'periodId' => $activePeriod->id
        ]);
    }

    public function rapor($studentId)
    {
        $teacher = auth()->user();

        $kelas = Kelas::where('wali_kelas', $teacher->id)->first();

        // Query to check if grading is done
        $validate = DB::select("SELECT COUNT(s.id) AS require_grading, COUNT(sg.id) AS grading FROM detail_grades dg
            JOIN grades g ON dg.grade_id = g.id
            JOIN detail_subject_class dsc ON
	            dg.detail_subject_class_id = dsc.id AND
                dsc.kelas_id = ?
            JOIN students s ON 
	            dsc.kelas_id = s.kelas_id AND
                s.id = ?
            LEFT JOIN student_grades sg ON
	            sg.detail_grades_id = dg.id AND
                s.id = sg.student_id", [$kelas->id, $studentId]);

        // validate if all already graded
        if ($validate[0]->grading != $validate[0]->require_grading) {
            return back()->with('error', 'Penilaian belum diselesaikan');
        }

        // get grading data
        $detail_grades = DetailGrade::with(['grade', 'detailSubjectClass.kelas.students', 'studentGrades' => function ($query) use ($studentId) {
            $query->where('student_id', $studentId);
            $query->orWhereNull('id');
        }])->whereHas('detailSubjectClass', function ($query) use ($kelas) {
            $query->where('kelas_id', $kelas->id);
        })->whereHas('detailSubjectClass.kelas.students', function ($query) use ($studentId) {
            $query->where('id', $studentId);
        })
            ->orderBy('detail_subject_class_id')
            ->orderBy('grade_id')
            ->get();
        if (count($detail_grades) == 0)
            return back()->with('error', 'Semua guru belum mengassign sumatif');

        $detailSubjectClassTemp = $detail_grades[0]->detail_subject_class_id;
        $totalGrades = 0;
        $sum = 0;
        $high = ['grade' => 0, 'desc' => ''];
        $low = ['grade' => 100, 'desc' => ''];
        foreach ($detail_grades as $grade) {
            if ($grade->detail_subject_class_id != $detailSubjectClassTemp) {
                $detailSubjectClassTemp = $grade->detail_subject_class_id;
            } else {
                if ($grade->grade->slug != 'SAS') {
                    $totalGrades += $grade->studentGrades[0]->grade ?? 0;
                    $high = [
                        'grade' => ($grade->studentGrades[0]->grade ?? 0) > $high['grade'] ? ($grade->studentGrades[0]->grade ?? 0) : $high['grade'],
                        'desc' => ($grade->studentGrades[0]->grade ?? 0) > $high['grade'] ? ($grade->high_description) : $high['desc']
                    ];
                    $low = [
                        'grade' => ($grade->studentGrades[0]->grade ?? 0) < $low['grade'] ? ($grade->studentGrades[0]->grade ?? 0) : $low['grade'],
                        'desc' => ($grade->studentGrades[0]->grade ?? 0) < $low['grade'] ? ($grade->low_description) : $low['desc']
                    ];
                    $sum++;
                } else {
                    $totalGrades = (($totalGrades / $sum) + ($grade->studentGrades && count($grade->studentGrades) > 0 ? $grade->studentGrades[0]->grade : 0)) / 2;
                    $sum = 0;
                    $grades[] = [
                        'detail_subject_class' => DetailSubjectClass::with(['detail_subject.subject', 'detail_subject.teacher', 'detailGrades'])->where('id', $detailSubjectClassTemp)->first(),
                        'high' => $high,
                        'low' => $low,
                        'np' => $totalGrades
                    ];
                    $totalGrades = 0;
                    $high = ['grade' => 0, 'desc' => ''];
                    $low = ['grade' => 100, 'desc' => ''];
                }
            }
        }

        return view('teacher.wali.rapor', [
            'title' => 'Rapor',
            'grades' => $grades,
            'student' => Student::find($studentId),
            'kelas' => $kelas,
            'period' => Period::where('default', 1)->first(),
            'extras' => DetailExtracurricular::with('extracurricular')->where('student_id', $studentId)->get()
        ]);
    }
}
