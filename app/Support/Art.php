<?php

namespace App\Support;

use App\Models\Product;

/**
 * Server-side SVG illustrations: product art, campaign scenes, ride maps,
 * radar charts and condition tiles. Ported 1:1 from the concept's JS.
 */
class Art
{
    protected static int $uid = 0;

    protected const BODY = [
        'jersey' => 'M140 95 L175 85 Q200 100 225 85 L260 95 L322 140 L300 196 L270 182 L272 410 Q200 426 128 410 L130 182 L100 196 L78 140 Z',
        'jacket' => 'M140 95 L175 80 Q200 92 225 80 L260 95 L314 132 L346 330 L314 342 L280 196 L276 412 Q200 426 124 412 L120 196 L86 342 L54 330 L86 132 Z',
        'gilet' => 'M150 90 L178 80 Q200 92 222 80 L250 90 Q262 150 280 182 L278 410 Q200 425 122 410 L120 182 Q138 150 150 90 Z',
        'base' => 'M155 92 Q200 128 245 92 L262 100 Q256 150 282 186 L280 410 Q200 422 120 410 L118 186 Q144 150 138 100 Z',
        'tee' => 'M134 95 L175 86 Q200 104 225 86 L266 95 L332 152 L306 206 L276 190 L278 416 L122 416 L124 190 L94 206 L68 152 Z',
        'bib' => 'M118 215 L282 215 L298 330 L312 425 L222 432 L204 322 L196 322 L178 432 L88 425 L102 330 Z M150 215 L160 72 L184 72 L180 215 Z M250 215 L240 72 L216 72 L220 215 Z',
        'cap' => 'M98 312 Q104 186 214 178 Q318 186 322 300 Z M300 290 Q370 298 394 338 Q336 340 286 318 Z',
        'socks' => 'M168 70 L250 70 L250 296 Q250 328 282 344 L334 366 Q364 382 348 412 Q336 432 298 426 L196 404 Q162 394 166 350 Z',
        'bottle' => 'M178 66 L222 66 L222 98 L236 98 Q252 98 252 124 L252 410 Q252 432 230 432 L170 432 Q148 432 148 410 L148 124 Q148 98 164 98 L178 98 Z',
        'musette' => 'M106 222 L294 222 L304 424 L96 424 Z M132 224 Q200 30 268 224 L254 224 Q200 62 146 224 Z',
    ];

    protected const TOPS = ['jersey', 'jacket', 'gilet', 'tee', 'crew', 'baselong', 'base'];

    public const ARROW = '<svg class="ar" viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>';

    public const HEART = '<svg viewBox="0 0 24 24"><path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.4-7.5 10-7.5 10Z"/></svg>';

