<?php

// Rutas que Marco ofrece para viajar con él. Sin precios: el formulario pide cotización.
// Fuente: mockup v2 del cliente (fichas y relatos de Marco, 2 dic 2026).
//
// - 'grupo': 'expedicion' (tarjeta grande) o 'ruta' (cuadrícula).
// - 'estado': 'lista' tiene página propia en /rutas/{slug}; 'preparacion' solo tarjeta
//   y el formulario ("avísame cuando esté lista").
// - 'region': id del capítulo de la portada donde se enlaza.
// - 'foto' (portada) y 'fotos' (galería) son IDs de inventario.json o extra.json con versión web.
// - 'hitos': momentos clave del recorrido (columna de la izquierda en la página de la ruta),
//   sacados del texto de Marco; 'destacado' => true marca el momento principal (la cumbre, si la hay).
// - 'dificultad': de 1 a 5. Textos de 'esperar': no prometer cielo despejado ni efecto espejo;
//   para el dron, siempre "Si traes dron, consúltame antes".
// TODO(cliente): 'mejor_epoca' de Huayna Potosí y Sajama Cósmico, fechas de la próxima salida.

$dron = 'Si traes dron, consúltame antes: depende del lugar y del viento.';
$equipoMontana = 'Equipo técnico de alta montaña, ropa térmica por capas, documento de identidad o pasaporte, y para el ascenso frutos secos, agua y chocolate.';

