<?php

// Datos de contacto y captura de leads.
// WHATSAPP_NUMBER: número completo sin + ni espacios (ej. 59170000000).

return [
    'whatsapp' => env('WHATSAPP_NUMBER', '59160544442'),

    // Parámetros de campaña que se guardan con cada solicitud (primer contacto de la sesión)
    'utm' => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'],
];
