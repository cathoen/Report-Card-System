<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio,line-clamp"></script>
    <title>Login Page</title>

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
        body {
            background: url('{{ asset('img/bg_login.jpeg') }}') no-repeat center center/cover;
        }

        .swal2-confirm {
            background: #46c1a4 !important;
        }

        .swal2-deny,
        .swal2-cancel {
            background: #ec0143 !important;
        }

        .radio-item input[type="radio"] {
            appearance: none;
            width: 20px;
            height: 20px;
            border: 2px solid #aaa;
            margin-right: 0.5rem;
            display: inline-block;
            position: relative;
            cursor: pointer;
        }

        .radio-item input[type="radio"]:checked {
            background-color: #4CAF50;
            border-color: #4CAF50;
        }

        .radio-item label {
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="absolute bg-gradient-to-b sm:from-green-500  opacity-75 inset-0 z-0"></div>
    <div class="min-h-screen sm:flex sm:flex-row mx-0 justify-center">
        <div class="flex-col lg:flex hidden self-center p-10 max-w-2xl z-10">
            <div class="self-start hidden lg:flex flex-col  text-white">
                <img src="" class="mb-3">
                <h1 class="mb-3 font-bold text-5xl">SANTA MARIA SURABAYA </h1>
                <p class="pr-3">Santa Maria Surabaya adalah sekolah swasta Katolik yang menyediakan pendidikan dari TK
                    hingga SMA, dengan fokus pada pengembangan karakter, akademik, serta berbagai kegiatan
                    ekstrakurikuler dalam lingkungan yang menjunjung toleransi dan nilai-nilai keagamaan.</p>
            </div>
        </div>
        <div class="flex justify-center self-center z-10">
            <form class="login-form">
                <div class="p-12 bg-white mx-auto rounded-2xl w-100 ">
                    {{-- header --}}
                    <div class="mb-4">
                        <h3 class="font-semibold text-2xl text-gray-800">Hello,</h3>
                        <h3 class="font-bold text-4xl text-green-800">Welcome! </h3>
                    </div>

                    {{-- radio button --}}
                    <div class="radio-group flex flex-row justify-around">
                        <div class="radio-item flex items-center">
                            <input type="radio" id="guru" name="logininfo" value="teacher" class="radio-button"
                                checked>
                            <label for="guru" class="ml-2 cursor-pointer">Guru</label>
                        </div>
                        <div class="radio-item flex items-center">
                            <input type="radio" id="admin" name="logininfo" value="admin" class="radio-button">
                            <label for="admin" class="ml-2 cursor-pointer">Admin</label>
                        </div>
                    </div>


                    {{-- input no induk dan password --}}
                    <div class="space-y-5 pt-3">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-700 tracking-wide">Nomor Induk</label>
                            <input
                                class="w-full content-center text-base px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-400 focus:ring-0"
                                type="text" id="no_induk" name="no_induk"
                                placeholder="Enter your registration number" required>
                        </div>
                        <div class="space-y-2">
                            <label class="mb-5 text-sm font-medium text-gray-700 tracking-wide">
                                Password
                            </label>
                            <input
                                class="w-full content-center text-base px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-green-400 focus:ring-0"
                                type="password" id="password" name="password" placeholder="Enter your password"
                                required>

                        </div>
                    </div>

                    {{-- button login --}}
                    <div class="w-full mt-5 mb-2 flex justify-center items-center">
                        <button id="login-btn" type="submit"
                            class="w-full bg-green-400 hover:bg-green-500 text-gray-100 p-3  rounded-full tracking-wide font-semibold  shadow-lg cursor-pointer transition ease-in duration-500">
                            Login
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    </div>
</body>

<script src="https://cdn.jsdelivr.net/npm/tw-elements/js/tw-elements.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tw-elements/dist/js/tw-elements.umd.min.js"></script>

<script src="{{ asset('js/swal.js') }}"></script>
<script>
    document.querySelector('.login-form').addEventListener('submit', function(event) {
        event.preventDefault();
        Swal.fire({
            title: "Logging in...",
            allowOutSideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        fetch('{{ route('login.auth') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: new FormData(document.querySelector('.login-form'))
            })
            .then(response => {
                return response.json()
                    .then(data => {
                        if (data.success) {
                            window.location = data.data;
                        } else {
                            errorSwal(data.error_message);
                        }
                    })
                    .catch(error => {
                        errorSwal(error.message)
                    })
            })
            .catch(error => {
                errorSwal(error.message)
            })
    });
</script>
