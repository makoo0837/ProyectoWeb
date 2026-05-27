<?php

namespace Database\Seeders;

use App\Models\Exhibition;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExhibitionSeeder extends Seeder
{
    public function run(): void
    {
        // Rotate through the existing public images
        $images = [
            'images/home/aquarium_1.jpg',
            'images/home/aquarium_2.jpg',
            'images/home/aquarium_3.jpg',
            'images/home/aquarium_4.jpg',
        ];

        $exhibitions = [
            [
                'name'             => 'Arrecife de Coral',
                'description'      => 'Explora la majestuosa diversidad del arrecife coralino, hogar de miles de especies de peces y organismos marinos de colores vibrantes.',
                'long_description' => 'El arrecife de coral es uno de los ecosistemas más ricos y biodiversos del planeta. En esta exhibición encontrarás más de 80 especies que conviven en perfecta armonía en una recreación fiel de los arrecifes del Mar Caribe. Observa de cerca corales blandos y duros, peces ángel, peces payaso y murenas que se esconden entre las formaciones coralinas.',
                'capacity_max'     => 80,
                'price_adult'      => 20.00,
                'price_child'      => 12.00,
                'price_senior'     => 15.00,
                'duration_minutes' => 60,
                'display_order'    => 1,
                'is_active'        => true,
            ],
            [
                'name'             => 'El Mar Profundo',
                'description'      => 'Desciende a las profundidades del océano y descubre criaturas bioluminiscentes y misteriosas que habitan donde la luz del sol nunca llega.',
                'long_description' => 'La zona abisal del océano, a más de 4 000 metros de profundidad, alberga algunos de los seres más fascinantes y extraños de la Tierra. Esta exhibición recrea la oscuridad de las profundidades con iluminación especial que permite apreciar la bioluminiscencia natural de sus habitantes: peces de aspecto aterrador, cefalópodos de gran tamaño y organismos casi transparentes.',
                'capacity_max'     => 60,
                'price_adult'      => 22.00,
                'price_child'      => 14.00,
                'price_senior'     => 17.00,
                'duration_minutes' => 75,
                'display_order'    => 2,
                'is_active'        => true,
            ],
            [
                'name'             => 'Tiburones y Rayas',
                'description'      => 'Cara a cara con los grandes depredadores del mar en el túnel acrílico más impresionante del acuario. Una experiencia única e inolvidable.',
                'long_description' => 'En este colosal tanque de 2 millones de litros conviven tiburones toro, tiburones punta negra y enormes mantas raya. Camina por el túnel acrílico de 20 metros y observa cómo nadan sobre tu cabeza. Nuestro equipo de especialistas realiza alimentaciones educativas todos los días a las 14:00 horas.',
                'capacity_max'     => 100,
                'price_adult'      => 25.00,
                'price_child'      => 15.00,
                'price_senior'     => 20.00,
                'duration_minutes' => 60,
                'display_order'    => 3,
                'is_active'        => true,
            ],
            [
                'name'             => 'Tortugas Marinas',
                'description'      => 'Conoce a las guardianas del mar y el trabajo de conservación para proteger a estas especies en peligro de extinción.',
                'long_description' => 'Las tortugas marinas han surcado los océanos durante más de 100 millones de años, pero hoy están amenazadas por la actividad humana. En esta exhibición albergamos tortugas rescatadas en proceso de rehabilitación. Aprende sobre sus ciclos de vida, sus rutas migratorias y los esfuerzos de conservación que realizamos en colaboración con organizaciones internacionales.',
                'capacity_max'     => 70,
                'price_adult'      => 18.00,
                'price_child'      => 10.00,
                'price_senior'     => 14.00,
                'duration_minutes' => 45,
                'display_order'    => 4,
                'is_active'        => true,
            ],
            [
                'name'             => 'El Mundo de las Medusas',
                'description'      => 'Sumérgete en un espectáculo visual hipnótico con más de 15 especies de medusas en tanques cilíndricos iluminados con LED de colores.',
                'long_description' => 'Las medusas son criaturas de una elegancia singular: desprovistas de cerebro, corazón y huesos, pero capaces de colonizar todos los océanos. Esta exhibición presenta 15 especies en tanques kreisel especialmente diseñados. Los efectos de luz de colores crean una atmósfera mágica que convierte este espacio en uno de los más fotografiados del acuario.',
                'capacity_max'     => 50,
                'price_adult'      => 16.00,
                'price_child'      => 9.00,
                'price_senior'     => 12.00,
                'duration_minutes' => 40,
                'display_order'    => 5,
                'is_active'        => true,
            ],
            [
                'name'             => 'Peces Tropicales',
                'description'      => 'Un arcoíris marino con más de 200 especies de peces tropicales de todos los océanos del mundo reunidos en coloridas exhibiciones temáticas.',
                'long_description' => 'Los peces tropicales representan la mayor diversidad de formas, colores y comportamientos del mundo marino. Esta galería temática presenta 45 tanques individuales con más de 200 especies provenientes del Indo-Pacífico, el Atlántico tropical y el Mediterráneo. Desde el diminuto pez payaso hasta el imponente pez napoleón, cada especie tiene su propio espacio y panel informativo.',
                'capacity_max'     => 90,
                'price_adult'      => 18.00,
                'price_child'      => 10.00,
                'price_senior'     => 14.00,
                'duration_minutes' => 90,
                'display_order'    => 6,
                'is_active'        => true,
            ],
            [
                'name'             => 'Mamíferos Marinos',
                'description'      => 'Conoce de cerca a los mamíferos más inteligentes del océano: delfines, leones marinos y manatíes en espacios diseñados con los más altos estándares de bienestar.',
                'long_description' => 'Los mamíferos marinos comparten con nosotros una historia evolutiva fascinante. Esta exhibición cuenta con tres zonas: el área de delfines mulares con sesiones de enriquecimiento conductual, el espacio de los leones marinos californianos y el tranquilo refugio de nuestros dos manatíes del Caribe. Todas las actividades priorizan el bienestar animal.',
                'capacity_max'     => 120,
                'price_adult'      => 28.00,
                'price_child'      => 18.00,
                'price_senior'     => 22.00,
                'duration_minutes' => 75,
                'display_order'    => 7,
                'is_active'        => true,
            ],
            [
                'name'             => 'Manglares y Estuarios',
                'description'      => 'Descubre el ecosistema costero donde el río se encuentra con el mar, refugio de caballitos de mar, cangrejos y decenas de especies juveniles.',
                'long_description' => 'Los manglares son las "guarderías del océano": ecosistemas costeros donde la mayoría de las especies marinas comerciales pasan su etapa juvenil. Esta exhibición reproduce un manglar del Golfo de México con agua salobre, raíces sumergidas y la fauna característica de estos ecosistemas amenazados.',
                'capacity_max'     => 65,
                'price_adult'      => 15.00,
                'price_child'      => 8.00,
                'price_senior'     => 11.00,
                'duration_minutes' => 50,
                'display_order'    => 8,
                'is_active'        => true,
            ],
            [
                'name'             => 'Crustáceos y Moluscos',
                'description'      => 'Un viaje sorprendente al mundo de los invertebrados marinos: pulpos, langostas, almejas gigantes y cangrejos de todo tipo.',
                'long_description' => 'Invertebrados como los pulpos, los cangrejos y las almejas representan una fracción enorme de la biomasa marina y desempeñan roles ecológicos fundamentales. La zona de toque permite interactuar con algunas especies bajo supervisión del personal. Una de las exhibiciones más didácticas y entretenidas para todas las edades.',
                'capacity_max'     => 55,
                'price_adult'      => 14.00,
                'price_child'      => 8.00,
                'price_senior'     => 10.00,
                'duration_minutes' => 45,
                'display_order'    => 9,
                'is_active'        => true,
            ],
            [
                'name'             => 'Ecosistema Polar',
                'description'      => 'Viaja a los polos del planeta y conoce a los habitantes del hielo: pingüinos, morsas y focas en un entorno de agua fría único en México.',
                'long_description' => 'Los ecosistemas polares son los más vulnerables al cambio climático. Esta exhibición de última tecnología mantiene el agua entre 2 y 6 grados Celsius para albergar a pingüinos de Magallanes, focas arpa y una morsa adulta. La zona de observación submarina permite ver cómo se mueven bajo el agua con una elegancia asombrosa.',
                'capacity_max'     => 75,
                'price_adult'      => 24.00,
                'price_child'      => 16.00,
                'price_senior'     => 19.00,
                'duration_minutes' => 60,
                'display_order'    => 10,
                'is_active'        => true,
            ],
        ];

        foreach ($exhibitions as $i => $data) {
            Exhibition::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, [
                    'slug'       => Str::slug($data['name']),
                    'image_main' => $images[$i % count($images)],
                ])
            );
        }
    }
}
