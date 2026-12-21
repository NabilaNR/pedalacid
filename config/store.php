<?php

/*
|--------------------------------------------------------------------------
| PEDALACID store catalogue data
|--------------------------------------------------------------------------
| Fixed reference data (colours, categories, collections, conditions,
| specs). Products, orders, journal, rides, help pages and store settings
| live in the database and are managed in the admin CMS at /admin.
*/

return [

    'colors' => [
        'black' => ['n' => 'Black', 'h' => '#141414'],
        'charcoal' => ['n' => 'Charcoal', 'h' => '#3b3b3a'],
        'offwhite' => ['n' => 'Off-white', 'h' => '#efede5'],
        'white' => ['n' => 'White', 'h' => '#fbfbf8'],
        'lime' => ['n' => 'Lime', 'h' => '#c8ff2e'],
        'slate' => ['n' => 'Slate', 'h' => '#56677a'],
        'sand' => ['n' => 'Sand', 'h' => '#cdbf9f'],
        'olive' => ['n' => 'Olive', 'h' => '#5e6344'],
    ],

    'categories' => ['Cycling Jersey', 'Bib Shorts', 'Cycling Jackets', 'Base Layers', 'Cycling Accessories', 'Casual Cycling Apparel'],

    // URL slug => [category name, short label]
    'category_slugs' => [
        'jerseys' => ['Cycling Jersey', 'Jerseys'],
        'bibs' => ['Bib Shorts', 'Bibs'],
        'jackets' => ['Cycling Jackets', 'Jackets'],
        'base' => ['Base Layers', 'Base layers'],
        'gear' => ['Cycling Accessories', 'Gear'],
        'casual' => ['Casual Cycling Apparel', 'Casual'],
    ],

    'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],

    // Every size a product can be offered in (apparel, socks, one-size items).
    'all_sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'S/M', 'L/XL', 'One size'],

    'genders' => ['men' => 'Men', 'women' => 'Women', 'unisex' => 'Unisex'],

    // Product type => label. The type picks the illustration, specs and ratings.
    'types' => ['jersey' => 'Jersey', 'bib' => 'Bib shorts / tights', 'jacket' => 'Jacket', 'gilet' => 'Gilet', 'base' => 'Base layer (short)', 'baselong' => 'Base layer (long sleeve)', 'tee' => 'T-shirt', 'crew' => 'Crewneck / long sleeve', 'cap' => 'Cap', 'socks' => 'Socks', 'bottle' => 'Bottle', 'musette' => 'Musette'],

    'collections' => [
        'core' => ['n' => 'Core Kit', 'd' => 'The everyday race-fit essentials. Clean lines, fast fabrics, zero noise.', 's' => 'core', 'w' => ['Speed', 'Everyday']],
        'altitude' => ['n' => 'Altitude', 'd' => 'Featherweight kit for long climbs and thin air. Built to breathe.', 's' => 'alps', 'w' => ['Climb', 'Breathe']],
        'nocturne' => ['n' => 'Nocturne', 'd' => 'Reflective details and weatherproof layers for after-dark city laps.', 's' => 'city', 'w' => ['Visibility', 'Weather']],
        'offduty' => ['n' => 'Off Duty', 'd' => 'Heavyweight cotton and café-ready pieces for the hours off the bike.', 's' => 'coffee', 'w' => ['Ease', 'Belonging']],
    ],

    'conditions' => [
        'heat' => ['n' => 'Heat', 's' => 'Breathability', 'd' => 'Featherweight knits and open mesh for 34 °C mornings.', 'bg' => '#c8ff2e', 'fg' => '#0f0f0f', 'ids' => ['j-alt', 'l-mesh', 'j-core', 'j-core-w', 'j-crit', 'l-sl', 'a-cap', 'a-socks', 'a-bottle']],
        'rain' => ['n' => 'Rain', 's' => 'Waterproof', 'd' => 'Seam-taped shells and thermal layers for the monsoon season.', 'bg' => '#56677a', 'fg' => '#fff', 'ids' => ['k-shell', 'b-therm', 'k-gilet', 'b-core', 'b-core-w']],
        'wind' => ['n' => 'Wind', 's' => 'Descents', 'd' => 'Windproof fronts and merino for high passes and long descents.', 'bg' => '#cdbf9f', 'fg' => '#0f0f0f', 'ids' => ['k-wind', 'k-gilet', 'l-merino', 'b-alt', 'j-alt']],
        'night' => ['n' => 'Night', 's' => 'Visibility', 'd' => 'Reflective yarns and lights-ready pieces for after-dark laps.', 'bg' => '#141414', 'fg' => '#fff', 'ids' => ['j-noc', 'k-shell', 'b-therm', 'a-socks-n']],
    ],

    // Performance ratings by product type, with per-product overrides.
    'ratings' => [
        'jersey' => [['Aero', 4], ['Breathability', 4], ['Compression', 3], ['Warmth', 1]],
        'bib' => [['Support', 5], ['Compression', 5], ['Breathability', 3], ['Warmth', 2]],
        'jacket' => [['Weather', 5], ['Wind', 5], ['Breathability', 3], ['Packability', 4]],
        'gilet' => [['Wind', 4], ['Breathability', 4], ['Packability', 5], ['Warmth', 2]],
        'base' => [['Breathability', 5], ['Wicking', 5], ['Warmth', 1], ['Weight', 5]],
        'baselong' => [['Warmth', 4], ['Wicking', 4], ['Odour control', 5], ['Breathability', 3]],
    ],
    'rating_overrides' => [
        'j-alt' => [['Aero', 2], ['Breathability', 5], ['Compression', 2], ['Warmth', 1]],
        'j-noc' => [['Aero', 4], ['Visibility', 5], ['Breathability', 3], ['Warmth', 2]],
        'b-therm' => [['Support', 5], ['Compression', 4], ['Breathability', 2], ['Warmth', 5]],
        'k-wind' => [['Weather', 3], ['Wind', 5], ['Breathability', 4], ['Packability', 5]],
    ],

    'looks' => [
        ['t' => 'Dawn climb', 's' => 'alps', 'ids' => ['j-alt', 'b-alt']],
        ['t' => 'Night laps', 's' => 'city', 'ids' => ['j-noc', 'k-shell']],
        ['t' => 'Café stop', 's' => 'coffee', 'ids' => ['c-crew', 'a-musette']],
        ['t' => 'Race day', 's' => 'core', 'ids' => ['j-crit', 'b-core-w']],
    ],

    'specs' => [
        'jersey' => [['Fit', 'Race fit, close to the body'], ['Zip', 'Full-length YKK® camlock zip'], ['Pockets', '3 rear + 1 zipped valuables'], ['Weight', '118 g (size M)'], ['Care', 'Machine wash 30 °C, no tumble dry']],
        'bib' => [['Fit', 'Compression fit'], ['Chamois', 'Multi-density, 4D shaped'], ['Grippers', '6 cm laser-cut silicone band'], ['Straps', 'Breathable mesh, flat-bonded'], ['Care', 'Machine wash 30 °C inside out']],
        'jacket' => [['Fit', 'Regular fit, longer arms'], ['Protection', 'Wind and water resistant'], ['Packs into', 'Own chest pocket'], ['Visibility', 'Reflective rear panel'], ['Care', 'Machine wash 30 °C, re-proof yearly']],
        'gilet' => [['Fit', 'Regular fit'], ['Front', 'Windproof, DWR'], ['Back', 'Full mesh'], ['Packs into', 'Rear pocket'], ['Care', 'Machine wash 30 °C']],
        'base' => [['Fit', 'Second skin'], ['Seams', 'Flat-locked'], ['Weight', '62 g (size M)'], ['Care', 'Machine wash 40 °C']],
        'baselong' => [['Fit', 'Second skin'], ['Seams', 'Flat-locked'], ['Weight', '140 g (size M)'], ['Care', 'Wool cycle 30 °C, dry flat']],
        'cap' => [['Panels', '4 panel'], ['Peak', 'Short, flippable'], ['Fits', 'Under any helmet'], ['Care', 'Hand wash']],
        'socks' => [['Cuff height', '15 cm'], ['Support', 'Ribbed arch band'], ['Care', 'Machine wash 30 °C']],
        'bottle' => [['Capacity', '650 ml'], ['Valve', 'High-flow, lockable'], ['Care', 'Hand wash, top rack safe']],
        'musette' => [['Size', '32 × 36 cm'], ['Strap', 'Long cross-body'], ['Care', 'Machine wash cold']],
        'tee' => [['Fit', 'Boxy, dropped shoulder'], ['Weight', '240 g/m²'], ['Care', 'Machine wash 30 °C']],
        'crew' => [['Fit', 'Relaxed'], ['Weight', '400 g/m²'], ['Care', 'Machine wash 30 °C']],
    ],

    'provinces' => ['DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur', 'Banten', 'Bali', 'Sumatera Utara', 'Sulawesi Selatan', 'Kalimantan Timur'],

    'payments' => [
        'Bank transfer' => 'BCA, Mandiri, BNI, BRI',
        'E-wallet' => 'GoPay, OVO, DANA, ShopeePay',
        'QRIS' => 'Scan with any banking app',
    ],
];