return [

    // ── Expediciones ────────────────────────────────────────────────────────────
    'sajama-cosmico' => [
        'titulo' => 'Sajama Cósmico',
        'grupo' => 'expedicion',
        'estado' => 'lista',
        'region' => 'sajama',
        'zona' => 'PN Sajama · Oruro',
        'tipo' => 'Expedición',
        'duracion' => '3 días / 2 noches',
        'altitud' => '4.500 m',
        'dificultad' => 3,
        'mejor_epoca' => null,
        'partida' => 'La Paz',
        'resumen' => 'Un fin de semana de astrofotografía, volcanes y aguas termales en el Parque Nacional Sajama.',
        'foto' => 'A116',
        'fotos' => ['A105', 'B25', 'A121'],
        'hitos' => [
            ['cuando' => 'Viernes', 'que' => 'Salida de La Paz en camper'],
            ['cuando' => 'Viernes, noche', 'que' => 'Astrofotografía frente al Sajama'],
            ['cuando' => 'Sábado', 'que' => 'Aguas termales y mirador Monte Cielo'],
            ['cuando' => 'Sábado, noche', 'que' => 'La iglesia de Sajama y Tomarapi', 'destacado' => true],
            ['cuando' => 'Domingo', 'que' => 'Regreso a La Paz'],
        ],
        'recorrido' => [
            'Salimos de La Paz por la mañana, en camper, rumbo al Parque Nacional Sajama. Es un fin de semana pensado alrededor de la noche: dos sesiones de astrofotografía que se extienden hasta cerca de las cuatro de la mañana, con siluetas de montañas, la iglesia del pueblo y el paisaje altoandino en primer plano.',
            'De día bajamos el ritmo: descanso, aguas termales y una caminata corta hasta el mirador Monte Cielo para el atardecer. Lo que se ve del cielo depende de la temporada y del clima; por eso los puntos de fotografía se ajustan según la nubosidad, el viento y la fase lunar.',
        ],
        'itinerario' => [
            ['dia' => 'Viernes', 'titulo' => 'Viaje, llegada y primera noche bajo las estrellas', 'pasos' => [
                'Salida de La Paz por la mañana, en camper.',
                'Llegada al Hostal Parinacota, cena y preparación de equipos.',
                'Primera sesión de astrofotografía frente al Nevado Sajama.',
                'Regreso al hostal cerca de las 04:00.',
            ]],
            ['dia' => 'Sábado', 'titulo' => 'Termales, caminata y segunda noche', 'pasos' => [
                'Desayuno y descanso por la mañana.',
                'Almuerzo y aguas termales del parque.',
                'Caminata de aproximadamente una hora al mirador Monte Cielo, antes del atardecer.',
                'Atardecer, fotografía de paisaje y dron, solo donde está permitido.',
                'Astrofotografía en la iglesia del pueblo de Sajama, hacia los Payachatas (Parinacota y Pomerape), y luego cerca de Tomarapi.',
                'Regreso al hostal cerca de las 04:00.',
            ]],
            ['dia' => 'Domingo', 'titulo' => 'Retorno a La Paz', 'pasos' => [
                'Mañana de recuperación y equipaje.',
                'Salida hacia La Paz cerca del mediodía.',
            ]],
        ],
        'esperar' => [
            'Clima' => 'Las noches pueden ser muy frías. Lo que se ve del cielo depende de la temporada y del clima.',
            'Esfuerzo' => 'Dos noches de fotografía hasta cerca de las 04:00 y una caminata de aproximadamente una hora al mirador. Dificultad 3 de 5.',
            'Aclimatación' => 'El parque está en altura: vamos a un ritmo conservador y, ante cualquier síntoma de mal de altura, la salud va antes que el programa.',
            'Qué llevar' => 'Ropa térmica por capas, chaqueta cortaviento, guantes, gorro, calzado de trekking, agua, protector solar y tu medicación habitual.',
            'Permisos y dron' => 'Se paga una entrada al área protegida, con tarifa distinta para nacionales y extranjeros. '.$dron,
        ],
        'equipo' => [
            'Cámara con control manual.',
            'Lente luminoso o gran angular.',
            'Trípode estable.',
            'Baterías extra y tarjetas de memoria.',
            'Disparador o temporizador.',
            'Linterna frontal con luz roja.',
        ],
        'testimonio' => null,
    ],

    'bolivia-cosmica' => [
        'titulo' => 'Bolivia Cósmica',
        'grupo' => 'expedicion',
        'estado' => 'preparacion',
        'region' => 'salar',
        'zona' => 'La Paz · Sajama · Pumiri · Uyuni',
        'tipo' => 'Expedición',
        'duracion' => '7 días / 6 noches',
        'dificultad' => null,
        'resumen' => 'La Paz, Sajama, Pumiri y Uyuni, pensada para grupos de 4 a 6 astrofotógrafos.',
        'foto' => 'A075',
    ],

    'llullaillaco-ojos-del-salado' => [
        'titulo' => 'Llullaillaco y Ojos del Salado',
        'grupo' => 'expedicion',
        'estado' => 'preparacion',
        'region' => null,
        'zona' => 'Argentina · Chile',
        'tipo' => 'Más allá de Bolivia',
        'duracion' => '10 días',
        'dificultad' => null,
        'resumen' => 'Dos expediciones de alta montaña con salida desde La Paz: el volcán Llullaillaco (6.739 m), en Salta, Argentina, y el Ojos del Salado (6.891 m), en Atacama, Chile.',
        'foto' => null,
    ],

    // ── Rutas ───────────────────────────────────────────────────────────────────
    'lago-titicaca' => [
        'titulo' => 'Lago Titicaca y Copacabana',
        'grupo' => 'ruta',
        'estado' => 'preparacion',
        'region' => 'lago',
        'zona' => 'Lago · La Paz',
        'tipo' => 'Ruta',
        'duracion' => '2 días / 1 noche',
        'dificultad' => 1,
        'resumen' => 'Copacabana, a orillas del lago Titicaca.',
        'foto' => 'A051',
    ],

    'salar-de-uyuni' => [
        'titulo' => 'Salar de Uyuni',
        'grupo' => 'ruta',
        'estado' => 'preparacion',
        'region' => 'salar',
        'zona' => 'Salar · Potosí',
        'tipo' => 'Ruta',
        'duracion' => 'Desde 1 día',
        'dificultad' => 1,
        'resumen' => 'El Salar de Uyuni, a ras del suelo y desde el aire.',
        'foto' => 'A072',
    ],

    'valle-de-las-animas' => [
        'titulo' => 'Valle de las Ánimas',
        'grupo' => 'ruta',
        'estado' => 'preparacion',
        'region' => 'altiplano',
        'zona' => 'Altiplano · La Paz',
        'tipo' => 'Trekking',
        'duracion' => '5 horas',
        'dificultad' => 3,
        'resumen' => 'Las agujas de roca del Valle de las Ánimas, a pie.',
        'foto' => 'B31',
    ],

    'pico-austria' => [
        'titulo' => 'Pico Austria y lagunas del Condoriri',
        'grupo' => 'ruta',
        'estado' => 'lista',
        'region' => 'lagunas',
        'zona' => 'Lagunas · La Paz',
        'tipo' => 'Trekking',
        'duracion' => '1 día (12 horas)',
        'altitud' => '5.350 m',
        'dificultad' => 3,
        'mejor_epoca' => 'Todo el año',
        'partida' => 'La Paz',
        'resumen' => 'Un día de trekking entre lagunas hasta los 5.350 m, con vista panorámica al macizo Condoriri y al glaciar Ventanani.',
        'foto' => 'pico-austria-condoriri',
        'fotos' => ['pico-austria-caminante', 'A096', 'A098', 'B22'],
        'hitos' => [
            ['cuando' => '5:00', 'que' => 'Salida de La Paz'],
            ['cuando' => '7:30', 'que' => 'Desayuno en el Condoriri'],
            ['cuando' => '+40 min', 'que' => 'Laguna Chiar Khota'],
            ['cuando' => 'Paso Chakoti', 'que' => 'Vista al glaciar Ventanani'],
            ['cuando' => '~3 h 30', 'que' => 'Cima del Pico Austria · 5.350 m', 'destacado' => true],
        ],
        'recorrido' => [
            'Salimos de La Paz a las 5:00 rumbo al Condoriri. Llegamos a las 7:30, desayunamos y empezamos el trekking.',
            'Primero pasamos la laguna Khauan Khota y, unos 40 minutos después, llegamos a la laguna Chiar Khota, con el macizo Condoriri de fondo: ahí descansamos y sacamos fotos. Seguimos subiendo hasta el paso Chakoti, desde donde se ven el glaciar Ventanani, la laguna Eslovenia y el Condoriri.',
            'Tras unas 3 horas y media de caminata llegamos a la cima del Pico Austria, a 5.350 m. Descansamos media hora, comemos algo y disfrutamos de la vista antes de bajar al vehículo.',
        ],
        'esperar' => [
            'Clima' => 'En la montaña el clima cambia rápido; conviene vestirse por capas.',
            'Esfuerzo' => 'Dificultad 3 de 5: unas 3 horas y media de subida y regreso en el mismo día.',
            'Qué llevar' => 'Camiseta térmica, chaqueta polar y cortavientos; bastones de trekking, gafas oscuras, protector solar y documento de identidad o pasaporte.',
            'Señal' => 'En la cima del Pico Austria hay algo de señal de Entel.',
            'Permisos y dron' => 'Se paga una entrada, con tarifa distinta para nacionales y extranjeros. '.$dron,
        ],
        'testimonio' => 'jessy',
    ],

    'huayna-potosi' => [
        'titulo' => 'Huayna Potosí',
        'grupo' => 'ruta',
        'estado' => 'lista',
        'region' => 'cumbre',
        'zona' => 'Subida a la cumbre · La Paz',
        'tipo' => 'Ascenso',
        'duracion' => '2 días / 1 noche',
        'altitud' => '6.088 m',
        'dificultad' => 5,
        'mejor_epoca' => null,
        'partida' => 'La Paz',
        'resumen' => 'Dos días hasta la cumbre de 6.088 m, con noche en el refugio de campo alto y el amanecer sobre la cordillera.',
        'foto' => 'huayna-potosi-amanecer',
        'fotos' => ['huayna-potosi-cumbre', 'huayna-potosi-vertical', 'B49', 'B66'],
        'hitos' => [
            ['cuando' => '11:00', 'que' => 'Salida de La Paz'],
            ['cuando' => '13:30', 'que' => 'Subida a campo alto'],
            ['cuando' => '18:00', 'que' => 'A dormir en el refugio'],
            ['cuando' => '1:00', 'que' => 'En marcha sobre el glaciar'],
            ['cuando' => 'Amanecer', 'que' => 'Cumbre · 6.088 m', 'destacado' => true],
        ],
        'recorrido' => [
            'Salimos de La Paz a las 11:00 rumbo al campo base del Huayna Potosí. Hacia la 1:30 de la tarde empezamos a subir a campo alto: son de 2 a 3 horas de caminata, según la condición física de cada uno. Arriba almorzamos, nos hidratamos con mate de coca y nos vamos a dormir temprano, a las 6 de la tarde.',
            'A medianoche nos levantamos, desayunamos y preparamos el equipo de alta montaña. Cerca de la 1:00 empezamos a caminar sobre el glaciar; llegar a la cumbre toma de 4 a 6 horas, según el ritmo del grupo. En la cima disfrutamos del amanecer y sacamos fotos unos 20 minutos. Después bajamos a campo alto a recuperar energía y, con las mochilas listas, descendemos al campo base.',
            'Desde la cumbre se ven el Illimani, el Mururata, el Tuni Condoriri y las ciudades de La Paz y El Alto.',
        ],
        'esperar' => [
            'Clima' => 'En campo alto el frío es intenso; hay que vestirse por capas. Según la época pueden tocar días nublados, con lluvia o nevada.',
            'Esfuerzo' => 'Dificultad 5 de 5: ascenso de alta montaña sobre glaciar, con salida a medianoche y de 4 a 6 horas hasta la cumbre.',
            'Aclimatación' => 'Se recomiendan 3 días de aclimatación antes del ascenso.',
            'Qué llevar' => $equipoMontana,
            'En el refugio' => 'El refugio de campo alto tiene baños, cocina y agua para mate. Ahí no hay señal; en la subida a la cumbre hay señal de Entel, aunque no siempre estable.',
            'Permisos y dron' => 'Se paga una entrada, con tarifa distinta para nacionales y extranjeros. '.$dron,
        ],
        'testimonio' => 'marcelo',
    ],

    'pampas-del-yacuma' => [
        'titulo' => 'Pampas del Yacuma',
        'grupo' => 'ruta',
        'estado' => 'preparacion',
        'region' => 'amazonia',
        'zona' => 'Amazonía · Beni',
        'tipo' => 'Ruta',
        'duracion' => '2 días / 1 noche',
        'dificultad' => 1,
        'resumen' => 'En bote por el río, entre caimanes y atardeceres sobre la pampa.',
        'foto' => 'C08',
    ],

    'la-paz' => [
        'titulo' => 'La Paz urbana',
        'grupo' => 'ruta',
        'estado' => 'preparacion',
        'region' => 'ciudades',
        'zona' => 'Ciudades · La Paz',
        'tipo' => 'Ruta',
        'duracion' => '1 día',
        'dificultad' => 1,
        'resumen' => 'La Paz desde el aire, de noche y de día.',
        'foto' => 'A015',
    ],

    'parinacota' => [
        'titulo' => 'Parinacota',
        'grupo' => 'ruta',
        'estado' => 'lista',
        'region' => 'sajama',
        'zona' => 'Sajama · Oruro',
        'tipo' => 'Ascenso',
        'duracion' => '2 días / 1 noche',
        'altitud' => '6.348 m',
        'dificultad' => 5,
        'mejor_epoca' => 'Todo el año',
        'partida' => 'La Paz',
        'resumen' => 'Un seis mil exigente en el Parque Nacional Sajama, con el amanecer desde la montaña y el Pomerape y el Sajama muy cerca.',
        'foto' => 'parinacota-arista',
        'fotos' => ['A105'],
        'hitos' => [
            ['cuando' => 'Día 1', 'que' => 'Viaje al Parque Nacional Sajama'],
            ['cuando' => '23:30', 'que' => 'En pie, rumbo a la base del volcán'],
            ['cuando' => '6 a 8 h', 'que' => 'Subida a la cima'],
            ['cuando' => 'Amanecer', 'que' => 'Cumbre · 6.348 m', 'destacado' => true],
        ],
        'recorrido' => [
            'Salimos de La Paz rumbo al Parque Nacional Sajama y llegamos al hostal a descansar y cenar.',
            'A las 23:30 nos levantamos, desayunamos y vamos a la base del volcán Parinacota. Desde ahí, la subida a la cima toma entre 6 y 8 horas. Arriba nos hidratamos, sacamos fotos y disfrutamos del amanecer, con el Pomerape y el Sajama muy cerca.',
        ],
        'esperar' => [
            'Clima' => 'Temperaturas frías y mucho viento; la altura es considerable.',
            'Esfuerzo' => 'Dificultad 5 de 5: una montaña muy exigente, con salida antes de medianoche y de 6 a 8 horas hasta la cima.',
            'Aclimatación' => 'Se recomiendan 3 días de aclimatación antes del ascenso.',
            'Qué llevar' => $equipoMontana,
            'Señal' => 'Hay señal de Entel en algunos tramos.',
            'Permisos y dron' => 'Se paga una entrada al área protegida, con tarifa distinta para nacionales y extranjeros. Lleva tu documento de identidad o pasaporte. '.$dron,
        ],
        'testimonio' => 'richard',
    ],

    'acotango' => [
        'titulo' => 'Acotango',
        'grupo' => 'ruta',
        'estado' => 'lista',
        'region' => 'sajama',
        'zona' => 'Sajama · Oruro',
        'tipo' => 'Ascenso',
        'duracion' => '2 días / 1 noche',
        'altitud' => '6.052 m',
        'dificultad' => 3,
        'mejor_epoca' => 'Todo el año',
        'partida' => 'La Paz',
        'resumen' => 'Una buena forma de entrar al mundo del montañismo: una ruta sencilla a 6.052 m, frente a los Payachatas y el Sajama.',
        'foto' => 'acotango-payachatas',
        'fotos' => ['A105'],
        'hitos' => [
            ['cuando' => 'Día 1', 'que' => 'Viaje al Parque Nacional Sajama'],
            ['cuando' => '2:30', 'que' => 'En pie, rumbo a la base del volcán'],
            ['cuando' => '4 a 6 h', 'que' => 'Subida a la cima'],
            ['cuando' => 'Amanecer', 'que' => 'Cumbre · 6.052 m', 'destacado' => true],
        ],
        'recorrido' => [
            'Salimos de La Paz rumbo al Parque Nacional Sajama y llegamos al hostal a descansar y cenar.',
            'A las 2:30 nos levantamos, desayunamos y vamos a la base del volcán Acotango. La subida a la cima toma de 4 a 6 horas. Arriba nos hidratamos, sacamos fotos y vemos amanecer con el Parinacota, el Pomerape, el Sajama y el nevado Guallatire, en Chile.',
        ],
        'esperar' => [
            'Clima' => 'Frío de alta montaña, sobre todo en la salida de madrugada.',
            'Esfuerzo' => 'Dificultad 3 de 5: una ruta sencilla, aunque la altura le suma dificultad. De 4 a 6 horas hasta la cima.',
            'Aclimatación' => 'Se recomiendan 2 días de aclimatación antes del ascenso.',
            'Qué llevar' => $equipoMontana,
            'Permisos y dron' => 'Se paga una entrada al área protegida, con tarifa distinta para nacionales y extranjeros. Lleva tu documento de identidad o pasaporte. '.$dron,
        ],
        'testimonio' => 'leticia',
    ],
];
