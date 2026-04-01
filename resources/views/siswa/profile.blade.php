<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

  <!-- Navbar -->
  <nav class="bg-green-800 p-4">
    <div class="container mx-auto flex justify-between items-center">
      <h1 class="text-white text-2xl font-bold">Web Rapor Siswa</h1>
      <div>
        <a href="{{route('siswa.home')}}" class="text-white px-4">Home</a>
        <a href="{{route('siswa.profile')}}" class="text-white px-4">Profile</a>
        <a href="{{route('siswa.login')}}" class="text-white px-4">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Main content -->
  <div class="flex-grow flex justify-center items-center">
    <div class="bg-white p-6 rounded-lg shadow-lg flex max-w-4xl w-full mx-4">
      <!-- Foto Profil -->
      <div class="w-1/3 flex justify-center items-center">
        <img class="rounded-full h-48 w-48 object-cover" src="https://via.placeholder.com/150" alt="Foto Profil Siswa">
      </div>

      <!-- Informasi Profil -->
      <div class="w-2/3 ml-10">
        <h2 class="text-3xl font-semibold mb-4">Amelie</h2>
        <div class="mb-4">
          <p class="text-gray-700"><strong>Kelas:</strong> 12 IPA 1</p>
          <p class="text-gray-700"><strong>Nomor Induk:</strong> 123456</p>
          <p class="text-gray-700"><strong>Tanggal Lahir:</strong> 10 Januari 2006</p>
          <p class="text-gray-700"><strong>Alamat:</strong> Jl. Pendidikan No. 123, Jakarta</p>
          <p class="text-gray-700"><strong>Email:</strong> siswa@example.com</p>
          <p class="text-gray-700"><strong>Telepon:</strong> +62 812-3456-7890</p>
        </div>

        <!-- Tombol Aksi -->
        {{-- <div>
          <a href="#" class="bg-purple-500 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-300">
            Edit Profil
          </a>
        </div> --}}
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-green-800 p-4 text-center text-white">
    &copy; 2024 Santa Maria Surabaya
  </footer>

</body>
</html>
