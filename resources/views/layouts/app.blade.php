<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPA Belleza - Reserva de Turnos</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-spa-pink rounded-full"></div>
                    <span class="text-2xl font-bold text-gray-800">SPA Belleza</span>
                </div>
                
                <div class="flex items-center space-x-6">
                    @auth
                        <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-spa-pink transition">Servicios</a>
                        <a href="{{ route('appointments.index') }}" class="text-gray-700 hover:text-spa-pink transition">Mis Turnos</a>
                        <span class="text-gray-600">Hola, {{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-spa-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition">Salir</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-spa-pink transition">Ingresar</a>
                        <a href="{{ route('register') }}" class="bg-spa-pink text-white px-4 py-2 rounded-lg hover:bg-pink-600 transition">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Contenido principal -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 SPA Belleza. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>