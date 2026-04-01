@extends('layout.main')

@section('content')
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <div class="w-full">
            <select id="extra-select" name="extra" data-te-select-init onchange="extraChange(this)">
                @foreach ($extras as $extra)
                    <option value="{{ $extra->id }}">{{ $extra->name }}</option>
                @endforeach
            </select>
            <label for="extra-select" data-te-select-label-ref>Pilih extra</label>
        </div>

        <div id="datatable" class="relative w-full py-5 z-[2]" data-te-fixed-header="true"></div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        function extraChange(element) {
            extra = element.value;

            dataTable.replaceChildren();
            tableChange();
        }

        function tableChange() {
            var data = students;
            if (extra != 'all')
                data = students.filter((student) => student.extracurriculars.some((extracurricular) => extracurricular.id ==
                    extra));
            table = initTable(data);
            checkPeriod();
        }

        function initTable(data) {
            return new te.Datatable(
                dataTable, {
                    columns: column,
                    rows: data.map((item) => {
                        let studentClass = item.kelas ? `${item.kelas.kelas}-${item.kelas.paralel}` : '-';
                        let grade = '-';
                        const selectedExtraId = document.getElementById('extra-select').value;
                        console.log(selectedExtraId);

                        const extraGrade = item.extracurriculars.find(extra => extra.id == selectedExtraId);

                        if (extraGrade && extraGrade.pivot && extraGrade.pivot.grade !== undefined && extraGrade
                            .pivot.grade !== null) {
                            grade = `
                                <select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${item.id}" data-extra-id="${extraGrade.id}">
                                    <option value="A" ${extraGrade.pivot.grade === 'A' ? 'selected' : ''}>A</option>
                                    <option value="B" ${extraGrade.pivot.grade === 'B' ? 'selected' : ''}>B</option>
                                    <option value="C" ${extraGrade.pivot.grade === 'C' ? 'selected' : ''}>C</option>
                                    <option value="D" ${extraGrade.pivot.grade === 'D' ? 'selected' : ''}>D</option>
                                </select>
                            `;
                        } else {
                            grade = `
                                <select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${item.id}" data-extra-id="${selectedExtraId}">
                                    <option value="" selected>Choose a grade</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            `;
                        }

                        return {
                            ...item,
                            kelas: studentClass,
                            grade: grade,
                            extra: item.extracurriculars ? item.extracurriculars.map(extra => extra.name).join(
                                ', ') : 'unasigned'
                        };
                    })
                }, {
                    hover: true,
                    stripped: true
                },
            );
        }

        async function updateGrade(select) {
            const studentId = select.getAttribute('data-student-id');
            const selectedExtraId = document.getElementById('extra-select').value;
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

                dataPenilaian.find(item => item.id == studentId).extracurriculars.find(extra => extra.id == selectedExtraId).pivot.grade = gradeValue;
            } catch (error) {
                Swal.fire('Error', 'Terjadi kesalahan saat mengirim data.', 'error');
                console.error('Error:', error);
            }
        }

        function checkPeriod() {
            var period = $('#period-select').val();
            const isPeriodActive = $('#period-select').find(':selected').data('default') === 1;

            $('#edit-btn, .grade-input, .message-btn').prop('disabled', !isPeriodActive);

            if (!isPeriodActive) {
                $('#edit-btn, .grade-input, .message-btn').addClass('disabled opacity-50 cursor-not-allowed');
            } else {
                $('#edit-btn, .grade-input, .message-btn').removeClass('disabled opacity-50 cursor-not-allowed');
            }
        }

        function checkSelect() {
            let selects = document.querySelectorAll('.grade-input');
            const selectedExtraId = document.getElementById('extra-select').value;

            selects.forEach(select => {
                let studentId = select.getAttribute('data-student-id');
                let data = dataPenilaian.find(item => item.id == studentId).extracurriculars.find(extra => extra.id == selectedExtraId);

                if (data.pivot.grade != null)
                    select.value = data.pivot.grade
            });
        }


        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        const extracurriculars = @json($extras);
        var extra;

        const column = [{
                label: "No induk",
                field: "no_induk"
            },
            {
                label: "Nama",
                field: "nama"
            },
            {
                label: "Kelas",
                field: "kelas"
            },
            {
                label: "Nilai",
                field: "grade"
            }
        ];

        var dataPenilaian = students.map(item => {
            let studentClass = item.kelas ? `${item.kelas.kelas}-${item.kelas.paralel}` : '-';
            let grade = '-';
            const selectedExtraId = document.getElementById('extra-select').value;
            const extraGrade = item.extracurriculars.find(extra => extra.id == selectedExtraId);

            if (extraGrade && extraGrade.pivot && extraGrade.pivot.grade !== undefined && extraGrade.pivot.grade !==
                null) {
                grade = `
                                <select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${item.id}" data-extra-id="${extraGrade.id}">
                                    <option value="A" ${extraGrade.pivot.grade === 'A' ? 'selected' : ''}>A</option>
                                    <option value="B" ${extraGrade.pivot.grade === 'B' ? 'selected' : ''}>B</option>
                                    <option value="C" ${extraGrade.pivot.grade === 'C' ? 'selected' : ''}>C</option>
                                    <option value="D" ${extraGrade.pivot.grade === 'D' ? 'selected' : ''}>D</option>
                                </select>
                            `;
            } else {
                grade = `
                                <select onchange="updateGrade(this)" class="grade-input form-control" data-student-id="${item.id}" data-extra-id="${selectedExtraId}">
                                    <option value="" selected>Choose a grade</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            `;
            }

            return {
                ...item,
                kelas: studentClass,
                grade: grade,
                extra: item.extracurriculars ? item.extracurriculars.map(extra => extra.name).join(
                    ', ') : 'unasigned'
            };
        });


        var selected = [];
        var table;
        const selectedExtraId = document.getElementById('extra-select').value;

        table = initTable(students.filter((student) => student.extracurriculars.some((extracurricular) => extracurricular
            .id ==
            selectedExtraId)));

        document.getElementById('period-select').addEventListener('change', async function() {
            var extra_select = document.getElementById('extra-select');
            extra_select.innerHTML = '';

            try {
                // Fetch data sequence
                const response = await fetch('{{ route('teacher.extra.data.period', '') }}' +
                    `/${this.value}`, {
                        method: 'GET',
                    });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                const data = await response.json();
                if (data.status == 'error') {
                    Swal.fire('Ekstra tidak ditemukan', 'Anda mungkin tidak mengajar ekstra pada periode ini',
                        'info');
                    dataTable.replaceChildren();
                    return;
                }

                // Input extra to select
                data.data.forEach(extra => {
                    extra_select.insertAdjacentHTML('beforeend',
                        `<option value="${extra.id}">${extra.name}</option>`);
                });

                // Update dt
                extraChange(extra_select);
                checkPeriod();
                checkSelect();
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            }
        });

        dataTable.addEventListener('render.te.datatable', function() {
            checkPeriod();
            checkSelect();
        })
    </script>
@endsection
