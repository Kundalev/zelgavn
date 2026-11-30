<?php

namespace App\Services\Windows;

use GdImage;

/**
 * W-13: how an apartment's own picture («Без мебели») lies against its outline on the floor plan.
 *
 * The picture is the same drawing as the floor plan, cut to the apartment and often turned. The apartment is cut out
 * of the floor plan (its outline, grown by a wall), and compared with the picture in 8 ways (4 turns, mirrored or
 * not): both brought to a small grey image of the same box, then correlated (normalised, over a few shifts and
 * scales). The best way and how far it is ahead of the next decide whether the fit can be trusted.
 *
 * map(): plan px -> picture px. North on the picture: (mirror ? -north : north) + rot.
 */
final class FlatPictureFit
{
    private const N = 72; // the side of the small images compared

    /**
     * @param GdImage $plan the floor plan picture (any size; plan space is 1115 x 900)
     * @param list<array{0: float, 1: float}> $poly the apartment's outline in plan px
     * @return array{w: int, h: int, rot: int, mirror: bool, scale: float, cx: float, cy: float, tx: float, ty: float, score: float, second: float, reliable: bool}|null
     */
    public function fit(GdImage $picture, GdImage $plan, array $poly, array $turns = [[0, false]]): ?array
    {
        $W = imagesx($picture);
        $H = imagesy($picture);
        if ($W < 20 || $H < 20 || count($poly) < 3) {
            return null;
        }
        // the picture's drawing: its box (not blank, not transparent)
        $pbox = self::inkBox($picture);
        if (!$pbox) {
            return null;
        }
        // the apartment cut out of the floor plan, blank outside its outline grown by ~3 % of its size
        $k = imagesx($plan) / WindowFinder::PW;
        $xs = array_column($poly, 0);
        $ys = array_column($poly, 1);
        $x0 = min($xs);
        $y0 = min($ys);
        $x1 = max($xs);
        $y1 = max($ys);
        $grow = max(4.0, 0.03 * max($x1 - $x0, $y1 - $y0));
        $cut = self::cutOut($plan, $poly, $k, $x0 - $grow, $y0 - $grow, $x1 + $grow, $y1 + $grow, $grow);
        $cbox = self::inkBox($cut) ?? [0, 0, imagesx($cut), imagesy($cut)];
        // the cut's drawing in plan px, and its centre
        $bx0 = $x0 - $grow + $cbox[0] / $k;
        $by0 = $y0 - $grow + $cbox[1] / $k;
        $bx1 = $x0 - $grow + $cbox[2] / $k;
        $by1 = $y0 - $grow + $cbox[3] / $k;
        $cx = ($bx0 + $bx1) / 2;
        $cy = ($by0 + $by1) / 2;
        $cw = $bx1 - $bx0;
        $ch = $by1 - $by0;
        $pw = $pbox[2] - $pbox[0];
        $ph = $pbox[3] - $pbox[1];
        $pic = self::grey($picture, $pbox[0], $pbox[1], $pw, $ph);
        $results = [];
        foreach ($turns as [$rot, $mirror]) {
            {
                [$tw, $th] = $rot % 180 ? [$ch, $cw] : [$cw, $ch];
                if (abs(log($pw / $ph) - log($tw / $th)) > 0.45) {
                    continue; // the picture's drawing is not this shape
                }
                $img = imagecrop($cut, ['x' => $cbox[0], 'y' => $cbox[1], 'width' => $cbox[2] - $cbox[0], 'height' => $cbox[3] - $cbox[1]]);
                if ($mirror) {
                    imageflip($img, IMG_FLIP_HORIZONTAL);
                }
                if ($rot) {
                    $t = imagerotate($img, 360 - $rot, imagecolorallocate($img, 255, 255, 255)); // GD turns anticlockwise
                    imagedestroy($img);
                    $img = $t;
                }
                $a = self::grey($img, 0, 0, imagesx($img), imagesy($img));
                imagedestroy($img);
                [$score, $s, $ox, $oy] = self::match($a, $pic);
                // picture px = (turned plan px about the cut's centre) * scale + the centre of the picture's drawing
                $scale = sqrt(($pw / $tw) * ($ph / $th)) * $s;
                $results[] = [
                    'rot' => $rot, 'mirror' => $mirror, 'cx' => $cx, 'cy' => $cy, 'scale' => $scale,
                    'tx' => $pbox[0] + $pw * (0.5 + $ox), 'ty' => $pbox[1] + $ph * (0.5 + $oy), 'score' => round($score, 3),
                ];
            }
        }
        imagedestroy($cut);
        if (!$results) {
            return null;
        }
        usort($results, fn ($p, $q) => $q['score'] <=> $p['score']);
        $second = $results[1]['score'] ?? 0.0;
        $walls = self::onWalls($picture, $results[0], $poly);
        return $results[0] + [
            'w' => $W, 'h' => $H, 'second' => $second, 'walls' => round($walls, 3),
            // checked by eye on dev 26.10: from 0.6 the fit is right; below, two-level flats, dark pictures, furniture only
            'reliable' => $results[0]['score'] >= 0.6,
        ];
    }

