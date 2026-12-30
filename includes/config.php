<?php
/**
 * Business details used across the whole site. Edit here, nowhere else.
 */
return [
    'name'         => 'Arkas Elevators',
    'phone'        => '+91 91116 81999',
    'phone_link'   => '+919111681999',
    // Digits only, with country code. Set to '' to hide every WhatsApp button.
    'whatsapp'     => '919111681999',
    // Shown on the site and used to receive enquiries. Leave '' to hide it.
    // Enquiries are always saved in storage/enquiries.php as well.
    'email'        => '',
    'address'      => ['Sri Nagar Colony, Indusland Bank Road', 'Poranki, Vijayawada', 'Andhra Pradesh 521137'],
    'hours'        => 'Monday to Saturday, 9:00 am to 6:00 pm',
    'hours_closed' => 'Closed on Sunday',
    'lat'          => 16.475246,
    'lng'          => 80.7030988,
    'map_url'      => 'https://www.google.com/maps/search/?api=1&query=ARKAS+ELEVATORS+Poranki+Vijayawada',
    'map_embed'    => 'https://www.google.com/maps?q=ARKAS+ELEVATORS,+Poranki,+Andhra+Pradesh+521137&z=16&output=embed',
    'rating'       => '5.0',
    'rating_count' => 3,
    'reviews'      => [
        ['text' => 'Best service and friendly management', 'name' => 'Pardha Saradhi Reddy'],
        ['text' => 'Good in servicing. Friendly staff', 'name' => 'Pvbabu Naidu'],
        ['text' => 'Best service', 'name' => 'Sree Gowri'],
    ],
];
