<?php

namespace Database\Seeders;

use App\Models\Exhibition;
use App\Models\Species;
use Illuminate\Database\Seeder;

class SpeciesSeeder extends Seeder
{
    public function run(): void
    {
        // 3 species per exhibition = 30 total
        $data = [
            'Arrecife de Coral' => [
                [
                    'common_name'         => 'Pez Payaso',
                    'scientific_name'     => 'Amphiprion ocellaris',
                    'description'         => 'Conocido mundialmente gracias al cine, vive en simbiosis con anémonas de las que obtiene protección. Su piel posee una capa de mucosa que lo inmuniza al veneno de su anfitriona. Habita arrecifes tropicales del Indo-Pacífico a profundidades de hasta 15 m.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Pez Cirujano Azul',
                    'scientific_name'     => 'Paracanthurus hepatus',
                    'description'         => 'Reconocible por su vibrante color azul eléctrico con manchas amarillas y negras. Posee una espina afilada en la base de la cola que usa como defensa. Es herbívoro y desempeña un papel clave en el control del alga en los arrecifes.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Murena Verde',
                    'scientific_name'     => 'Gymnothorax funebris',
                    'description'         => 'La murena más grande del Atlántico occidental puede alcanzar 2,5 m de longitud. Pese a su aspecto intimidante, sólo ataca al ser molestada. Caza de noche aprovechando su agudo sentido del olfato, pues su visión es escasa.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'medium',
                ],
            ],
            'El Mar Profundo' => [
                [
                    'common_name'         => 'Calamar de Humboldt',
                    'scientific_name'     => 'Dosidicus gigas',
                    'description'         => 'Uno de los cefalópodos más grandes del Pacífico oriental, alcanza 2 m de longitud y pesa hasta 50 kg. Cazador activo y altamente agresivo, caza en grupos de cientos de individuos. Su capacidad de cambiar de color en milisegundos le permite comunicarse con sus congéneres.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'medium',
                ],
                [
                    'common_name'         => 'Pez Linterna del Pacífico',
                    'scientific_name'     => 'Myctophum asperum',
                    'description'         => 'Uno de los peces más abundantes del océano profundo. Sus fotóforos, pequeños órganos luminosos, producen luz para comunicarse y confundir a sus depredadores. Realiza migraciones verticales diarias de cientos de metros para alimentarse.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Pez Víbora',
                    'scientific_name'     => 'Chauliodus sloani',
                    'description'         => 'Sus enormes colmillos curvados, que sobresalen de la mandíbula, lo hacen inconfundible. Habita entre los 200 y 5 000 m de profundidad. Atrae a sus presas mediante un órgano luminoso situado en la punta de un largo filamento dorsal.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
            ],
            'Tiburones y Rayas' => [
                [
                    'common_name'         => 'Tiburón Martillo Común',
                    'scientific_name'     => 'Sphyrna lewini',
                    'description'         => 'Su cabeza en forma de martillo (cefalofoil) amplía la separación de sus órganos sensoriales, mejorando su capacidad para detectar presas eléctricas. Forma cardúmenes de hasta cientos de individuos. Las poblaciones han declinado más del 80 % en las últimas décadas.',
                    'conservation_status' => 'Peligro Crítico',
                    'danger_level'        => 'high',
                ],
                [
                    'common_name'         => 'Manta Raya Oceánica',
                    'scientific_name'     => 'Mobula birostris',
                    'description'         => 'La raya más grande del mundo, con una envergadura de hasta 9 m. Se alimenta exclusivamente de plancton filtrando enormes cantidades de agua. A pesar de su tamaño, puede saltar varios metros fuera del agua. Es una especie amenazada por la pesca.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'high',
                ],
                [
                    'common_name'         => 'Tiburón Nodriza',
                    'scientific_name'     => 'Ginglymostoma cirratum',
                    'description'         => 'Tiburón bentónico de hábitos nocturnos que pasa el día descansando en el fondo. Posee barbillas táctiles junto a la boca que usa para localizar crustáceos y moluscos enterrados. Es uno de los tiburones más dóciles y frecuentemente observados en arrecifes del Caribe.',
                    'conservation_status' => 'Casi Amenazada',
                    'danger_level'        => 'medium',
                ],
            ],
            'Tortugas Marinas' => [
                [
                    'common_name'         => 'Tortuga Verde',
                    'scientific_name'     => 'Chelonia mydas',
                    'description'         => 'La única tortuga marina herbívora, se alimenta principalmente de pastos marinos y algas. Puede vivir más de 80 años y recorre miles de kilómetros entre sus zonas de alimentación y las playas donde nació para anidar. Las hembras regresan exactamente a la misma playa cada 2-3 años.',
                    'conservation_status' => 'En Peligro',
                    'danger_level'        => 'high',
                ],
                [
                    'common_name'         => 'Tortuga Carey',
                    'scientific_name'     => 'Eretmochelys imbricata',
                    'description'         => 'Reconocible por su mandíbula puntiaguda similar al pico de un halcón y su hermoso caparazón de escamas solapadas. Se alimenta de esponjas de mar, siendo casi la única especie capaz de digerirlas. Su caparazón fue muy codiciado en el comercio de "carey", llevándola al borde de la extinción.',
                    'conservation_status' => 'Peligro Crítico',
                    'danger_level'        => 'high',
                ],
                [
                    'common_name'         => 'Tortuga Laúd',
                    'scientific_name'     => 'Dermochelys coriacea',
                    'description'         => 'La tortuga más grande del mundo, puede superar los 900 kg. Es la única con caparazón córneo en lugar de escamas óseas. Puede regular su temperatura corporal, lo que le permite explorar aguas subárticas. Se alimenta principalmente de medusas, nadando miles de kilómetros cada año.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'high',
                ],
            ],
            'El Mundo de las Medusas' => [
                [
                    'common_name'         => 'Medusa Luna',
                    'scientific_name'     => 'Aurelia aurita',
                    'description'         => 'Una de las medusas más reconocibles del mundo, con su característico cuerpo translúcido en forma de campana y los cuatro anillos gonádicos visibles. Es cosmopolita y habita en todos los mares templados. Su picadura es casi inofensiva para los humanos.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Medusa Melena de León',
                    'scientific_name'     => 'Cyanea capillata',
                    'description'         => 'La medusa más grande del mundo, con tentáculos que pueden superar los 36 m. Habita en aguas frías del Ártico y el norte del Atlántico. Sus tentáculos urticantes paralizan pequeños peces y crustáceos. A pesar de su tamaño, su vida dura solo un año.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'medium',
                ],
                [
                    'common_name'         => 'Medusa Inmortal',
                    'scientific_name'     => 'Turritopsis dohrnii',
                    'description'         => 'Conocida como la "medusa inmortal" por su capacidad de revertir su ciclo vital de adulto a estado juvenil (transdeterminación) ante el estrés o la vejez. Es técnicamente el único animal biológicamente inmortal conocido. Originaria del Mediterráneo, se ha dispersado a todos los océanos.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
            ],
            'Peces Tropicales' => [
                [
                    'common_name'         => 'Pez Ángel Imperial',
                    'scientific_name'     => 'Pomacanthus imperator',
                    'description'         => 'Considerado uno de los peces más bellos del océano, exhibe franjas azules, amarillas y blancas en su etapa adulta, radicalmente diferentes al patrón azul con círculos blancos de los juveniles. Es territorial y vive en arrecifes del Indo-Pacífico a profundidades de hasta 70 m.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Pez León',
                    'scientific_name'     => 'Pterois volitans',
                    'description'         => 'Originario del Indo-Pacífico, sus vistosas aletas en forma de abanico esconden espinas venenosas que usa como defensa. Invasor devastador en el Caribe y el Atlántico occidental, donde consume hasta un 90 % de los peces juveniles de arrecife sin depredadores naturales.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'medium',
                ],
                [
                    'common_name'         => 'Pez Napoleón',
                    'scientific_name'     => 'Cheilinus undulatus',
                    'description'         => 'El lábrido más grande del mundo puede alcanzar 2,3 m y 190 kg. Los machos adultos desarrollan una prominente joroba frontal. Es hermafrodita: nace hembra y puede convertirse en macho. Especie muy amenazada por la pesca para el mercado de animales vivos en Asia.',
                    'conservation_status' => 'En Peligro',
                    'danger_level'        => 'low',
                ],
            ],
            'Mamíferos Marinos' => [
                [
                    'common_name'         => 'Delfín Mular',
                    'scientific_name'     => 'Tursiops truncatus',
                    'description'         => 'El delfín más estudiado y conocido del mundo. Vive en grupos sociales complejos y posee una inteligencia comparable a la de los grandes simios. Utiliza la ecolocalización para cazar y comunicarse. Puede bucear hasta 600 m, aunque normalmente caza en aguas poco profundas.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Manatí del Caribe',
                    'scientific_name'     => 'Trichechus manatus',
                    'description'         => 'Llamado la "vaca marina", es un mamífero herbívoro que consume hasta 50 kg de vegetación acuática al día. Completamente inofensivo, respira aire y necesita subir a la superficie cada 5 minutos. Sus principales amenazas son las colisiones con embarcaciones y la pérdida de hábitat.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'León Marino de California',
                    'scientific_name'     => 'Zalophus californianus',
                    'description'         => 'Muy inteligente y social, es el pinnípedo más rápido en tierra, alcanzando 40 km/h. Los machos pueden pesar hasta 390 kg y desarrollan una cresta ósea característica. Habita las costas del Pacífico de América del Norte y se alimenta de peces, calamares y crustáceos.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
            ],
            'Manglares y Estuarios' => [
                [
                    'common_name'         => 'Caballito de Mar del Atlántico',
                    'scientific_name'     => 'Hippocampus erectus',
                    'description'         => 'Uno de los pocos animales donde es el macho quien lleva el embarazo: la hembra deposita los huevos en su bolsa incubadora. Es el campeón de la inmovilidad, permaneciendo agarrado a algas con su cola prensil durante horas. Amenazado por la pesca incidental y la medicina tradicional.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Cangrejo Violinista Rojo',
                    'scientific_name'     => 'Uca pugilator',
                    'description'         => 'Los machos ostentan una pinza enormemente desproporcionada que usan para atraer hembras y defender territorio, agitándola como si tocaran el violín. Son ingenieros del ecosistema: sus galerías airean el sedimento de los manglares, favoreciendo su salud. Indicadores sensibles de calidad ambiental.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Róbalo Blanco',
                    'scientific_name'     => 'Centropomus undecimalis',
                    'description'         => 'Depredador ápex de los estuarios y manglares del Golfo de México y el Caribe. Los juveniles crecen en aguas salobres antes de emigrar al océano abierto. Es uno de los peces deportivos más valorados de Mesoamérica y también de gran importancia comercial.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
            ],
            'Crustáceos y Moluscos' => [
                [
                    'common_name'         => 'Langosta Espinosa del Caribe',
                    'scientific_name'     => 'Panulirus argus',
                    'description'         => 'Carece de pinzas, pero sus largas antenas espinosas son su principal defensa. Realiza migraciones masivas en fila india por el fondo marino, probablemente guiándose por el campo magnético terrestre. Es la langosta comercialmente más importante del Caribe y el Atlántico tropical.',
                    'conservation_status' => 'Casi Amenazada',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Pulpo Común',
                    'scientific_name'     => 'Octopus vulgaris',
                    'description'         => 'El invertebrado más inteligente del planeta, capaz de resolver laberintos, usar herramientas y reconocer a las personas que lo cuidan. Puede cambiar de color y textura en menos de un segundo para camuflarse perfectamente. Posee tres corazones, sangre azul y cada brazo actúa de forma semi-autónoma.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Almeja Gigante',
                    'scientific_name'     => 'Tridacna gigas',
                    'description'         => 'El molusco bivalvo más grande del mundo puede superar 1,2 m y 300 kg. Vive en simbiosis con algas fotosintéticas (zooxantelas) que le proporcionan la mayor parte de su energía. Puede vivir más de un siglo si no es perturbada. Muy amenazada por la recolección para alimento y acuarios.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'low',
                ],
            ],
            'Ecosistema Polar' => [
                [
                    'common_name'         => 'Pingüino de Magallanes',
                    'scientific_name'     => 'Spheniscus magellanicus',
                    'description'         => 'Nativo de las costas patagónicas de Argentina y Chile, es un nadador excepcional que alcanza 35 km/h bajo el agua, aunque en tierra resulta torpe. Forma colonias de cría de hasta un millón de individuos. Las parejas son monógamas y se reencuentran en la misma madriguera cada temporada.',
                    'conservation_status' => 'Casi Amenazada',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Foca Arpa',
                    'scientific_name'     => 'Pagophilus groenlandicus',
                    'description'         => 'Su nombre proviene del patrón en forma de arpa en el lomo de los adultos. Las crías nacen con pelaje blanco que pierden al crecer. Es un gran viajero: recorre hasta 7 000 km en sus migraciones estacionales siguiendo los bancos de capelán y el hielo ártico.',
                    'conservation_status' => 'Preocupación Menor',
                    'danger_level'        => 'low',
                ],
                [
                    'common_name'         => 'Morsa del Atlántico',
                    'scientific_name'     => 'Odobenus rosmarus rosmarus',
                    'description'         => 'Sus enormes colmillos, presentes en ambos sexos, pueden alcanzar 1 m de longitud y se usan para trepar al hielo, establecer jerarquía y defenderse de osos polares y orcas. Localiza sus presas –principalmente almejas– mediante sus bigotes supersensibles, capaz de detectar movimientos en el fondo marino.',
                    'conservation_status' => 'Vulnerable',
                    'danger_level'        => 'medium',
                ],
            ],
        ];

        foreach ($data as $exhibitionName => $species) {
            $exhibition = Exhibition::where('name', $exhibitionName)->first();
            if (!$exhibition) continue;

            foreach ($species as $sp) {
                Species::firstOrCreate(
                    [
                        'exhibition_id' => $exhibition->id,
                        'scientific_name' => $sp['scientific_name'],
                    ],
                    array_merge($sp, ['exhibition_id' => $exhibition->id])
                );
            }
        }
    }
}
