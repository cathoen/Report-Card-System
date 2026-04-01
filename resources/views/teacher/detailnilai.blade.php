@extends('layout.main')

@section('head')
    <style>
        .container {
            margin-top: 40px;
        }

        .table-container {
            overflow-x: auto;
        }

        .table-container td {
            text-align: center;
        }
    </style>
@endsection

@section('content')
    <div class="flex flex-col w-full py-8 rounded-lg shadow-xl items-center justify-center mb-10 px-10">
        <button type="button"
            class="inline-block rounded bg-primary px-6 pb-2 pt-2.5 text-xs font-medium uppercase leading-normal text-white shadow-primary-3 transition duration-150 ease-in-out hover:bg-primary-accent-300 hover:shadow-primary-2 focus:bg-primary-accent-300 focus:shadow-primary-2 focus:outline-none focus:ring-0 active:bg-primary-600 active:shadow-primary-2 dark:shadow-black/30 dark:hover:shadow-dark-strong dark:focus:shadow-dark-strong dark:active:shadow-dark-strong"
            data-twe-toggle="modal" data-twe-target="#addModal" data-twe-ripple-init data-twe-ripple-color="light">
            Print Rapor
        </button>
        <table>
            <thead>
                    <th>Mata Pelajaran</th>
                    <th>Sumatif 1</th>
                    <th>Sumatif 2</th>
                    <th>Sumatif 3</th>
                    <th>Sumatif 4</th>
                    <th>Sumatif 5</th>
                    <th>Sumatif 6</th>
                    <th>Sumatif 7</th>
                    <th>Sumatif 8</th>
                    <th>Sumatif 9</th>
                    <th>Sumatif 10</th>
            </thead>
            <tbody>
                @foreach ($scores as $score)
                    <tr>
                        <td>{{ $score->subject->name }}</td>
                        {{-- KASIH PENGECEKAN DETAILSUBJECTCLASSES ADA ISINYA GA, KLO ADA LANJOT --}}
                        @foreach ($score->detailSubjectClasses[0]->detailGrades as $grade)
                            <td>{{ $grade->studentGrades[0]->grade }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>

        </table>


        <div id="datatable" class="table-container w-full py-5"></div>
    </div>
@endsection

@section('script')
    <script>
        function initTable(data) {
            // Hapus instance tabel yang ada
            if (table) {
                table.destroy();
            }

            // Inisialisasi DataTable dengan data baru
            table = new te.Datatable(
                dataTable, {
                    columns: column,
                    rows: data.map((item) => ({

                    }))
                }, {
                    hover: true,
                    striped: true
                }
            );
        }

        // Ambil elemen tabel
        const dataTable = document.getElementById('datatable');

        // Data nilai dari backend ke variabel JavaScript
        const scores = @json($scores);

        // Definisikan kolom untuk DataTable
        const column = [{
                label: "Mata Pelajaran",
                field: "mapel"
            },
            {
                label: "Sumatif 1",
                field: "sumatif1"
            },
            {
                label: "Sumatif 2",
                field: "sumatif2"
            },
            {
                label: "Sumatif 3",
                field: "sumatif3"
            },
            {
                label: "Sumatif 4",
                field: "sumatif4"
            },
            {
                label: "Sumatif 5",
                field: "sumatif5"
            },
            {
                label: "Sumatif 6",
                field: "sumatif6"
            },
            {
                label: "Sumatif 7",
                field: "sumatif7"
            },
            {
                label: "Sumatif 8",
                field: "sumatif8"
            },
            {
                label: "Sumatif 9",
                field: "sumatif9"
            },
            {
                label: "Sumatif 10",
                field: "sumatif10"
            },
            {
                label: "Rata-Rata",
                field: "Rata-Rata"
            }
        ];

        // Inisialisasi DataTable dengan data nilai
        var table;
        initTable(scores);
    </script>
@endsection
