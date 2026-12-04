<?php

// Blog: relatos de Marco. Se leen con App\Support\Blog (ordenados del más nuevo al más viejo).
//
// - La clave es el slug: /blog/{slug}.
// - 'fecha': Y-m-d. 'categoria': etiqueta corta (Relato, Guía, Equipo...).
// - 'foto': portada (ID de inventario.json o extra.json con versión web).
// - 'ruta': slug de config/rutas.php si el relato lleva a una ruta; al final del post sale su tarjeta.
// - 'cuerpo': bloques en orden. Un string es un párrafo; ['h2' => '...'] un subtítulo;
//   ['foto' => 'ID'] una foto a todo el ancho del texto; ['cita' => '...'] una frase destacada.
// - 'ejemplo' => true: texto provisional. Esas páginas llevan noindex y no entran al sitemap.
//   TODO(cliente): cambiar los relatos de ejemplo por los de Marco y quitar 'ejemplo'.

return [

    'noche-en-el-sajama' => [
        'titulo' => 'Una noche entera mirando el cielo del Sajama',
        'fecha' => '2026-11-18',
        'categoria' => 'Relato',
        'resumen' => 'Dos noches de astrofotografía al pie del volcán más alto de Bolivia, con frío de verdad y un cielo que no se parece a ningún otro.',
        'foto' => 'A116',
        'ruta' => 'sajama-cosmico',
        'ejemplo' => true,
        'cuerpo' => [
            'La primera vez que apagué la linterna en el Sajama tardé un rato en entender lo que estaba viendo. Había tantas estrellas que la Vía Láctea parecía una nube. Y la silueta del volcán, negra, cortando el cielo por la mitad.',
            'Salimos de La Paz por la mañana y llegamos al parque con luz suficiente para montar todo antes de cenar. Esa noche estuvimos afuera hasta casi las cuatro. Se duerme poco, eso hay que decirlo desde el principio.',
            ['h2' => 'El frío es parte del plan'],
            'A 4.500 metros, de noche, la temperatura baja mucho. La cámara aguanta mejor que las manos. Llevo guantes finos para manejar los diales y otros gruesos encima, termo con mate de coca y baterías de repuesto en el bolsillo interior de la chaqueta, porque con el frío se descargan en nada.',
            ['foto' => 'A105'],
            'De día el ritmo cambia. Dormimos, comemos tranquilos y vamos a las aguas termales. Después de una noche así, meterse en agua caliente con los nevados enfrente es lo mejor del viaje. Al atardecer subimos al mirador Monte Cielo, que queda a una hora de caminata.',
            ['cita' => 'Lo que se ve del cielo depende de la luna y de las nubes. Por eso los puntos de foto se deciden esa misma tarde.'],
            ['h2' => 'Lo que me llevo'],
            'Me gusta esta ruta porque no hay que ser montañista para hacerla. Hay que tener ganas de quedarse despierto y aguantar un poco de frío. A cambio, te vas con fotos que en la ciudad no puedes sacar, y con la sensación rara de haber visto el cielo de verdad por primera vez.',
        ],
    ],

    'primer-seis-mil' => [
        'titulo' => 'Qué esperar de tu primer seis mil',
        'fecha' => '2026-10-02',
        'categoria' => 'Guía',
        'resumen' => 'El Huayna Potosí es la primera montaña de más de 6.000 metros para mucha gente. Esto es lo que me habría gustado saber antes de subirla.',
        'foto' => 'huayna-potosi-amanecer',
        'ruta' => 'huayna-potosi',
        'ejemplo' => true,
        'cuerpo' => [
            'El Huayna Potosí tiene fama de ser un seis mil "fácil". No lo es. Es accesible, que es otra cosa: está cerca de La Paz, la ruta normal no tiene pasos muy técnicos y se puede hacer en pocos días. Pero la altura pesa igual.',
            ['h2' => 'La aclimatación manda'],
            'Si llegas desde el nivel del mar, necesitas unos días en La Paz antes de pensar en la montaña. Caminar, dormir bien, tomar agua. Quien se salta este paso lo paga en el campo alto, con dolor de cabeza y sin apetito.',
            ['foto' => 'B66'],
            'La noche de cumbre empieza muy temprano, de madrugada. Se camina con linterna frontal, encordados, a paso lento. No hay que ir rápido; hay que poder seguir.',
            ['cita' => 'El amanecer te encuentra en el glaciar, con La Paz muy abajo y un mar de nubes hasta el horizonte.'],
            ['h2' => 'Lo que sí o sí tienes que llevar'],
            'Ropa por capas, guantes de repuesto, lentes de glaciar y algo dulce en el bolsillo: chocolate, frutos secos. El equipo técnico (crampones, piolet, arnés) se puede alquilar en La Paz, pero pruébatelo antes de salir.',
            'Y una cosa más: la cumbre no es obligatoria. Si el cuerpo dice que no, se baja. La montaña sigue ahí el año que viene.',
        ],
    ],

    'luz-del-salar' => [
        'titulo' => 'Cómo fotografiar el salar sin que todas las fotos se parezcan',
        'fecha' => '2026-08-21',
        'categoria' => 'Fotografía',
        'resumen' => 'Todo el mundo saca la misma foto en Uyuni. Algunas ideas para volver con algo distinto: horarios, encuadres y qué hacer con tanto blanco.',
        'foto' => 'A072',
        'ruta' => 'salar-de-uyuni',
        'ejemplo' => true,
        'cuerpo' => [
            'El Salar de Uyuni es tan grande y tan blanco que la cámara se confunde. El fotómetro cree que todo está sobreexpuesto y oscurece la imagen. Lo primero que hago es subir la exposición uno o dos pasos y revisar el histograma, no la pantalla.',
            ['h2' => 'Las horas buenas son pocas'],
            'Al mediodía la luz es dura y plana; las fotos salen sin relieve. Prefiero la primera hora de la mañana y el atardecer, cuando las celdas hexagonales de la sal hacen sombra y el suelo tiene textura.',
            ['foto' => 'A083'],
            'Desde el dron el salar se vuelve un dibujo. Las líneas de sal, las huellas de los autos, las islas: todo funciona mejor visto desde arriba y con el sol bajo.',
            ['cita' => 'El efecto espejo depende de que haya agua y de que no sople viento. No se puede prometer; se puede esperar.'],
            ['h2' => 'Busca una escala'],
            'Sin nada de referencia, el salar parece una hoja en blanco. Una persona lejos, un auto, una fila de montones de sal: algo que diga lo grande que es. Para mí, esa es la diferencia entre una foto bonita y una que cuenta dónde estabas.',
        ],
    ],

    'amazonia-en-bote' => [
        'titulo' => 'Tres días en bote por las pampas del Yacuma',
        'fecha' => '2026-06-30',
        'categoria' => 'Relato',
        'resumen' => 'Del frío del altiplano al calor húmedo del Beni en un vuelo corto. Caimanes, delfines rosados y atardeceres sobre el río.',
        'foto' => 'C08',
        'ruta' => 'pampas-del-yacuma',
        'ejemplo' => true,
        'cuerpo' => [
            'Bolivia cambia por completo en menos de una hora de avión. Sales de La Paz con abrigo y aterrizas en Rurrenabaque con ganas de quitarte todo. De ahí, unas horas por tierra hasta el río Yacuma.',
            'Casi todo pasa desde el bote. Se navega despacio y el guía va señalando lo que uno no ve: un caimán entre las plantas, una garza, monos en las ramas. Los delfines rosados aparecen cuando quieren.',
            ['foto' => 'C21'],
            ['h2' => 'La cámara y la humedad'],
            'El problema aquí no es el frío, es el agua. Guardo el equipo en bolsas secas y lo saco solo cuando lo voy a usar. Un teleobjetivo ayuda mucho: los animales no se acercan, y está bien que sea así.',
            ['cita' => 'Al atardecer el río se queda quieto y el cielo se refleja entero. Es el momento de dejar de remar y mirar.'],
            'No es un viaje de grandes caminatas. Es de paciencia, de quedarse callado en el bote y esperar. Para mí, después de la montaña, es justo lo que hace falta.',
        ],
    ],

];
