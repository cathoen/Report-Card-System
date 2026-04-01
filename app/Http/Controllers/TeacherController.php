<?php

namespace App\Http\Controllers;

use App\Models\Period;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Grade;
use App\Models\Extracurricular;
use App\Models\Kelas;
use App\Models\DetailSubjectClass;
use App\Models\StudentGrade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailGrade;
use App\Models\DetailSubject;
use App\Utils\HttpResponse;
use Exception;
use Illuminate\Support\Facades\Log;

class TeacherController extends Controller
{
    use HttpResponse;
    public function index()
    {
        $teachers = Teacher::all();
        $subjects = Subject::all();
        return view('admin.teachers', ['title' => 'Data Guru', 'teachers' => $teachers, 'subjects' => $subjects]);
    }

    public function create(Request $request)
    {
        $validator = [
            'nama' => 'required|string|min:3|max:255',
            'no_induk' => 'required|unique:teachers|numeric|digits:8',
            'password' => 'required|string|min:6',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'string' => ':attribute harus berupa string',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
            'unique' => ':attribute sudah terdaftar',
            'numeric' => ':attribute harus berupa angka',
            'digits' => ':attribute harus :digits digit',
        ];

        $attributes = [
            'nama' => 'Nama',
            'no_induk' => 'No. Induk',
            'password' => 'Password',
        ];

        $valid = Validator::make($request->only(['nama', 'no_induk', 'password']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return redirect()->route('admin.teachers')->with('error', $valid->errors()->first());
        }

        $teacher = new Teacher();
        $teacher->nama = $request->nama;
        $teacher->no_induk = $request->no_induk;
        $teacher->password = bcrypt($request->password);
        $teacher->save();
        return redirect()->route('admin.teachers')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function update(Request $request)
    {
        $validator = [
            'nama' => 'required|string|min:3|max:255',
            'no_induk' => 'required|numeric|digits:8',
        ];

        $messages = [
            'required' => ':attribute harus diisi',
            'string' => ':attribute harus berupa string',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
            'numeric' => ':attribute harus berupa angka',
            'digits' => ':attribute harus :digits digit',
        ];

        $attributes = [
            'nama' => 'Nama',
            'no_induk' => 'No. Induk',
        ];

        $valid = Validator::make($request->only(['nama', 'no_induk']), $validator, $messages, $attributes);

        if ($valid->fails()) {
            return response()->json(['error' => $valid->errors()->first()]);
        }

        $teacher = Teacher::find($request->id);
        $teacher->nama = $request->nama;
        $teacher->no_induk = $request->no_induk;
        $teacher->save();
        return response()->json(['success' => 'Data guru berhasil diubah']);
    }

    public function delete(Request $request)
    {
        $teacher = Teacher::find($request->id);

        if ($teacher->subjects()->count() > 0) {
            return response()->json(['error' => 'Guru ini masih mengajar di beberapa mata pelajaran']);
        }

        $teacher->delete();
        return response()->json(['success' => 'Data guru berhasil dihapus']);
    }

    public function assignSubject(Request $request)
    {
        $messages = [
            'required' => ':attribute harus diisi',
            'array' => ':attribute harus berupa array',
            'exists' => ':attribute tidak ditemukan',
        ];

        $attributes = [
            'teacherIDs' => 'Teachers',
            'subjectID' => 'Subject',
        ];

        $valid = Validator::make($request->all(), [
            'teacherIDs' => 'required|array',
            'teacherIDs.*' => 'exists:teachers,id',
            'subjectID' => 'required|exists:subjects,id',
        ], $messages, $attributes);


        if ($valid->fails()) {
            return response()->json(['error' => $valid->errors()->first()]);
        }

        $teacherIDs = $request->teacherIDs;
        $subjectID = $request->subjectID;

        foreach ($teacherIDs as $teacherID) {
            if (DetailSubject::where('teacher_id', $teacherID)->where('subject_id', $subjectID)->count() > 0) {
                continue;
            }
            DetailSubject::create([
                'teacher_id' => $teacherID,
                'subject_id' => $subjectID,
            ]);
        }

        return response()->json(['success' => 'Berhasil assign guru ke mata pelajaran']);
    }

    public function getSubjects($id)
    {
        $periodID = Period::where('default', 1)->first()->id;
        $subjects = DetailSubject::where('teacher_id', $id)->where('status', 1)->get();
        if ($subjects->count() == 0) {
            return response()->json(['error' => 'Guru ini belum mengajar di mata pelajaran manapun']);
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
                                    Mata Pelajaran yang diajar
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
                            ' . $subject->subject->name . '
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

    public function showDataSiswa($subjectId, $kelasId)
    {
        $activePeriod = Kelas::with('period')->where('id', $kelasId)->first()->period;

        $detailSubjectClass = DetailSubjectClass::with(['detail_subject', 'detail_subject.subject', 'kelas'])
            ->where('detail_subject_id', $subjectId)
            ->where('kelas_id', $kelasId)
            ->whereHas('kelas', function ($query) use ($activePeriod) {
                $query->where('period_id', $activePeriod->id);
            })
            ->first();

        $sumatifs = DetailGrade::where('detail_subject_class_id', $detailSubjectClass->id)
            ->with(['grade', 'detailSubjectClass.kelas.period'])
            ->join('grades', 'detail_grades.grade_id', '=', 'grades.id')
            ->orderByRaw("CASE WHEN grades.nama = 'SAS' THEN 1 ELSE 0 END, grades.nama ASC")
            ->select('detail_grades.*')
            ->get();

        $students = Student::with(['studentGrades' => function ($query) use ($sumatifs) {
            $query->whereIn('detail_grades_id', $sumatifs->pluck('id'));
        }])
            ->where('kelas_id', $detailSubjectClass->kelas_id)
            ->whereHas('kelas', function ($query) use ($activePeriod) {
                $query->where('period_id', $activePeriod->id);
            })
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

        return view('teacher.sumatif', [
            'title' => 'Siswa Kelas ' . $detailSubjectClass->kelas->kelas . $detailSubjectClass->kelas->paralel  . ' - ' .  $detailSubjectClass->detail_subject->subject->name,
            'sumatifs' => $sumatifs,
            'students' => $students,
            'studentsNP' => $studentsNP,
            'detailSubjectClass' => $detailSubjectClass,
            'period' => $activePeriod
        ]);
    }

    public function showScores($studentId, $kelasId)
    {
        // Dapatkan periode aktif
        $activePeriod = Period::where('default', 1)->firstOrFail();

        // Dapatkan semua sumatif (sumatif 1-10)
        $sumatifs = Grade::all();

        // Ambil semua pelajaran
        $subject = Subject::all();

        // Ambil detail pelajaran terkait periode aktif dan mata pelajaran
        $detailSubject = DetailSubject::where('period_id', $activePeriod->id)
            ->where('subject_id', $subject->id)
            ->firstOrFail();

        // Ambil semua detail pelajaran kelas terkait periode aktif dan mata pelajaran
        $detailSubjectClasses = DetailSubjectClass::where('period_id', $activePeriod->id)
            ->where('detail_subject_id', $detailSubject->id)
            ->get();

        // Ambil semua sumatif (sumatif 1-10)
        $sumatifs = Grade::all();

        // Ambil semua detail penilaian terkait mata pelajaran
        $detailGrades = DetailGrade::whereIn('detail_subject_class_id', $detailSubjectClasses->pluck('id'))
            ->whereIn('grade_id', $sumatifs->pluck('id'))
            ->where('period_id', $activePeriod->id)
            ->get();

        // Ambil semua nilai siswa terkait detail penilaian
        $studentGrades = StudentGrade::whereIn('detail_grades_id', $detailGrades->pluck('id'))
            ->where('period_id', $activePeriod->id)
            ->with([
                'student' => function ($query) {
                    $query->select('id', 'nama', 'kelas_id'); // Pilih hanya kolom yang diperlukan
                },
                'detailGrade' => function ($query) {
                    $query->select('id', 'detail_subject_class_id', 'grade_id'); // Pilih hanya kolom yang diperlukan
                }
            ])
            ->get()
            ->groupBy('student.id'); // Mengelompokkan berdasarkan siswa


        // Kembalikan data ke tampilan
        return view('teacher.nilai', [
            'title' => 'Nilai Mata Pelajaran',
            'subject' => $subject,
            'grades' => $studentGrades,
        ]);
    }

    public function deleteSubject(Request $request)
    {
        $subject = DetailSubject::where('id', $request->id)->first();

        if ($subject->detailSubjectClasses->count() > 0) {
            return response()->json(['error' => 'Data mata pelajaran tidak bisa dihapus karena sudah diassign ke kelas']);
        }
        $subject->delete();
        return response()->json(['success' => 'Data mata pelajaran berhasil dihapus']);
    }

    public function home()
    {
        $nama = Auth::guard('teacher')->user()->nama;
        return view('teacher.home', [
            'title' => 'Home',
            'nama' => $nama
        ]);
    }

    public function subjects()
    {
        $activePeriod = Period::where('default', 1)->first();

        return view('teacher.subjects', ['period' => $activePeriod, 'title' => 'Data mata pelajaran']);
    }

    public function getSubjectsFromPeriod($periodId)
    {
        $teacher = auth()->user();
        $subjects = DetailSubject::with(['subject', 'kelas' => function ($query) use ($periodId) {
            $query->where('period_id', $periodId);
        }, 'kelas.detailSubjectClass.detailGrades'])
            ->where('teacher_id', $teacher->id)
            ->get()
            ->filter(fn($subject) => $subject->kelas->isNotEmpty())
            ->sortBy([
                fn($subject) => $subject->kelas->first()->kelas ?? '',
                fn($subject) => $subject->kelas->first()->paralel ?? '',
                fn($subject) => $subject->subject->name ?? '',
            ]);

        return response()->json([
            'status' => 'success',
            'data' => $subjects
        ]);
    }

    public function sync(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'year' => 'required|numeric',
            'semester' => 'required|numeric|between:1,2',
            'class' => 'required|numeric|between:7,9',
            'detail_subject_id' => 'required|uuid'
        ]);

        if ($valid->fails()) {
            return $this->error($valid->errors()->first());
        }

        // Find detail subject class in the period
        $detailSubjectClass = DetailSubjectClass::whereHas('kelas', function ($query) use ($request) {
            $query->where('kelas', $request->class); // cari kelas sesuai req
        })->whereHas('kelas.period', function ($query) use ($request) {
            $query->where('year', $request->year); // cari tahun dan smt sesuai req
            $query->where('semester', $request->semester);
        })->whereHas('detail_subject', function ($query) use ($request) {
            $query->where('id', $request->detail_subject_id); // cari mapel
        })->first();

        if (!$detailSubjectClass) {
            return $this->error('Anda tidak mengajar mata pelajaran ini pada kelas ' . $request->class . ' tahun ' . $request->year . ' semester ' . $request->semester);
        }

        $detailGrades = DetailGrade::with('grade')->where('detail_subject_class_id', $detailSubjectClass->id)->whereHas('grade', function ($query) {
            $query->where('slug', '!=', 'SAS');
        })->get();
        if (count($detailGrades) <= 0) {
            return $this->error('Anda tidak melakukan assign sumatif pada mata pelajaran ini pada kelas ' . $request->class . ' tahun ' . $request->year . ' semester ' . $request->semester);
        }

        $detailSubjectClass = DetailSubjectClass::whereHas('kelas', function ($query) use ($request) {
            $query->where('kelas', $request->class); // cari kelas sesuai req
        })->whereHas('kelas.period', function ($query) { // cari period skrg
            $query->where('id', Period::getActivePeriodId());
        })->whereHas('detail_subject', function ($query) use ($request) {
            $query->where('id', $request->detail_subject_id); // cari mapel
        })->first();

        $errors = [];
        foreach ($detailGrades as $detailGrade) {
            try {
                DetailGrade::create([
                    'detail_subject_class_id' => $detailSubjectClass->id,
                    'grade_id' => $detailGrade->grade_id,
                    'high_description' => $detailGrade->high_description,
                    'low_description' => $detailGrade->low_description
                ]);
            } catch (Exception $e) {
                $errors[] = $detailGrade->grade->nama;
                Log::error('Sync detail grades', $e->getMessage());
            }
        }

        return $this->success('Berhasil sinkronisasi' . (count($errors) > 0 ? implode(', ', $errors) : ''));
    }
}
