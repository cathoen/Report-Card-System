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
    <script src="{{ asset('js/swal.js') }}"></script>
    <script>
        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            dataTable.replaceChildren();
            table = initTable(students.filter((student) => student.nama.toUpperCase().indexOf(e.target.value
                    .toUpperCase()) > -1 ||
                student.no_induk.toString().indexOf(e.target.value) > -1));
        });
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        const sumatifs = @json($sumatifs);
        const studentsNP = @json($studentsNP);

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
            return studentGrade;
        }

        initTable(students);
    </script>
@endsection
