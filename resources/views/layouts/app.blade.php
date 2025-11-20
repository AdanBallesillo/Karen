<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Hogwarts - Personajes</title>

  <!-- Tailwind CDN (rápido para desarrollo) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-100 min-h-screen">

  <nav class="bg-[#4F8587] text-white">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-betten">
      <a href="{{ route('hp.index') }}" class="text-2xl font-semibold">Harry Potter</a>
    </div>
  </nav>

  <main class="py-8">
    @yield('content')
  </main>

  <footer class="text-center text-sm text-gray-500 py-6">
    © {{ date('Y') }} —  HP 
  </footer>

</body>
</html>
