<?php
namespace App\Libraries\Roistat;
final class Counter {
    public static function init():void { throw new \RuntimeException("External tracking tripwire: no network calls allowed"); }
}
