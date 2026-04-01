@extends('layout.main')

@section('content')
    <div class="container mx-auto px-8 py-16">
        <h1 class="text-2xl font-bold mb-4">Input Deskripsi Rendah dan Tinggi</h1>

        <form action="{{ route('teacher.desc.create') }}" method="POST" class="mb-6">
            @csrf
            <div class="mb-4">
                <label for="detail_grades_id" class="block text-sm font-medium text-gray-700">Pilih Sumatif</label>
                <select name="detail_grades_id" id="detail_grades_id" onchange="fetchDesc()"
                    class="mt-1 block w-full py-2 px-3 border border-gray-300 bg-white rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                    <option value="">-- Pilih Sumatif --</option>
                    @foreach ($uniqueGrades as $key => $uniqueGrade)
                        <option value="{{ $uniqueGrade['detail_grade_id'] }}">
                            {{ $uniqueGrade['kelas'] }} - {{ $uniqueGrade['subject'] }} - {{ $uniqueGrade['grade'] }}
                        </option>
                    @endforeach
                </select>
                @error('detail_grades_id')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="low_description" class="block text-sm font-medium text-gray-700">Deskripsi Rendah</label>
                <input type="text" name="low_description" id="low_description"
                    class="mt-1 block w-full py-2 px-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    value="{{ old('low_description') }}" disabled>
                @error('low_description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-4">
                <label for="high_description" class="block text-sm font-medium text-gray-700">Deskripsi Tinggi</label>
                <input type="text" name="high_description" id="high_description"
                    class="mt-1 block w-full py-2 px-3 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"
                    value="{{ old('high_description') }}" disabled>
                @error('high_description')
                    <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Simpan
            </button>
        </form>

        <h2 class="text-2xl font-bold mb-4">Daftar Deskripsi</h2>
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
    </div>
@endsection

@section('script')
    <script>
        const dataTable = document.getElementById('datatable');
        const uniqueGrades = @json($uniqueGrades);
        console.log(uniqueGrades);
        

        const column = [{
            label: "Kelas",
            field: "kelas",
            sort: true
        }, {
            label: "Pelajaran",
            field: "subject",
            sort: true
        }, {
            label: "Sumatif",
            field: "grade",
            sort: true
        }, {
            label: "Deskripsi Rendah",
            field: "low_description",
            sort: true
        }, {
            label: "Deskripsi Tinggi",
            field: "high_description",
            sort: true
        }];

        const table = new te.Datatable(
            dataTable, {
                columns: column,
                rows: Object.values(uniqueGrades).map((item) => {
                    return {
                        ...item,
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
    <script>
        function fetchDesc() {
            const selectedId = document.getElementById("detail_grades_id").value;
            const lowDescriptionField = document.getElementById("low_description");
            const highDescriptionField = document.getElementById("high_description");

            if (selectedId) {
                fetch(`/teacher/desc/fetchDesc/${selectedId}`)
                    .then(response => response.json())
                    .then(data => {
                        lowDescriptionField.value = data.low_description || '';
                        highDescriptionField.value = data.high_description || '';
                        lowDescriptionField.disabled = false;
                        highDescriptionField.disabled = false;
                    })
                    .catch(error => console.error("Error fetching descriptions:", error));
            } else {
                lowDescriptionField.value = '';
                highDescriptionField.value = '';
                lowDescriptionField.disabled = true;
                highDescriptionField.disabled = true;
            }
        }
    </script>
@endsection
