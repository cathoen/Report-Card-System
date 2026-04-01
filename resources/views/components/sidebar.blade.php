<style>
    .line {
        fill: none;
        transition: stroke-dasharray 400ms, stroke-dashoffset 400ms;
        stroke: #000;
        stroke-width: 5.5;
        stroke-linecap: round;
    }

    .ham6 .top {
        stroke-dasharray: 40 172;
    }

    .ham6 .middle {
        stroke-dasharray: 40 111;
    }

    .ham6 .bottom {
        stroke-dasharray: 40 172;
    }

    .ham6.active .top {
        stroke-dashoffset: -132px;
    }

    .ham6.active .middle {
        stroke-dashoffset: -71px;
    }

    .ham6.active .bottom {
        stroke-dashoffset: -132px;
    }

    .icon {
        width: 25px;
    }

    @media screen and (max-width: 850px) {
        aside {
            width: 80px;
            transition: width 0.3s ease-in-out
        }

        aside.active {
            width: 300px;
        }

        .items-text {
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0s linear 0.3s;
        }

        aside.active .items-text {
            opacity: 1;
            visibility: visible;
            transition: opacity 0.3s ease, visibility 0s linear 0s;
        }

        .icon {
            margin: auto;
            transition: margin 0.5s ease-in-out;
        }

        aside.active .icon {
            margin: 0;
        }

        aside.active button {
            width: 100%;
        }

        .header {
            display: none;
        }

        aside.active .header {
            display: block;
        }
    }
</style>

