@extends('layout.main')

@section('content')
    <h1 class="mt-3 mb-5 text-2xl font-bold text-center">
        {{ $class->period->year . ' Semester ' . $class->period->semester }}
    </h1>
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
        function redirectRapor(kelas, student) {
            window.location =
                '{{ route('admin.classes.students.rapor', ['kelasId' => '__CLASS_ID__', 'studentId' => '__STUDENT_ID__']) }}'
                .replace('__CLASS_ID__', kelas).replace('__STUDENT_ID__', student);
        }
    </script>
    <script>
        const dataTable = document.getElementById('datatable');
        const students = @json($students);
        const kelas = @json($class)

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
            label: "Rapor",
            field: "rapor"
        }];

        const table = new te.Datatable(
            dataTable, {
                columns: column,
                rows: students.map((item) => {
                    return {
                        ...item,
                        rapor: `<button
                                id="rapor-btn"
                                onclick="redirectRapor('${kelas.id}', '${item.id}')"
                                type="button"
                                onclick="edit(this)"
                                data-te-ripple-init
                                data-te-ripple-color="light"
                                class="message-btn inline-block rounded-full bg-green-700 text-white p-1.5 mr-1 uppercase leading-normal">
                                <svg class="w-4 h-4 fill-[#ffffff]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.--><path d="M280 64l40 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 512c-35.3 0-64-28.7-64-64L0 128C0 92.7 28.7 64 64 64l40 0 9.6 0C121 27.5 153.3 0 192 0s71 27.5 78.4 64l9.6 0zM64 112c-8.8 0-16 7.2-16 16l0 320c0 8.8 7.2 16 16 16l256 0c8.8 0 16-7.2 16-16l0-320c0-8.8-7.2-16-16-16l-16 0 0 24c0 13.3-10.7 24-24 24l-88 0-88 0c-13.3 0-24-10.7-24-24l0-24-16 0zm128-8a24 24 0 1 0 0-48 24 24 0 1 0 0 48z"/></svg>
                            </button>`
                    }
                })
            }, {
                hover: true,
                stripped: true
            },
        );

        document.getElementById('datatable-search-input').addEventListener('input', (e) => {
            table.search(e.target.value);
        });
    </script>
@endsection
