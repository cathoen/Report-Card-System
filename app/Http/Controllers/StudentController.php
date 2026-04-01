<?php

namespace App\Http\Controllers;

use App\Imports\StudentsImport;
use App\Models\DetailGrade;
use App\Models\Extracurricular;
use App\Models\Kelas;
use App\Models\Period;
use App\Models\Student;
use App\Models\DetailSubjectClass;
use App\Utils\HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    use HttpResponse;

    public function getStudentsData($periodId)
    {
        $period = Period::find($periodId);
        $students = Student::with(['kelas.period', 'extracurriculars'])->whereHas('kelas', function ($query) use ($periodId) {
            $query->where('period_id', $periodId);
        })->get();

        $data['kelas'] = Kelas::where('period_id', $period->id)->get();
        $data['extra'] = Extracurricular::where('period_id', $period->id)->get();
        if ($period->default == 1) {
            $data['students'] = $students->map(function ($student) {
                return [
                    'no_induk' => $student->no_induk,
                    'nama' => $student->nama,
                    'kelas' => $student->kelas->kelas . '-' . $student->kelas->paralel,
                    'extra' => implode(', ', $student->extracurriculars->map(function ($extra) {
                        return $extra->name;
                    })->toArray()),
                    'action' => '<button
                            id="edit-btn"
                            value="' . $student->id . '"
                            type="button"
                            onclick="edit(this)"
                            data-te-ripple-init
                            data-te-ripple-color="light"
                            data-te-toggle="modal"
                            data-te-target="#editModal"
                            class="message-btn inline-block rounded-full bg-[#f59e0b] text-white p-1.5 mr-1 uppercase leading-normal shadow-[0_4px_9px_-4px_#3b71ca] transition duration-150 ease-in-out hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.3),0_4px_18px_0_rgba(59,113,202,0.2)] dark:shadow-[0_4px_9px_-4px_rgba(59,113,202,0.5)] dark:hover:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:focus:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)] dark:active:shadow-[0_8px_9px_-4px_rgba(59,113,202,0.2),0_4px_18px_0_rgba(59,113,202,0.1)]">
                            <svg class="w-4 h-4 fill-[#ffffff]" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                            <path d="M410.3 231l11.3-11.3-33.9-33.9-62.1-62.1L291.7 89.8l-11.3 11.3-22.6 22.6L58.6 322.9c-10.4 10.4-18 23.3-22.2 37.4L1 480.7c-2.5 8.4-.2 17.5 6.1 23.7s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L387.7 253.7 410.3 231zM160 399.4l-9.1 22.7c-4 3.1-8.5 5.4-13.3 6.9L59.4 452l23-78.1c1.4-4.9 3.8-9.4 6.9-13.3l22.7-9.1v32c0 8.8 7.2 16 16 16h32zM362.7 18.7L348.3 33.2 325.7 55.8 314.3 67.1l33.9 33.9 62.1 62.1 33.9 33.9 11.3-11.3 22.6-22.6 14.5-14.5c25-25 25-65.5 0-90.5L453.3 18.7c-25-25-65.5-25-90.5 0zm-47.4 168l-144 144c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l144-144c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6z"></path>

                            </svg>
                        </button>'
                ];
            })->toArray();

            $data['columns'] = [
                [
                    'label' => 'No induk',
                    'field' => 'no_induk',
                ],
                [
                    'label' => 'Nama',
                    'field' => 'nama',
                ],
                [
                    'label' => 'Kelas',
                    'field' => 'kelas',
                ],
                [
                    'label' => 'Ekstrakurikuler',
                    'field' => 'extra',
                ],
                [
                    'label' => 'Action',
                    'field' => 'action',
                ],
            ];
        } else {
            $data['students'] = $students->map(function ($student) {
                return [
                    'no_induk' => $student->no_induk,
                    'nama' => $student->nama,
                    'kelas' => $student->kelas->kelas . '-' . $student->kelas->paralel,
                    'extra' => implode(', ', $student->extracurriculars->map(function ($extra) {
                        return $extra->name;
                    })->toArray())
                ];
            })->toArray();

            $data['columns'] = [
                [
                    'label' => 'No induk',
                    'field' => 'no_induk',
                ],
                [
                    'label' => 'Nama',
                    'field' => 'nama',
                ],
                [
                    'label' => 'Kelas',
                    'field' => 'kelas',
                ],
                [
                    'label' => 'Ekstrakurikuler',
                    'field' => 'extra',
                ]
            ];
        }

        return $this->success('Berhasil melakukan fetch data', $data);
    }

    public function getStudentsGrade($id)
    {
        return $this->success('Berhasil melakukan fetch data', DetailGrade::with('student_grades')->where('id', $id)->first());
    }

    public function view(Request $request)
    {
        return view('admin.students.students', [
            'title' => 'Data Siswa',
            'students' => Student::with(['kelas', 'extracurriculars'])->get(),
            'kelas' => Kelas::all(),
            'extras' => Extracurricular::all(),
            'period' => Period::find(Period::getActivePeriodId())
        ]);
    }

    public function excel()
    {
        $file = public_path() . '/template/students.xlsx';

        $headers = [
            'Content-Type' => 'application/pdf',
        ];

        return response()->download($file, 'Template_Students.xlsx', $headers);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx'
        ]);

        if ($valid->fails()) {
            return back()->with('error', $valid->errors()->first());
        }
        if ($request->hasFile('file')) {
            $import = new StudentsImport();

            Excel::import($import, $request->file('file'));

            $message = '';
            if (count($import->errors) > 0) {
                $message = 'Baris yang error : ' . implode(', ', $import->errors);
            }

            return back()->with('success', 'Berhasil mengimportkan excel. ' . $message);
        }

        return back()->with('error', 'No file found');
    }

    public function viewStudentClass()
    {
        return view('admin.students.assign-student-class', [
            'title' => 'Assign Siswa ke Kelas',
            'students' => Student::whereNull('kelas_id')->whereHas('kelas', function ($query) {
                $query->where('period_id', Period::getActivePeriodId());
            })->orderBy('no_induk')->get(),
            'kelas' => Kelas::where('period_id', Period::getActivePeriodId())->with('students')->get()
        ]);
    }

    public function storeClass(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'students' => 'required|array',
            'kelas' => 'required|exists:kelas,id'
        ], [
            'students.required' => 'Siswa harus diisi',
            'students.required' => 'Belum ada siswa yang dipilih',
            'kelas.required' => 'Kelas harus dipilih',
            'kelas.exists' => 'Kelas invalid / belum dipilih'
        ]);

        if ($valid->fails()) {
            return $this->error($valid->errors()->first());
        }

        $student_db = Student::where('kelas_id', $request->kelas)->select('id', 'nama')->get()->toArray();
        $students = collect($request->students)->merge($student_db)->sortBy('nama')->pluck('id');

        $error_data = [];
        $i = 1;
        foreach ($students->all() as $student) {
            $data_student = Student::find($student);

            if (!$data_student) {
                $error_data[] = $student;
            } else {
                try {
                    $data_student->update([
                        'no_absen' => $i++,
                        'kelas_id' => $request->kelas
                    ]);
                } catch (\Exception $e) {
                    $error_data[] = $student;
                    Log::info($e->getMessage());
                }
            }
        }

        $message = 'Berhasil menambahkan siswa ke kelas terpilih ! ';

        if (count($error_data) > 0) {
            $error_data = implode(', ', $error_data);
            $message = $message . 'ID siswa yang gagal tersimpan : ' . $error_data . ' Silahkan hubungi administrator website ini !';
        }

        return $this->success($message);
    }

    public function viewStudentExtra()
    {
        return view('admin.students.assign-student-extra', [
            'title' => 'Assign siswa ke Ekstrakurikuler',
            'students' => Student::with(['extracurriculars'])->whereHas('kelas', function($query) {
                $query->where('period_id', Period::getActivePeriodId());
            })->orderBy('no_induk')->get(),
            'extras' => Extracurricular::where('period_id', Period::getActivePeriodId())->with('students')->get()
        ]);
    }

    public function storeExtra(Request $request)
    {
        $valid = Validator::make($request->all(), [
            'students' => 'required|array',
            'extra' => 'required|exists:extracurriculars,id'
        ], [
            'students.required' => 'Siswa harus diisi',
            'students.required' => 'Belum ada siswa yang dipilih',
            'extra.required' => 'Extra harus dipilih',
            'extra.exists' => 'Extra invalid / belum dipilih'
        ]);

        if ($valid->fails()) {
            return response()->json([
                'success' => false,
                'error_message' => $valid->errors()->first()
            ]);
        }

        $error_data = [];
        foreach ($request->students as $student) {
            $data_student = Student::find($student);

            if (!$data_student) {
                $error_data[] = $student;
            } else {
                try {
                    $data_student->extracurriculars()->attach($request->extra);
                } catch (\Exception $e) {
                    $error_data[] = $student;
                    Log::info($e->getMessage());
                }
            }
        }

        $message = 'Berhasil menambahkan siswa ke kelas terpilih ! ';

        if (count($error_data) > 0) {
            $error_data = implode(', ', $error_data);
            $message = $message . 'ID siswa yang gagal tersimpan : ' . $error_data . ' Silahkan hubungi administrator website ini !';
        }

        return $this->success($message);
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            $this->error('Data siswa tidak ditemukan !');
        }

        $valid = Validator::make($request->all(), [
            'no_induk' => 'required|integer',
            'nama' => 'required|string',
            'kelas' => 'required|exists:kelas,id',
            'extra' => 'required|array'
        ]);

        if ($valid->fails()) {
            return $this->error($valid->errors()->first());
        }

        try {
            $student->update([
                'nama' => $request->nama,
                'no_induk' => $request->no_induk,
                'kelas_id' => $request->kelas
            ]);
        } catch (\Exception $e) {
            Log::info($e->getMessage());
            return $this->error($e->getMessage());
        }

        $student->extracurriculars()->detach();

        $error_extra = [];
        foreach ($request->extra as $extra) {
            try {
                $student->extracurriculars()->attach($extra, [
                    'period_id' => Period::where('year', 2024)->first()->id
                ]);
            } catch (\Exception $e) {
                Log::info($e->getMessage());
                $error_extra[] = $extra;
            }
        }

        $message = 'Berhasil melakukan update ! ';

        if (count($error_extra) > 0) {
            $error_extra = implode(', ', $error_extra);
            $message = $message . 'Extra ini gagal tersimpan : ' . $error_extra . ' pada siswa Silahkan hubungi administrator website ini !';
        }

        return $this->success($message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
