@extends('layout.main')

@section('content')
    @if (session()->has('error'))
        <script>
            Swal.fire('Error', '{{ session('error') }}', 'error')
        </script>
    @endif

    <h1 class="mt-3 mb-5 text-2xl font-bold text-center">
        {{ $period->year . ' Semester ' . $period->semester }}
    </h1>
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        @if ($period->default == 1)
            <div class="w-full">
                <button
                    class="inline-block rounded bg-primary ms-2 mt-5 px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 motion-reduce:transition-none"
                    onclick="openEditSumatifModal()">
                    Edit Sumatif
                </button>
                @if (count($sumatifs) <= 1)
                    <button type="button" onclick="sync()"
                        class="inline-block rounded bg-success ms-2 mt-5 px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-success-3 transition duration-150 ease-in-out hover:bg-success-accent-300 hover:shadow-success-2 focus:bg-success-accent-300 focus:shadow-success-2 focus:outline-none focus:ring-0 active:bg-success-600 active:shadow-success-2 motion-reduce:transition-none">
                        Sinkronisasi
                    </button>
                @endif
            </div>

            <div id="editSumatifModal"
                class="fixed inset-0 z-50 hidden overflow-y-auto bg-gray-500 bg-opacity-75 flex justify-center items-center">
                <div class="bg-white p-5 rounded-lg shadow-lg w-1/3">
                    <h2 class="text-xl font-semibold">Daftar Sumatif</h2>
                    <h5 class="mb-4">Sumatif hanya bisa dihapus jika tidak ada data nilai siswa</h5>

                    <div class="overflow-y-auto max-h-60 mb-4">
                        <ul id="sumatifList" class="space-y-3">
                            @foreach ($sumatifs as $sumatif)
                                <li class="flex justify-between items-center px-3">
                                    <span>{{ $sumatif->grade->nama }}</span>
                                    <button
                                        class="bg-red-500 text-white px-2 py-1 rounded disabled:bg-gray-300 disabled:cursor-not-allowed"
                                        onclick="deleteSumatif('{{ $sumatif->id }}')"
                                        {{ $sumatif->grade->nama == 'SAS' || ($sumatif->studentGrades && $sumatif->studentGrades->isNotEmpty()) ? 'disabled' : '' }}>
                                        Delete
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <button class="bg-gray-500 text-white px-4 py-2 rounded"
                            onclick="closeEditSumatifModal()">Cancel</button>
                        <button class="bg-blue-500 text-white px-4 py-2 rounded"
                            onclick="document.getElementById('create-sumatif-form').submit();">Create Sumatif</button>
                    </div>
                </div>
            </div>

            <form id="create-sumatif-form" action="{{ route('teacher.sumatif.create', $detailSubjectClass->id) }}"
                method="POST" style="display:none;">
                @csrf
                <input type="hidden" name="dummy_field" value="dummy_value">
            </form>
        @endif

        <div id="datatable" class="relative w-full py-5 z-[2]" data-te-fixed-header="true"></div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        function getPreviousPeriods(currentYear, currentSemester, endYear) {
            const periods = [];

            for (let year = currentYear; year >= endYear; year--) {
                for (let semester = 2; semester >= 1; semester--) {
                    if (year === currentYear && semester >= currentSemester) {
                        continue;
                    }

                    periods.push({
                        year,
                        semester
                    });
                }
            }

            return periods;
        }
        async function sync() {
            const detailSubjectClass = @json($detailSubjectClass);
            let data;

            try {
                const response = await fetch('{{ route('getPeriods') }}', {
                    method: 'GET'
                });
                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                data = await response.json();
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
                return;
            }

            data = data.data;
            const nowPeriod = data.find(item => item.default == 1);
            const periods = getPreviousPeriods(nowPeriod.year, nowPeriod.semester, data[1].year);
            const periodOptions = {};
            periods.forEach(period => {
                periodOptions[period.year + '-' + period.semester] = period.year + ' semester ' + period
                    .semester;
            });
            Swal.fire({
                title: `<h1 class="text-3xl font-bold">Sinkronisasi kelas ${detailSubjectClass.kelas.kelas}${detailSubjectClass.kelas.paralel} - ${detailSubjectClass.detail_subject.subject.name}</h1>`,
                html: `<h1 class="text-2xl font-bold text-start"> Deskripsi </h1>
                <p class="text-start"> Akan melakukan sinkronisasi deskripsi dan jumlah sumatif dalam mata pelajaran <strong>${detailSubjectClass.detail_subject.subject.name}</strong> pada <strong>seluruh kelas ${detailSubjectClass.kelas.kelas} yang anda ajar</strong> berdasarkan periode yang dipilih</p>`,
                input: 'select',
                inputOptions: periodOptions,
                inputPlaceholder: 'Silahkan pilih periode yang tersedia',
                showCancelButton: true,
                confirmButtonText: 'Sinkronisasi!',
                showLoaderOnConfirm: true,
                preConfirm: (period) => {
                    return fetch('{{ route('teacher.subjects.sync') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                year: period.split('-')[0],
                                semester: period.split('-')[1],
                                class: detailSubjectClass.kelas.kelas,
                                detail_subject_id: detailSubjectClass.detail_subject.id
                            })
                        })
                        .then(response => {
                            return response.json();
                        })
                        .then(data => {
                            if (!data.success) {
                                return Swal.showValidationMessage(data.error_message);
                            }
                            return data
                        })
                        .catch(error => {
                            return Swal.showValidationMessage(error.message);
                        })
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log(result);

                    Swal.fire('Success !',
                        result.value.message,
                        'success').then((result) => location
                        .reload());
                }
            })
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        const sumatifs = @json($sumatifs);
        const studentsNP = @json($studentsNP);

        const dataPenilaian = students;

        const columns = [{
                label: "No. Absen",
                field: "no_absen"
            },
            {
                label: "No. Induk",
                field: "no_induk"
            },
            {
                label: "Nama Siswa",
                field: "nama"
            },
            ...sumatifs.map(sumatif => ({
                label: sumatif.grade.slug,
                field: `grade_${sumatif.id}`
            })),
            {
                label: "NP",
                field: "np"
            },
            {
                label: "Deskripsi Rendah",
                field: "low_description"
            },
            {
                label: "Deskripsi Tinggi",
                field: "high_description"
            },
            {
                label: "Deskripsi Gabungan",
                field: "combined_description"
            }
        ];

        function initTable(data) {
            return new te.Datatable(
                dataTable, {
                    columns: columns,
                    rows: data.map(student => {
                        const rowData = {
                            no_absen: student.no_absen,
                            no_induk: student.no_induk,
                            nama: student.nama,
                            np: studentsNP.find(np => np.student.id == student.id)?.np || '-',
                            low_description: getLowDescription(student),
                            high_description: getHighDescription(student),
                            combined_description: getCombinedDescription(student)
                        };

                        sumatifs.forEach(sumatif => {
                            rowData[`grade_${sumatif.id}`] = getGradeInput(student, sumatif);
                        });

                        return rowData;
                    })
                }, {
                    hover: true,
                    stripped: true,
                    html: true
                },
            );
        }

        function getLowDescription(student) {
            const minGrade = student.student_grades?.sort((a, b) => a.grade - b.grade)?.[0];
            return minGrade ? getGradeDescription(minGrade.detail_grades_id, 'low') : '';
        }

        function getHighDescription(student) {
            const maxGrade = student.student_grades?.sort((a, b) => b.grade - a.grade)?.[0];
            return maxGrade ? getGradeDescription(maxGrade.detail_grades_id, 'high') : '';
        }

        function getCombinedDescription(student) {
            return getLowDescription(student) + ' ' + getHighDescription(student);
        }

        function getGradeDescription(detailGradeId, type) {
            return type === 'low' ?
                @json(\App\Models\DetailGrade::all()->pluck('low_description', 'id'))[detailGradeId] :
                @json(\App\Models\DetailGrade::all()->pluck('high_description', 'id'))[detailGradeId];
        }

        function getGradeInput(student, sumatif) {
            const studentGrade = student.student_grades?.find(grade => grade.detail_grades_id == sumatif.id)?.grade || '';
            return sumatif.detail_subject_class.kelas.period.default == 1 ? `<input type="number" name="grade[${sumatif.id}][${student.id}]" 
                   value="${studentGrade}" min="0" max="100" 
                   class="grade-input border rounded p-1 w-16 text-center"
                   data-student-id="${student.id}" data-sumatif-id="${sumatif.id}">` : studentGrade;
        }

        function checkGrade() {
            let inputs = document.querySelectorAll('.grade-input');

            inputs.forEach(input => {
                const detailGradesId = input.getAttribute('data-sumatif-id');
                const studentId = input.getAttribute('data-student-id');
                const penilaian = dataPenilaian.find(item => item.id == studentId).student_grades;

                if (penilaian.length > 0 && penilaian.some(item => item.detail_grades_id == detailGradesId)) {
                    input.value = penilaian.find(item => item.detail_grades_id == detailGradesId).grade
                }
            })
        }

        dataTable.addEventListener('change', (event) => {
            if (event.target.matches("input[name^='grade']")) {
                const input = event.target;
                const detailGradesId = input.getAttribute('data-sumatif-id');
                const studentId = input.getAttribute('data-student-id');
                const grade = input.value;

                if (grade === "") {
                    deleteGrade(detailGradesId, studentId);
                } else {
                    updateGrade(detailGradesId, studentId, grade);
                }
            }
        });

        function updateGrade(detailGradesId, studentId, grade) {
            const formData = new FormData();
            formData.append('detail_grades_id', detailGradesId);
            formData.append('student_id', studentId);
            formData.append('grade', grade);
            formData.append('_token', "{{ csrf_token() }}");

            fetch(`/teacher/subject/${detailGradesId}/sumatif/update-grade`, {
                    method: "POST",
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log("Grade berhasil diperbarui atau ditambahkan");
                        const penilaian = dataPenilaian.find(item => item.id == studentId).student_grades;

                        if (penilaian.length > 0 && penilaian.some(item => item.detail_grades_id == detailGradesId)) {
                            penilaian.find(item => item.detail_grades_id == detailGradesId).grade = grade;
                        } else {
                            penilaian.push({
                                detail_grades_id: detailGradesId,
                                grade: grade
                            });
                        }
                    }
                })
                .catch(error => Swal.fire('Error', error.message, 'error'));
        }

        function deleteGrade(detailGradesId, studentId) {
            fetch(`/teacher/subject/${detailGradesId}/sumatif/delete-grade`, {
                    method: "DELETE",
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        detail_grades_id: detailGradesId,
                        student_id: studentId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) console.log("Grade berhasil dihapus");
                })
                .catch(error => Swal.fire('Error', error.message, 'error'));
        }

        function openEditSumatifModal() {
            document.getElementById('editSumatifModal').classList.remove('hidden');
        }

        function closeEditSumatifModal() {
            document.getElementById('editSumatifModal').classList.add('hidden');
        }

        function deleteSumatif(detailGradesId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Anda tidak dapat memulihkan data ini setelah dihapus!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`/teacher/sumatif/delete/${detailGradesId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Sukses!', 'Sumatif berhasil dihapus!', 'success').then(() => location
                                    .reload());
                            }
                        })
                        .catch(error => Swal.fire('Gagal!', 'Terjadi kesalahan saat menghapus sumatif.', 'error'));
                }
            });
        }

        initTable(students);

        dataTable.addEventListener('render.te.datatable', function() {
            checkGrade();
        })
    </script>
@endsection
