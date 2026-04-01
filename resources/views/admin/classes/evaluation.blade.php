@extends('layout.main')

@section('content')
    <div class="w-full py-8 rounded-lg shadow-xl mb-10 px-10">
        <h1 class="text-2xl font-bold text-start">Detail Mata Pelajaran</h1>
        <hr class="border border-black mt-3">
        <div class="mt-3 grid grid-cols-3 max-[600px]:grid-cols-1 gap-5">
            <div class="text-xl">
                <p class="mb-1">Guru Pengajar</p>
                <h1 class="font-bold">{{ $data?->detail_subject->teacher->nama }}</h1>
            </div>
            <div class="text-xl">
                <p class="mb-1">Periode</p>
                <h1 class="font-bold">Tahun {{ $data?->kelas->period->year }} semester {{ $data?->kelas->period->semester }}</h1>
            </div>
            <div class="text-xl">
                <p class="mb-1">Status</p>
                <h1 class="font-bold">
                    @if ($data?->detailGrades && count($data->detailGrades))
                        Telah assign sumatif
                    @else
                        Belum assign sumatif
                    @endif
                </h1>
            </div>
        </div>
        <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-5 mt-5">
            @if ($data?->detailGrades)
                @foreach ($data->detailGrades as $grade)
                    <div class="text-xl">
                        <p class="mb-1">
                            {{ $grade->grade->nama }}
                            <button type="button" value="{{ $grade->id }}" onclick="updateTable(this)"
                                class="inline-block rounded bg-primary ms-2 px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 motion-reduce:transition-none">
                                Detail Penilaian
                            </button>
                        </p>
                        <h1><strong>{{ count($grade->student_grades) }}</strong>/{{ count($data->kelas->students) }} siswa
                            telah diberikan penilaian</h1>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <div id="dt-container"
        class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10 duration-200 ease-in-out opacity-0">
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
        async function updateTable(button) {
            document.getElementById('dt-container').classList.add('opacity-0');

            try {
                // Fetch sequence
                const response = await fetch('{{ route('admin.students.grade', '') }}' + '/' + button.value, {
                    method: 'GET',
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    throw new Error(errorData.message);
                }

                const data = await response.json();
                const column = [{
                    label: "No",
                    field: "no_absen",
                    sort: true
                }, {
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
                dataTable.replaceChildren();

                const table = new te.Datatable(
                    dataTable, {
                        columns: column,
                        rows: data.data.student_grades.map((item) => {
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

                document.getElementById('dt-container').classList.remove('opacity-0');
                document.getElementById('dt-container').classList.add('opacity-1');
            } catch (error) {
                Swal.fire('Error', error.message, 'error');
            }
        }
    </script>
@endsection
