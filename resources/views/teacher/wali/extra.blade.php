@extends('layout.main')

@section('content')
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <div class="w-full relative mb-3 mx-5" data-te-input-wrapper-init>
            <input type="search"
                class="peer block min-h-[auto] w-full rounded border-0 bg-transparent px-3 py-[0.32rem] leading-[1.6] outline-none transition-all duration-200 ease-linear focus:placeholder:opacity-100 peer-focus:text-primary data-[twe-input-state-active]:placeholder:opacity-100 motion-reduce:transition-none dark:text-white dark:placeholder:text-neutral-300 dark:peer-focus:text-primary [&:not([data-twe-input-placeholder-active])]:placeholder:opacity-0 dark:autofill:shadow-autofill"
                id="datatable-search-input" placeholder="Search" />
            <label for="datatable-search-input"
                class="pointer-events-none absolute left-3 top-0 mb-0 max-w-[90%] origin-[0_0] truncate pt-[0.37rem] leading-[1.6] text-neutral-500 transition-all duration-200 ease-out peer-focus:-translate-y-[0.9rem] peer-focus:scale-[0.8] peer-focus:text-primary peer-data-[twe-input-state-active]:-translate-y-[0.9rem] peer-data-[twe-input-state-active]:scale-[0.8] motion-reduce:transition-none dark:text-neutral-400 dark:peer-focus:text-primary">Search
            </label>
        </div>

        <div id="datatable" class="relative w-full py-5 z-[2]" data-te-fixed-header="true"></div>

    </div>
@endsection
@section('script')
    <script>
        function initTable(students, first = true) {
            return new te.Datatable(
                dataTable, {
                    columns: column,
                    rows: students.map((student) => {
                        const rowData = {
                            no_absen: student.no_absen,
                            no_induk: student.no_induk,
                            nama: student.nama,
                        };

                        const isPeriodActive = $('#period-select').find(':selected').data('default') === 1;

                        if (first || isPeriodActive) {
                            student.extracurriculars.forEach((extra, index) => {
                                rowData[`ekstra${index+1}`] = extra.name;
                                rowData[`nilai${index+1}`] = extra.pivot.grade ?
                                    `<select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${student.id}" data-extra-id="${extra.id}">
                                    <option value="A" ${extra.pivot.grade === 'A' ? 'selected' : ''}>A</option>
                                    <option value="B" ${extra.pivot.grade === 'B' ? 'selected' : ''}>B</option>
                                    <option value="C" ${extra.pivot.grade === 'C' ? 'selected' : ''}>C</option>
                                    <option value="D" ${extra.pivot.grade === 'D' ? 'selected' : ''}>D</option>
                                </select>` :
                                    `<select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${student.id}" data-extra-id="${extra.id}">
                                    <option value="" selected>Choose a grade</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>`
                            });
                        } else {
                            student.extracurriculars.forEach((extra, index) => {
                                rowData[`ekstra${index+1}`] = extra.name;
                                rowData[`nilai${index+1}`] = extra.pivot.grade ?? ''
                            });
                        }

                        return rowData;
                    })
                }, {
                    hover: true,
                    stripped: true
                },
            );
        }

        async function updateGrade(select) {
            const studentId = select.getAttribute('data-student-id');
            const selectedExtraId = select.getAttribute('data-extra-id');
            const student = students.find((student) => student.id == studentId);

            const extraGrade = student.extracurriculars.find(extra => extra.id == selectedExtraId);
            const gradeValue = select.value;

            const grades = [{
                id: selectedExtraId,
                grade: gradeValue,
            }];

            try {
                const response = await fetch(`{{ route('teacher.extra.update', '') }}/${studentId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        grades
                    })
                });

                const data = await response.json();
                if (!data.success) {
                    Swal.fire('Error', data.error_message, 'error');
                    return;
                }

                dataPenilaian.find(item => item.id == studentId).extracurriculars.find(extra => extra.id ==
                    selectedExtraId).pivot.grade = gradeValue;
            } catch (error) {
                Swal.fire('Error', 'Terjadi kesalahan saat mengirim data.', 'error');
                console.error('Error:', error);
            }
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        var dataPenilaian = students;

        const column = [{
            label: "No",
            field: "no_absen",
            sort: true
        }, {
            label: "No induk",
            field: "no_induk",
            sort: true
        }, {
            label: "Nama",
            field: "nama",
            sort: true
        }, {
            label: "Ekstra 1",
            field: "ekstra1",
            sort: true
        }, {
            label: "Nilai",
            field: "nilai1",
            sort: true
        }, {
            label: "Ekstra 2",
            field: "ekstra2",
            sort: true
        }, {
            label: "Nilai",
            field: "nilai2",
            sort: true
        }, {
            label: "Ekstra 3",
            field: "ekstra3",
            sort: true
        }, {
            label: "Nilai",
            field: "nilai3",
            sort: true
        }, {
            label: "Ekstra 4",
            field: "ekstra4",
            sort: true
        }, {
            label: "Nilai",
            field: "nilai4",
            sort: true
        }];

        var table = initTable(students);

        document.getElementById('period-select').addEventListener('change', async function() {
            dataTable.replaceChildren();
            table = new te.Datatable(dataTable, {
                columns: column,
                rows: []
            }, {
                loading: true
            });

            try {
                const response = await fetch('{{ route('teacher.wali.extras.period', '') }}/' + this.value, {
                    method: 'GET'
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                const data = await response.json();
                dataTable.replaceChildren();
                if (data.status == 'error')
                    throw new Error(data.message);

                initTable(data.students, false);
            } catch (error) {
                dataTable.replaceChildren();
                Swal.fire('Error', error.message, 'error')
            }
        });

        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            table.search(e.target.value);
        });
    </script>
@endsection
