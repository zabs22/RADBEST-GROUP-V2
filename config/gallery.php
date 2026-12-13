<?php

/*
|--------------------------------------------------------------------------
| Gallery page photos (in display order)
|--------------------------------------------------------------------------
| file    : name inside public/assets/img/ - the thumbnail is served from
|           assets/img/t/{file}, the lightbox loads assets/img/{file}
| cat     : filter category (coffee | trading | manufacturing)
| label   : badge shown on the tile
| caption : caption + alt text
| w, h    : thumbnail dimensions (masonry.js derives row spans from them)
*/

return [

    'categories' => [
        'coffee' => 'Coffee',
        'trading' => 'Trading & furniture',
        'manufacturing' => 'Manufacturing',
    ],

    // Cover photos of each category's "chapter" card (front to back)
    'covers' => [
        'coffee' => ['coffee-women-beds.jpg', 'coffee-aerial.jpg', 'coffee-cherries-hands.jpg'],
        'trading' => ['trade-executive-suite.jpg', 'trade-ring-chandelier.jpg', 'trade-lounge-leather.jpg'],
        'manufacturing' => ['mfg-weaving-operators.jpg', 'mfg-thread.jpg', 'mfg-ribbons-3.jpg'],
    ],

    'photos' => [
        ['file' => 'coffee-aerial.jpg', 'cat' => 'coffee', 'label' => 'Origin', 'caption' => 'Raised drying beds from above', 'w' => 800, 'h' => 450],
        ['file' => 'coffee-cherries-field.jpg', 'cat' => 'coffee', 'label' => 'Harvest', 'caption' => 'Ripe cherries on the drying bed', 'w' => 800, 'h' => 450],
        ['file' => 'coffee-cherries-hands.jpg', 'cat' => 'coffee', 'label' => 'Harvest', 'caption' => 'Freshly picked cherries', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-women-beds.jpg', 'cat' => 'coffee', 'label' => 'Process', 'caption' => 'Hand-sorting natural coffee', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-beds-wide.jpg', 'cat' => 'coffee', 'label' => 'Origin', 'caption' => 'Drying beds at the washing station', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-green-hands.jpg', 'cat' => 'coffee', 'label' => 'Process', 'caption' => 'Washed green beans', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-washed-beans.jpg', 'cat' => 'coffee', 'label' => 'Process', 'caption' => 'Washed parchment drying', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-washing-channel.jpg', 'cat' => 'coffee', 'label' => 'Process', 'caption' => 'Washing channel at the station', 'w' => 416, 'h' => 800],
        ['file' => 'coffee-cherries-close.jpg', 'cat' => 'coffee', 'label' => 'Harvest', 'caption' => 'Selecting ripe cherries', 'w' => 600, 'h' => 800],
        ['file' => 'coffee-smelling.jpg', 'cat' => 'coffee', 'label' => 'Quality', 'caption' => 'Checking aroma at the beds', 'w' => 800, 'h' => 576],
        ['file' => 'coffee-tasting.jpg', 'cat' => 'coffee', 'label' => 'Quality', 'caption' => 'Quality checks at origin', 'w' => 800, 'h' => 351],
        ['file' => 'coffee-team-workers.jpg', 'cat' => 'coffee', 'label' => 'Origin', 'caption' => 'The team and workers at the beds', 'w' => 800, 'h' => 450],
        ['file' => 'trade-executive-suite.jpg', 'cat' => 'trading', 'label' => 'Executive', 'caption' => 'Executive office suite in showroom', 'w' => 800, 'h' => 452],
        ['file' => 'trade-executive-curved.jpg', 'cat' => 'trading', 'label' => 'Executive', 'caption' => 'Contemporary curved executive desk', 'w' => 800, 'h' => 450],
        ['file' => 'trade-executive-modern.jpg', 'cat' => 'trading', 'label' => 'Executive', 'caption' => 'Luxury executive office workstation', 'w' => 800, 'h' => 450],
        ['file' => 'trade-lounge-leather.jpg', 'cat' => 'trading', 'label' => 'Lounge', 'caption' => 'Executive leather lounge suite', 'w' => 800, 'h' => 450],
        ['file' => 'trade-lounge-swivel.jpg', 'cat' => 'trading', 'label' => 'Seating', 'caption' => 'Tan ergonomic leather swivel armchairs', 'w' => 800, 'h' => 450],
        ['file' => 'trade-workstation-minimal.jpg', 'cat' => 'trading', 'label' => 'Workstation', 'caption' => 'Modern executive workstation', 'w' => 800, 'h' => 450],
        ['file' => 'trade-ring-chandelier.jpg', 'cat' => 'trading', 'label' => 'Lighting', 'caption' => 'FSL architectural circular LED chandelier', 'w' => 800, 'h' => 798],
        ['file' => 'trade-carpet-tiles.jpg', 'cat' => 'trading', 'label' => 'Flooring', 'caption' => 'Commercial modular carpet tile collection', 'w' => 647, 'h' => 800],
        ['file' => 'trade-exec-1.jpg', 'cat' => 'trading', 'label' => 'Executive', 'caption' => 'Executive office suite', 'w' => 800, 'h' => 449],
        ['file' => 'trade-meeting-2.jpg', 'cat' => 'trading', 'label' => 'Meeting', 'caption' => 'Boardroom table and chairs', 'w' => 800, 'h' => 454],
        ['file' => 'trade-lounge.jpg', 'cat' => 'trading', 'label' => 'Lounge', 'caption' => 'Leather lounge seating', 'w' => 800, 'h' => 450],
        ['file' => 'trade-desk-corner.jpg', 'cat' => 'trading', 'label' => 'Executive', 'caption' => 'Executive desk detail', 'w' => 450, 'h' => 800],
        ['file' => 'trade-glass.jpg', 'cat' => 'trading', 'label' => 'Interiors', 'caption' => 'Glass partitions and timber panelling', 'w' => 684, 'h' => 521],
        ['file' => 'trade-lighting.jpg', 'cat' => 'trading', 'label' => 'Interiors', 'caption' => 'FSL LED ceiling lighting', 'w' => 684, 'h' => 526],
        ['file' => 'trade-meeting-1.jpg', 'cat' => 'trading', 'label' => 'Meeting', 'caption' => 'Meeting table in the showroom', 'w' => 800, 'h' => 450],
        ['file' => 'trade-armchairs.jpg', 'cat' => 'trading', 'label' => 'Lounge', 'caption' => 'Reception armchairs', 'w' => 800, 'h' => 450],
        ['file' => 'trade-cladding.jpg', 'cat' => 'trading', 'label' => 'Interiors', 'caption' => 'Exterior façade cladding', 'w' => 800, 'h' => 618],
        ['file' => 'trade-meeting-chairs.jpg', 'cat' => 'trading', 'label' => 'Seating', 'caption' => 'Ergonomic meeting chairs', 'w' => 800, 'h' => 460],
        ['file' => 'trade-blinds.jpg', 'cat' => 'trading', 'label' => 'Interiors', 'caption' => 'Window blind systems', 'w' => 800, 'h' => 443],
        ['file' => 'trade-sealant.jpg', 'cat' => 'trading', 'label' => 'Interiors', 'caption' => 'Wacker silicone sealant', 'w' => 800, 'h' => 620],
        ['file' => 'trade-blinds-cafe.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Screen roller blinds in a café', 'w' => 800, 'h' => 566],
        ['file' => 'trade-blinds-kitchen.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Light-filtering roller blinds in an open-plan kitchen', 'w' => 800, 'h' => 495],
        ['file' => 'trade-blinds-patio.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Patterned roller blinds on patio doors', 'w' => 800, 'h' => 533],
        ['file' => 'trade-blinds-zebra.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Day-and-night zebra blinds', 'w' => 800, 'h' => 1057],
        ['file' => 'trade-blinds-boardroom.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Executive boardroom with wall-to-wall window treatment', 'w' => 800, 'h' => 531],
        ['file' => 'trade-blinds-dining.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Roller blinds in a dining hall', 'w' => 800, 'h' => 600],
        ['file' => 'trade-blinds-office.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Sheer roller blinds in an executive office', 'w' => 800, 'h' => 600],
        ['file' => 'trade-blinds-meeting.jpg', 'cat' => 'trading', 'label' => 'Blinds', 'caption' => 'Meeting room with sunscreen blinds', 'w' => 800, 'h' => 439],
        ['file' => 'trade-carpet-office.jpg', 'cat' => 'trading', 'label' => 'Flooring', 'caption' => 'Striped commercial carpet in an open-plan office', 'w' => 800, 'h' => 409],
        ['file' => 'trade-carpet-lobby.jpg', 'cat' => 'trading', 'label' => 'Flooring', 'caption' => 'Charcoal carpet tiles in an office lounge', 'w' => 631, 'h' => 766],
        ['file' => 'trade-carpet-grey.jpg', 'cat' => 'trading', 'label' => 'Flooring', 'caption' => 'Grey patterned carpet tiles in a workspace', 'w' => 496, 'h' => 643],
        ['file' => 'trade-carpet-sand.jpg', 'cat' => 'trading', 'label' => 'Flooring', 'caption' => 'Sand-coloured carpet tiles at reception', 'w' => 636, 'h' => 680],
        ['file' => 'mfg-facility-overview.jpg', 'cat' => 'manufacturing', 'label' => 'Factory', 'caption' => '30,000 m² integrated production plant', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-spinning-hall.jpg', 'cat' => 'manufacturing', 'label' => 'Spinning', 'caption' => 'Automated yarn spinning hall at Lege-Tafo', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-yarn-spindles.jpg', 'cat' => 'manufacturing', 'label' => 'Spinning', 'caption' => 'Precision yarn spindles in operation', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-weaving-operators.jpg', 'cat' => 'manufacturing', 'label' => 'Weaving', 'caption' => 'Technicians at the automated weaving line', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-weaving-department.jpg', 'cat' => 'manufacturing', 'label' => 'Weaving', 'caption' => 'Weaving department loom rows', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-tape-inspection.jpg', 'cat' => 'manufacturing', 'label' => 'Quality', 'caption' => 'Inspecting jacquard woven tape on the loom', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-finished-tapes.jpg', 'cat' => 'manufacturing', 'label' => 'Tapes', 'caption' => 'Packaged finished jacquard and elastic tapes', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-garment-floor.jpg', 'cat' => 'manufacturing', 'label' => 'Garments', 'caption' => 'JUKI industrial sewing machine line', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-yarn-creel.jpg', 'cat' => 'manufacturing', 'label' => 'Yarn', 'caption' => 'High-capacity yarn creel racks', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-thread.jpg', 'cat' => 'manufacturing', 'label' => 'Thread', 'caption' => 'Dyed thread in every colour', 'w' => 800, 'h' => 533],
        ['file' => 'mfg-ribbons-3.jpg', 'cat' => 'manufacturing', 'label' => 'Tapes', 'caption' => 'Jacquard woven elastic', 'w' => 533, 'h' => 800],
        ['file' => 'mfg-spinning.jpg', 'cat' => 'manufacturing', 'label' => 'Factory', 'caption' => 'Spinning line', 'w' => 533, 'h' => 800],
        ['file' => 'mfg-ribbons-1.jpg', 'cat' => 'manufacturing', 'label' => 'Tapes', 'caption' => 'Patterned woven tapes', 'w' => 533, 'h' => 800],
        ['file' => 'mfg-yarn-cones.jpg', 'cat' => 'manufacturing', 'label' => 'Yarn', 'caption' => 'Yarn cones on the creel', 'w' => 650, 'h' => 800],
        ['file' => 'mfg-lace.jpg', 'cat' => 'manufacturing', 'label' => 'Trims', 'caption' => 'Lace and trims', 'w' => 533, 'h' => 800],
        ['file' => 'coffee-team-sorting.jpg', 'cat' => 'coffee', 'label' => 'Team', 'caption' => 'RAD Best team sorting cherries', 'w' => 800, 'h' => 600],
        ['file' => 'coffee-team-bed.jpg', 'cat' => 'coffee', 'label' => 'Team', 'caption' => 'Turning cherries on the bed', 'w' => 600, 'h' => 800],
    ],

];
