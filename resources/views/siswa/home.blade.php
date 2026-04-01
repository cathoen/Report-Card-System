<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Rapor Siswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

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
  <div class="container mx-auto mt-10">
    <div class="bg-white p-6 rounded-lg shadow-lg mx-3">
      <!-- Profil Siswa -->
      <div class="mb-6">
        <h2 class="text-2xl font-semibold mb-4">Selamat Datang, Amelie</h2>
        <p class="text-gray-700">Kelas: 12 IPA 1</p>
        <p class="text-gray-700">Nomor Induk: 123456</p>
      </div>

      <!-- Tabel Nilai Rapor -->
      <h3 class="text-xl font-semibold mb-4">Nilai Rapor</h3>
      <table class="table-auto w-full bg-gray-100 border-collapse">
        <thead>
          <tr class="bg-green-500 text-white">
            <th class="p-3">No</th>
            <th class="p-3">Mata Pelajaran</th>
            <th class="p-3">Nilai</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b">
            <td class="p-3 text-center">1</td>
            <td class="p-3">Matematika</td>
            <td class="p-3 text-center">85</td>
          </tr>
          <tr class="border-b">
            <td class="p-3 text-center">2</td>
            <td class="p-3">Bahasa Indonesia</td>
            <td class="p-3 text-center">90</td>
          </tr>
          <tr class="border-b">
            <td class="p-3 text-center">3</td>
            <td class="p-3">Fisika</td>
            <td class="p-3 text-center">88</td>
          </tr>
          <tr class="border-b">
            <td class="p-3 text-center">4</td>
            <td class="p-3">Kimia</td>
            <td class="p-3 text-center">92</td>
          </tr>
          <!-- Tambah baris lain sesuai kebutuhan -->
        </tbody>
      </table>
    </div>
  </div>

  <!-- Footer -->
  <footer class="bg-green-800 mt-10 p-4 text-center text-white">
    &copy; 2024 Santa Maria Surabaya
  </footer>

</body>
</html>
