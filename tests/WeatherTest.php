<?php

declare(strict_types=1);

namespace AirportChallenge\Tests;

use AirportChallenge\Weather;
use PHPUnit\Framework\TestCase;

class WeatherTest extends TestCase
{
    public function testCanBeInstantiated(): void
    {
        $weather = new Weather();
        $this->assertInstanceOf(Weather::class, $weather);
    }

    public function testIsStormyReturnsBoolean(): void
    {
        $weather = new Weather();
        
        $result = $weather->isStormy();
        
        $this->assertIsBool($result);
    }

    public function testIsStormyCanBeStubbedToReturnTrue(): void
    {
        $weather = $this->createMock(Weather::class);
        $weather->method('isStormy')->willReturn(true);
        
        $this->assertTrue($weather->isStormy());
    }

    public function testIsStormyCanBeStubbedToReturnFalse(): void
    {
        $weather = $this->createMock(Weather::class);
        $weather->method('isStormy')->willReturn(false);
        
        $this->assertFalse($weather->isStormy());
    }

    public function testMultipleCallsReturnConsistentStubbedValue(): void
    {
        $weather = $this->createMock(Weather::class);
        $weather->method('isStormy')->willReturn(false);
        
        $this->assertFalse($weather->isStormy());
        $this->assertFalse($weather->isStormy());
        $this->assertFalse($weather->isStormy());
    }
}