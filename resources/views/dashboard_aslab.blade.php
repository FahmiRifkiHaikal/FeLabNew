<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aslab - NetLab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-gray-200 font-sans flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 flex flex-col">
        <!-- Logo & Judul -->
        <div class="p-5 border-b border-gray-700">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo_netlab.png') }}" alt="Logo NetLab" class="w-10 h-10">
                <h1 class="text-xl font-bold text-orange-400">Dashboard Aslab</h1>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="flex-1 p-4 space-y-2">
            <button onclick="showSection('materi')"
                class="w-full bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg text-left">📚 CRUD Materi</button>
            <a href="/login" class="block bg-red-700 hover:bg-red-600 px-4 py-2 rounded-lg">Logout</a>
        </nav>

        <!-- Footer Sidebar -->
        <div class="p-4 border-t border-gray-700 text-sm text-gray-400">
            © {{ date('Y') }} NetLab ITN Malang
        </div>
    </aside>

    <!-- Konten -->
    <main class="flex-1 p-6">
        <!-- CRUD Materi -->
        <section id="materi">
            <h2 class="text-xl font-semibold mb-4 text-orange-400">CRUD Materi</h2>

            <!-- Form Tambah Materi -->
            <form class="space-y-4 mb-6">
                <input type="text" placeholder="Judul Materi"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg">
                <textarea placeholder="Deskripsi Materi" rows="3"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg"></textarea>
                <input type="file" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg">
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 px-4 py-2 rounded-lg">Simpan</button>
            </form>

            <!-- Tabel Materi -->
            @php
                $materi = [
                    ['judul' => 'Pengantar Jaringan', 'deskripsi' => 'Dasar-dasar jaringan komputer'],
                    ['judul' => 'AI Dasar', 'deskripsi' => 'Pengenalan Artificial Intelligence'],
                ];
            @endphp
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-700 text-orange-400">
                        <th class="p-3 text-left">Judul</th>
                        <th class="p-3 text-left">Deskripsi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($materi as $m)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-3">{{ $m['judul'] }}</td>
                            <td class="p-3">{{ $m['deskripsi'] }}</td>
                            <td class="p-3">
                                <div class="flex justify-center gap-2">
                                    <a href="#"
                                        class="bg-blue-500 hover:bg-blue-600 px-3 py-1 rounded-lg">Edit</a>
                                    <a href="#" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded-lg">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </main>

    <script>
        function showSection(id) {
            document.querySelectorAll('main section').forEach(sec => sec.classList.add('hidden'));
            document.getElementById(id).classList.remove('hidden');
        }
    </script>

</body>

</html>
