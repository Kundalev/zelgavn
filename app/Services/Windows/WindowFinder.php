<?php

namespace App\Services\Windows;

use GdImage;

/**
 * Finds the windows of the apartments on a floor plan image (W-13).
 *
 * A port of the reference reader of the 3D genplan (zelgavan-genplan-3d: tools/rooms.py windows() and
 * tools/exteriors.py flatWin), checked against its 2 275 windows on 211 plans.
 *
 * The plan space is the floor's SVG space, 1115 x 900; an image of another size is read at its own resolution and
 * brought to it. Masks are lists of row strings, one byte per pixel ("\1" set, "\0" not).
 *
 *  wall    dark, low-saturation, opaque pixels; thin lines and room numbers removed by an opening
 *  inside  everything the picture paints (alpha > 24): the outside of the building is transparent
 *  body    the building: walls closed over window gaps (~2.6 m) and filled
 *
 * A window is a gap in a wall along the apartment's outline: a band 0.55 m to each side of the outline has no wall
 * pixel, there is wall at both ends, 0.5-7.5 m long, and the outline there has the outside of the picture within
 * 1.2 m on one side. Its outward side is the side away from the apartment; a gap that opens into the building
 * (the body still there 1.2, 3 and 5 m out: a corridor, the stairs) is no window.
 */
final class WindowFinder
{
    public const PW = 1115;
    public const PH = 900;

    /**
     * @param array<int|string, list<array{0: float, 1: float}>> $flats apartment outlines in plan space
     * @param float $s metres per plan px
     * @return array<int|string, list<array{a: array{0: float, 1: float}, b: array{0: float, 1: float}, n: array{0: float, 1: float}, k: string}>>
     *         per apartment its windows: ends a, b and the outward normal n in plan px, k "window" or "door" (to a balcony)
     */
    public function find(GdImage $img, array $flats, float $s, ?float $sBody = null): array
    {
        [$wall, $white, $inside] = $this->masks($img, $s);
        $box = self::box($flats);
        $sb = $sBody ?? $s;
        $body = $this->body($wall, $sb, $box);
        if ($body !== null) {
            $body = $this->dropSlivers($body, $sb);
        }
        $out = [];
        foreach ($flats as $key => $poly) {
            $found = [];
            foreach ($this->windows($poly, $wall, $inside, $s) as $w) {
                $flag = $body === null ? 1 : $this->flag($w, $poly, $body, $sb);
                if ($flag === 0) {
                    continue;
                }
                if ($flag === 2) {
                    $w['n'] = [-$w['n'][0], -$w['n'][1]];
                }
                $found[] = $w;
            }
            $out[$key] = $found;
        }
        return $out;
    }