    protected static function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
    }

    protected static function body(string $t): string
    {
        return self::BODY[in_array($t, ['baselong', 'crew']) ? 'jacket' : $t];
    }

    /** Illustrated product art. $view: front | back | detail | life */
    public static function product(Product $p, ?string $ck = null, string $view = 'front', string $class = ''): string
    {
        $ck = $ck && in_array($ck, $p->colors, true) ? $ck : $p->colors[0];
        $u = 'a'.(++self::$uid);
        $m = config("store.colors.$ck.h");
        $t = $p->type;
        $dk = in_array($ck, ['black', 'charcoal', 'slate', 'olive'], true);
        $band = $ck === 'black' ? '#2d2d2d' : '#141414';
        $acc = $ck === 'lime' ? '#141414' : '#c8ff2e';
        $ink = $dk ? '#efede5' : '#141414';
        $life = $view === 'life';
        $back = $view === 'back';
        $bg = $life ? '#1b1b1b' : ($back ? '#e6e5de' : '#edece6');
        $vb = '0 0 400 500';
        if ($view === 'detail') {
            $vb = match (true) {
                $t === 'bib' => '110 220 180 225',
                $t === 'cap' => '170 170 200 250',
                $t === 'socks' => '150 50 190 238',
                in_array($t, ['bottle', 'musette']) => '120 150 180 225',
                default => '112 140 176 220',
            };
        }
        $d = self::body($t);
        $x = '';
        $tops = in_array($t, self::TOPS, true);
        if ($tops) {
            $y1 = $t === 'base' ? 250 : 238;
            $y2 = $t === 'base' ? 284 : 272;
            $x .= "<rect x=\"0\" y=\"$y1\" width=\"400\" height=\"34\" fill=\"$band\"/><rect x=\"0\" y=\"$y2\" width=\"400\" height=\"5\" fill=\"$acc\"/>";
            if ($t === 'jersey' || $t === 'jacket') {
                $x .= "<rect x=\"0\" y=\"120\" width=\"96\" height=\"400\" fill=\"$band\" opacity=\".9\"/><rect x=\"304\" y=\"120\" width=\"96\" height=\"400\" fill=\"$band\" opacity=\".9\"/>";
            }
            if ($t === 'base') {
                $x .= "<pattern id=\"{$u}m\" width=\"8\" height=\"8\" patternUnits=\"userSpaceOnUse\"><circle cx=\"4\" cy=\"4\" r=\"1.3\" fill=\"#000\" opacity=\".12\"/></pattern><rect width=\"400\" height=\"500\" fill=\"url(#{$u}m)\"/>";
            }
        }
        $x .= match ($t) {
            'bib' => "<rect x=\"0\" y=\"215\" width=\"400\" height=\"26\" fill=\"$band\"/><rect x=\"0\" y=\"404\" width=\"400\" height=\"30\" fill=\"$acc\" opacity=\".95\"/><rect x=\"0\" y=\"241\" width=\"400\" height=\"4\" fill=\"$acc\"/>",
            'cap' => "<rect x=\"200\" y=\"150\" width=\"26\" height=\"200\" fill=\"$band\"/><rect x=\"226\" y=\"150\" width=\"6\" height=\"200\" fill=\"$acc\"/>",
            'socks' => "<rect x=\"0\" y=\"70\" width=\"400\" height=\"56\" fill=\"$band\"/><rect x=\"0\" y=\"126\" width=\"400\" height=\"6\" fill=\"$acc\"/>",
            'bottle' => "<rect x=\"0\" y=\"66\" width=\"400\" height=\"34\" fill=\"$band\"/><rect x=\"0\" y=\"300\" width=\"400\" height=\"10\" fill=\"$acc\"/>",
            'musette' => "<rect x=\"0\" y=\"300\" width=\"400\" height=\"30\" fill=\"$band\"/><rect x=\"0\" y=\"330\" width=\"400\" height=\"5\" fill=\"$acc\"/>",
            default => '',
        };

        $font = 'font-family="Archivo,Arial" font-weight="900" font-style="italic"';
        $o = '';
        if (! $back && in_array($t, ['jersey', 'jacket', 'gilet'], true)) {
            $zy = $t === 'jacket' ? 82 : 92;
            $zr = $t === 'jacket' ? 80 : 90;
            $zc = $dk ? '#000' : '#2a2a2a';
            $o .= "<path d=\"M200 $zy V412\" stroke=\"$zc\" stroke-width=\"2.2\" opacity=\".55\"/><rect x=\"196\" y=\"$zr\" width=\"8\" height=\"14\" fill=\"#888\"/>";
        }
        if ($tops) {
            $cl = $t === 'jacket' ? 'M175 80 Q200 70 225 80 L225 92 Q200 84 175 92 Z' : 'M175 86 Q200 104 225 86 L229 92 Q200 114 171 92 Z';
            $o .= "<path d=\"$cl\" fill=\"$band\"/>";
            if ($back) {
                $o .= "<text x=\"200\" y=\"168\" text-anchor=\"middle\" $font font-size=\"30\" fill=\"$ink\">PEDALACID</text>";
                if (in_array($t, ['jersey', 'jacket', 'gilet'], true)) {
                    $pc = $dk ? '#000' : '#222';
                    $o .= "<path d=\"M134 340 H266 M178 340 V404 M222 340 V404\" stroke=\"$pc\" stroke-width=\"2\" opacity=\".4\" fill=\"none\"/>";
                }
            } else {
                $tx = ($t === 'tee' || $t === 'crew') ? 236 : 228;
                $o .= "<text x=\"$tx\" y=\"166\" $font font-size=\"11\" fill=\"$ink\">PEDALACID</text>";
            }
            if ($t === 'crew' || $t === 'baselong') {
                $o .= "<path d=\"M54 330 L86 342 M314 342 L346 330\" stroke=\"$band\" stroke-width=\"12\"/><rect x=\"124\" y=\"398\" width=\"152\" height=\"14\" fill=\"$band\" opacity=\".6\"/>";
            }
        }
        if ($t === 'bib') {
            $by = $back ? 300 : 388;
            $rot = $back ? 0 : -8;
            $o .= "<text x=\"258\" y=\"$by\" text-anchor=\"middle\" transform=\"rotate($rot 258 380)\" $font font-size=\"12\" fill=\"$ink\">PEDALACID</text>";
        }
        if ($t === 'bottle') {
            $o .= "<text x=\"200\" y=\"240\" text-anchor=\"middle\" transform=\"rotate(-90 200 240)\" $font font-size=\"26\" fill=\"$ink\">PEDALACID</text>";
        }
        if ($t === 'musette') {
            $o .= "<text x=\"200\" y=\"285\" text-anchor=\"middle\" $font font-size=\"20\" fill=\"$ink\">PEDALACID</text>";
        }
        if ($t === 'cap') {
            $o .= "<text x=\"150\" y=\"272\" $font font-size=\"13\" fill=\"$ink\">PEDALACID</text>";
        }

        $flip = ($back && in_array($t, ['cap', 'socks', 'bottle', 'musette'], true)) ? ' transform="translate(400 0) scale(-1 1)"' : '';
        $lifeBg = $life ? "<rect width=\"400\" height=\"500\" fill=\"url(#{$u}l)\"/><circle cx=\"320\" cy=\"90\" r=\"120\" fill=\"#c8ff2e\" opacity=\".08\"/>" : '';
        $label = self::e($p->name.', '.config("store.colors.$ck.n").($view !== 'front' ? ", $view view" : ''));
        $cls = $class ? " class=\"$class\"" : '';
        $rx = $t === 'cap' ? 150 : 120;
        $sh = $life ? '.5' : '.12';

        return "<svg$cls viewBox=\"$vb\" preserveAspectRatio=\"xMidYMid slice\" role=\"img\" aria-label=\"$label\"><defs><clipPath id=\"$u\"><path d=\"$d\"/></clipPath><linearGradient id=\"{$u}g\" x1=\"0\" x2=\"1\"><stop offset=\"0\" stop-color=\"#fff\" stop-opacity=\".22\"/><stop offset=\".45\" stop-color=\"#fff\" stop-opacity=\"0\"/><stop offset=\"1\" stop-color=\"#000\" stop-opacity=\".22\"/></linearGradient><linearGradient id=\"{$u}l\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#2a2a29\"/><stop offset=\"1\" stop-color=\"#101010\"/></linearGradient></defs><rect x=\"-200\" y=\"-200\" width=\"800\" height=\"900\" fill=\"$bg\"/>$lifeBg<ellipse cx=\"200\" cy=\"452\" rx=\"$rx\" ry=\"14\" fill=\"#000\" opacity=\"$sh\"/><g$flip><path d=\"$d\" fill=\"$m\"/><g clip-path=\"url(#$u)\">$x<rect width=\"400\" height=\"500\" fill=\"url(#{$u}g)\"/></g><path d=\"$d\" fill=\"none\" stroke=\"#000\" stroke-opacity=\".16\" stroke-width=\"1.5\"/>$o</g></svg>";
    }

    protected static function rider(float $x, float $y, float $s, string $kit, string $acc): string
    {
        return "<g transform=\"translate($x $y) scale($s)\" stroke-linecap=\"round\" stroke-linejoin=\"round\" fill=\"none\">
  <circle cx=\"0\" cy=\"0\" r=\"96\" stroke=\"#050505\" stroke-width=\"11\"/><circle cx=\"0\" cy=\"0\" r=\"84\" stroke=\"#2c2c2c\" stroke-width=\"3\"/>
  <circle cx=\"292\" cy=\"0\" r=\"96\" stroke=\"#050505\" stroke-width=\"11\"/><circle cx=\"292\" cy=\"0\" r=\"84\" stroke=\"#2c2c2c\" stroke-width=\"3\"/>
  <path d=\"M0 0 L132 6 L102 -160 Z M102 -160 L250 -148 L132 6 M250 -148 L292 0\" stroke=\"#0a0a0a\" stroke-width=\"12\"/>
  <path d=\"M246 -150 L240 -172 L278 -176 Q300 -170 290 -146\" stroke=\"#0a0a0a\" stroke-width=\"9\"/>
  <path d=\"M84 -176 L126 -176\" stroke=\"#0a0a0a\" stroke-width=\"10\"/>
  <circle cx=\"132\" cy=\"6\" r=\"16\" fill=\"#0a0a0a\"/>
  <path d=\"M104 -186 L178 -110 L150 30\" stroke=\"#090909\" stroke-width=\"30\"/>
  <path d=\"M104 -186 L210 -132 L176 0\" stroke=\"#151515\" stroke-width=\"32\"/>
  <path d=\"M100 -186 L236 -258\" stroke=\"$kit\" stroke-width=\"66\"/>
  <path d=\"M120 -222 L226 -278\" stroke=\"$acc\" stroke-width=\"7\"/>
  <path d=\"M236 -256 L282 -196 L276 -160\" stroke=\"$kit\" stroke-width=\"24\"/>
  <circle cx=\"270\" cy=\"-292\" r=\"25\" fill=\"#c69a7a\" stroke=\"none\"/>
  <path d=\"M240 -300 Q262 -334 300 -312 L304 -296 Z\" fill=\"#0a0a0a\" stroke=\"#0a0a0a\" stroke-width=\"4\"/>
  <path d=\"M276 -296 L300 -294\" stroke=\"$acc\" stroke-width=\"4\"/>
  </g>";
    }

    /** Campaign / editorial scene: hero | alps | city | coffee | core */
    public static function scene(string $k): string
    {
        $u = 's'.(++self::$uid);

        if ($k === 'hero') {
            return "<svg class=\"sc\" viewBox=\"0 0 1600 900\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\"><defs><linearGradient id=\"{$u}a\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#121212\"/><stop offset=\".62\" stop-color=\"#4a4a44\"/><stop offset=\"1\" stop-color=\"#8b8a80\"/></linearGradient><radialGradient id=\"{$u}s\" cx=\".66\" cy=\".56\" r=\".4\"><stop offset=\"0\" stop-color=\"#f7f5e8\" stop-opacity=\".9\"/><stop offset=\".25\" stop-color=\"#e9edc6\" stop-opacity=\".35\"/><stop offset=\"1\" stop-color=\"#e9edc6\" stop-opacity=\"0\"/></radialGradient><linearGradient id=\"{$u}r\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#2e2e2b\"/><stop offset=\"1\" stop-color=\"#0d0d0d\"/></linearGradient></defs>
  <rect width=\"1600\" height=\"900\" fill=\"url(#{$u}a)\"/><rect width=\"1600\" height=\"900\" fill=\"url(#{$u}s)\"/><circle cx=\"1060\" cy=\"500\" r=\"64\" fill=\"#f6f4e9\" opacity=\".9\"/>
  <path d=\"M0 560 L180 470 L330 520 L520 420 L700 500 L860 440 L1020 520 L1220 430 L1400 500 L1600 450 L1600 900 L0 900Z\" fill=\"#6c6b63\" opacity=\".55\"/>
  <path d=\"M0 620 L240 540 L420 600 L640 520 L860 600 L1080 540 L1300 610 L1600 540 L1600 900 L0 900Z\" fill=\"#3c3c38\"/>
  <path d=\"M0 700 L300 640 L560 690 L820 650 L1100 700 L1380 660 L1600 690 L1600 900 L0 900Z\" fill=\"#1d1d1b\"/>
  <path d=\"M0 900 L0 820 Q500 740 1600 760 L1600 900Z\" fill=\"url(#{$u}r)\"/>
  <path d=\"M120 860 Q700 770 1600 790\" stroke=\"#c8ff2e\" stroke-width=\"3\" stroke-dasharray=\"40 46\" fill=\"none\" opacity=\".75\"/>
  <g opacity=\".35\" stroke=\"#efede5\" stroke-width=\"2\"><path d=\"M760 640 H900 M720 668 H880 M780 696 H930\"/></g>
  ".self::rider(1000, 770, 1.05, '#0b0b0b', '#c8ff2e').'
  </svg>';
        }

        if ($k === 'alps') {
            return "<svg viewBox=\"0 0 800 640\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\"><defs><linearGradient id=\"$u\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#d9dccf\"/><stop offset=\"1\" stop-color=\"#f2f1ea\"/></linearGradient></defs><rect width=\"800\" height=\"640\" fill=\"url(#$u)\"/><circle cx=\"600\" cy=\"150\" r=\"54\" fill=\"#f8f7ef\"/><path d=\"M0 330 L150 190 L260 270 L400 120 L540 260 L660 180 L800 290 L800 640 L0 640Z\" fill=\"#a5a89a\"/><path d=\"M400 120 L450 170 L420 175 L380 150Z\" fill=\"#f4f3ec\"/><path d=\"M0 420 L180 300 L330 380 L520 270 L700 370 L800 330 L800 640 L0 640Z\" fill=\"#5f6352\"/><path d=\"M0 520 L240 430 L460 490 L640 420 L800 470 L800 640 L0 640Z\" fill=\"#2c2f26\"/><path d=\"M560 640 Q520 580 620 560 Q740 540 640 510 Q520 480 600 450 Q680 425 610 405\" stroke=\"#d6d4c8\" stroke-width=\"10\" fill=\"none\" stroke-linecap=\"round\"/><path d=\"M560 640 Q520 580 620 560 Q740 540 640 510 Q520 480 600 450 Q680 425 610 405\" stroke=\"#c8ff2e\" stroke-width=\"2\" stroke-dasharray=\"6 10\" fill=\"none\"/>".self::rider(250, 560, .33, '#efede5', '#141414').'</svg>';
        }

        if ($k === 'city') {
            $b = '';
            foreach ([[20, 260, 70], [100, 180, 60], [170, 300, 80], [260, 120, 70], [340, 220, 90], [440, 90, 64], [510, 200, 90], [610, 150, 70], [690, 240, 110]] as [$x, $y, $w]) {
                $b .= '<rect x="'.$x.'" y="'.$y.'" width="'.$w.'" height="'.(640 - $y).'" fill="#16171a"/>';
                $n = intdiv(440 - $y, 26);
                for ($i = 0; $i < $n; $i++) {
                    $lit = (($i * 7 + $x) % 5) === 0;
                    $b .= '<rect x="'.($x + 10).'" y="'.($y + 14 + $i * 26).'" width="'.($w - 20).'" height="6" fill="'.($lit ? '#e8e2b8' : '#2a2b2f').'" opacity="'.($lit ? '.6' : '.8').'"/>';
                }
            }

            return "<svg viewBox=\"0 0 800 640\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\"><defs><linearGradient id=\"$u\" x1=\"0\" y1=\"0\" x2=\"0\" y2=\"1\"><stop offset=\"0\" stop-color=\"#050506\"/><stop offset=\"1\" stop-color=\"#1f2124\"/></linearGradient></defs><rect width=\"800\" height=\"640\" fill=\"url(#$u)\"/>$b<rect y=\"470\" width=\"800\" height=\"170\" fill=\"#0a0a0b\"/><path d=\"M0 560 H800\" stroke=\"#e8e2b8\" stroke-width=\"3\" stroke-dasharray=\"36 30\" opacity=\".4\"/><path d=\"M0 520 L800 520\" stroke=\"#c8ff2e\" stroke-width=\"1\" opacity=\".2\"/><path d=\"M300 575 L760 545\" stroke=\"#c8ff2e\" stroke-width=\"40\" opacity=\".08\" stroke-linecap=\"round\"/>".self::rider(330, 590, .36, '#111', '#c8ff2e').'<circle cx="452" cy="568" r="5" fill="#fff"/><circle cx="335" cy="584" r="4" fill="#ff3b30"/></svg>';
        }

        if ($k === 'coffee') {
            return "<svg viewBox=\"0 0 800 640\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\"><rect width=\"800\" height=\"640\" fill=\"#c9bfa8\"/><path d=\"M0 0 H800 V640 H0Z\" fill=\"url(#$u)\"/><defs><pattern id=\"$u\" width=\"120\" height=\"640\" patternUnits=\"userSpaceOnUse\"><rect width=\"118\" height=\"640\" fill=\"#cfc5ae\"/><path d=\"M30 0 Q40 320 20 640\" stroke=\"#b9ae95\" stroke-width=\"2\" fill=\"none\"/></pattern></defs><ellipse cx=\"420\" cy=\"340\" rx=\"190\" ry=\"190\" fill=\"#000\" opacity=\".12\"/><circle cx=\"400\" cy=\"320\" r=\"180\" fill=\"#f3f1ea\"/><circle cx=\"400\" cy=\"320\" r=\"150\" fill=\"#e6e3da\"/><circle cx=\"400\" cy=\"320\" r=\"92\" fill=\"#fbfaf6\"/><circle cx=\"400\" cy=\"320\" r=\"76\" fill=\"#3b2416\"/><path d=\"M380 290 Q400 270 420 290 Q440 320 400 350 Q360 320 380 290Z\" fill=\"#c79c74\" opacity=\".8\"/><path d=\"M492 320 Q540 320 540 350 Q540 380 492 372\" stroke=\"#fbfaf6\" stroke-width=\"18\" fill=\"none\"/><rect x=\"600\" y=\"80\" width=\"160\" height=\"300\" rx=\"20\" fill=\"#141414\" transform=\"rotate(14 680 230)\"/><text x=\"680\" y=\"240\" text-anchor=\"middle\" transform=\"rotate(-76 680 240)\" font-family=\"Archivo,Arial\" font-weight=\"900\" font-style=\"italic\" font-size=\"30\" fill=\"#efede5\">PEDALACID</text><path d=\"M40 470 L250 430 L290 600 L70 640Z\" fill=\"#efede5\"/><path d=\"M60 480 L240 446\" stroke=\"#141414\" stroke-width=\"10\"/><rect x=\"0\" y=\"560\" width=\"800\" height=\"80\" fill=\"#000\" opacity=\".05\"/></svg>";
        }

        // 'core': lime tile with the Core Aero Jersey
        $inner = '';
        if ($jersey = Product::where('slug', 'j-core')->first()) {
            $svg = self::product($jersey, 'black', 'front');
            $inner = preg_replace(['/^<svg[^>]*>/', '/<\/svg>$/', '/<rect x="-200"[^>]*\/>/'], '', $svg, 1);
        }

        return "<svg viewBox=\"0 0 800 640\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\"><rect width=\"800\" height=\"640\" fill=\"#c8ff2e\"/><path d=\"M-50 640 L380 -10 L520 -10 L90 640Z\" fill=\"#141414\"/><path d=\"M110 640 L540 -10 L560 -10 L130 640Z\" fill=\"#141414\"/><g transform=\"translate(470 120) scale(.75)\">$inner</g></svg>";
    }

    /** Abstract street map behind each ride card (deterministic per seed). */
    public static function rideMap(int $seed): string
    {
        $x = $seed * 7919;
        $r = function () use (&$x) {
            $x = ($x * 9301 + 49297) % 233280;

            return $x / 233280;
        };
        $f = fn ($v) => (string) (int) round($v);
        $l = '';
        for ($i = 0; $i < 26; $i++) {
            $y = $r() * 320;
            $a = ($r() - .5) * 90;
            $l .= '<path d="M-40 '.$f($y).' L440 '.$f($y + $a).'" stroke="#222" stroke-width="'.($r() > .8 ? 3 : 1).'"/>';
        }
        for ($i = 0; $i < 18; $i++) {
            $xx = $r() * 400;
            $a = ($r() - .5) * 80;
            $l .= '<path d="M'.$f($xx).' -20 L'.$f($xx + $a).' 340" stroke="#1e1e1e" stroke-width="1"/>';
        }
        $pts = [];
        for ($i = 0; $i < 8; $i++) {
            $ang = $i / 8 * M_PI * 2;
            $k = .75 + $r() * .45;
            $pts[] = [200 + cos($ang) * 150 * $k, 165 + sin($ang) * 95 * $k];
        }
        $mid = fn ($a, $b) => [($a[0] + $b[0]) / 2, ($a[1] + $b[1]) / 2];
        $m0 = $mid($pts[7], $pts[0]);
        $p = 'M'.$f($m0[0]).' '.$f($m0[1]);
        foreach ($pts as $i => $q) {
            $m = $mid($q, $pts[($i + 1) % 8]);
            $p .= ' Q'.$f($q[0]).' '.$f($q[1]).' '.$f($m[0]).' '.$f($m[1]);
        }

        return "<svg viewBox=\"0 0 400 320\" preserveAspectRatio=\"xMidYMid slice\" aria-hidden=\"true\">$l<path d=\"$p\" fill=\"none\" stroke=\"#c8ff2e\" stroke-width=\"1.4\" opacity=\".28\" stroke-linecap=\"round\"/></svg>";
    }

    /** Radar chart; $vals = [[label, 1..5], ...] */
    public static function radar(array $vals): string
    {
        $c = 160;
        $R = 104;
        $n = count($vals);
        $pt = function ($i, $f) use ($c, $R, $n) {
            $a = -M_PI / 2 + $i / $n * M_PI * 2;

            return [$c + cos($a) * $R * $f, $c + sin($a) * $R * $f];
        };
        $fmt = fn ($p) => number_format($p[0], 1, '.', '').','.number_format($p[1], 1, '.', '');
        $poly = function ($f) use ($vals, $pt, $fmt) {
            return implode(' ', array_map(fn ($i) => $fmt($pt($i, $f)), array_keys($vals)));
        };
        $label = implode(', ', array_map(fn ($v) => $v[0].' '.$v[1].' of 5', $vals));
        $s = '<svg class="rad" viewBox="0 0 320 320" role="img" aria-label="Performance chart: '.self::e($label).'">';
        foreach ([.25, .5, .75, 1] as $f) {
            $s .= '<polygon points="'.$poly($f).'" fill="none" stroke="#c9c8c1" stroke-width="1"/>';
        }
        foreach ($vals as $i => $_) {
            [$x, $y] = $pt($i, 1);
            $s .= "<line x1=\"$c\" y1=\"$c\" x2=\"$x\" y2=\"$y\" stroke=\"#c9c8c1\"/>";
        }
        $s .= '<polygon points="'.implode(' ', array_map(fn ($i) => $fmt($pt($i, $vals[$i][1] / 5)), array_keys($vals))).'" fill="#c8ff2e" fill-opacity=".8" stroke="#0f0f0f" stroke-width="1.5"/>';
        foreach ($vals as $i => $v) {
            [$x, $y] = $pt($i, 1.24);
            $s .= '<text x="'.$x.'" y="'.($y + 4).'" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="11" fill="#0f0f0f">'.self::e(strtoupper($v[0])).'</text>';
        }

        return $s.'</svg>';
    }

    /** Background tile for "shop by conditions". */
    public static function condition(string $k): string
    {
        $c = config("store.conditions.$k");
        $f = $c['fg'] === '#fff' ? 'rgba(255,255,255,.22)' : 'rgba(0,0,0,.16)';
        $m = '';
        if ($k === 'heat') {
            $m = "<circle cx=\"300\" cy=\"120\" r=\"70\" fill=\"none\" stroke=\"$f\" stroke-width=\"2\"/>";
            for ($i = 0; $i < 12; $i++) {
                $a = $i / 12 * M_PI * 2;
                $m .= '<line x1="'.(300 + cos($a) * 90).'" y1="'.(120 + sin($a) * 90).'" x2="'.(300 + cos($a) * 120).'" y2="'.(120 + sin($a) * 120)."\" stroke=\"$f\" stroke-width=\"2\"/>";
            }
        }
        if ($k === 'rain') {
            for ($i = 0; $i < 40; $i++) {
                $x = ($i * 53) % 420;
                $y = ($i * 97) % 300;
                $m .= "<line x1=\"$x\" y1=\"$y\" x2=\"".($x - 14).'" y2="'.($y + 40)."\" stroke=\"$f\" stroke-width=\"2\" stroke-linecap=\"round\"/>";
            }
        }
        if ($k === 'wind') {
            foreach ([60, 110, 160, 210] as $i => $y) {
                $m .= '<path d="M'.(-20 + $i * 30)." $y H".(250 + $i * 20)." q40 0 40 -30 t-34 -28\" fill=\"none\" stroke=\"$f\" stroke-width=\"2\" stroke-linecap=\"round\"/>";
            }
        }
        if ($k === 'night') {
            $m = '<circle cx="300" cy="110" r="56" fill="rgba(255,255,255,.14)"/><circle cx="326" cy="92" r="52" fill="'.$c['bg'].'"/>';
            foreach ([250, 272, 294] as $y) {
                $m .= "<rect x=\"0\" y=\"$y\" width=\"420\" height=\"6\" fill=\"#c8ff2e\" opacity=\".35\"/>";
            }
        }

        return '<svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="400" height="500" fill="'.$c['bg'].'"/>'.$m.'</svg>';
    }

    /** Measuring tape strip on the fit-guide tile. */
    public static function tape(): string
    {
        $l = '';
        for ($i = 0; $i < 40; $i++) {
            $l .= '<line x1="'.($i * 10 + 5).'" y1="40" x2="'.($i * 10 + 5).'" y2="'.($i % 5 ? 52 : 62).'" stroke="#c8ff2e" stroke-width="1.5"/>';
        }

        return '<svg class="tape" viewBox="0 0 400 120" aria-hidden="true"><rect y="40" width="400" height="44" fill="#0f0f0f"/>'.$l.'</svg>';
    }
}