<aside class="fixed z-20 overflow-y-auto bg-white dark:bg-gray-800 h-full min-h-[100vh]">
    <div class="py-4 text-gray-500 dark:text-gray-400">
        <div class="ms-4 items-center w-full h-[50px] mt-5 mb-2.5 text-black hidden max-[850px]:block">
            <svg class="ham ham6 toggle-btn" viewBox="0 0 100 100" width="50" onclick="this.classList.toggle('active')">
                <path class="line top"
                    d="m 30,33 h 40 c 13.100415,0 14.380204,31.80258 6.899646,33.421777 -24.612039,5.327373 9.016154,-52.337577 -12.75751,-30.563913 l -28.284272,28.284272" />
                <path class="line middle"
                    d="m 70,50 c 0,0 -32.213436,0 -40,0 -7.786564,0 -6.428571,-4.640244 -6.428571,-8.571429 0,-5.895471 6.073743,-11.783399 12.286435,-5.570707 6.212692,6.212692 28.284272,28.284272 28.284272,28.284272" />
                <path class="line bottom"
                    d="m 69.575405,67.073826 h -40 c -13.100415,0 -14.380204,-31.80258 -6.899646,-33.421777 24.612039,-5.327373 -9.016154,52.337577 12.75751,30.563913 l 28.284272,-28.284272" />
            </svg>
        </div>
        <a class="flex justify-center items-center text-xl font-bold text-gray-800 dark:text-gray-200 gap-5 max-[850px]:hidden"
            href="#">
            <img class="w-[50px]" src="{{ asset('img/logo.png') }}" alt="">
            <h1 class="max-sm:hidden">Santa Maria</h1>
        </a>
        <ul class="mt-6">
            <ul>
                @if (auth()->guard('teacher')->check())
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.home') ? 'text-gray-800' : '' }}"
                            href="{{ route('teacher.home') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.home') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                </path>
                            </svg>
                            <span class="ml-4 items-text">Home</span>
                        </a>
                    </li>
                    @if (
                        \App\Models\Teacher::with('subjects')->where('id', auth()->user()->id)->first()->subjects != null &&
                            count(
                                \App\Models\Teacher::with('subjects')->where('id', auth()->user()->id)->first()->subjects) > 0)
                        <p class="header text-xs pt-3 ms-7 font-bold whitespace-nowrap">Data guru pengajar</p>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 {{ Route::is('teacher.subjects') ? 'text-gray-800' : '' }}"
                                href="{{ route('teacher.subjects') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.subjects') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                    </path>
                                </svg>
                                <span class="ml-4 items-text">Daftar Mata Pelajaran</span>
                            </a>
                        </li>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.desc') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                                href="{{ route('teacher.desc') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.desc') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z">
                                    </path>
                                </svg>
                                <span class="ml-4 items-text">Edit Deskripsi</span>
                            </a>
                        </li>
                    @endif
                    @if (\App\Models\Teacher::with('kelas')->where('id', auth()->user()->id)->first()->kelas != null)
                        <p class="header text-xs pt-3 ms-7 font-bold whitespace-nowrap">Data wali kelas</p>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.wali.students') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                                href="{{ route('teacher.wali.students') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.wali.students') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="ml-4 items-text">Data siswa</span>
                            </a>
                        </li>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.wali.extras') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                                href="{{ route('teacher.wali.extras') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.wali.extras') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    viewBox="0 0 640 512">
                                    <path
                                        d="M192 64C86 64 0 150 0 256S86 448 192 448l256 0c106 0 192-86 192-192s-86-192-192-192L192 64zM496 168a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM392 304a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM168 200c0-13.3 10.7-24 24-24s24 10.7 24 24l0 32 32 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-32 0 0 32c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-32-32 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l32 0 0-32z" />
                                </svg>
                                <span class="ml-4 items-text">Data ekstrakurikuler</span>
                            </a>
                        </li>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.wali.subjects') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                                href="{{ route('teacher.wali.subjects') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.wali.subjects') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01">
                                    </path>
                                </svg>
                                <span class="ml-4 items-text">Daftar Mata Pelajaran</span>
                            </a>
                        </li>
                    @endif
                    @if (
                        \App\Models\Teacher::with('extracurriculars')->where('id', auth()->user()->id)->first()->extracurriculars != null &&
                            count(
                                \App\Models\Teacher::with('extracurriculars')->where('id', auth()->user()->id)->first()->extracurriculars) > 0)
                        <p class="header text-xs pt-3 ms-7 font-bold whitespace-nowrap">Data ekstrakurikuler</p>
                        <li class="relative px-6 py-3">
                            <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('teacher.extra.view') ? 'text-gray-800' : '' }}"
                                href="{{ route('teacher.extra.view') }}">
                                <span
                                    class="absolute inset-y-0 left-0 w-1 {{ Route::is('teacher.extra.view') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                    aria-hidden="true"></span>
                                <svg class="w-5 h-5" aria-hidden="true" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path
                                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <span class="ml-4 items-text">Detail Ekstrakurikuler</span>
                            </a>
                        </li>
                    @endif
                @elseif (auth()->guard('admin')->check())
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.students') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.students') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.students') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 640 512">
                                <path
                                    d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9l0 28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5l0-24.6c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l157-61.7c8.2-3.2 17.5 .8 20.7 9s-.8 17.5-9 20.7l-157 61.7c-12.4 4.9-23.3 12.4-32.2 21.6l159.6 57.6c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6 354.5 314c-11.1 4-22.8 6-34.5 6s-23.5-2-34.5-6L143.3 262.6 128 408z" />
                            </svg>
                            <span class="ml-4 items-text">Data siswa</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.teachers') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.teachers') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.teachers') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                stroke-linecap="round" viewBox="0 0 640 512" stroke="currentColor">
                                <path
                                    d="M160 64c0-35.3 28.7-64 64-64L576 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64l-239.2 0c-11.8-25.5-29.9-47.5-52.4-64l99.6 0 0-32c0-17.7 14.3-32 32-32l64 0c17.7 0 32 14.3 32 32l0 32 64 0 0-288L224 64l0 49.1C205.2 102.2 183.3 96 160 96l0-32zm0 64a96 96 0 1 1 0 192 96 96 0 1 1 0-192zM133.3 352l53.3 0C260.3 352 320 411.7 320 485.3c0 14.7-11.9 26.7-26.7 26.7L26.7 512C11.9 512 0 500.1 0 485.3C0 411.7 59.7 352 133.3 352z" />
                            </svg>
                            <span class="ml-4 items-text">Data guru</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.classes') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.classes') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.classes') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 640 512">
                                <path
                                    d="M337.8 5.4C327-1.8 313-1.8 302.2 5.4L166.3 96 48 96C21.5 96 0 117.5 0 144L0 464c0 26.5 21.5 48 48 48l208 0 0-96c0-35.3 28.7-64 64-64s64 28.7 64 64l0 96 208 0c26.5 0 48-21.5 48-48l0-320c0-26.5-21.5-48-48-48L473.7 96 337.8 5.4zM96 192l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64c0-8.8 7.2-16 16-16zm400 16c0-8.8 7.2-16 16-16l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64zM96 320l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64c0-8.8 7.2-16 16-16zm400 16c0-8.8 7.2-16 16-16l32 0c8.8 0 16 7.2 16 16l0 64c0 8.8-7.2 16-16 16l-32 0c-8.8 0-16-7.2-16-16l0-64zM232 176a88 88 0 1 1 176 0 88 88 0 1 1 -176 0zm88-48c-8.8 0-16 7.2-16 16l0 32c0 8.8 7.2 16 16 16l32 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-16 0 0-16c0-8.8-7.2-16-16-16z" />
                            </svg>
                            <span class="ml-4 items-text">Data kelas</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.subjects') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.subjects') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.subjects') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 576 512">
                                <path
                                    d="M249.6 471.5c10.8 3.8 22.4-4.1 22.4-15.5l0-377.4c0-4.2-1.6-8.4-5-11C247.4 52 202.4 32 144 32C93.5 32 46.3 45.3 18.1 56.1C6.8 60.5 0 71.7 0 83.8L0 454.1c0 11.9 12.8 20.2 24.1 16.5C55.6 460.1 105.5 448 144 448c33.9 0 79 14 105.6 23.5zm76.8 0C353 462 398.1 448 432 448c38.5 0 88.4 12.1 119.9 22.6c11.3 3.8 24.1-4.6 24.1-16.5l0-370.3c0-12.1-6.8-23.3-18.1-27.6C529.7 45.3 482.5 32 432 32c-58.4 0-103.4 20-123 35.6c-3.3 2.6-5 6.8-5 11L304 456c0 11.4 11.7 19.3 22.4 15.5z" />
                            </svg>
                            <span class="ml-4 items-text">Data mata pelajaran</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.extras') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.extras') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.extras') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 640 512">
                                <path
                                    d="M192 64C86 64 0 150 0 256S86 448 192 448l256 0c106 0 192-86 192-192s-86-192-192-192L192 64zM496 168a40 40 0 1 1 0 80 40 40 0 1 1 0-80zM392 304a40 40 0 1 1 80 0 40 40 0 1 1 -80 0zM168 200c0-13.3 10.7-24 24-24s24 10.7 24 24l0 32 32 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-32 0 0 32c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-32-32 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l32 0 0-32z" />
                            </svg>
                            <span class="ml-4 items-text">Data ekstrakurikuler</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.periods') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.periods') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.periods') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" fill="currentColor" xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 512 512">
                                <path
                                    d="M464 256A208 208 0 1 1 48 256a208 208 0 1 1 416 0zM0 256a256 256 0 1 0 512 0A256 256 0 1 0 0 256zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z" />
                            </svg>
                            <span class="ml-4 items-text">Data Periode</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.students.view.class') ? 'text-gray-800 dark:text-gray-100' : '' }}"
                            href="{{ route('admin.students.view.class') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.students.view.class') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 448 512">
                                <path
                                    d="M448 80l0 48c0 44.2-100.3 80-224 80S0 172.2 0 128L0 80C0 35.8 100.3 0 224 0S448 35.8 448 80zM393.2 214.7c20.8-7.4 39.9-16.9 54.8-28.6L448 288c0 44.2-100.3 80-224 80S0 332.2 0 288L0 186.1c14.9 11.8 34 21.2 54.8 28.6C99.7 230.7 159.5 240 224 240s124.3-9.3 169.2-25.3zM0 346.1c14.9 11.8 34 21.2 54.8 28.6C99.7 390.7 159.5 400 224 400s124.3-9.3 169.2-25.3c20.8-7.4 39.9-16.9 54.8-28.6l0 85.9c0 44.2-100.3 80-224 80S0 476.2 0 432l0-85.9z" />
                            </svg>
                            <span class="ml-4 items-text">Assign siswa ke kelas</span>
                        </a>
                    </li>
                    <li class="relative px-6 py-3">
                        <a class="inline-flex items-center text-sm font-semibold transition-colors duration-150 hover:text-gray-800 dark:hover:text-gray-200 {{ Route::is('admin.students.view.extra') ? 'text-gray-800' : '' }}"
                            href="{{ route('admin.students.view.extra') }}">
                            <span
                                class="absolute inset-y-0 left-0 w-1 {{ Route::is('admin.students.view.extra') ? 'bg-green-900' : '' }} rounded-tr-lg rounded-br-lg"
                                aria-hidden="true"></span>
                            <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 448 512">
                                <path
                                    d="M448 80l0 48c0 44.2-100.3 80-224 80S0 172.2 0 128L0 80C0 35.8 100.3 0 224 0S448 35.8 448 80zM393.2 214.7c20.8-7.4 39.9-16.9 54.8-28.6L448 288c0 44.2-100.3 80-224 80S0 332.2 0 288L0 186.1c14.9 11.8 34 21.2 54.8 28.6C99.7 230.7 159.5 240 224 240s124.3-9.3 169.2-25.3zM0 346.1c14.9 11.8 34 21.2 54.8 28.6C99.7 390.7 159.5 400 224 400s124.3-9.3 169.2-25.3c20.8-7.4 39.9-16.9 54.8-28.6l0 85.9c0 44.2-100.3 80-224 80S0 476.2 0 432l0-85.9z" />
                            </svg>
                            <span class="ml-4 items-text">Assign siswa ke ekstrakurikuler</span>
                        </a>
                    </li>
                @endif
            </ul>
        </ul>
        <div class="px-6 my-6 max-[850px]:px-3">
            <button onclick="window.location = '{{ route('logout') }}'"
                class="flex items-center max-[850px]:w-max px-4 py-2 text-sm font-medium leading-5 text-black transition-colors duration-150 border-transparent rounded-lg">
                <span class="absolute inset-y-0 left-0 w-1 rounded-tr-lg rounded-br-lg" aria-hidden="true"></span>
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 512 512">
                    <path
                        d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z" />
                </svg>
                <span class="ml-4 items-text">Logout</span>
            </button>
        </div>
    </div>
</aside>

<script>
    const sidebar = document.querySelector('aside');
    const toggleBtn = document.querySelector('.toggle-btn');

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
</script>
