<?php

// Testimonios autorizados (Excel de insumos de Marco, v1.4). Se publican en su idioma
// original ('lang': es / pt). Solo el extracto: el texto completo tiene detalles por
// corregir (Richard: "6 metros") y menciona paquetes y precios (Leticia).
// TODO(cliente): cada persona tiene que aprobar su extracto.
// 'ruta' es el slug de config/rutas.php; 'foto', un ID de resources/data/extra.json.

return [
    'marcelo' => [
        'nombre' => 'Marcelo Santos Da Silva',
        'pais' => 'Brasil',
        'ruta' => 'huayna-potosi',
        'fecha' => 'agosto 2025',
        'lang' => 'pt',
        'instagram' => 'marcelo_trekking',
        'foto' => 'testimonio-marcelo',
        'texto' => 'A conquista do meu primeiro cume de seis mil metros no Huayna Potosí foi uma das experiências mais intensas da minha vida. Uma memória para guardar para sempre!',
    ],
    'gabriel' => [
        'nombre' => 'Gabriel Marques',
        'pais' => 'Brasil',
        'ruta' => 'huayna-potosi',
        'fecha' => 'septiembre 2026',
        'lang' => 'es',
        'instagram' => 'gabriel_marques',
        'foto' => 'testimonio-gabriel',
        'texto' => 'Desde la planificación hasta el final de la expedición, demostró un gran profesionalismo, conocimiento de la montaña, organización y, sobre todo, una enorme preocupación por la seguridad.',
    ],
    'richard' => [
        'nombre' => 'Richard Gomez',
        'pais' => 'Brasil',
        'ruta' => 'parinacota',
        'fecha' => 'agosto 2026',
        'lang' => 'es',
        'instagram' => '1998gomes',
        'foto' => 'testimonio-richard',
        'texto' => 'Hicimos 3 montañas por encima de 6 mil metros de altitud, fue increíble. Agradezco a Marco por todo el apoyo en todos los momentos de la expedición, incluso en los momentos en que pensé en rendirme.',
    ],
    'leticia' => [
        'nombre' => 'Leticia Martins',
        'pais' => 'Brasil',
        'ruta' => 'acotango',
        'fecha' => 'septiembre 2026',
        'lang' => 'pt',
        'instagram' => 'le.martss',
        'foto' => 'testimonio-leticia',
        'texto' => 'Com a responsabilidade, paciência e profissionalismo do Marco, tive uma experiência incrível pelos Andes, alcançando cumes e voltando sempre em segurança.',
    ],
    'jessy' => [
        'nombre' => 'Jessy',
        'pais' => 'Bolivia',
        'ruta' => 'pico-austria',
        'fecha' => 'julio 2025',
        'lang' => 'es',
        'instagram' => '_jess_zy',
        'foto' => 'testimonio-jessy',
        'texto' => 'Subir al Pico Austria en La Paz fue una experiencia inolvidable. Supo llevar nuestro ritmo sin apuros, fue súper paciente con el grupo.',
    ],
];
