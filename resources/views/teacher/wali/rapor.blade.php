<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>

    {{-- sweetalert cdn --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/dist/css/tw-elements.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tw-elements/css/tw-elements.min.css" />

    <script src="https://cdn.tailwindcss.com/3.3.0"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- AOS --}}
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- FontAwesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
    {{-- Swiper --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    {{-- Alpine --}}
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    @yield('head')

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                fontFamily: {
                    sans: ["Open Sans", "sans-serif"],
                    body: ["Open Sans", "sans-serif"],
                    mono: ["ui-monospace", "monospace"],
                },
            },
            corePlugins: {
                preflight: false,
            },
        };
    </script>

    <style>
        .swal2-confirm {
            background: #46c1a4 !important;
        }

        .swal2-deny,
        .swal2-cancel {
            background: #ec0143 !important;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
        }

        p,
        td {
            font-size: 12px;
        }
    </style>
</head>

<body class="m-0 p-0 text-black overflow-x-hidden">
    <div class="w-screen h-screen flex flex-col items-center">
        <div class="mt-12 title text-center">
            <h5 class="text-2xl font-bold uppercase">Laporan Hasil Belajar</h5>
            <h6 class="text-lg font-semibold uppercase">(Rapor)</h6>
        </div>
        <div class="detail my-7 w-4/5 grid grid-cols-5">
            <div class="col">
                <p>Nama Peserta Didik</p>
                <p>NIS</p>
                <p>Sekolah</p>
                <p>Alamat</p>
            </div>
            <div class="col-span-2">
                <p>: {{ $student->nama }}</p>
                <p>: {{ $student->no_induk }}</p>
                <p>: SMP SANTA MARIA SURABAYA</p>
                <p>: Jl. Raya Darmo 49 Surabaya</p>
            </div>
            <div class="col">
                <p>Kelas</p>
                <p>Fase</p>
                <p>Semester</p>
                <p>Tahun Pelajaran</p>
            </div>
            @php
                function romanNumerals($num)
                {
                    $n = intval($num);
                    $res = '';

                    $roman_numerals = [
                        'M' => 1000,
                        'CM' => 900,
                        'D' => 500,
                        'CD' => 400,
                        'C' => 100,
                        'XC' => 90,
                        'L' => 50,
                        'XL' => 40,
                        'X' => 10,
                        'IX' => 9,
                        'V' => 5,
                        'IV' => 4,
                        'I' => 1,
                    ];

                    foreach ($roman_numerals as $roman => $number) {
                        $matches = intval($n / $number);

                        $res .= str_repeat($roman, $matches);

                        $n = $n % $number;
                    }

                    return $res;
                }
            @endphp
            <div class="col">
                <p>: {{ romanNumerals($kelas->kelas) . $kelas->paralel }}-{{ $student->no_absen }}</p>
                <p>: D</p>
                <p>: {{ $period->semester == 1 ? 'Gasal' : 'Genap' }}</p>
                <p>: {{ $period->year }}/{{ $period->year + 1 }}</p>
            </div>
        </div>

        <table class="w-4/5 table-auto border-collapse border border-slate-500">
            <thead>
                <tr>
                    <th class="border border-slate-600 w-1/14">No</th>
                    <th class="border border-slate-600 w-4/14">Mata Pelajaran</th>
                    <th class="border border-slate-600 w-1/14">Nilai Akhir</th>
                    <th class="border border-slate-600">Capaian Kompetensi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($grades as $grade)
                    <tr>
                        <td class="border border-slate-700 text-center">{{ $loop->iteration }}</td>
                        <td class="border border-slate-700">
                            {{ $grade['detail_subject_class']->detail_subject->subject->name }}</td>
                        <td class="border border-slate-700 text-center">{{ $grade['np'] }}</td>
                        <td class="border border-slate-700">{{ $grade['high']['desc'] ?? '' }}
                            {{ $grade['low']['desc'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="flex flex-row justify-start my-5 w-4/5 gap-5">
            <table class="w-1/2 table-auto border-collapse border border-slate-500 h-max">
                <thead>
                    <tr>
                        <th class="border border-slate-600 w-1/14 px-3">No</th>
                        <th class="border border-slate-600 w-4/14 px-3">Ekstrakurikuler</th>
                        <th class="border-y border-s border-slate-600 w-9/14 px-3 text-center" colspan="2">Keterangan
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($extras as $extra)
                        <tr>
                            <td class="border border-slate-700 text-center">{{ $loop->iteration }}</td>
                            <td class="border border-slate-700">{{ $extra->extracurricular->name }}</td>
                            <td class="border border-slate-700 text-center w-1/6">{{ $extra->grade ?? '-' }}</td>
                            <td class="border border-slate-700 w-5/6 px-1">
                                {{ $extra->grade ? ($extra->grade == 'A' ? 'Sangat Baik' : ($extra->grade == 'B' ? 'Baik' : ($extra->grade == 'C' ? 'Cukup' : ($extra->grade == 'D' ? 'Kurang' : '')))) : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <table class="w-1/3 table-auto border-collapse border border-slate-500">
                <thead>
                    <tr>
                        <th class="border border-slate-600 text-center px-3" colspan="4">Ketidakhadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border-slate-700">Sakit</td>
                        <td class="border-slate-700">:</td>
                        <td class="border-slate-700 text-center">{{ $student->sakit }}</td>
                        <td class="border-slate-700 px-1">hari</td>
                    </tr>
                    <tr>
                        <td class="border-slate-700">Izin</td>
                        <td class="border-slate-700">:</td>
                        <td class="border-slate-700 text-center">{{ $student->izin }}</td>
                        <td class="border-slate-700 px-1">hari</td>
                    </tr>
                    <tr>
                        <td class="border-slate-700">Tanpa Keterangan</td>
                        <td class="border-slate-700">:</td>
                        <td class="border-slate-700 text-center">{{ $student->alpha }}</td>
                        <td class="border-slate-700 px-1">hari</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="tanda_tangan w-4/5 flex flex-row justify-between">
            <div class="ttd">
                <br>
                <p>Orang Tua,</p>
                <br>
                <br>
                <br>
                <p>(..........................................)</p>
            </div>
            @if ($period->semester == 1)
                <div class="ttd">
                    <p>Surabaya, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
                    <p>Wali Kelas</p>
                    <br>
                    <br>
                    <br>
                    <p>{{ Route::is('teacher.wali.rapor') ? auth()->user()->nama : $wali }}</p>
                </div>
        </div>
        <div class="ttd text-center">
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <br>
            <br>
            <br>
            <p>Martha Sawitri Handayani, S. Pd.</p>
        </div>
    @else
        <div class="ttd">
            <p>Atas keputusan sekolah, kami menyatakan bahwa: </p>
            <p class="font-bold">{{ $student->nama }} naik kelas</p>
            <p class="font-bold">{{ $student->nama }} tidak naik kelas</p>
            <p>Surabaya, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
            <p>Mengetahui,</p>
            <p>Kepala Sekolah</p>
            <br>
            <br>
            <br>
            <p>Martha Sawitri Handayani, S. Pd.</p>
        </div>
    </div>
    <div class="ttd text-center">
        <p>Wali Kelas</p>
        <br>
        <br>
        <br>
        <p>{{ Route::is('teacher.wali.rapor') ? auth()->user()->nama : $wali }}</p>
    </div>
    @endif

    </div>
</body>





<script src="https://cdn.jsdelivr.net/npm/tw-elements/js/tw-elements.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/tw-elements.umd.min.js"></script>

@yield('script')
