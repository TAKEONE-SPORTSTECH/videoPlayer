<?php

namespace Tests\Unit;

use App\Traits\FormatsTime;
use PHPUnit\Framework\TestCase;

class FormatsTimeTest extends TestCase
{
    use FormatsTime;

    public function test_zero_seconds(): void
    {
        $this->assertSame('0:00', $this->secondsToTimecode(0));
    }

    public function test_single_digit_seconds_are_padded(): void
    {
        $this->assertSame('0:05', $this->secondsToTimecode(5));
    }

    public function test_exactly_one_minute(): void
    {
        $this->assertSame('1:00', $this->secondsToTimecode(60));
    }

    public function test_minutes_and_seconds(): void
    {
        $this->assertSame('2:30', $this->secondsToTimecode(150));
    }

    public function test_single_digit_seconds_within_a_minute_are_padded(): void
    {
        $this->assertSame('1:09', $this->secondsToTimecode(69));
    }

    public function test_large_value(): void
    {
        $this->assertSame('10:00', $this->secondsToTimecode(600));
    }
}
