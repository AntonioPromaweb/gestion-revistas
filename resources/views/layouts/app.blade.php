<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magazine Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex gap-6 shadow">
        <span class="font-bold text-lg">📰 Magazine Management</span>
        <a href="{{ route('revistas.index') }}" class="hover:underline">Magazines</a>
        <a href="{{ route('editoriales.index') }}" class="hover:underline">Publishers</a>
    </nav>
    <main class="p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>