<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $as = config('store.sizes');

        // [slug, name, category, gender, collection, price, colours, sizes, new, best seller, type, description, material]
        $rows = [
            ['j-core', 'Core Aero Jersey', 'Cycling Jersey', 'men', 'core', 1450000, ['black', 'offwhite', 'lime'], $as, 1, 1, 'jersey', 'A race-cut jersey with a dimpled aero front panel and featherlight mesh back. Laser-cut sleeves sit flat on the arm, while three rear pockets and a zipped valuables pocket carry everything for a full day out.', '78% recycled polyamide, 22% elastane. Aero knit front, open-mesh back panel.'],
            ['j-core-w', 'Core Aero Jersey Women', 'Cycling Jersey', 'women', 'core', 1450000, ['black', 'slate', 'offwhite'], $as, 0, 1, 'jersey', 'Our race cut, patterned for women: a shorter torso, softer collar and tapered waist that sits close without pinching. The same aero front and ventilated back as the original.', '78% recycled polyamide, 22% elastane. Aero knit front, open-mesh back panel.'],
            ['j-alt', 'Altitude Lightweight Jersey', 'Cycling Jersey', 'unisex', 'altitude', 1650000, ['offwhite', 'sand', 'charcoal'], $as, 1, 0, 'jersey', 'At 98 grams, the lightest jersey we make. A semi-sheer waffle knit dumps heat on long climbs and dries almost as fast as you can sweat into it.', '100% recycled polyester waffle knit, 85 g/m². UPF 30.'],
            ['j-noc', 'Nocturne Reflective Jersey', 'Cycling Jersey', 'men', 'nocturne', 1750000, ['black', 'charcoal'], $as, 0, 1, 'jersey', 'A dark jersey that lights up under headlights. Reflective yarn is woven through the chest band and pockets, invisible by day, bright at night.', '82% polyamide, 18% elastane with woven retro-reflective yarn.'],
            ['j-crit', 'Crit Stripe Jersey', 'Cycling Jersey', 'women', 'core', 1550000, ['lime', 'black'], $as, 1, 0, 'jersey', 'Built for fast group rides and Tuesday-night crits. A wide chest stripe, compression-fit sleeves and a full-length hidden zip.', '76% recycled polyamide, 24% elastane. Compression sleeve knit.'],
            ['b-core', 'Core Bib Shorts', 'Bib Shorts', 'men', 'core', 1850000, ['black'], $as, 0, 1, 'bib', 'Our best-selling bibs. A dense compression leg, wide laser-cut grippers and an Italian-made multi-density chamois tested on six-hour days.', '72% polyamide, 28% elastane, 240 g/m² matte compression. Elastic Interface® chamois.'],
            ['b-core-w', 'Core Bib Shorts Women', 'Bib Shorts', 'women', 'core', 1850000, ['black', 'charcoal'], $as, 0, 0, 'bib', 'A women-specific chamois and a clip-free halter back that makes nature breaks simple, without taking the bibs off.', '72% polyamide, 28% elastane, 240 g/m² matte compression. Women-specific chamois.'],
            ['b-alt', 'Altitude Cargo Bib', 'Bib Shorts', 'unisex', 'altitude', 2150000, ['charcoal', 'olive'], $as, 1, 0, 'bib', 'Two mesh thigh pockets and a back pocket for gels, a phone or a rain cape. Made for unsupported mountain days and gravel detours.', '68% recycled polyamide, 32% elastane. Mesh cargo pockets.'],
            ['b-therm', 'Nocturne Thermal Bib Tights', 'Bib Shorts', 'unisex', 'nocturne', 2350000, ['black'], $as, 0, 0, 'bib', 'A brushed fleece-back fabric that keeps cold, damp air out on early starts, with reflective ankle panels for visibility.', '80% polyamide, 20% elastane brushed thermal, 280 g/m².'],
            ['k-shell', 'Storm Shell Jacket', 'Cycling Jackets', 'unisex', 'nocturne', 2950000, ['black', 'lime'], $as, 0, 1, 'jacket', 'A fully seam-taped, three-layer shell that packs into its own pocket. Waterproof to 20,000 mm, with a dropped tail and reflective back panel.', '3-layer recycled nylon, 20K/20K waterproof breathable membrane.'],
            ['k-wind', 'Altitude Wind Jacket', 'Cycling Jackets', 'unisex', 'altitude', 2250000, ['offwhite', 'slate'], $as, 1, 0, 'jacket', 'A windproof front with an air-permeable back for descents after a hot climb. Weighs 110 grams and fits in a jersey pocket.', '100% recycled ripstop polyamide, DWR finish.'],
            ['k-gilet', 'Packable Gilet', 'Cycling Jackets', 'unisex', 'core', 1550000, ['lime', 'black', 'charcoal'], $as, 0, 0, 'gilet', 'Wind-blocking front, full-mesh back. The piece you take on every ride and never regret.', '100% polyamide front, polyester mesh back. DWR finish.'],
            ['l-mesh', 'Mesh Base Layer SS', 'Base Layers', 'men', 'core', 650000, ['white', 'black'], $as, 0, 0, 'base', 'An open-mesh base layer that moves sweat off the skin fast. Flat seams throughout so nothing rubs under a race jersey.', '100% recycled polypropylene mesh.'],
            ['l-merino', 'Merino Base Layer LS', 'Base Layers', 'unisex', 'altitude', 1150000, ['charcoal', 'offwhite'], $as, 1, 0, 'baselong', 'Fine 150 g/m² merino for cold starts and shoulder seasons. Naturally odour-resistant, warm when damp.', '100% merino wool, 17.5 micron, 150 g/m².'],
            ['l-sl', 'Sleeveless Base Layer Women', 'Base Layers', 'women', 'core', 550000, ['white', 'black'], $as, 0, 0, 'base', 'A racerback cut that disappears under a jersey, with a soft stretch-mesh body.', '100% recycled polypropylene mesh.'],
            ['a-cap', 'Signature Cycling Cap', 'Cycling Accessories', 'unisex', 'core', 350000, ['black', 'lime', 'offwhite'], ['One size'], 0, 1, 'cap', 'The classic four-panel cotton cap with a short, flippable peak. Under a helmet or at the café.', '100% cotton twill, cotton sweatband.'],
            ['a-socks', 'Crew Socks', 'Cycling Accessories', 'unisex', 'core', 250000, ['black', 'white', 'lime'], ['S/M', 'L/XL'], 1, 0, 'socks', 'A 15 cm cuff, ribbed arch support and a thin, quick-dry foot that fits any shoe.', '65% recycled nylon, 30% polypropylene, 5% elastane.'],
            ['a-socks-n', 'Nocturne Reflective Socks', 'Cycling Accessories', 'unisex', 'nocturne', 280000, ['black'], ['S/M', 'L/XL'], 0, 0, 'socks', 'Reflective yarn knitted into the cuff, where headlights catch the movement of your pedal stroke.', '62% recycled nylon, 30% polypropylene, 8% reflective yarn.'],
            ['a-bottle', 'Bidon 650 ml', 'Cycling Accessories', 'unisex', 'core', 180000, ['black', 'offwhite'], ['One size'], 0, 0, 'bottle', 'A soft-squeeze, BPA-free bottle with a high-flow valve. Fits every standard cage.', 'BPA-free LDPE, PP valve. 650 ml.'],
            ['a-musette', 'Cotton Musette', 'Cycling Accessories', 'unisex', 'offduty', 320000, ['offwhite', 'black'], ['One size'], 0, 0, 'musette', 'The feed bag from the pro peloton, made for market runs and café stops. Long strap, wide opening.', '100% cotton canvas, 280 g/m².'],
            ['c-tee', 'Off Duty Heavy Tee', 'Casual Cycling Apparel', 'unisex', 'offduty', 550000, ['offwhite', 'black', 'lime'], $as, 0, 1, 'tee', 'A 240 g/m² boxy tee with a small chest mark and a big back print. Built to wash a hundred times.', '100% organic cotton, 240 g/m².'],
            ['c-crew', 'Café Crewneck', 'Casual Cycling Apparel', 'unisex', 'offduty', 950000, ['charcoal', 'sand'], $as, 1, 0, 'crew', 'Loopback cotton fleece with a relaxed fit and ribbed cuffs. Post-ride, pre-coffee, all day.', '100% organic cotton loopback, 400 g/m².'],
            ['c-ls', 'Club Long Sleeve Tee', 'Casual Cycling Apparel', 'unisex', 'offduty', 650000, ['black', 'offwhite'], $as, 0, 0, 'crew', 'A mid-weight long sleeve with the club crest at the chest. For the ride home and everything after.', '100% organic cotton, 220 g/m².'],
        ];

        foreach ($rows as $i => $r) {
            Product::updateOrCreate(['slug' => $r[0]], [
                'name' => $r[1], 'category' => $r[2], 'gender' => $r[3], 'collection' => $r[4],
                'price' => $r[5], 'colors' => $r[6], 'sizes' => $r[7], 'is_new' => (bool) $r[8],
                'is_bestseller' => (bool) $r[9], 'type' => $r[10], 'description' => $r[11],
                'material' => $r[12], 'position' => $i,
            ]);
        }
    }
}
