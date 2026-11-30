<?php

namespace App\Services\Windows;

/**
 * An apartment's outline from its svg_content (a <path>, <polygon> or <rect> in the floor's 1115 x 900 space):
 * the corners of its biggest closed shape. Curves are taken by their end points.
 */
final class SvgOutline
{
    /** @return list<array{0: float, 1: float}>|null */
    public static function parse(?string $svg): ?array
    {
        $svg = (string) $svg;
        if ($svg === '') {
            return null;
        }
        $shapes = [];
        if (preg_match_all('/\sd\s*=\s*(["\'])(.*?)\1/is', $svg, $m)) {
            foreach ($m[2] as $d) {
                $shapes = array_merge($shapes, self::path(html_entity_decode($d)));
            }
        }
        if (preg_match_all('/<polygon\b[^>]*\spoints\s*=\s*(["\'])(.*?)\1/is', $svg, $m)) {
            foreach ($m[2] as $pts) {
                $nums = self::numbers($pts);
                $poly = [];
                for ($i = 0; $i + 1 < count($nums); $i += 2) {
                    $poly[] = [$nums[$i], $nums[$i + 1]];
                }
                $shapes[] = $poly;
            }
        }
        if (preg_match_all('/<rect\b([^>]*)>/is', $svg, $m)) {
            foreach ($m[1] as $attrs) {
                $a = [];
                foreach (['x', 'y', 'width', 'height'] as $k) {
                    $a[$k] = preg_match('/\s' . $k . '\s*=\s*["\']?(-?[\d.]+)/i', ' ' . $attrs, $v) ? (float) $v[1] : 0.0;
                }
                if ($a['width'] > 0 && $a['height'] > 0) {
                    $shapes[] = [[$a['x'], $a['y']], [$a['x'] + $a['width'], $a['y']], [$a['x'] + $a['width'], $a['y'] + $a['height']], [$a['x'], $a['y'] + $a['height']]];
                }
            }
        }
        $best = null;
        $bestArea = 0.0;
        foreach ($shapes as $poly) {
            $poly = self::clean($poly);
            if (count($poly) < 3) {
                continue;
            }
            $area = WindowFinder::polyArea($poly);
            if ($area > $bestArea) {
                $best = $poly;
                $bestArea = $area;
            }
        }
        return $best;
    }

    /** the same outline gives the same hash: corners to 0.5 px, the closing duplicate dropped */
    public static function hash(array $poly): string
    {
        return sha1(implode(';', array_map(fn ($q) => (round($q[0] * 2) / 2) . ',' . (round($q[1] * 2) / 2), $poly)));
    }

    /** @return list<list<array{0: float, 1: float}>> */
    private static function path(string $d): array
    {
        preg_match_all('/([MmLlHhVvCcSsQqTtAaZz])|(-?(?:\d+\.?\d*|\.\d+)(?:[eE][-+]?\d+)?)/', $d, $tok, PREG_SET_ORDER);
        $shapes = [];
        $cur = [];
        $x = $y = 0.0;
        $sx = $sy = 0.0;
        $cmd = null;
        $args = [];
        $need = ['M' => 2, 'L' => 2, 'H' => 1, 'V' => 1, 'C' => 6, 'S' => 4, 'Q' => 4, 'T' => 2, 'A' => 7, 'Z' => 0];
        $flush = function () use (&$cmd, &$args, &$x, &$y, &$sx, &$sy, &$cur, &$shapes, $need) {
            if ($cmd === null) {
                return;
            }
            $up = strtoupper($cmd);
            $rel = $cmd !== $up;
            $n = $need[$up];
            if ($up === 'Z') {
                if (count($cur) > 2) {
                    $shapes[] = $cur;
                }
                $cur = [];
                $x = $sx;
                $y = $sy;
                return;
            }
            for ($i = 0; $i + $n <= count($args); $i += $n) {
                $a = array_slice($args, $i, $n);
                switch ($up) {
                    case 'H':
                        $x = $rel ? $x + $a[0] : $a[0];
                        break;
                    case 'V':
                        $y = $rel ? $y + $a[0] : $a[0];
                        break;
                    default:
                        $x = $rel ? $x + $a[$n - 2] : $a[$n - 2];
                        $y = $rel ? $y + $a[$n - 1] : $a[$n - 1];
                }
                if ($up === 'M' && $i === 0) {
                    if (count($cur) > 2) {
                        $shapes[] = $cur;
                    }
                    $cur = [];
                    $sx = $x;
                    $sy = $y;
                }
                $cur[] = [$x, $y];
                // more pairs after a moveto are linetos
            }
            $args = [];
        };
        foreach ($tok as $t) {
            if (($t[1] ?? '') !== '') {
                $flush();
                $cmd = $t[1];
                $args = [];
                if (strtoupper($cmd) === 'Z') {
                    $flush();
                    $cmd = null;
                }
            } else {
                $args[] = (float) $t[2];
            }
        }
        $flush();
        if (count($cur) > 2) {
            $shapes[] = $cur;
        }
        return $shapes;
    }

    private static function numbers(string $s): array
    {
        preg_match_all('/-?(?:\d+\.?\d*|\.\d+)(?:[eE][-+]?\d+)?/', $s, $m);
        return array_map('floatval', $m[0]);
    }

    /** drops repeated points (and the closing point equal to the first) */
    private static function clean(array $poly): array
    {
        $out = [];
        foreach ($poly as $q) {
            $q = [(float) $q[0], (float) $q[1]];
            if ($out && abs($out[count($out) - 1][0] - $q[0]) < 1e-6 && abs($out[count($out) - 1][1] - $q[1]) < 1e-6) {
                continue;
            }
            $out[] = $q;
        }
        if (count($out) > 1 && abs($out[0][0] - $out[count($out) - 1][0]) < 1e-6 && abs($out[0][1] - $out[count($out) - 1][1]) < 1e-6) {
            array_pop($out);
        }
        return $out;
    }
}
