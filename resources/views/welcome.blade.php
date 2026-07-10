<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkUp - Connexion Professionnelle</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-4 flex justify-between items-center h-14">
            <div class="flex items-center space-x-2">
                <span class="bg-blue-600 text-white font-black text-xl px-2.5 py-1 rounded-md tracking-wider shadow-sm">in</span>
                <span class="font-bold text-gray-800 text-lg tracking-tight hidden sm:inline">LinkUp</span>
            </div>
            <div class="flex items-center space-x-6 text-sm font-medium text-gray-500">
                <a href="{{ route('feed') }}" class="text-blue-600 border-b-2 border-blue-600 h-14 flex items-center px-1 font-semibold">🏠 Accueil</a>
                <span class="cursor-not-allowed">👥 Réseau</span>
                <span class="cursor-not-allowed">💼 Emplois</span>
            </div>
        </div>
    </nav>

    <main class="py-8">
        @yield('content')
    </main>

</body>
</html>