    /**
     * The share of the outline, put on the picture, that runs within ~1.2 % of the picture's size of a dark line
     * (a wall): how well the fit lies, whatever the picture's colours.
     */
    public static function onWalls(GdImage $picture, array $fit, array $poly): float
    {
        $W = imagesx($picture);
        $H = imagesy($picture);
        $k = min(1.0, 600 / max($W, $H));
        $w = max(1, (int) round($W * $k));
        $h = max(1, (int) round($H * $k));
        $s = imagecreatetruecolor($w, $h);
        imagefill($s, 0, 0, imagecolorallocate($s, 255, 255, 255));
        imagealphablending($s, true);
        imagecopyresampled($s, $picture, 0, 0, 0, 0, $w, $h, $W, $H);
        $dark = [];
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($s, $x, $y);
                if ((($c >> 16) & 0xFF) * 0.3 + (($c >> 8) & 0xFF) * 0.59 + ($c & 0xFF) * 0.11 < 110) {
                    $dark[$y * $w + $x] = true;
                }
            }
        }
        imagedestroy($s);
        $r = max(2, (int) round(0.012 * max($w, $h)));
        $n = count($poly);
        $hit = $all = 0;
        for ($i = 0; $i < $n; $i++) {
            [$ax, $ay] = self::map($fit, $poly[$i][0], $poly[$i][1]);
            [$bx, $by] = self::map($fit, $poly[($i + 1) % $n][0], $poly[($i + 1) % $n][1]);
            $steps = max(1, (int) (hypot($bx - $ax, $by - $ay) * $k / 4));
            for ($j = 0; $j < $steps; $j++) {
                $x = (int) round(($ax + ($bx - $ax) * $j / $steps) * $k);
                $y = (int) round(($ay + ($by - $ay) * $j / $steps) * $k);
                $all++;
                for ($dy = -$r; $dy <= $r; $dy++) {
                    for ($dx = -$r; $dx <= $r; $dx++) {
                        if (isset($dark[($y + $dy) * $w + $x + $dx]) && $x + $dx >= 0 && $x + $dx < $w) {
                            $hit++;
                            break 2;
                        }
                    }
                }
            }
        }
        return $all ? $hit / $all : 0.0;
    }

    /** plan px -> picture px */
    public static function map(array $fit, float $x, float $y): array
    {
        [$u, $v] = self::turn($x - $fit['cx'], $y - $fit['cy'], $fit['rot'], $fit['mirror']);
        return [$u * $fit['scale'] + $fit['tx'], $v * $fit['scale'] + $fit['ty']];
    }

    /** a direction on the plan as it lies on the picture */
    public static function mapDir(array $fit, float $nx, float $ny): array
    {
        return self::turn($nx, $ny, $fit['rot'], $fit['mirror']);
    }

    /** the north of the house (degrees clockwise from the top of the plan) as it lies on the picture */
    public static function north(array $fit, float $north): float
    {
        return fmod(($fit['mirror'] ? -$north : $north) + $fit['rot'] + 720, 360);
    }

    /** mirrored (x -> -x) first, then turned clockwise on the screen */
    private static function turn(float $x, float $y, int $rot, bool $mirror): array
    {
        if ($mirror) {
            $x = -$x;
        }
        return match ($rot) {
            90 => [-$y, $x],
            180 => [-$x, -$y],
            270 => [$y, -$x],
            default => [$x, $y],
        };
    }

    /**
     * Normalised correlation of a (the turned cut) with b (the picture's drawing), both N x N over the same box,
     * a scaled 0.9..1.1 about the centre and shifted a few px. @return array{0: float, 1: float, 2: float, 3: float}
     * score, scale, offset of a's centre in parts of the box (x, y)
     */
    private static function match(array $a, array $b): array
    {
        $best = [-1.0, 1.0, 0.0, 0.0];
        $n = self::N;
        foreach ([0.88, 0.91, 0.94, 0.97, 1.0, 1.03, 1.06, 1.09, 1.12] as $s) {
            $as = self::resample($a, $s);
            for ($dy = -6; $dy <= 6; $dy += 2) {
                for ($dx = -6; $dx <= 6; $dx += 2) {
                    $sa = $sb = $saa = $sbb = $sab = 0.0;
                    $cnt = 0;
                    for ($y = max(0, $dy); $y < min($n, $n + $dy); $y++) {
                        $row = ($y - $dy) * $n - $dx;
                        $rb = $y * $n;
                        for ($x = max(0, $dx); $x < min($n, $n + $dx); $x++) {
                            $va = $as[$row + $x];
                            $vb = $b[$rb + $x];
                            $sa += $va;
                            $sb += $vb;
                            $saa += $va * $va;
                            $sbb += $vb * $vb;
                            $sab += $va * $vb;
                            $cnt++;
                        }
                    }
                    $den = sqrt(max(1e-12, ($saa - $sa * $sa / $cnt) * ($sbb - $sb * $sb / $cnt)));
                    $r = ($sab - $sa * $sb / $cnt) / $den;
                    if ($r > $best[0]) {
                        $best = [$r, $s, $dx / $n, $dy / $n];
                    }
                }
            }
        }
        return $best;
    }

    /** a scaled about the centre (s > 1 larger), blank outside */
    private static function resample(array $a, float $s): array
    {
        if ($s == 1.0) {
            return $a;
        }
        $n = self::N;
        $out = array_fill(0, $n * $n, 0.0);
        $c = ($n - 1) / 2;
        for ($y = 0; $y < $n; $y++) {
            $sy = (int) round(($y - $c) / $s + $c);
            if ($sy < 0 || $sy >= $n) {
                continue;
            }
            for ($x = 0; $x < $n; $x++) {
                $sx = (int) round(($x - $c) / $s + $c);
                if ($sx >= 0 && $sx < $n) {
                    $out[$y * $n + $x] = $a[$sy * $n + $sx];
                }
            }
        }
        return $out;
    }

    /** darkness 0..1 of a region stretched to N x N on white, softened by a 3 x 3 box */
    private static function grey(GdImage $img, int $x, int $y, int $w, int $h): array
    {
        $n = self::N;
        $s = imagecreatetruecolor($n, $n);
        imagefill($s, 0, 0, imagecolorallocate($s, 255, 255, 255));
        imagealphablending($s, true);
        imagecopyresampled($s, $img, 0, 0, $x, $y, $n, $n, max(1, $w), max(1, $h));
        $v = array_fill(0, $n * $n, 0.0);
        for ($j = 0; $j < $n; $j++) {
            for ($i = 0; $i < $n; $i++) {
                $c = imagecolorat($s, $i, $j);
                $v[$j * $n + $i] = 1 - ((($c >> 16) & 0xFF) * 0.3 + (($c >> 8) & 0xFF) * 0.59 + ($c & 0xFF) * 0.11) / 255;
            }
        }
        imagedestroy($s);
        $o = $v;
        for ($j = 1; $j < $n - 1; $j++) {
            for ($i = 1; $i < $n - 1; $i++) {
                $t = 0.0;
                for ($b = -1; $b <= 1; $b++) {
                    for ($a = -1; $a <= 1; $a++) {
                        $t += $v[($j + $b) * $n + $i + $a];
                    }
                }
                $o[$j * $n + $i] = $t / 9;
            }
        }
        return $o;
    }

    /** the box of what is drawn: not transparent and not near white */
    private static function inkBox(GdImage $img): ?array
    {
        $W = imagesx($img);
        $H = imagesy($img);
        $step = max(1, (int) floor(max($W, $H) / 400));
        $x0 = $W;
        $y0 = $H;
        $x1 = $y1 = -1;
        for ($y = 0; $y < $H; $y += $step) {
            for ($x = 0; $x < $W; $x += $step) {
                $c = imagecolorat($img, $x, $y);
                if (imageistruecolor($img) && (($c >> 24) & 0x7F) > 100) {
                    continue;
                }
                if (!imageistruecolor($img)) {
                    $c = imagecolorsforindex($img, $c);
                    if ($c['alpha'] > 100 || min($c['red'], $c['green'], $c['blue']) > 235) {
                        continue;
                    }
                } elseif (min(($c >> 16) & 0xFF, ($c >> 8) & 0xFF, $c & 0xFF) > 235) {
                    continue;
                }
                $x0 = min($x0, $x);
                $y0 = min($y0, $y);
                $x1 = max($x1, $x);
                $y1 = max($y1, $y);
            }
        }
        return $x1 > $x0 + 10 && $y1 > $y0 + 10 ? [$x0, $y0, min($W, $x1 + $step), min($H, $y1 + $step)] : null;
    }

    /** the apartment cut out of the floor plan (plan px box -> picture px by k), blank outside the grown outline */
    private static function cutOut(GdImage $plan, array $poly, float $k, float $x0, float $y0, float $x1, float $y1, float $grow): GdImage
    {
        $w = max(1, (int) round(($x1 - $x0) * $k));
        $h = max(1, (int) round(($y1 - $y0) * $k));
        $out = imagecreatetruecolor($w, $h);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        $mask = imagecreatetruecolor($w, $h);
        imagefill($mask, 0, 0, imagecolorallocate($mask, 0, 0, 0));
        $on = imagecolorallocate($mask, 255, 255, 255);
        $pts = [];
        foreach ($poly as $q) {
            $pts[] = (int) round(($q[0] - $x0) * $k);
            $pts[] = (int) round(($q[1] - $y0) * $k);
        }
        imagefilledpolygon($mask, $pts, $on);
        imagesetthickness($mask, max(1, (int) round(2 * $grow * $k)));
        imagepolygon($mask, $pts, $on);
        $sx = (int) round($x0 * $k);
        $sy = (int) round($y0 * $k);
        $PW = imagesx($plan);
        $PH = imagesy($plan);
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                if (!(imagecolorat($mask, $x, $y) & 0xFF)) {
                    continue;
                }
                $px = $sx + $x;
                $py = $sy + $y;
                if ($px < 0 || $py < 0 || $px >= $PW || $py >= $PH) {
                    continue;
                }
                $c = imagecolorat($plan, $px, $py);
                if ((($c >> 24) & 0x7F) > 100) {
                    continue; // transparent: blank
                }
                imagesetpixel($out, $x, $y, $c & 0xFFFFFF);
            }
        }
        imagedestroy($mask);
        return $out;
    }
}
