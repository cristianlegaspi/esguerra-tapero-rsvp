<?php

/*
|--------------------------------------------------------------------------
| Esguerra – Tapero Wedding : lahat ng content nandito
|--------------------------------------------------------------------------
| I-edit lang ang file na ito para palitan ang pangalan, venue, entourage,
| dress code, atbp. Hindi mo na kailangang galawin ang Blade views.
*/

return [

    // Kung may first names na, ilagay sa 'first'. Kapag walang laman, surname ang ipapakita.
    'couple' => [
        'groom' => ['first' => null, 'surname' => 'Esguerra'],
        'bride' => ['first' => null, 'surname' => 'Tapero'],
    ],

    'welcome' => 'Together with our families, we joyfully invite you to celebrate the beginning of our forever.',
    'hashtag' => '#MAriatooktheRightJERICtion',

    // Oras ng kasal (Philippine time)
    'timezone' => 'Asia/Manila',
    'date'     => '2026-12-23 09:30:00',

    'ceremony' => [
        'title'   => 'Ceremony',
        'time'    => '9:30 AM',
        'venue'   => 'Archdiocesan Shrine & Parish of St James the Greater',
        'address' => 'Ibaan, Batangas',
        'map'     => 'Archdiocesan Shrine and Parish of St James the Greater, Ibaan, Batangas',
        'image'   => 'images/church.jpg',
    ],

    'reception' => [
        'title'   => 'Reception',
        'time'    => 'To follow after the ceremony',
        'venue'   => 'Tan Ville Garden Resort',
        'address' => 'Namunga, Rosario, Batangas',
        'map'     => 'Tan Ville Garden Resort, Namunga, Rosario, Batangas',
        'image'   => 'images/reception.jpg',
    ],
        // ---------- Send a Gift (QR codes) ----------
    // Burahin ang buong 'gifts' array kung ayaw mong ipakita ang section.
    'gifts' => [
    ['bank' => 'GCash', 'name' => 'Jeric Esguerra', 'number' => '09480314711', 'qr' => 'images/gcash.jpg'],
    ['bank' => 'China Bank', 'name' => 'Maria Fe Tapero', 'number' => '1573-0205-2278','qr' => 'images/china.jpeg'],
],

    'rsvp' => [
        'max_party' => 1,                       // pinakamaraming bisita kada RSVP (kasama ang sumasagot)
        'deadline'  => env('RSVP_DEADLINE'),    // hal. 2026-12-15 (optional). Kapag lampas, sarado na ang form.
    ],

    // Admin password para sa /admin (ilagay sa .env -> ADMIN_PASSWORD)
    'admin_password' => env('ADMIN_PASSWORD'),

    // 'groom_parents' => [
    //     'father' => 'Mr. Anacleto Esguerra',
    //     'mother' => 'Mrs. Marina Esguerra',
    // ],


     'grooms_parents' => [
        ['role' => 'Groom\'s Father',     'names' => ['Mr. Anacleto Esguerra']],
        ['role' => 'Groom\'s Mother', 'names' => ['Mrs. Marina Esguerra']],
    ],

      'bride_parents' => [
        ['role' => 'Bride\'s Father',     'names' => ['Mr. Victorio Tapero']],
        ['role' => 'Bride\'s Mother', 'names' => ['Mrs. Nenita Tapero']],
    ],



    'principal_sponsors' => [
        ['Mr. Eduardo Ocampo', 'Mrs. Hazel Ocampo'],
        ['Mr. Melson Manalo', 'Mrs. Mary Ann Manalo'],
        ['Mr. Raymond Ng', 'Mrs. Rosalina Ng'],
        ['Mr. Jose Paulo Lat', null],
        ['Mr. Jayson Lu', null],
        ['Mr. Renato Mindanao', 'Mrs. Filipinas Mindanao'],
        ['Mr. Avelino Fortus', 'Mrs. Felicidad Fortus'],
        ['Mr. Salvador Occiano', 'Mrs. Chona Occiano'],
        ['Mr. Samson Abarintos', 'Mrs. Aida Abarintos'],
        ['Mr. Joseph Villalobos', 'Mrs. Rhodora Villalobos'],
        ['Mr. Lyndon D. Tinamisan', 'Mrs. Manilyn A. Tinamisan'],
        ['Mr. Alfonzo Panaligan', 'Mrs. Noime Panaligan'],
        ['Mr. Edwin Pagkaliwangan', 'Mrs. Gerly Pagkaliwangan'],
        ['Mr. Marco Batingan', 'Mrs. Mildes Batingan'],
        ['Mr. Gerald De Chavez', 'Mrs. Joanne L. De Chavez'],
    ],

    'principals' => [
        ['role' => 'Best Man',     'names' => ['Christiangoerge Morial']],
        ['role' => 'Maid of Honor', 'names' => ['Christine Cabello']],
    ],

    'secondary_sponsors' => [
        ['role' => 'Candle', 'names' => ['Jay Villalobos', 'Stephanie Colegio']],
        ['role' => 'Veil',   'names' => ['Brian Ani', 'Jasmine Abe']],
        ['role' => 'Cord',   'names' => ['Sean Granaderos', 'Jade Ivory Esguerra']],
    ],

    'party' => [
        ['role' => 'Groomsmen',  'names' => ['Brian Villalobos', 'John Leinel Garcia', 'Elizard Huele']],
        ['role' => 'Bridesmaids', 'names' => ['Franzine Faltado', 'Rheyz Anne Porillo', 'Jamaica Viene De Castro']],
    ],

    'little_ones' => [
        ['role' => 'Ring Bearer',  'names' => ['Yuri Tapero']],
        ['role' => 'Bible Bearer', 'names' => ['Jean Claude Tapero']],
        ['role' => 'Coin Bearer',  'names' => ['Lance Liam Esguerra']],
        ['role' => 'Flower Girl',  'names' => ['Bella Victoria Tapero']],
        ['role' => 'Little Bride', 'names' => ['Yunahlesca Tapero']],
    ],

    'dress_code' => [
        'principal' => [
            ['who' => 'Ninang', 'attire' => 'Champagne or beige gown'],
            ['who' => 'Ninong', 'attire' => 'Long sleeve barong with black pants'],
        ],
        'guest' => [
            'style'  => 'Semi-formal',
            'colors' => [
                ['name' => 'Powder Blue', 'hex' => '#A9C5E0'],
                ['name' => 'Dusty Blue',  'hex' => '#8794B1'],
                ['name' => 'Navy Blue',   'hex' => '#1E3560'],
            ],
        ],
    ],
];
