@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold mb-6">Reservar Turno</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Información del servicio -->
            <div>
                <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-64 object-cover rounded-lg mb-4">
                <h2 class="text-2xl font-semibold mb-2">{{ $service->name }}</h2>
                <p class="text-gray-600 mb-4">{{ $service->description }}</p>
                <div class="space-y-2">
                    <p><strong>Precio:</strong> ${{ number_format($service->price, 0, ',', '.') }}</p>
                    <p><strong>Duración:</strong> {{ $service->duration }} minutos</p>
                </div>
            </div>

            <!-- Formulario de reserva -->
            <div>
                <form action="{{ route('appointments.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Fecha y Hora</label>
                            <input type="datetime-local" name="appointment_date" 
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-spa-pink focus:border-transparent"
                                   min="{{ now()->addDay()->format('Y-m-d\T09:00') }}"
                                   max="{{ now()->addDays(30)->format('Y-m-d\T20:00') }}"
                                   required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Notas adicionales (opcional)</label>
                            <textarea name="notes" rows="4" 
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-spa-pink focus:border-transparent"
                                      placeholder="Comentarios especiales, alergias, etc."></textarea>
                        </div>
                        
                        <button type="submit" 
                                class="w-full bg-spa-pink text-white py-3 rounded-lg font-semibold hover:bg-pink-600 transition">
                            Confirmar Reserva
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection