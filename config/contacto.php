<?php

// Datos de contacto y captura de leads.
// whatsapp: número completo sin + ni espacios. Va fijo aquí, no en .env.

return [
    'whatsapp' => '59174850344',

    // Se muestra en la sección de contacto y en los datos estructurados de la portada
    'email' => 'marco.alvarez86@icloud.com',

    // Parámetros de campaña que se guardan con cada solicitud (primer contacto de la sesión)
    'utm' => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'],
];
