<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NetLab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-900 text-gray-200 font-sans flex items-center justify-center min-h-screen">

    <div class="bg-gray-800 rounded-lg shadow-lg w-full max-w-md p-8">
        <!-- Logo / Judul -->
        <h1 class="text-3xl font-bold text-center text-orange-500 mb-6">Login NetLab</h1>
        <p class="text-gray-400 text-center mb-8">Silakan masuk untuk mengakses dashboard</p>

        <!-- Form Login -->
        <form action="#" method="POST" class="space-y-6">
            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 rounded-lg bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-sm font-medium mb-2">Password</label>
                <input type="password" id="password" name="password" required
                    class="w-full px-4 py-2 rounded-lg bg-gray-700 border border-gray-600 focus:outline-none focus:ring-2 focus:ring-orange-500">
            </div>

            <!-- Tombol Login -->
            <div class="space-y-3">
                <button type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">
                    Login
                </button>

                <!-- Tombol Kembali -->
                <a href="{{ url('/') }}"
                    class="block w-full text-center bg-gray-600 hover:bg-gray-700 text-white font-semibold py-2 px-4 rounded-lg transition duration-300">
                    Kembali ke Beranda
                </a>
            </div>
        </form>

        <!-- Footer -->
        <p class="text-sm text-gray-500 text-center mt-6">
            © {{ date('Y') }} NetLab ITN Malang
        </p>
    </div>

</body>

</html>