    /**
     * @param float|null $s metres per plan px: on plans drawn large the glass line in a window gap is 3 px thick and
     *                      would stay as wall (W-21, 7.16 entrance 3 at 0.0186 m/px); the opening then grows to 0.07 m
     * @return array{0: list<string>, 1: list<string>, 2: list<string>} wall, white, inside at PW x PH
     */
    public function masks(GdImage $img, ?float $s = null): array
    {
        if (!imageistruecolor($img)) {
            imagepalettetotruecolor($img);
        }
        $w = imagesx($img);
        $h = imagesy($img);
        $k = $w / self::PW;
        $wall = $white = $inside = [];
        for ($y = 0; $y < $h; $y++) {
            $rw = $rh = $ri = str_repeat("\0", $w);
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($img, $x, $y);
                $a7 = ($c >> 24) & 0x7F; // GD: 0 opaque .. 127 transparent; 8-bit alpha > 24 is a7 <= 115, > 150 is a7 <= 52
                if ($a7 > 115) {
                    continue;
                }
                $ri[$x] = "\1";
                if ($a7 > 52) {
                    continue;
                }
                $r = ($c >> 16) & 0xFF;
                $g = ($c >> 8) & 0xFF;
                $b = $c & 0xFF;
                $mx = max($r, $g, $b);
                $mn = min($r, $g, $b);
                if ($mx < 108 && $mx - $mn < 34) {
                    $rw[$x] = "\1";
                }
                if ($mn > 236) {
                    $rh[$x] = "\1";
                }
            }
            $wall[] = $rw;
            $white[] = $rh;
            $inside[] = $ri;
        }
        $ko = max(3, (int) self::round(3 * $k), $s ? (int) self::round(0.07 / $s * $k) : 0);
        $wall = self::open($wall, $w, $h, $ko);
        $wall = self::keepComponents($wall, $w, $h, 70 * $k * $k);
        if ($w !== self::PW || $h !== self::PH) {
            return self::areaResize([$wall, $white, $inside], $w, $h, [0.2, 0.6, 0.5]);
        }
        return [$wall, $white, $inside];
    }

    /**
     * The building's body: its walls (within a metre of the apartments' box) closed over window and door gaps
     * (up to ~2.6 m), then filled; the biggest part.
     *
     * @param list<string> $wall
     * @param array{0: int, 1: int, 2: int, 3: int}|null $box
     * @return list<string>|null
     */
    public function body(array $wall, float $s, ?array $box): ?array
    {
        $W = self::PW;
        $H = self::PH;
        $k = max(3, ((int) self::round(2.6 / $s)) | 1);
        $w0 = $wall;
        if ($box !== null) {
            $m = (int) self::round(1.0 / $s);
            $x0 = max(0, $box[0] - $m);
            $x1 = min($W, $box[2] + $m);
            $y0 = max(0, $box[1] - $m);
            $y1 = min($H, $box[3] + $m);
            for ($y = 0; $y < $H; $y++) {
                if ($y < $y0 || $y >= $y1 || $x1 <= $x0) {
                    $w0[$y] = str_repeat("\0", $W);
                } else {
                    $w0[$y] = str_repeat("\0", $x0) . substr($wall[$y], $x0, $x1 - $x0) . str_repeat("\0", $W - $x1);
                }
            }
        }
        // padded first: at the picture's edge an erosion keeps what the dilation spread there
        $pw = $W + 2 * $k;
        $ph = $H + 2 * $k;
        $padded = self::pad($w0, $W, $k);
        $closed = self::morph(self::morph($padded, $pw, $ph, $k, $k, false), $pw, $ph, $k, $k, true);
        $closed = array_map(fn ($r) => substr($r, $k, $W), array_slice($closed, $k, $H));
        // fill: everything not reached from the corner through the free space (4-connected)
        $f = self::pad($closed, $W, 2);
        $fw = $W + 4;
        $fh = $H + 4;
        $free = array_map(fn ($r) => strtr($r, "\0\1", "\1\0"), $f);
        [$runs, $root, $area] = self::runComponents($free, $fw, $fh, false);
        $bg = null;
        foreach ($runs[0] as $i => $run) {
            if ($run[0] === 0) {
                $bg = self::ufind($root, $run[2]);
                break;
            }
        }
        $body = [];
        for ($y = 2; $y < $fh - 2; $y++) {
            $row = str_repeat("\1", $fw);
            foreach ($runs[$y] as $run) {
                if ($bg !== null && self::ufind($root, $run[2]) === $bg) {
                    $row = substr_replace($row, str_repeat("\0", $run[1] - $run[0] + 1), $run[0], $run[1] - $run[0] + 1);
                }
            }
            $body[] = substr($row, 2, $W);
        }
        return self::biggest($body, $W, $H);
    }

    /**
     * Lines drawn on the building's edge thinner than a wall (a balcony's frame, the railing across a loggia's
     * mouth): opened away, the biggest part kept, unless the other parts are more than lines (over 1 m2).
     *
     * @param list<string> $body
     * @return list<string>
     */
    public function dropSlivers(array $body, float $s): array
    {
        $k = max(3, ((int) self::round(0.25 / $s)) | 1);
        $opened = self::open($body, self::PW, self::PH, $k);
        [$runs, $root, $area] = self::runComponents($opened, self::PW, self::PH, true);
        if (!$area) {
            return $body;
        }
        $big = array_keys($area, max($area))[0];
        if ((array_sum($area) - $area[$big]) * $s * $s > 1.0) {
            return $body;
        }
        return self::rowsOf($runs, $root, self::PW, self::PH, fn ($r) => $r === $big);
    }

    /**
     * Openings in the outer wall along an apartment's outline (rooms.py windows()); n is the side the picture ends
     * on (or a balcony starts soonest), not yet checked against the apartment.
     *
     * @param list<array{0: float, 1: float}> $poly
     * @param list<string> $wall
     * @param list<string> $inside
     * @return list<array{a: array{0: float, 1: float}, b: array{0: float, 1: float}, n: array{0: float, 1: float}, k: string}>
     */
    public function windows(array $poly, array $wall, array $inside, float $s): array
    {
        $out = [];
        $n = count($poly);
        $W = self::PW;
        $H = self::PH;
        $band = 0.55 / $s;
        $wallNear = function (float $qx, float $qy, float $nx, float $ny) use ($wall, $band, $W, $H): bool {
            foreach (self::arange(-$band, $band, 1.0) as $off) {
                $yi = (int) self::round($qy + $ny * $off);
                $xi = (int) self::round($qx + $nx * $off);
                if ($yi >= 0 && $yi < $H && $xi >= 0 && $xi < $W && $wall[$yi][$xi] === "\1") {
                    return true;
                }
            }
            return false;
        };
        $outsideAt = function (float $qx, float $qy) use ($inside, $W, $H): bool {
            $yi = (int) self::round($qy);
            $xi = (int) self::round($qx);
            return !($yi >= 0 && $yi < $H && $xi >= 0 && $xi < $W) || $inside[$yi][$xi] !== "\1";
        };
        for ($k = 0; $k < $n; $k++) {
            [$ax, $ay] = [(float) $poly[$k][0], (float) $poly[$k][1]];
            [$bx, $by] = [(float) $poly[($k + 1) % $n][0], (float) $poly[($k + 1) % $n][1]];
            $L = hypot($bx - $ax, $by - $ay);
            if ($L * $s < 0.7) {
                continue;
            }
            $tx = ($bx - $ax) / $L;
            $ty = ($by - $ay) / $L;
            $nx = $ty;
            $ny = -$tx;
            $mx = ($ax + $bx) / 2;
            $my = ($ay + $by) / 2;
            $d1 = $d2 = 1e9;
            foreach (self::arange(1, 1.2 / $s, 1) as $o) {
                if ($outsideAt($mx + $nx * $o, $my + $ny * $o)) {
                    $d1 = $o;
                    break;
                }
            }
            foreach (self::arange(1, 1.2 / $s, 1) as $o) {
                if ($outsideAt($mx - $nx * $o, $my - $ny * $o)) {
                    $d2 = $o;
                    break;
                }
            }
            if (min($d1, $d2) > 1e8) {
                continue; // an inner edge (between flats or towards the corridor)
            }
            if ($d2 < $d1) {
                $nx = -$nx;
                $ny = -$ny;
            }
            $run = [];
            foreach (self::arange(0.12 / $s, $L - 0.12 / $s, max(1.0, 0.05 / $s)) as $d) {
                $run[] = [$d, !$wallNear($ax + $tx * $d, $ay + $ty * $d, $nx, $ny)];
            }
            $run[] = [$L, false];
            $seg = null;
            foreach ($run as [$d, $ok]) {
                if ($ok && $seg === null) {
                    $seg = [$d, $d];
                } elseif ($ok) {
                    $seg[1] = $d;
                } elseif ($seg !== null) {
                    // a window is a gap in a wall: walls at both ends, not a whole open side (a terrace's railing)
                    $len = ($seg[1] - $seg[0]) * $s;
                    if ($len >= 0.5 && $len <= 7.5
                        && $wallNear($ax + $tx * ($seg[0] - 0.3 / $s), $ay + $ty * ($seg[0] - 0.3 / $s), $nx, $ny)
                        && $wallNear($ax + $tx * ($seg[1] + 0.3 / $s), $ay + $ty * ($seg[1] + 0.3 / $s), $nx, $ny)) {
                        $c = ($seg[0] + $seg[1]) / 2;
                        $yi = (int) self::round($ay + $ty * $c + $ny * 1.3 / $s);
                        $xi = (int) self::round($ax + $tx * $c + $nx * 1.3 / $s);
                        $balcony = $yi >= 0 && $yi < $H && $xi >= 0 && $xi < $W && $inside[$yi][$xi] === "\1";
                        $out[] = [
                            'a' => [round($ax + $tx * $seg[0], 1), round($ay + $ty * $seg[0], 1)],
                            'b' => [round($ax + $tx * $seg[1], 1), round($ay + $ty * $seg[1], 1)],
                            'n' => [round($nx, 3) + 0.0, round($ny, 3) + 0.0],
                            'k' => $balcony ? 'door' : 'window',
                        ];
                    }
                    $seg = null;
                }
            }
        }
        return $out;
    }

    /**
     * exteriors.py flatWin: 1 the window opens outside as read, 2 outside but its normal points into the apartment
     * (flip it), 0 it opens into the building (a corridor, the stairs): no window.
     *
     * @param array{a: array{0: float, 1: float}, b: array{0: float, 1: float}, n: array{0: float, 1: float}} $w
     * @param list<array{0: float, 1: float}> $poly
     * @param list<string> $body
     */
    public function flag(array $w, array $poly, array $body, float $s): int
    {
        $cx = ($w['a'][0] + $w['b'][0]) / 2;
        $cy = ($w['a'][1] + $w['b'][1]) / 2;
        [$nx, $ny] = $w['n'];
        $inBody = function (float $qx, float $qy) use ($body): bool {
            $yi = (int) self::round($qy);
            $xi = (int) self::round($qx);
            return $yi >= 0 && $yi < self::PH && $xi >= 0 && $xi < self::PW && $body[$yi][$xi] === "\1";
        };
        $d = 0.4 / $s;
        $fin = self::insidePoly($poly, $cx - $nx * $d, $cy - $ny * $d);
        $fout = self::insidePoly($poly, $cx + $nx * $d, $cy + $ny * $d);
        if ($fout && !$fin) {
            $flip = true;
        } elseif ($fout === $fin) {
            $flip = $inBody($cx + $nx * 1.2 / $s, $cy + $ny * 1.2 / $s) && !$inBody($cx - $nx * 1.2 / $s, $cy - $ny * 1.2 / $s);
        } else {
            $flip = false;
        }
        if ($flip) {
            $nx = -$nx;
            $ny = -$ny;
        }
        foreach ([1.2, 3.0, 5.0] as $m) {
            if (!$inBody($cx + $nx * $m / $s, $cy + $ny * $m / $s)) {
                return $flip ? 2 : 1;
            }
        }
        return 0;
    }

    /** Metres per plan px from the apartments' areas, as the reference reader: sqrt(m2 / px2) x 0.97. */
    public static function scale(array $flats, array $areas): ?float
    {
        $pa = 0.0;
        $m2 = 0.0;
        foreach ($flats as $key => $poly) {
            if (!isset($areas[$key]) || $areas[$key] <= 0) {
                continue;
            }
            $pa += self::polyArea($poly);
            $m2 += (float) $areas[$key];
        }
        return $pa > 0 && $m2 > 0 ? sqrt($m2 / $pa) * 0.97 : null;
    }

    public static function polyArea(array $p): float
    {
        $a = 0.0;
        $n = count($p);
        for ($i = 0; $i < $n; $i++) {
            $j = ($i + 1) % $n;
            $a += $p[$i][0] * $p[$j][1] - $p[$j][0] * $p[$i][1];
        }
        return abs($a) / 2;
    }

    /** strictly inside (a point on the outline is not), as cv2.pointPolygonTest(...) > 0 */
    public static function insidePoly(array $p, float $x, float $y): bool
    {
        $n = count($p);
        $in = false;
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            [$xi, $yi] = $p[$i];
            [$xj, $yj] = $p[$j];
            // on the edge
            $cross = ($xj - $xi) * ($y - $yi) - ($yj - $yi) * ($x - $xi);
            if (abs($cross) < 1e-9 && $x >= min($xi, $xj) - 1e-9 && $x <= max($xi, $xj) + 1e-9 && $y >= min($yi, $yj) - 1e-9 && $y <= max($yi, $yj) + 1e-9) {
                return false;
            }
            if (($yi > $y) !== ($yj > $y) && $x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi) {
                $in = !$in;
            }
        }
        return $in;
    }

    /** the apartments' box in plan px: [x0, y0, x1, y1] as the reference (ints, max + 1) */
    private static function box(array $flats): ?array
    {
        $xs = $ys = [];
        foreach ($flats as $poly) {
            foreach ($poly as $q) {
                $xs[] = $q[0];
                $ys[] = $q[1];
            }
        }
        if (!$xs) {
            return null;
        }
        return [(int) min($xs), (int) min($ys), (int) max($xs) + 1, (int) max($ys) + 1];
    }

    /** Python's round(): half to even (the reference samples pixels at .5 coordinates) */
    private static function round(float $v): float
    {
        return round($v, 0, PHP_ROUND_HALF_EVEN);
    }

    /** numpy.arange(start, stop, step) */
    private static function arange(float $start, float $stop, float $step): array
    {
        $n = (int) ceil(($stop - $start) / $step);
        $out = [];
        for ($i = 0; $i < $n; $i++) {
            $out[] = $start + $i * $step;
        }
        return $out;
    }

    // --- binary masks as row strings ---

    /** @return list<array{0: int, 1: int}> runs of set pixels [x0, x1] */
    private static function runs(string $row): array
    {
        $out = [];
        $w = strlen($row);
        $x = strcspn($row, "\1");
        while ($x < $w) {
            $l = strspn($row, "\1", $x);
            $out[] = [$x, $x + $l - 1];
            $x += $l;
            $x += strcspn($row, "\1", $x);
        }
        return $out;
    }

    private static function rowOf(array $runs, int $w): string
    {
        $row = '';
        $x = 0;
        foreach ($runs as [$s, $e]) {
            $row .= str_repeat("\0", $s - $x) . str_repeat("\1", $e - $s + 1);
            $x = $e + 1;
        }
        return $row . str_repeat("\0", $w - $x);
    }

    /**
     * One row through a k-wide window anchored as OpenCV (k / 2): erosion keeps a pixel whose whole window is set
     * (outside the row counts as set), dilation one whose window has any set pixel.
     */
    private static function rowPass(string $row, int $w, int $k, bool $erode): string
    {
        $a = intdiv($k, 2);
        $b = $k - 1 - $a;
        $out = [];
        foreach (self::runs($row) as [$s, $e]) {
            if ($erode) {
                $s2 = $s === 0 ? 0 : $s + $a;
                $e2 = $e === $w - 1 ? $w - 1 : $e - $b;
            } else {
                $s2 = max(0, $s - $b);
                $e2 = min($w - 1, $e + $a);
            }
            if ($s2 > $e2) {
                continue;
            }
            if ($out && $s2 <= $out[count($out) - 1][1] + 1) {
                $out[count($out) - 1][1] = max($out[count($out) - 1][1], $e2);
            } else {
                $out[] = [$s2, $e2];
            }
        }
        return self::rowOf($out, $w);
    }

    private static function transpose(array $rows, int $w, int $h): array
    {
        $cols = array_fill(0, $w, str_repeat("\0", $h));
        foreach ($rows as $y => $row) {
            foreach (self::runs($row) as [$s, $e]) {
                for ($x = $s; $x <= $e; $x++) {
                    $cols[$x][$y] = "\1";
                }
            }
        }
        return $cols;
    }

    /** a kx x ky rectangle, separable: rows, then columns */
    private static function morph(array $rows, int $w, int $h, int $kx, int $ky, bool $erode): array
    {
        $rows = array_map(fn ($r) => self::rowPass($r, $w, $kx, $erode), $rows);
        $cols = self::transpose($rows, $w, $h);
        $cols = array_map(fn ($c) => self::rowPass($c, $h, $ky, $erode), $cols);
        return self::transpose($cols, $h, $w);
    }

    private static function open(array $rows, int $w, int $h, int $k): array
    {
        return self::morph(self::morph($rows, $w, $h, $k, $k, true), $w, $h, $k, $k, false);
    }

    private static function pad(array $rows, int $w, int $p): array
    {
        $z = str_repeat("\0", $w + 2 * $p);
        $out = array_fill(0, $p, $z);
        foreach ($rows as $r) {
            $out[] = str_repeat("\0", $p) . $r . str_repeat("\0", $p);
        }
        return array_merge($out, array_fill(0, $p, $z));
    }

    /**
     * Connected parts by runs and union-find.
     *
     * @return array{0: list<list<array{0: int, 1: int, 2: int}>>, 1: array<int, int>, 2: array<int, int>}
     *         runs per row [x0, x1, id], the union-find parents, the area of every root
     */
    private static function runComponents(array $rows, int $w, int $h, bool $eight): array
    {
        $root = [];
        $runs = [];
        $id = 0;
        $prev = [];
        $g = $eight ? 1 : 0;
        for ($y = 0; $y < $h; $y++) {
            $cur = [];
            $j = 0;
            $np = count($prev);
            foreach (self::runs($rows[$y]) as [$s, $e]) {
                $me = $id++;
                $root[$me] = $me;
                while ($j < $np && $prev[$j][1] + $g < $s) {
                    $j++;
                }
                for ($i = $j; $i < $np && $prev[$i][0] <= $e + $g; $i++) {
                    $ra = self::ufind($root, $me);
                    $rb = self::ufind($root, $prev[$i][2]);
                    if ($ra !== $rb) {
                        $root[max($ra, $rb)] = min($ra, $rb);
                    }
                }
                $cur[] = [$s, $e, $me];
            }
            $runs[$y] = $cur;
            $prev = $cur;
        }
        $area = [];
        foreach ($runs as $row) {
            foreach ($row as [$s, $e, $r]) {
                $r = self::ufind($root, $r);
                $area[$r] = ($area[$r] ?? 0) + $e - $s + 1;
            }
        }
        return [$runs, $root, $area];
    }

    private static function ufind(array &$root, int $i): int
    {
        while ($root[$i] !== $i) {
            $root[$i] = $root[$root[$i]];
            $i = $root[$i];
        }
        return $i;
    }

    private static function rowsOf(array $runs, array $root, int $w, int $h, callable $keep): array
    {
        $out = [];
        for ($y = 0; $y < $h; $y++) {
            $sel = [];
            foreach ($runs[$y] as [$s, $e, $r]) {
                if ($keep(self::ufind($root, $r))) {
                    $sel[] = [$s, $e];
                }
            }
            $out[] = self::rowOf($sel, $w);
        }
        return $out;
    }

    private static function keepComponents(array $rows, int $w, int $h, float $minArea): array
    {
        [$runs, $root, $area] = self::runComponents($rows, $w, $h, true);
        return self::rowsOf($runs, $root, $w, $h, fn ($r) => $area[$r] >= $minArea);
    }

    private static function biggest(array $rows, int $w, int $h): ?array
    {
        [$runs, $root, $area] = self::runComponents($rows, $w, $h, true);
        if (!$area) {
            return null;
        }
        $big = array_keys($area, max($area))[0];
        return self::rowsOf($runs, $root, $w, $h, fn ($r) => $r === $big);
    }

    /**
     * Masks of a picture of another size brought to PW x PH by area (cv2.INTER_AREA), then thresholded.
     *
     * @param list<list<string>> $masks
     * @param list<float> $cut
     * @return list<list<string>>
     */
    private static function areaResize(array $masks, int $w, int $h, array $cut): array
    {
        $wx = self::areaWeights($w, self::PW);
        $wy = self::areaWeights($h, self::PH);
        $toDst = []; // source row => [[dst row, weight], ...]
        foreach ($wy as $dy => $list) {
            foreach ($list as [$sy, $wt]) {
                $toDst[$sy][] = [$dy, $wt];
            }
        }
        $out = [];
        foreach ($masks as $mi => $rows) {
            $acc = array_fill(0, self::PH, null);
            for ($sy = 0; $sy < $h; $sy++) {
                if (empty($toDst[$sy])) {
                    continue;
                }
                $row = $rows[$sy];
                if (strpos($row, "\1") === false) {
                    continue;
                }
                $line = array_fill(0, self::PW, 0.0);
                foreach ($wx as $dx => $list) {
                    $v = 0.0;
                    foreach ($list as [$sx, $wt]) {
                        if ($row[$sx] === "\1") {
                            $v += $wt;
                        }
                    }
                    $line[$dx] = $v;
                }
                foreach ($toDst[$sy] as [$dy, $wt]) {
                    if ($acc[$dy] === null) {
                        $acc[$dy] = array_fill(0, self::PW, 0.0);
                    }
                    foreach ($line as $dx => $v) {
                        if ($v > 0) {
                            $acc[$dy][$dx] += $v * $wt;
                        }
                    }
                }
            }
            $res = [];
            foreach ($acc as $dy => $line) {
                $r = str_repeat("\0", self::PW);
                if ($line !== null) {
                    foreach ($line as $dx => $v) {
                        if ($v > $cut[$mi]) {
                            $r[$dx] = "\1";
                        }
                    }
                }
                $res[] = $r;
            }
            $out[] = $res;
        }
        return $out;
    }

    private static function areaWeights(int $src, int $dst): array
    {
        $scale = $src / $dst;
        $out = [];
        for ($i = 0; $i < $dst; $i++) {
            $f0 = $i * $scale;
            $f1 = $f0 + $scale;
            $list = [];
            for ($j = (int) floor($f0); $j < min($src, (int) ceil($f1)); $j++) {
                $ov = min($f1, $j + 1) - max($f0, $j);
                if ($ov > 1e-9) {
                    $list[] = [$j, $ov / $scale];
                }
            }
            $out[] = $list;
        }
        return $out;
    }
}
