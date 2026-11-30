<?php

return [
    'name'             => env('HOTEL_NAME', 'Hotel Manager Resort'),
    'manager_whatsapp' => env('HOTEL_WHATSAPP', '2250707584396'),
    'wave_base_url'    => 'https://wave.com',
    'orange_number'    => '07 07 58 43 96',
    'mtn_number'       => '05 84 36 58 58',
    'moov_number'      => '01 05 69 69 69',

    // Localisation & Coordonnées configurables via .env
    'city'             => env('HOTEL_CITY', 'Abidjan'),
    'country'          => env('HOTEL_COUNTRY', "Côte d'Ivoire"),
    'address'          => env('HOTEL_ADDRESS', 'Quartier Centre'),
    'phone'            => env('HOTEL_PHONE', '+225 07 07 58 43 96'),
    'email'            => env('HOTEL_EMAIL', 'reservation@hotelmanager.ci'),
    'lat'              => env('HOTEL_LAT', '5.3250'),
    'lng'              => env('HOTEL_LNG', '-4.0200'),
    'access_note'      => env('HOTEL_ACCESS_NOTE', 'Accès facile par les axes principaux • Navette disponible sur demande'),
];
