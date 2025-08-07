<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>NetLab - Solusi Digital</title>
    <link rel="icon" href="/images/logoNetlab.png" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-gray-200 font-sans">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-orange-900 bg-opacity-40 backdrop-blur-md text-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <img src="/images/logoNetlab.png" alt="Logo NetLab" class="h-8 w-auto" />
            <ul class="flex space-x-6 font-medium">
                <li><a href="#hero" class="hover:text-orange-400 transition">Beranda</a></li>
                <li><a href="#tentang" class="hover:text-orange-400 transition">Tentang</a></li>
                <li><a href="#materi" class="hover:text-orange-400 transition">Materi</a></li>
                <li><a href="#daftar" class="hover:text-orange-400 transition">Pendaftaran</a></li>
                <li><a href="#kontak" class="hover:text-orange-400 transition">Kontak</a></li>
                <li><a href="/login" class="hover:text-orange-400 transition">Login</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="relative h-screen bg-cover bg-center flex items-center justify-center pt-24"
        style="background-image: url('/images/bg-netlab.jpg');">
        <div class="absolute inset-0 bg-black bg-opacity-60"></div>
        <div class="relative z-10 text-center text-white px-6">
            <img src="/images/logoNetlab.png" alt="NetLab"
                class="mx-auto w-32 h-32 rounded-full border-4 border-white shadow-lg mb-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-2">NetLab</h1>
            <p class="text-lg md:text-xl mb-6">Solusi Digital Terpadu untuk Jaringan, Keamanan, dan Data</p>
            <a href="#tentang"
                class="bg-orange-500 hover:bg-orange-600 px-6 py-3 rounded-full text-white font-semibold transition duration-300">
                Jelajahi Profil Kami
            </a>
        </div>
    </section>

    <!-- Tentang -->
    <section id="tentang" class="relative py-20 text-gray-300">
        <!-- Background -->
        <div class="absolute inset-0 bg-cover bg-center opacity-20"
            style="background-image: url('/images/darkcode.avif');"></div>
        <div class="absolute inset-0 bg-gray-900 bg-opacity-80"></div>
        <!-- Konten -->
        <div class="relative max-w-6xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 items-center gap-12">
            <!-- Gambar -->
            <div class="flex justify-center">
                <img src="/images/logoNetlab.png" alt="Profil NetLab ITN Malang"
                    class="rounded-2xl shadow-lg w-80 h-80 object-cover hover:scale-105 transition duration-300 ease-in-out" />
            </div>
            <!-- Teks -->
            <div>
                <h2 class="text-4xl font-bold text-white mb-4">Profil NetLab</h2>
                <p class="text-lg leading-relaxed mb-4">
                    <span class="text-orange-400 font-semibold">Network Laboratory ITN Malang</span> adalah laboratorium
                    yang berfokus pada
                    <span class="text-orange-400">praktikum Artificial Intelligence (AI) dan Jaringan Komputer</span>.
                </p>
                <p class="text-lg leading-relaxed mb-4">
                    Pada bidang AI, praktikum dilakukan menggunakan <span class="font-semibold text-orange-400">Google
                        Colab</span>
                    untuk mengembangkan dan menguji berbagai model pembelajaran mesin.
                </p>
                <p class="text-lg leading-relaxed mb-4">
                    Pada bidang Jaringan Komputer, pembelajaran difokuskan pada penggunaan perangkat
                    <span class="font-semibold text-orange-400">Mikrotik</span> dan
                    <span class="font-semibold text-orange-400">Cisco</span> untuk memahami konfigurasi, manajemen, dan
                    optimasi jaringan.
                </p>
                <p class="text-lg leading-relaxed italic mb-6">
                    Dengan fasilitas modern dan instruktur berpengalaman, Network Laboratory ITN Malang menjadi tempat
                    ideal
                    untuk mengasah keterampilan teknologi masa depan.
                </p>
                <!-- Tombol -->
                <div class="flex flex-wrap gap-4">
                    <a href="/anggota"
                        class="bg-orange-500 hover:bg-orange-600 px-6 py-3 rounded-full font-semibold transition duration-300">
                        Anggota Laboratorium
                    </a>
                    <a href="/alumni"
                        class="bg-orange-500 hover:bg-orange-600 px-6 py-3 rounded-full font-semibold transition duration-300">
                        Alumni
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Materi -->
    <section id="materi" class="py-20 bg-gray-900">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center text-white mb-12">Materi di NetLab</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Jaringan Komputer -->
                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                    <img src="/images/jaringan-komputer.png" class="w-full h-48 object-cover" alt="Jaringan Komputer" />
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4 text-white">Jaringan Komputer</h3>
                        <details class="bg-gray-700 rounded-lg p-4">
                            <summary class="cursor-pointer font-semibold text-orange-400">Lihat Materi</summary>
                            <ul class="mt-3 list-disc list-inside text-gray-300 space-y-2">
                                <li>Pengenalan Jaringan Komputer</li>
                                <li>Konfigurasi Router Mikrotik</li>
                                <li>Konfigurasi Switch & VLAN di Cisco</li>
                                <li>Routing Statis & Dinamis</li>
                                <li>Keamanan Jaringan (Firewall, Access List)</li>
                            </ul>
                        </details>
                    </div>
                </div>
                <!-- Artificial Intelligence -->
                <div class="bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                    <img src="/images/ai.png" class="w-full h-48 object-cover" alt="Artificial Intelligence" />
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-4 text-white">Artificial Intelligence (AI)</h3>
                        <details class="bg-gray-700 rounded-lg p-4">
                            <summary class="cursor-pointer font-semibold text-orange-400">Lihat Materi</summary>
                            <ul class="mt-3 list-disc list-inside text-gray-300 space-y-2">
                                <li>Pengenalan AI & Machine Learning</li>
                                <li>Dasar-dasar Python untuk AI</li>
                                <li>Pemrograman di Google Colab</li>
                                <li>Klasifikasi Citra dengan TensorFlow</li>
                                <li>Natural Language Processing (NLP)</li>
                            </ul>
                        </details>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pendaftaran -->
    <section id="daftar" class="py-20 bg-gray-900 text-white">
        <div class="max-w-4xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-6">Pendaftaran Anggota NetLab</h2>

            <!-- Pertanyaan awal -->
            <div class="text-center mb-8">
                <p class="mb-4 text-lg">Apakah Anda tertarik bergabung dengan NetLab?</p>
                <div class="flex justify-center gap-4">
                    <button onclick="showForm(true)"
                        class="bg-orange-500 hover:bg-orange-600 px-6 py-2 rounded-lg font-semibold transition">Ya</button>
                    <button onclick="showForm(false)"
                        class="bg-gray-600 hover:bg-gray-700 px-6 py-2 rounded-lg font-semibold transition">Tidak</button>
                </div>
            </div>

            <!-- Form pendaftaran -->
            <form id="formPendaftaran" class="bg-gray-800 p-6 rounded-lg shadow-lg hidden space-y-4"
                enctype="multipart/form-data">
                <div>
                    <label class="block mb-1 font-semibold">Nama</label>
                    <input type="text" name="nama"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">NIM</label>
                    <input type="text" name="nim"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Prodi</label>
                    <input type="text" name="prodi"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Angkatan</label>
                    <input type="number" name="angkatan"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Motivasi Bergabung</label>
                    <textarea name="motivasi" rows="3"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400" required></textarea>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Upload Pas Foto 3x4</label>
                    <input type="file" name="pas_foto" accept="image/*"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div>
                    <label class="block mb-1 font-semibold">Upload Formulir</label>
                    <input type="file" name="formulir" accept=".pdf,.doc,.docx"
                        class="w-full p-2 rounded bg-gray-700 border border-gray-600 focus:outline-none focus:border-orange-400"
                        required>
                </div>
                <div class="text-center">
                    <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 px-6 py-2 rounded-lg font-semibold transition">Kirim
                        Pendaftaran</button>
                </div>
            </form>
        </div>

        <script>
            function showForm(isYes) {
                const form = document.getElementById('formPendaftaran');
                if (isYes) {
                    form.classList.remove('hidden');
                    form.scrollIntoView({
                        behavior: 'smooth'
                    });
                } else {
                    form.classList.add('hidden');
                    alert('Terima kasih telah mengunjungi NetLab.');
                }
            }
        </script>
    </section>

    <!-- Kontak -->
    <section id="kontak" class="py-20 bg-gray-800 text-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-6">Hubungi Kami</h2>
            <p class="mb-6 text-gray-300">Tertarik menggunakan layanan NetLab? Silakan hubungi kami.</p>
            <div class="flex flex-col md:flex-row justify-center gap-6">
                <a href="mailto:contact@netlab.com"
                    class="bg-orange-500 hover:bg-orange-600 px-6 py-3 rounded-full font-semibold transition duration-300">
                    Email
                </a>
                <a href="https://wa.me/628123456789" target="_blank"
                    class="bg-green-500 hover:bg-green-600 px-6 py-3 rounded-full font-semibold transition duration-300">
                    WhatsApp
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-6 bg-black text-white text-center">
        <p>© {{ date('Y') }} NetLab. All rights reserved.</p>
    </footer>

</body>

</html>
