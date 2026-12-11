<?php

/*
|--------------------------------------------------------------------------
| Coffee page — origins (resources/views/pages/coffee.blade.php → #origins)
|--------------------------------------------------------------------------
| id          : panel id; also the deep link, e.g. /coffee#guji
| altitude    : [min, max] in metres — drawn on the selector's altitude bar
|               (scale set by 'altitude_scale'); null hides the bar
| hint        : short cup hint shown on the selector card
| facts       : key-facts strip under the banner (label => value)
| story       : paragraphs; a paragraph given as [title, text] gets a bold lead-in
| communities : growing communities we source from
| notes       : flavour-note chips on the cup-profile card
| cup         : cup-profile sentence
| processes   : processing methods (experimental collection only)
| lots        : featured lots; 'spec' rows marked 'full' => true span both columns
*/

return [

    'altitude_scale' => [1600, 2500],

    'origins' => [

        [
            'id' => 'yirgacheffe',
            'tab' => 'Yirgacheffe',
            'title' => 'Yirgacheffe',
            'tagline' => 'Floral complexity, bright acidity and a refined cup.',
            'hint' => 'Floral · citrus',
            'altitude' => [1900, 2200],
            'image' => ['file' => 'coffee-team-sorting.jpg', 'w' => 800, 'h' => 600, 'alt' => 'RAD Best team sorting ripe red coffee cherries in Yirgacheffe'],
            'facts' => [
                'Zone' => 'Gedeo Zone',
                'Altitude' => '1,900–2,200 m',
                'Rainfall' => '≈1,500–2,000 mm / yr',
                'Variety' => 'Ethiopian Heirloom',
                'Process' => 'Washed',
            ],
            'story' => [
                "Internationally recognized as one of Ethiopia's premier specialty coffee regions, Yirgacheffe produces coffees celebrated for their floral complexity, bright acidity and refined cup profile. Our selections include coffees from the Gedeb area, including Halo Hartume, Worka Sakaro and Banko Gotiti, sourced from high-altitude farms where favorable growing conditions contribute to exceptional quality.",
                'These coffees are well suited to specialty roasters seeking elegant floral aromatics, citrus characteristics and clean, balanced finishes.',
                ['The Gedeb community.', 'In the verdant highlands of Yirgacheffe sits Gedeb village: small, close-knit, and entirely devoted to its coffee trees. Families rise with the sun, and children learn the same cultivation techniques their grandparents mastered. Coffee is not an industry to them; it is an identity.'],
            ],
            'communities' => ['Halo Hartume', 'Worka Sakaro', 'Banko Gotiti'],
            'notes' => ['Bergamot', 'Jasmine', 'Citrus', 'Honey', 'Stone fruit', 'Tea-like body'],
            'cup' => 'Bright acidity, floral aroma, notes of bergamot, jasmine and citrus, with a silky body and a lingering finish.',
            'lots' => [
                [
                    'tagline' => 'Floral Ethiopian delight',
                    'name' => 'Yirgacheffe Gedeb Halo Hartume',
                    'text' => 'Farmers handpick ripe cherries, which then undergo meticulous washing, enhancing their brightness and complexity.',
                    'spec' => [
                        ['Origin', 'Yirgacheffe, Ethiopia'],
                        ['Variety', 'Heirloom'],
                        ['Altitude', '1,900–2,200 m above sea level'],
                        ['Rainfall', '≈1,500–2,000 mm annually'],
                        ['Cupping profile', 'Bright acidity, floral aroma, notes of bergamot, jasmine and citrus, with a silky body and a lingering finish.', 'full' => true],
                    ],
                ],
                [
                    'tagline' => 'A bright and complex coffee',
                    'name' => 'Yirgacheffe Gedeb Worka Sakaro',
                    'text' => 'Comes from smallholder farmers in Gedeb Woreda of the Gedeo Zone, where coffee farming is a vital part of livelihoods and techniques pass from generation to generation.',
                    'spec' => [
                        ['Origin', 'Yirgacheffe, Gedeb Worka Sakaro'],
                        ['Variety', 'Ethiopian Heirloom'],
                        ['Altitude', '≈1,900–2,200 m above sea level'],
                        ['Process', 'Washed'],
                        ['Roast level', 'Light to medium'],
                        ['Brewing', 'Pour-over, Chemex, AeroPress or espresso'],
                        ['Flavor profile', 'Complex and vibrant: floral notes of jasmine and bergamot, bright citrus acidity, sweetness reminiscent of honey or ripe stone fruits, a delicate tea-like body and a clean, refreshing finish.', 'full' => true],
                    ],
                ],
                [
                    'tagline' => 'A floral Ethiopian delight',
                    'name' => 'Yirgacheffe Gedeb Banko Gotiti Washed',
                    'text' => "Farmers of Gedeb Banko Gotiti pour their hearts into cultivating some of the world's most coveted coffee beans. High altitude and abundant rainfall create an optimal environment, with distinctive floral, citrus and tea-like characteristics.",
                    'spec' => [
                        ['Origin', 'Yirgacheffe, Banko Gotiti Kebele, Gedeb Woreda, Gedeo Zone', 'full' => true],
                        ['Variety', 'Ethiopian Heirloom'],
                        ['Altitude', '≈1,900–2,200 m above sea level'],
                        ['Process', 'Washed'],
                    ],
                ],
            ],
        ],

        [
            'id' => 'guji',
            'tab' => 'Guji',
            'title' => 'Guji',
            'tagline' => 'Vibrant & distinctive — expressive fruit and floral complexity.',
            'hint' => 'Berry · stone fruit',
            'altitude' => [2100, 2400],
            'image' => ['file' => 'coffee-cherries-hands.jpg', 'w' => 600, 'h' => 800, 'alt' => 'Hands holding ripe coffee cherries'],
            'facts' => [
                'Region' => 'Oromia',
                'Altitude' => '2,100–2,400 m',
                'Rainfall' => '≈1,400–1,900 mm / yr',
                'Variety' => 'Indigenous Heirloom',
                'Process' => 'Washed or natural',
            ],
            'story' => [
                "Located in Ethiopia's Oromia Region, Guji has earned global recognition for producing expressive coffees with vibrant fruit characteristics and floral complexity. We source from respected growing communities including Layo, Buku Abel, Buku Sayisa and Siko, where high elevations and fertile volcanic soils create ideal conditions for specialty coffee production.",
                'Guji coffees are distinguished by bright acidity, berry and stone-fruit notes, floral aromatics and a lingering sweetness that appeals to specialty coffee markets.',
            ],
            'communities' => ['Layo', 'Buku Abel', 'Buku Sayisa', 'Siko'],
            'notes' => ['Blueberry', 'Stone fruit', 'Floral', 'Wine-like acidity', 'Long sweet finish'],
            'cup' => 'Bright, wine-like acidity with notes of blueberry, stone fruits and florals, a full body and a long, sweet finish.',
            'lots' => [
                [
                    'tagline' => 'Featured lot',
                    'name' => 'Guji Layo Coffee',
                    'text' => null,
                    'spec' => [
                        ['Origin', 'Guji Zone, Layo, Ethiopia'],
                        ['Variety', 'Indigenous Ethiopian Heirloom'],
                        ['Altitude', '2,100–2,400 m above sea level'],
                        ['Process', 'Washed or natural'],
                        ['Annual rainfall', '≈1,400–1,900 mm'],
                        ['Roast recommendation', 'Light to medium'],
                        ['Cup profile', 'Bright, wine-like acidity with notes of blueberry, stone fruits and florals, a full body and a long, sweet finish.', 'full' => true],
                    ],
                ],
            ],
        ],

        [
            'id' => 'sidama',
            'tab' => 'Sidama',
            'title' => 'Sidama',
            'tagline' => 'A legacy of balanced excellence — clean, sweet and clear.',
            'hint' => 'Citrus · balanced',
            'altitude' => [1700, 2200],
            'image' => ['file' => 'coffee-beds-wide.jpg', 'w' => 600, 'h' => 800, 'alt' => 'Coffee drying on raised beds in Sidama'],
            'facts' => [
                'Region' => 'Sidama Region',
                'Altitude' => '1,700–2,200 m',
                'Rainfall' => '≈1,300–1,800 mm / yr',
                'Variety' => 'Indigenous Heirloom',
                'Process' => 'Washed or natural',
            ],
            'story' => [
                "Sidama is one of Ethiopia's most established coffee-producing regions, known for consistently delivering clean, balanced coffees with exceptional sweetness and clarity. Our selections include lots from Bombe, Shantawene, Arbegona and Bura, each reflecting the region's renowned quality while offering unique characteristics of its own.",
                'Sidama coffees typically present bright citrus acidity, delicate floral notes, balanced sweetness and a clean finish, making them suitable for a wide range of specialty roasting profiles.',
            ],
            'communities' => ['Bombe', 'Shantawene', 'Arbegona', 'Bura'],
            'notes' => ['Citrus', 'Berries', 'Floral', 'Balanced sweetness', 'Clean finish'],
            'cup' => 'Bright citrus acidity with notes of berries and florals, a medium to full body and a clean, sweet finish.',
            'lots' => [
                [
                    'tagline' => 'Featured origin',
                    'name' => 'Sidama Coffee',
                    'text' => null,
                    'spec' => [
                        ['Origin', 'Sidama Region, Ethiopia'],
                        ['Variety', 'Indigenous Ethiopian Heirloom'],
                        ['Altitude', '1,700–2,200 m above sea level'],
                        ['Process', 'Washed or natural'],
                        ['Annual rainfall', '≈1,300–1,800 mm'],
                        ['Roast recommendation', 'Light to medium'],
                        ['Cup profile', 'Bright citrus acidity with notes of berries and florals, a medium to full body and a clean, sweet finish.', 'full' => true],
                    ],
                ],
            ],
        ],

        [
            'id' => 'experimental',
            'tab' => 'Specialty & experimental',
            'title' => 'Specialty & Experimental',
            'tagline' => 'Innovation in Ethiopian coffee processing.',
            'hint' => '7 processing methods',
            'altitude' => null,
            'image' => ['file' => 'coffee-washing-channel.jpg', 'w' => 416, 'h' => 800, 'alt' => 'Washed coffee moving through a washing channel at the station'],
            'facts' => [
                'Traditional' => 'Washed · Natural',
                'Specialty' => 'Anaerobic · Red Honey',
                'Limited lots' => 'RUE · Dark Room · Mosto',
            ],
            'story' => [
                'In addition to traditional washed and natural coffees, RAD Best offers specialty and experimental processing methods that respond to the evolving preferences of the global specialty coffee industry.',
                "Our portfolio includes coffees processed using Anaerobic and Red Honey methods, as well as limited experimental lots featuring RUE, Dark Room and Mosto processing techniques. These coffees give specialty roasters distinctive flavor profiles while showcasing the innovation emerging within Ethiopia's coffee sector.",
            ],
            'communities' => [],
            'notes' => [],
            'cup' => null,
            'processes' => [
                ['Washed', 'Traditional'],
                ['Natural', 'Traditional'],
                ['Anaerobic', 'Specialty'],
                ['Red Honey', 'Specialty'],
                ['RUE', 'Experimental'],
                ['Dark Room', 'Experimental'],
                ['Mosto', 'Experimental'],
            ],
            'lots' => [],
        ],
    ],
];
