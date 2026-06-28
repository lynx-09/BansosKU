<html>
    <head>
        <title>Login BansosKU</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="h-screen bg-[url('https://asset-2.tstatic.net/newsmaker/foto/bank/images/Seorang-lansia-mengambil-bansos-di-kantor-pos.jpg')] bg-cover bg-center flex items-center justify-center">
        <div class="bg-white p-6 rounded-2xl shadow-lg w-80 mx-4">
            <h2 class="text-2xl font-bold mb-4 text-center">Login BansosKU</h2>
            @error('login_error')
                <p class="text-red-500 text-sm mb-4 text-center">{{ $message }}</p>
            @enderror
            <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                @csrf
                    <label for="email" class="block text-gray-700 font-bold mb-2">Email</label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300" required>
                    
                    <label for="password" class="block text-gray-700 font-bold mb-2">Password</label>
                    <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300" required>

                    <button type="submit" class="mt-3 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full">Login</button>
            </form>
        </div>
    </body>
</html>