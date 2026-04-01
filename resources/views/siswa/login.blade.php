<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://unpkg.com/tailwindcss@^2/dist/tailwind.min.css" rel="stylesheet">
    <title>Document</title>

    <style>
        body {
            background: url('{{ asset('img/bg_login.jpeg') }}') no-repeat center center/cover;
        }
    </style>
</head>

<body>

    <div class="absolute bg-gradient-to-b from-green-500  opacity-75 inset-0 z-0"></div>
    <div class="min-h-screen sm:flex sm:flex-row mx-0 justify-center">
        <div class="flex-col flex  self-center p-10 sm:max-w-5xl xl:max-w-2xl  z-10">
            <div class="self-start hidden lg:flex flex-col  text-white">
                <img src="" class="mb-3">
                <h1 class="mb-3 font-bold text-5xl">SANTA MARIA SURABAYA </h1>
                <p class="pr-3">Santa Maria Surabaya adalah sekolah swasta Katolik yang menyediakan pendidikan dari TK
                    hingga SMA, dengan fokus pada pengembangan karakter, akademik, serta berbagai kegiatan
                    ekstrakurikuler dalam lingkungan yang menjunjung toleransi dan nilai-nilai keagamaan.</p>
            </div>
        </div>
        <div class="flex justify-center self-center  z-10">
            <div class="p-12 bg-white mx-auto rounded-2xl w-100 ">
                <div class="mb-4">
                    <h3 class="font-semibold text-2xl text-gray-800">Hello,</h3>
                    <h3 class="font-bold text-4xl text-green-800">Welcome! </h3>
                </div>
                <div class="space-y-5 pt-3">
                    <div class="space-y-2">
                        <label class="text-sm font-medium text-gray-700 tracking-wide">Nomor Induk</label>
                        <input
                            class=" w-full text-base px-4 py-2 border  border-gray-300 rounded-lg focus:outline-none focus:border-green-400"
                            type="" placeholder="Enter your registration number">
                    </div>
                    <div class="space-y-2">
                        <label class="mb-5 text-sm font-medium text-gray-700 tracking-wide">
                            Password
                        </label>
                        <input
                            class="w-full content-center text-base px-4 py-2 border  border-gray-300 rounded-lg focus:outline-none focus:border-green-400"
                            type="" placeholder="Enter your password">
                    </div>
                    <div class="flex items-center justify-end">
                        <div class="text-sm">
                            <a href="#" class="text-green-400 hover:text-green-500">
                                Forgot your password?
                            </a>
                        </div>
                    </div>
                    <div>
                        <button type="submit"
                            class="w-full flex justify-center bg-green-400  hover:bg-green-500 text-gray-100 p-3  rounded-full tracking-wide font-semibold  shadow-lg cursor-pointer transition ease-in duration-500">
                            Log in
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>

</html>
