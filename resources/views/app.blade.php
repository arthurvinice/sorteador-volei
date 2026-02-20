<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalangus Vôlei - @yield('title', 'Sorteador de Times')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    @livewireStyles
</head>
<body class="bg-gradient-to-br from-emerald-900 to-green-500 min-h-screen">
    @yield('content')
    
    @livewireScripts
</body>
</html>