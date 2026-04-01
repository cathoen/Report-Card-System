<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
    <title>{{ $title }}</title>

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
    </style>
</head>

<body>
    <!-- Include Sidebar -->
    @include('components.sidebar')

    <!-- Konten Utama -->
    <div class="ms-[260px] flex-1 p-6 max-[850px]:ms-[60px]">
        <div class="fixed top-5 right-5 w-[245px] z-50 max-md:mb-5">
            @if (
                !Route::is('admin.students.view.class') &&
                    !Route::is('admin.students.store.extra') &&
                    !Route::is('admin.subjects') &&
                    !Route::is('admin.evaluation.extra') &&
                    !Route::is('admin.classes.evaluation') &&
                    !Route::is('admin.classes.students') &&
                    !Route::is('admin.periods') &&
                    !Route::is('teacher.desc') &&
                    !Route::is('teacher.sumatif.show') &&
                    !Route::is('teacher.home') &&
                    !Route::is('teacher.wali.sumatif.show'))
                <select id="period-select" name="period">
                </select>
            @endif
        </div>
        <h1 id="main-title" class="mb-5 text-4xl font-bold text-center">{{ $title }}</h1>
        @yield('content')
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/tw-elements/js/tw-elements.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/tw-elements.umd.min.js"></script>

@yield('script')

@if (
    !Route::is('admin.students.view.class') &&
        !Route::is('admin.students.store.extra') &&
        !Route::is('admin.subjects') &&
        !Route::is('admin.evaluation.extra') &&
        !Route::is('admin.classes.evaluation') &&
        !Route::is('admin.classes.students') &&
        !Route::is('admin.periods') &&
        !Route::is('teacher.desc') &&
        !Route::is('teacher.sumatif.show') &&
        !Route::is('teacher.home') &&
        !Route::is('teacher.wali.sumatif.show'))
    <script type="text/javascript">
        fetch('{{ route('getPeriods') }}', {
                method: 'GET',
            })
            .then(response => {
                return response.json();
            })
            .then(result => {
                if (result.success) {
                    const select = document.getElementById('period-select');
                    result.data.forEach(period => {
                        select.insertAdjacentHTML('beforeend',
                            `<option data-default="${period.default}" value="${period.id}">${period.year} Semester ${period.semester} ${period.default == 1 ? 'ACTIVE' : ''}</option>`
                        )
                    });
                    const selectInstance = new te.Select(select);
                }
            })
            .catch(error => {
                Swal.close();
                Swal.fire('Error', error.message, 'error');
            })
    </script>
@endif
