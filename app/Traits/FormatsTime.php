<?php

namespace App\Traits;

trait FormatsTime
{
    public function secondsToTimecode(int $s): string
    {
        return intdiv($s, 60) . ':' . str_pad($s % 60, 2, '0', STR_PAD_LEFT);
    }
}
