<?php

namespace App\Http\Controllers;

use App\Models\DetailExtracurricular;
use App\Models\DetailGrade;
use App\Models\DetailSubject;
use App\Models\DetailSubjectClass;
use App\Models\Grade;
use App\Models\Kelas;
use App\Models\Period;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ClassController extends Controller
{
    public function index()
    {
        $classes = Kelas::where('period_id', Period::getActivePeriodId())->with('wali_kelas')->get();
        $teachers = Teacher::all();
        $subjects = DetailSubject::with('subject')->with('teacher')->get();
        $periods = Period::all();

        return view('admin.classes.classes', ['title' => 'Data Kelas', 'classes' => $classes, 'teachers' => $teachers, 'subjects' => $subjects, 'periods' => $periods]);
    }

    public function getClasses($period)
    {
        $classes = Kelas::where('period_id', $period)->with('wali_kelas')->get();

        return response()->json(['success' => $classes]);
    }

    public function getClassStudents($id)
    {
        $class = Kelas::with('period')->where('id', $id)->first();
        return view('admin.classes.students', [
            'students' => Student::where('kelas_id', $id)->orderBy('no_absen')->get(),
            'title' => 'Data siswa kelas ' . $class->kelas . '-' . $class->paralel,
            'class' => $class
        ]);
    }

    public function getClassStudentRapor($kelasId, $studentId)
    {
        $teacher = Teacher::whereHas('kelas', function($query) use ($kelasId) {
            $query->where('id', $kelasId);
        })->first();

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
            'extras' => DetailExtracurricular::with('extracurricular')->where('student_id', $studentId)->get(),
            'wali' => $teacher->nama
        ]);
    }


    public function create(Request $request)
    {
        $validator = [
            'kelas' => 'required|string|min:1|max:255',
            'paralel' => 'required|string|min:1|max:1|in:A,B,C,D,E,F,G,H,I,J,K,L,M,N,O,P,Q,R,S,T,U,V,W,X,Y,Z',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'string' => ':attribute harus berupa string',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
            'in' => ':attribute tidak valid',
        ];

        $attributes = [
            'kelas' => 'Kelas',
            'paralel' => 'Paralel',
        ];

        $valid = Validator::make($request->only(['kelas', 'paralel']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return redirect()->route('admin.classes')->with('error', $valid->errors()->first());
        }

        $periodID = Period::where('default', 1)->first()->id;

        if (!$periodID) {
            return response()->json(['error' => 'Tidak ada periode aktif']);
        }

        $class = Kelas::where('kelas', $request->kelas)
            ->where('paralel', $request->paralel)
            ->where('period_id', $periodID)
            ->first();

        if ($class) {
            return redirect()->route('admin.classes')->with('error', 'Kelas sudah ada');
        }

        $class = new Kelas();
        $class->kelas = $request->kelas;
        $class->paralel = $request->paralel;
        $class->period_id = $periodID;
        $class->save();
        return redirect()->route('admin.classes')->with('success', 'Data kelas berhasil ditambahkan');
    }

    public function delete(Request $request)
    {
        $class = Kelas::find($request->id);

        if (!$class) {
            return response()->json(['error' => 'Kelas tidak ditemukan']);
        }

        if (DetailSubjectClass::where('kelas_id', $request->id)->count() > 0) {
            return response()->json(['error' => 'Kelas tidak dapat dihapus karena sudah terassign dengan mata pelajaran']);
        }

        $class->delete();
        return response()->json(['success' => 'Berhasil delete kelas']);
    }

    public function assignWaliKelas(Request $request, Kelas $class)
    {
        $validator = [
            'teacher_id' => 'required|exists:teachers,id',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'exists' => ':attribute tidak valid',
        ];

        $attributes = [
            'teacher_id' => 'Wali Kelas',
        ];

        $valid = Validator::make($request->only(['teacher_id']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return response()->json(['error' => $valid->errors()->first()]);
        }

        if (!$class->find($request->id)) {
            return response()->json(['error' => 'Kelas tidak ditemukan']);
        }

        $waliKelas = Kelas::where('wali_kelas', $request->teacher_id)
            ->where('period_id', Period::getActivePeriodId())
            ->first();
        if ($waliKelas) {
            return response()->json(['error' => 'Guru ini sudah menjadi wali kelas di kelas lain']);
        }

        $class = Kelas::find($request->id);
        $class->wali_kelas = $request->teacher_id;
        $class->save();
        return response()->json(['success' => 'Berhasil assign wali kelas']);
    }

    public function assignSubject(Request $request)
    {
        $messages = [
            'required' => ':attribute harus diisi',
            'array' => ':attribute harus berupa array',
            'exists' => ':attribute tidak ditemukan',
        ];

        $attributes = [
            'classIDs' => 'Classes',
            'subjectIDs' => 'Subjects',
        ];

        $valid = Validator::make($request->all(), [
            'classIDs' => 'required|array',
            'classIDs.*' => 'exists:kelas,id',
            'subjectIDs' => 'required|array',
            'subjectIDs.*' => 'exists:detail_subjects,id',
        ], $messages, $attributes);

        if ($valid->fails()) {
            return response()->json(['error' => $valid->errors()->first()]);
        }

        $classIDs = $request->classIDs;
        $subjectIDs = $request->subjectIDs;

        $periodID = Period::where('default', 1)->first()->id;

        if (!$periodID) {
            return response()->json(['error' => 'Tidak ada periode aktif']);
        }

        foreach ($classIDs as $classID) {
            foreach ($subjectIDs as $detail_subjectID) {
                if (DetailSubjectClass::where('kelas_id', $classID)
                    ->where('detail_subject_id', $detail_subjectID)
                    ->exists()
                ) {
                    continue;
                }

                $subject = DetailSubject::find($detail_subjectID);

                $detailSubjectClass = DetailSubjectClass::join('detail_subjects', 'detail_subject_class.detail_subject_id', '=', 'detail_subjects.id')
                    ->join('subjects', 'detail_subjects.subject_id', '=', 'subjects.id')
                    ->where('detail_subjects.subject_id', $subject->subject_id)
                    ->where('detail_subject_class.kelas_id', $classID)
                    ->exists();

                $subjectName = $subject->subject->name;
                $kelas = Kelas::find($classID);

                if ($detailSubjectClass) {
                    return response()->json([
                        'error' => "Mata pelajaran $subjectName sudah diassign ke kelas $kelas->kelas $kelas->paralel"
                    ]);
                }

                DetailSubjectClass::create([
                    'kelas_id' => $classID,
                    'detail_subject_id' => $detail_subjectID,
                ]);

                $detailSubjectClass = DetailSubjectClass::where('kelas_id', $classID)
                    ->where('detail_subject_id', $detail_subjectID)
                    ->first();

                DetailGrade::create([
                    'detail_subject_class_id' => $detailSubjectClass->id,
                    'grade_id' => Grade::where('nama', 'SAS')->first()->id,
                ]);
            }
        }

        return response()->json(['success' => 'Berhasil assign mata pelajaran ke kelas']);
    }


    public function getSubjects($id)
    {
        // no need period id
        $subjects = DetailSubjectClass::where('kelas_id', $id)->with('detail_subject')->get();
        if ($subjects->count() == 0) {
            return response()->json(['error' => 'Kelas ini belum memiliki mata pelajaran']);
        }
        $html = '<div class="flex flex-col">
                    <div class="overflow-x-hidden sm:-mx-6 lg:-mx-8">
                        <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
                        <div class="overflow-hidden">
                            <table
                            class="min-w-full border border-neutral-200 text-center text-sm font-light text-surface dark:border-white/10 dark:text-white">
                            <thead
                                class="border-b border-neutral-200 font-medium dark:border-white/10">
                                <tr>
                                <th
                                    scope="col"
                                    class="border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                                    Mata Pelajaran
                                </th>
                                <th
                                    scope="col"
                                    class="border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                                    Guru
                                </th>
                                <th
                                    scope="col"
                                    class="border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                                    Action
                                </th>
                                </tr>
                            </thead>
                            <tbody>';
        foreach ($subjects as $subject) {
            $html .= '<tr class="border-b border-neutral-200 dark:border-white/10">
                        <td
                            class="whitespace-nowrap border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                           ' . $subject->detail_subject->subject->name . '
                        </td>
                        <td
                            class="whitespace-nowrap border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                             ' . $subject->detail_subject->teacher->nama . '
                        </td>
                         <td
                            class="whitespace-nowrap border-e border-neutral-200 px-6 py-4 dark:border-white/10">
                            <button type="button" data-id="' . $subject->id . '" data-te-ripple-init
                            data-te-ripple-color="light"
                            data-te-toggle="tooltip"
                            title="Delete Group"
                            class="delete-subject-btn message-btn inline-block rounded-full bg-red-500 text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">

                            <!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
                            <path d="M135.2 17.7C140.6 6.8 151.7 0 163.8 0H284.2c12.1 0 23.2 6.8 28.6 17.7L320 32h96c17.7 0 32 14.3 32 32s-14.3 32-32 32H32C14.3 96 0 81.7 0 64S14.3 32 32 32h96l7.2-14.3zM32 128H416V448c0 35.3-28.7 64-64 64H96c-35.3 0-64-28.7-64-64V128zm96 64c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16zm96 0c-8.8 0-16 7.2-16 16V432c0 8.8 7.2 16 16 16s16-7.2 16-16V208c0-8.8-7.2-16-16-16z"></path>

                            </svg>
                            </button>
                            <button type="button" value="' . $subject->id . '" data-te-ripple-init onclick="showSubjectProgress(this)"
                            data-te-ripple-color="light"
                            data-te-toggle="tooltip"
                            title="Lihat Progress"
                            class="inline-block rounded-full bg-green-500 text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path d="M448 160l-128 0 0-32 128 0 0 32zM48 64C21.5 64 0 85.5 0 112l0 64c0 26.5 21.5 48 48 48l416 0c26.5 0 48-21.5 48-48l0-64c0-26.5-21.5-48-48-48L48 64zM448 352l0 32-256 0 0-32 256 0zM48 288c-26.5 0-48 21.5-48 48l0 64c0 26.5 21.5 48 48 48l416 0c26.5 0 48-21.5 48-48l0-64c0-26.5-21.5-48-48-48L48 288z"/></svg>
                            </button>
                        </td>
              </tr>';
        }
        $html .= '</tbody>
                        </table>
                    </div>
                    </div>
                </div>
                </div>';


        return response()->json(['success' => $html]);
    }

    public function deleteSubject(Request $request)
    {
        $detailSubjectClass = DetailSubjectClass::find($request->id);

        if ($detailSubjectClass->kelas()->first()->period_id != Period::getActivePeriodId()) {
            return response()->json(['error' => 'Data mata pelajaran tidak bisa dihapus karena periode tidak aktif']);
        }

        if ($detailSubjectClass->detailGrades->isNotEmpty()) {
            foreach ($detailSubjectClass->detailGrades as $detailGrade) {
                if ($detailGrade->studentGrades->isNotEmpty()) {
                    return response()->json(['error' => 'Data mata pelajaran tidak bisa dihapus karena beberapa nilai sudah diassign']);
                }
            }
        }

        $detailSubjectClass->delete();
        return response()->json(['success' => 'Data mata pelajaran berhasil dihapus']);
    }

    public function sync(Request $request)
    {
        $periodSync = $request->period;
        $periodNow = Period::where('default', 1)->first()->id;

        $kelasSync = Kelas::where('period_id', $periodSync)->get();

        foreach ($kelasSync as $kelas) {
            $kelasNow =  Kelas::where('kelas', $kelas->kelas)->where('paralel', $kelas->paralel)->where('period_id', $periodNow)->first();

            if (!$kelasNow) {
                continue;
            }

            $detailSubjectClasses = DetailSubjectClass::where('kelas_id', $kelas->id)->get();

            foreach ($detailSubjectClasses as $detail) {
                // cek apakah detail subject class sudah ada di kelas aktif
                $exists = DetailSubjectClass::where('kelas_id', $kelasNow->id)
                    ->where('detail_subject_id', $detail->detail_subject_id)
                    ->exists();

                if (!$exists) {
                    // cek apakah mapel ini sudah ada tapi diajar oleh guru lain
                    $subject = DetailSubject::where('id', $detail->detail_subject_id)->first();

                    $detailSubjectClass = DetailSubjectClass::join('detail_subjects', 'detail_subject_class.detail_subject_id', '=', 'detail_subjects.id')
                        ->join('subjects', 'detail_subjects.subject_id', '=', 'subjects.id')
                        ->where('detail_subjects.subject_id', $subject->subject_id)
                        ->where('detail_subject_class.kelas_id', $kelasNow->id)
                        ->first();

                    if (!$detailSubjectClass) {
                        DetailSubjectClass::create([
                            'kelas_id' => $kelasNow->id,
                            'detail_subject_id' => $detail->detail_subject_id,
                        ]);

                        $detailSubjectClass = DetailSubjectClass::where('kelas_id', $kelasNow->id)
                            ->where('detail_subject_id', $detail->detail_subject_id)
                            ->first();

                        DetailGrade::create([
                            'detail_subject_class_id' => $detailSubjectClass->id,
                            'grade_id' => Grade::where('nama', 'SAS')->first()->id,
                        ]);
                    }
                }
            }
        }

        return response()->json(['success' => 'Berhasil sinkronisasi data']);
    }
}
