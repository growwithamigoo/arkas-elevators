<?php
/** Lift types shown on the home page, lifts page and enquiry form. */
return [
    'home' => [
        'name' => 'Home lifts', 'img' => 'landing.webp', 'alt' => 'Slim lift door on a clean, minimal landing',
        'short' => 'Compact lifts for independent houses, duplexes and villas.',
        'text' => 'A lift that fits the house you have, or the one you are still drawing. We look at the shaft space, the number of floors and who will be using it before suggesting a cabin size.',
        'for' => 'Independent houses, duplexes, villas',
        'decide' => ['Shaft position and available space', 'Cabin finish to match the interior', 'Manual or automatic doors'],
    ],
    'passenger' => [
        'name' => 'Passenger lifts', 'img' => 'lobby.webp', 'alt' => 'Lobby with two stainless steel passenger lifts',
        'short' => 'Everyday lifts for apartments, offices and shops.',
        'text' => 'The lift people use many times a day, so it has to be easy to use and easy to service. We size it around the number of floors and how many people live or work in the building.',
        'for' => 'Apartments, offices, commercial buildings',
        'decide' => ['Number of floors and daily traffic', 'Cabin capacity', 'Door type and cabin finish'],
    ],
    'hospital' => [
        'name' => 'Hospital lifts', 'img' => 'corridor.webp', 'alt' => 'Wide corridor with stainless steel lift doors',
        'short' => 'Deeper cabins that take stretchers and wheelchairs.',
        'text' => 'Hospitals and clinics need room for a stretcher and the people beside it. The cabin depth, door width and floor levelling matter more here than the finish.',
        'for' => 'Hospitals, clinics, diagnostic centres',
        'decide' => ['Stretcher size and door width', 'Easy-to-clean cabin surfaces', 'Backup during power cuts'],
    ],
    'goods' => [
        'name' => 'Goods lifts', 'img' => 'utility.webp', 'alt' => 'Service lift door in an industrial building',
        'short' => 'Hard-wearing lifts for stock, machinery and materials.',
        'text' => 'Built around the load, not the look. Tell us the heaviest and the largest thing you need to move and we will work the platform and doors out from there.',
        'for' => 'Warehouses, showrooms, factories',
        'decide' => ['Maximum load and item size', 'Door opening and gate type', 'Flooring that takes trolleys'],
    ],
    'glass' => [
        'name' => 'Glass lifts', 'img' => 'glass.webp', 'alt' => 'Glass lift shaft rising towards a skylight',
        'short' => 'Panoramic cabins for atriums and front elevations.',
        'text' => 'When the lift is part of the architecture. Best planned early, with your architect, because the structure around it stays visible.',
        'for' => 'Hotels, malls, showrooms, villas',
        'decide' => ['Indoor or outdoor position', 'Supporting structure', 'Glass and metal finish'],
    ],
];
