<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggota Aslab - NetLab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-gray-200 font-sans flex flex-col min-h-screen">

    <!-- Header -->
    <header class="bg-orange-600 p-4 text-center text-white text-2xl font-bold shadow-md">
        Daftar Anggota Aslab NetLab
    </header>

    <!-- Konten -->
    <main class="max-w-6xl mx-auto px-4 py-8 flex-grow">

        <!-- Tombol Kembali -->
        <div class="mb-6">
            <a href="{{ url('/') }}"
                class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">
                ← Kembali ke Beranda
            </a>
        </div>

        @php
            $anggota = [
                [
                    'nama' => 'Fahmi Rifki Haikal',
                    'prodi' => 'Teknik Informatika',
                    'angkatan' => '2022',
                    'foto' => 'images/fahmi.jpg',
                ],
                [
                    'nama' => 'Budi Santoso',
                    'prodi' => 'Sistem Informasi',
                    'angkatan' => '2021',
                    'foto' => 'images/budi.jpg',
                ],
                [
                    'nama' => 'Siti Nurhaliza',
                    'prodi' => 'Teknik Informatika',
                    'angkatan' => '2023',
                    'foto' => 'images/siti.jpg',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @foreach ($anggota as $a)
                <div
                    class="bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:scale-105 transition-transform duration-300">
                    <img src="{{ asset($a['foto']) }}" alt="{{ $a['nama'] }}" class="w-full h-56 object-cover">
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-orange-400">{{ $a['nama'] }}</h3>
                        <p class="text-sm text-gray-300">{{ $a['prodi'] }} - {{ $a['angkatan'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-black text-gray-400 text-center py-4">
        © {{ date('Y') }} NetLab ITN Malang
    </footer>

</body>
</html>