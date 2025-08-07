<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - NetLab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function showSection(id) {
            document.querySelectorAll('section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById(id).classList.remove('hidden');
        }
    </script>
</head>

<body class="bg-gray-900 text-gray-200 font-sans flex min-h-screen">

    <!-- Sidebar -->
    <aside class="bg-gray-800 w-64 p-6 flex flex-col space-y-4">
        <h1 class="text-2xl font-bold text-orange-400 mb-6">NetLab Admin</h1>
        <button onclick="showSection('materi')" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-left">
            Materi</button>
        <button onclick="showSection('aslab')" class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-left">Data
            Aslab</button>
        <button onclick="showSection('alumni')"
            class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-left">Data Alumni</button>
        <button onclick="showSection('pendaftaran')"
            class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg text-left">Pendaftaran Aslab</button>
        <a href="/" class="mt-auto bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg text-center">Keluar</a>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 space-y-8 overflow-y-auto">

        <!-- CRUD Materi -->
        <section id="materi">
            <h2 class="text-xl font-semibold mb-4 text-orange-400">Materi</h2>
            <form class="space-y-4 mb-6">
                <input type="text" placeholder="Judul Materi"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg">
                <textarea placeholder="Deskripsi Materi" rows="3"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg"></textarea>
                <input type="file" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg">
                <button class="bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg">Simpan</button>
            </form>
            @php
                $materi = [
                    ['judul' => 'Pengantar Jaringan', 'deskripsi' => 'Dasar-dasar jaringan komputer'],
                    ['judul' => 'AI Dasar', 'deskripsi' => 'Pengenalan Artificial Intelligence'],
                ];
            @endphp
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-orange-400">
                        <th class="p-3">Judul</th>
                        <th class="p-3">Deskripsi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materi as $m)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-3">{{ $m['judul'] }}</td>
                            <td class="p-3">{{ $m['deskripsi'] }}</td>
                            <td class="p-3 text-center space-x-2">
                                <a href="#" class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-lg">Edit</a>
                                <a href="#" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg">Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <!-- Data Aslab -->
        <section id="aslab" class="hidden">
            <h2 class="text-xl font-semibold mb-4 text-orange-400">Data Aslab</h2>
            @php
                $aslab = [
                    ['nama' => 'Fahmi Rifki Haikal', 'prodi' => 'Teknik Informatika', 'angkatan' => '2022'],
                    ['nama' => 'Budi Santoso', 'prodi' => 'Sistem Informasi', 'angkatan' => '2021'],
                ];
            @endphp
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-orange-400">
                        <th class="p-3">Nama</th>
                        <th class="p-3">Prodi</th>
                        <th class="p-3">Angkatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($aslab as $a)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-3">{{ $a['nama'] }}</td>
                            <td class="p-3">{{ $a['prodi'] }}</td>
                            <td class="p-3">{{ $a['angkatan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <!-- Data Alumni -->
        <section id="alumni" class="hidden">
            <h2 class="text-xl font-semibold mb-4 text-orange-400">Data Alumni</h2>
            @php
                $alumni = [
                    ['nama' => 'Andi Pratama', 'prodi' => 'Sistem Informasi', 'angkatan' => '2020'],
                    ['nama' => 'Rina Amelia', 'prodi' => 'Teknik Informatika', 'angkatan' => '2019'],
                ];
            @endphp
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-orange-400">
                        <th class="p-3">Nama</th>
                        <th class="p-3">Prodi</th>
                        <th class="p-3">Angkatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($alumni as $a)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-3">{{ $a['nama'] }}</td>
                            <td class="p-3">{{ $a['prodi'] }}</td>
                            <td class="p-3">{{ $a['angkatan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>

        <!-- Pendaftaran Aslab -->
        <section id="pendaftaran" class="hidden">
            <h2 class="text-xl font-semibold mb-4 text-orange-400">Data Pendaftar Aslab</h2>

            @php
                $pendaftar = [
                    [
                        'nama' => 'Ahmad Rizky',
                        'nim' => '20221001',
                        'prodi' => 'Teknik Informatika',
                        'angkatan' => '2022',
                        'motivasi' => 'Ingin mengembangkan skill jaringan',
                        'foto' => 'images/foto_ahmad.jpg',
                        'formulir' => 'files/formulir_ahmad.pdf',
                    ],
                    [
                        'nama' => 'Siti Nurhaliza',
                        'nim' => '20211015',
                        'prodi' => 'Sistem Informasi',
                        'angkatan' => '2021',
                        'motivasi' => 'Tertarik dunia server dan cloud',
                        'foto' => 'images/foto_siti.jpg',
                        'formulir' => 'files/formulir_siti.pdf',
                    ],
                ];
            @endphp

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-orange-400">
                        <th class="p-3">Nama</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Prodi</th>
                        <th class="p-3">Angkatan</th>
                        <th class="p-3">Motivasi</th>
                        <th class="p-3">Pas Foto</th>
                        <th class="p-3">File Formulir</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pendaftar as $p)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-3">{{ $p['nama'] }}</td>
                            <td class="p-3">{{ $p['nim'] }}</td>
                            <td class="p-3">{{ $p['prodi'] }}</td>
                            <td class="p-3">{{ $p['angkatan'] }}</td>
                            <td class="p-3">{{ $p['motivasi'] }}</td>
                            <td class="p-3">
                                <img src="{{ asset($p['foto']) }}" alt="Foto {{ $p['nama'] }}"
                                    class="w-12 h-16 object-cover rounded">
                            </td>
                            <td class="p-3">
                                <a href="{{ asset($p['formulir']) }}" target="_blank"
                                    class="text-blue-400 hover:underline">Lihat Formulir</a>
                            </td>
                            <td class="p-3">
                                <div class="flex flex-wrap justify-center gap-2">
                                    <a href="#"
                                        class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-lg">Edit</a>
                                    <a href="#" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg">Hapus</a>
                                    <a href="#"
                                        class="bg-green-500 hover:bg-green-600 px-3 py-1 rounded-lg">Terima</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Tombol tambah pendaftar -->
            <div class="mt-4">
                <button class="bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg">Tambah Pendaftar</button>
            </div>
        </section>
    </main>
</body>

</html>
