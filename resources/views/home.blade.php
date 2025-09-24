@extends('layouts.app')

@section('content')
    <!-- Hero Section con imagen ESPECTACULAR -->
    <section class="relative h-screen bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1540555700478-4be289fbecef?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')">
        <div class="absolute inset-0 bg-black bg-opacity-30"></div>
        <div class="relative z-10 h-full flex items-center justify-center text-center text-white">
            <div class="max-w-4xl px-4">
                <h1 class="text-6xl font-bold mb-6 leading-tight">Descubre Tu Belleza Interior</h1>
                <p class="text-2xl mb-8">Donde el lujo se encuentra con la relajación</p>
                @auth
                    <a href="{{ route('services.index') }}" class="bg-pink-500 text-white px-12 py-4 rounded-full text-xl font-semibold hover:bg-pink-600 transition transform hover:scale-105 shadow-2xl">
                        Explorar Servicios Premium
                    </a>
                @else
                    <a href="{{ route('register') }}" class="bg-pink-500 text-white px-12 py-4 rounded-full text-xl font-semibold hover:bg-pink-600 transition transform hover:scale-105 shadow-2xl">
                        Reservar Experiencia Única
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Servicios Destacados -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-pink-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-4">Servicios Exclusivos</h2>
                <p class="text-xl text-gray-600">Cada tratamiento es una experiencia personalizada de belleza y bienestar</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Servicio 1 - Manicura -->
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition duration-500">
                    <div class="relative h-80 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1604654894610-df63bc536371?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" 
                             alt="Manicura premium" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition duration-300"></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Manicura Artística</h3>
                        <p class="text-gray-600 mb-4">Diseños exclusivos y esmaltado de larga duración con técnicas avanzadas</p>
                        <div class="flex justify-between items-center">
                            <span class="text-3xl font-bold text-pink-500">$1.800</span>
                            @auth
                                <a href="{{ route('appointments.create', 1) }}" class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition">Reservar</a>
                            @else
                                <a href="{{ route('register') }}" class="bg-gray-300 text-gray-600 px-6 py-2 rounded-full">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Servicio 2 - Masajes -->
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition duration-500">
                    <div class="relative h-80 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1544161515-4ab6ce6db874?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" 
                             alt="Masaje relajante" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition duration-300"></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Masaje Terapéutico</h3>
                        <p class="text-gray-600 mb-4">Alivio de tensiones con aceites esenciales y técnicas profesionales</p>
                        <div class="flex justify-between items-center">
                            <span class="text-3xl font-bold text-pink-500">$3.500</span>
                            @auth
                                <a href="{{ route('appointments.create', 2) }}" class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition">Reservar</a>
                            @else
                                <a href="{{ route('register') }}" class="bg-gray-300 text-gray-600 px-6 py-2 rounded-full">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>
                </div>

                <!-- Servicio 3 - Peluquería -->
                <div class="group relative bg-white rounded-2xl shadow-xl overflow-hidden transform hover:scale-105 transition duration-500">
                    <div class="relative h-80 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1974&q=80" 
                             alt="Corte y color" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition duration-300"></div>
                    </div>
                    <div class="p-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Estilismo Premium</h3>
                        <p class="text-gray-600 mb-4">Transformación completa con productos de lujo y asesoramiento personalizado</p>
                        <div class="flex justify-between items-center">
                            <span class="text-3xl font-bold text-pink-500">$4.200</span>
                            @auth
                                <a href="{{ route('appointments.create', 3) }}" class="bg-pink-500 text-white px-6 py-2 rounded-full hover:bg-pink-600 transition">Reservar</a>
                            @else
                                <a href="{{ route('register') }}" class="bg-gray-300 text-gray-600 px-6 py-2 rounded-full">Iniciar sesión</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Galería de Imágenes Realistas -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-5xl font-bold text-gray-800 mb-4">Nuestro Ambiente</h2>
                <p class="text-xl text-gray-600">Un espacio diseñado para tu comodidad y relax total</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80" 
                         alt="Salón de manicura" 
                         class="w-full h-64 object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition duration-300 rounded-2xl"></div>
                </div>
                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                         alt="Sala de masajes" 
                         class="w-full h-64 object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition duration-300 rounded-2xl"></div>
                </div>
                <div class="relative group">
                    <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80" 
                         alt="Área de peluquería" 
                         class="w-full h-64 object-cover rounded-2xl group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition duration-300 rounded-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonios -->
    <section class="py-20 bg-gradient-to-tr from-pink-50 to-purple-50">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2 class="text-5xl font-bold text-gray-800 mb-12">Lo que Dicen Nuestras Clientes</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=1974&q=80" 
                             alt="Cliente 1" class="w-full h-full object-cover">
                    </div>
                    <p class="text-gray-600 mb-4">"La mejor experiencia de spa que he tenido. El personal es increíblemente profesional."</p>
                    <span class="font-semibold text-pink-500">María González</span>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" 
                             alt="Cliente 2" class="w-full h-full object-cover">
                    </div>
                    <p class="text-gray-600 mb-4">"Mis uñas quedaron perfectas. Definitivamente volveré por más tratamientos."</p>
                    <span class="font-semibold text-pink-500">Ana Martínez</span>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-lg">
                    <div class="w-20 h-20 mx-auto mb-4 rounded-full overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=2067&q=80" 
                             alt="Cliente 3" class="w-full h-full object-cover">
                    </div>
                    <p class="text-gray-600 mb-4">"El masaje fue rejuvenecedor. Me sentí como nueva después de la sesión."</p>
                    <span class="font-semibold text-pink-500">Laura Rodríguez</span>
                </div>
            </div>
        </div>
    </section>
@endsection