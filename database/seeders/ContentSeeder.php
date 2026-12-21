<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Page;
use App\Models\Ride;
use Illuminate\Database\Seeder;

/**
 * Starting content for the CMS: journal articles, rides and help pages.
 * Existing rows are left untouched, so it is safe to run again.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            ['dawn-patrol', 'Dawn patrol on the Puncak climb', 'Ride report', '2026-12-12', 'alps', 'Leaving Jakarta at 4 a.m. to beat the traffic, the heat and the clouds. Notes from the most popular climb in West Java.', [
                'The alarm goes at 3:30. By four the group is rolling out of the south of the city, lights blinking, the streets still wet from last night\'s rain. It is the only window in the week when the road belongs to us.',
                'By the time the gradient begins, the sky behind the tea plantations has turned from charcoal to grey to a thin, pale gold. Conversation stops. Everyone finds their own rhythm and their own small battle with the climb.',
                'At the top there is kopi tubruk, fried bananas and a view that makes the early start make sense. Then the descent, the traffic, and a working day that feels a little lighter than it should.',
            ]],
            ['city-after-dark', 'The city after dark', 'Culture', '2026-11-28', 'city', 'Why night rides became the social heart of urban cycling, and what we learned designing the Nocturne collection.', [
                'When the roads cool down and the office towers empty, the city opens up. Night rides have become the easiest way to meet other riders: no long drive to a start point, just a meeting place and a loop.',
                'Riding at night changes what kit needs to do. Visibility comes first, but we did not want riders to look like road workers. The answer was reflective yarn woven into the fabric itself, dark by day and bright in a headlight.',
                'Nocturne is the result of a year of Thursday rides, a lot of photographs taken with a flash, and some honest feedback from drivers.',
            ]],
            ['coffee-stop', 'In praise of the coffee stop', 'Lifestyle', '2026-11-09', 'coffee', 'The ride is the excuse. A short essay on the most important twenty minutes of any Sunday.', [
                'Every group ride has a destination, and it is almost never the top of a hill. It is a café with a bike rack, a counter that knows the order and a table big enough for eight helmets.',
                'The coffee stop is where plans for the next ride are made, where the newer riders get absorbed into the group, and where the pace of the morning is quietly forgiven.',
                'Off Duty grew out of this table. Heavier cottons, relaxed cuts and a musette for the pastries you promised to bring home.',
            ]],
            ['fit-guide', 'How a bib short should fit', 'Tech', '2026-10-21', 'core', 'Compression, chamois position and strap tension: a short guide to choosing your size.', [
                'A good bib short should feel slightly too tight when you stand up straight. On the bike, in a riding position, the fit relaxes and the fabric supports the muscle rather than squeezing it.',
                'The chamois should sit where you sit, with no gap at the front and no bunching behind. If it moves, size down; if the straps dig into your shoulders, size up or try a longer torso.',
                'Use our size guide as a starting point, then ride in them. Unworn kit can be returned within 30 days.',
            ]],
        ];
        foreach ($articles as [$slug, $title, $kicker, $date, $scene, $excerpt, $body]) {
            Article::firstOrCreate(['slug' => $slug], [
                'title' => $title, 'kicker' => $kicker, 'published_on' => $date, 'scene' => $scene,
                'excerpt' => $excerpt, 'body' => implode("\n\n", $body),
            ]);
        }

        foreach ([['Jakarta', '2027-01-10', 'Bundaran HI, Central Jakarta', 42], ['Bandung', '2027-01-24', 'Gedung Sate, Bandung', 58], ['Bali', '2027-02-07', 'Sanur Beach Promenade', 64], ['Yogyakarta', '2027-02-21', 'Tugu Yogyakarta', 50]] as [$city, $date, $start, $km]) {
            Ride::firstOrCreate(['city' => $city], ['ride_date' => $date, 'start_point' => $start, 'distance_km' => $km]);
        }

        $faq = collect([
            ['How does PEDALACID kit fit?', 'Jerseys and bibs are race fit: close to the body without restricting movement. Casual pieces are relaxed. Check the size guide on each product.'],
            ['Do you ship outside Indonesia?', 'Not yet. International shipping across Southeast Asia is planned for 2027.'],
            ['How should I wash my kit?', 'Inside out at 30 °C, no fabric softener, no tumble dryer. Hang to dry out of direct sun.'],
            ['Can I change or cancel my order?', 'Contact us within 2 hours of ordering and we will update it before it ships.'],
            ['Which payment methods do you accept?', 'Bank transfer, major e-wallets and QRIS.'],
        ])->map(fn ($q) => "<details class=\"ac\"><summary>{$q[0]}</summary><div class=\"acb\">{$q[1]}</div></details>")->implode("\n");

        $pages = [
            ['about', 'About PEDALACID', 'About', "<p>PEDALACID is a premium cycling apparel and lifestyle brand built around one idea: kit should perform at the highest level and still feel like it belongs to the people who wear it.</p>\n<h3>What we make</h3>\n<p>Race-fit jerseys and bib shorts, weather layers, base layers, accessories and off-bike pieces. A small, considered range that we refine every season rather than replace.</p>\n<h3>How we make it</h3>\n<p>We work with specialist knitting mills and sewing partners, test every product on long rides in heat, rain and mountain cold, and use recycled fibres wherever performance allows.</p>"],
            ['contact', 'Contact us', 'Contact us', "<p>We usually reply within one working day.</p>\n<h3>Customer care</h3>\n<p>Email: hello@pedalacid.com<br>WhatsApp: +62 812 0000 0000<br>Monday to Friday, 09:00–18:00 WIB</p>\n<h3>Showroom</h3>\n<p>Visits by appointment. Ask our team for the address and opening times.</p>\n<p class=\"note\">Contact details shown are placeholders for this concept store.</p>"],
            ['shipping', 'Shipping & returns', 'Shipping & returns', "<h3>Shipping</h3>\n<p>Regular delivery (3–5 working days) is {shipping_reg}, free on orders over {free_shipping}. Express delivery (1–2 working days) is {shipping_exp}. Orders placed before 14:00 WIB ship the same day.</p>\n<h3>Returns</h3>\n<p>Return unworn items with tags attached within 30 days for a full refund or exchange. Bib shorts must be returned with the hygiene liner in place.</p>\n<h3>Crash replacement</h3>\n<p>Damaged your bibs in a crash within two years of purchase? Send us a photo and we'll replace them at 50% off.</p>"],
            ['size', 'Size guide', 'Size guide', '<p>Body measurements in centimetres. Measure over light clothing.</p>'],
            ['faq', 'FAQ', 'FAQ', $faq],
            ['privacy', 'Privacy policy', 'Privacy', "<p>We collect only the information needed to process orders, deliver products and, if you choose, send our newsletter. We never sell personal data.</p>\n<h3>What we collect</h3>\n<p>Name, contact details, delivery address and order history. Payment details are handled by our payment provider and never stored by us.</p>\n<h3>Your choices</h3>\n<p>You can unsubscribe from emails at any time and ask us to export or delete your data by contacting customer care.</p>"],
            ['terms', 'Terms & conditions', 'Terms', "<p>By ordering from PEDALACID you agree to these terms. Prices are shown in Indonesian rupiah and include VAT. We may refuse or cancel orders in case of pricing errors or stock issues, with a full refund.</p>\n<h3>Warranty</h3>\n<p>All products carry a one-year warranty against manufacturing defects. Normal wear, crash damage (outside the crash replacement scheme) and misuse are not covered.</p>"],
        ];
        foreach ($pages as $i => [$key, $title, $nav, $body]) {
            Page::firstOrCreate(['key' => $key], ['title' => $title, 'nav_label' => $nav, 'body' => $body, 'position' => $i]);
        }
    }
}
