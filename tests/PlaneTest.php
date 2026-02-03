<?php

declare(strict_types=1);

namespace AirportChallenge\Tests;

use AirportChallenge\Airport;
use AirportChallenge\Plane;
use PHPUnit\Framework\TestCase;

class PlaneTest extends TestCase
{
    private Plane $plane;
    private Airport $airport;

    protected function setUp(): void
    {
        $this->plane = new Plane();
        $this->airport = $this->createMock(Airport::class);
    }

    public function testPlaneIsFlyingWhenCreated(): void
    {
        $this->assertTrue($this->plane->isFlying());
        $this->assertNull($this->plane->getCurrentAirport());
    }

    public function testPlaneCanLand(): void
    {
        $this->plane->land($this->airport);
        
        $this->assertFalse($this->plane->isFlying());
        $this->assertSame($this->airport, $this->plane->getCurrentAirport());
    }

    public function testPlaneCannotLandIfAlreadyOnGround(): void
    {
        $this->plane->land($this->airport);
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is already on the ground');
        
        $this->plane->land($this->airport);
    }

    public function testPlaneCanTakeOff(): void
    {
        $this->plane->land($this->airport);
        $this->plane->takeOff();
        
        $this->assertTrue($this->plane->isFlying());
        $this->assertNull($this->plane->getCurrentAirport());
    }

    public function testPlaneCannotTakeOffIfAlreadyFlying(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is already flying');
        
        $this->plane->takeOff();
    }

    public function testPlaneStateAfterLandingAndTakingOff(): void
    {
        $this->assertTrue($this->plane->isFlying());
        
        $this->plane->land($this->airport);
        $this->assertFalse($this->plane->isFlying());
        
        $this->plane->takeOff();
        $this->assertTrue($this->plane->isFlying());
    }
}