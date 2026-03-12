<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Yayasan & Sekolah</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">Sistem Informasi Yayasan & Sekolah</h1>
            @auth
            <div class="flex items-center space-x-4">
                <span>{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</button>
                </form>
            </div>
            @endauth
        </div>
    </nav>

    @auth
    <div class="container mx-auto mt-4">
        <div class="bg-white p-4 rounded shadow mb-4">
            <ul class="flex space-x-4">
                <li><a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800">Dashboard</a></li>
                <li><a href="{{ route('yayasan.index') }}" class="text-blue-600 hover:text-blue-800">Data Yayasan</a></li>
                <li><a href="{{ route('sekolah.index') }}" class="text-blue-600 hover:text-blue-800">Data Sekolah</a></li>
            </ul>
        </div>
    </div>
    @endauth

    <main class="container mx-auto mt-4">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        @yield('content')
    </main>
</body>
</html>