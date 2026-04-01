@extends('layout.main')

@section('content')
    <h1 class="mt-3 mb-5 text-2xl font-bold text-center">
        {{ $data->period->year . ' Semester ' . $data->period->semester }}
    </h1>
    <div class="text-xl mx-10">
        <p class="mb-1">Guru Pengajar</p>
        <h1 class="font-bold">{{ $data->teacher->nama }}</h1>
    </div>

    <div id="dt-container" class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <h1 class="text-4xl font-bold datatable-title"></h1>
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
        const data = @json($data);
        const column = [{
            label: "Nomor induk",
            field: "no_induk",
            sort: true
        }, {
            label: "Nama siswa",
            field: "nama",
            sort: true
        }, {
            label: "Nilai",
            field: "grade",
            sort: true
        }];

        const dataTable = document.getElementById('datatable');
        const table = new te.Datatable(
            dataTable, {
                columns: column,
                rows: data.students.map((item) => {
                    return {
                        ...item,
                        grade: item.pivot.grade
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
