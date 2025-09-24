<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Manicura Premium con Diseño',
                'description' => 'Servicio completo de manicura con esmaltado semipermanente, decoración artística y masaje relajante de manos.',
                'price' => 1800,
                'duration' => 75,
                'image' => 'services/manicura-premium.jpg'
            ],
            [
                'name' => 'Masaje Relajante con Aceites Esenciales',
                'description' => 'Sesión terapéutica de 90 minutos con aceites aromáticos para eliminar el estrés y tensiones musculares.',
                'price' => 3500,
                'duration' => 90,
                'image' => 'services/masaje-relajante.jpg'
            ],
            [
                'name' => 'Corte y Color Profesional',
                'description' => 'Transformación completa: corte de estilo, coloración premium y tratamiento capilar nutritivo.',
                'price' => 4200,
                'duration' => 120,
                'image' => 'services/corte-color.jpg'
            ],
            [
                'name' => 'Depilación Láser Facial',
                'description' => 'Tecnología láser de última generación para resultados permanentes sin dolor.',
                'price' => 2800,
                'duration' => 60,
                'image' => 'services/depilacion-laser.jpg'
            ],
            [
                'name' => 'Tratamiento Facial Rejuvenecedor',
                'description' => 'Limpieza profunda, exfoliación y hidratación intensiva para una piel radiante.',
                'price' => 3200,
                'duration' => 80,
                'image' => 'services/facial-rejuvenecedor.jpg'
            ],
            [
                'name' => 'Pedicura Spa con Piedras Calientes',
                'description' => 'Experiencia premium de pedicura con tratamiento de piedras volcánicas y masaje podal.',
                'price' => 2200,
                'duration' => 70,
                'image' => 'services/pedicura-spa.jpg'
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}