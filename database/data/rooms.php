<?php

// Quartos do Hotel Reina em todos os idiomas do site.
// Depois de alterar este ficheiro, correr: php artisan db:seed
//
// Preços em meticais, como publicados em hotelreina.co.mz, ainda por confirmar com o hotel:
// Executivo Lounge 12 000, Quarto Superior 4 000 – 6 000, Quartos Twin 5 000.
//
// category: separador na página dos quartos (room | executive).
// guests, size, view, bed e amenities são opcionais e só aparecem quando preenchidos.

return [
    [
        'slug' => 'superior-room',
        'category' => 'room',
        'price_from' => 4000,
        'name' => [
            'pt' => 'Quarto Superior',
            'en' => 'Superior Room',
            'es' => 'Habitación Superior',
            'fr' => 'Chambre Supérieure',
        ],
        'tagline' => [
            'pt' => 'Conforto e praticidade, para negócios ou lazer.',
            'en' => 'Comfort and convenience, for business or leisure.',
            'es' => 'Confort y practicidad, para negocios u ocio.',
            'fr' => 'Confort et praticité, pour les affaires ou les loisirs.',
        ],
        'description' => [
            'pt' =>
                'O Quarto Superior é a escolha natural para quem procura uma estadia confortável, prática e acessível em Kumbeza. Um espaço limpo, seguro e funcional, pensado para descansar bem depois de um dia de trabalho ou de passeio, com o atendimento atencioso da equipa do Hotel Reina sempre por perto. Os preços variam entre 4 000 e 6 000 MT — fale com as nossas reservas para confirmar a tarifa e a disponibilidade para as suas datas.',
            'en' =>
                'The Superior Room is the natural choice for a comfortable, practical and affordable stay in Kumbeza. A clean, safe and functional space, designed for a good night’s rest after a day of work or sightseeing, with the attentive Hotel Reina team always close by. Rates range from 4,000 to 6,000 MT — contact our reservations team to confirm the rate and availability for your dates.',
            'es' =>
                'La Habitación Superior es la elección natural para una estancia cómoda, práctica y asequible en Kumbeza. Un espacio limpio, seguro y funcional, pensado para descansar bien después de un día de trabajo o de paseo, con el atento equipo del Hotel Reina siempre cerca. Las tarifas van de 4.000 a 6.000 MT: contacte con nuestro equipo de reservas para confirmar el precio y la disponibilidad en sus fechas.',
            'fr' =>
                'La Chambre Supérieure est le choix naturel pour un séjour confortable, pratique et abordable à Kumbeza. Un espace propre, sûr et fonctionnel, pensé pour bien se reposer après une journée de travail ou de visite, avec l’équipe attentionnée de l’Hotel Reina toujours à proximité. Les tarifs vont de 4 000 à 6 000 MT — contactez notre service de réservation pour confirmer le prix et la disponibilité à vos dates.',
        ],
    ],
    [
        'slug' => 'twin-room',
        'category' => 'room',
        'price_from' => 5000,
        'name' => [
            'pt' => 'Quarto Twin',
            'en' => 'Twin Room',
            'es' => 'Habitación Twin',
            'fr' => 'Chambre Twin',
        ],
        'tagline' => [
            'pt' => 'Duas camas individuais, para quem viaja acompanhado.',
            'en' => 'Two single beds, for those travelling together.',
            'es' => 'Dos camas individuales, para quienes viajan juntos.',
            'fr' => 'Deux lits simples, pour ceux qui voyagent ensemble.',
        ],
        'description' => [
            'pt' =>
                'Com duas camas individuais, o Quarto Twin é ideal para colegas em viagem de trabalho, amigos ou familiares que querem partilhar o quarto sem abdicar do seu próprio espaço. O mesmo ambiente moderno e acolhedor de todo o hotel, com a localização estratégica na Avenida de Moçambique, em Kumbeza.',
            'en' =>
                'With two single beds, the Twin Room is ideal for colleagues on a business trip, friends or family members who want to share a room without giving up their own space. The same modern, welcoming atmosphere found throughout the hotel, with its convenient location on Avenida de Moçambique in Kumbeza.',
            'es' =>
                'Con dos camas individuales, la Habitación Twin es ideal para compañeros en viaje de trabajo, amigos o familiares que quieren compartir habitación sin renunciar a su propio espacio. El mismo ambiente moderno y acogedor de todo el hotel, con su ubicación estratégica en la Avenida de Moçambique, en Kumbeza.',
            'fr' =>
                'Avec deux lits simples, la Chambre Twin est idéale pour des collègues en déplacement professionnel, des amis ou des membres d’une même famille qui souhaitent partager une chambre sans renoncer à leur propre espace. La même atmosphère moderne et chaleureuse que dans tout l’hôtel, avec son emplacement stratégique sur l’Avenida de Moçambique, à Kumbeza.',
        ],
        'bed' => [
            'pt' => '2 camas individuais',
            'en' => '2 single beds',
            'es' => '2 camas individuales',
            'fr' => '2 lits simples',
        ],
    ],
    [
        'slug' => 'executive-lounge',
        'category' => 'executive',
        'price_from' => 12000,
        'name' => [
            'pt' => 'Executivo Lounge',
            'en' => 'Executive Lounge',
            'es' => 'Executive Lounge',
            'fr' => 'Executive Lounge',
        ],
        'tagline' => [
            'pt' => 'A categoria mais exclusiva do Hotel Reina.',
            'en' => 'Hotel Reina’s most exclusive room category.',
            'es' => 'La categoría más exclusiva del Hotel Reina.',
            'fr' => 'La catégorie la plus exclusive de l’Hotel Reina.',
        ],
        'description' => [
            'pt' =>
                'O Executivo Lounge é a nossa proposta mais completa, para hóspedes que querem o melhor do Hotel Reina — seja numa viagem de negócios, seja numa ocasião especial. Ao conforto de todos os nossos quartos junta-se um serviço pensado ao detalhe, porque no Hotel Reina cada detalhe importa. Contacte as nossas reservas para conhecer o quarto e garantir a sua data.',
            'en' =>
                'The Executive Lounge is our most complete offer, for guests who want the very best of Hotel Reina — whether on a business trip or for a special occasion. The comfort of all our rooms comes with service designed down to the last detail, because at Hotel Reina every detail matters. Contact our reservations team to learn more about the room and secure your dates.',
            'es' =>
                'El Executive Lounge es nuestra propuesta más completa, para huéspedes que quieren lo mejor del Hotel Reina, ya sea en un viaje de negocios o en una ocasión especial. Al confort de todas nuestras habitaciones se suma un servicio cuidado hasta el último detalle, porque en el Hotel Reina cada detalle importa. Contacte con nuestro equipo de reservas para conocer la habitación y asegurar su fecha.',
            'fr' =>
                'L’Executive Lounge est notre offre la plus complète, pour les hôtes qui veulent le meilleur de l’Hotel Reina — en voyage d’affaires comme pour une occasion spéciale. Au confort de toutes nos chambres s’ajoute un service pensé dans les moindres détails, car à l’Hotel Reina chaque détail compte. Contactez notre service de réservation pour découvrir la chambre et réserver vos dates.',
        ],
    ],
];
