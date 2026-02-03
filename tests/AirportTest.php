<?php

declare(strict_types=1);

namespace AirportChallenge\Tests;

use AirportChallenge\Airport;
use AirportChallenge\Plane;
use AirportChallenge\Weather;
use PHPUnit\Framework\TestCase;

class AirportTest extends TestCase
{
    private Airport $airport;
    private Weather $sunnyWeather;
    private Weather $stormyWeather;

    protected function setUp(): void
    {
        $this->sunnyWeather = $this->createMock(Weather::class);
        $this->sunnyWeather->method('isStormy')->willReturn(false);
        
        $this->stormyWeather = $this->createMock(Weather::class);
        $this->stormyWeather->method('isStormy')->willReturn(true);
        
        $this->airport = new Airport(Airport::DEFAULT_CAPACITY, $this->sunnyWeather);
    }

    // ==================== TESTS DE BASE ====================

    public function testAirportHasDefaultCapacity(): void
    {
        $defaultAirport = new Airport();
        $this->assertEquals(20, $defaultAirport->getCapacity());
    }

    public function testAirportCanHaveCustomCapacity(): void
    {
        $customAirport = new Airport(50, $this->sunnyWeather);
        $this->assertEquals(50, $customAirport->getCapacity());
    }

    public function testAirportStartsEmpty(): void
    {
        $this->assertEquals(0, $this->airport->planeCount());
        $this->assertFalse($this->airport->isFull());
    }

    public function testCannotCreateAirportWithNegativeCapacity(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new Airport(-1);
    }

    // ==================== TESTS D'ATTERISSAGE ====================

    public function testPlaneCanLand(): void
    {
        $plane = new Plane();
        
        $this->airport->land($plane);
        
        $this->assertEquals(1, $this->airport->planeCount());
        $this->assertTrue($this->airport->hasPlane($plane));
        $this->assertFalse($plane->isFlying());
    }

    public function testPlaneCannotLandWhenStormy(): void
    {
        $stormyAirport = new Airport(20, $this->stormyWeather);
        $plane = new Plane();
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Cannot land: weather is stormy');
        
        $stormyAirport->land($plane);
    }

    public function testPlaneCannotLandWhenAirportIsFull(): void
    {
        $smallAirport = new Airport(1, $this->sunnyWeather);
        $plane1 = new Plane();
        $plane2 = new Plane();
        
        $smallAirport->land($plane1);
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Cannot land: airport is full');
        
        $smallAirport->land($plane2);
    }

    public function testSamePlaneCannotLandTwice(): void
    {
        $plane = new Plane();
        
        $this->airport->land($plane);
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is already in the airport');
        
        $this->airport->land($plane);
    }

    public function testPlaneOnGroundCannotLandElsewhere(): void
    {
        $airport1 = new Airport(20, $this->sunnyWeather);
        $airport2 = new Airport(20, $this->sunnyWeather);
        $plane = new Plane();
        
        $airport1->land($plane);
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is already on the ground somewhere else');
        
        $airport2->land($plane);
    }

    // ==================== TESTS DE DECOLLAGE ====================

    public function testPlaneCanTakeOff(): void
    {
        $plane = new Plane();
        $this->airport->land($plane);
        
        $this->airport->takeOff($plane);
        
        $this->assertEquals(0, $this->airport->planeCount());
        $this->assertFalse($this->airport->hasPlane($plane));
        $this->assertTrue($plane->isFlying());
    }

    public function testPlaneCannotTakeOffWhenStormy(): void
    {
        $plane = new Plane();
        
        // Atterrissage par temps clair
        $mockSunny = $this->createMock(Weather::class);
        $mockSunny->method('isStormy')->willReturn(false);
        $sunnyAirport = new Airport(20, $mockSunny);
        $sunnyAirport->land($plane);
        
        // Maintenant orageux
        $stormyAirport = new Airport(20, $this->stormyWeather);
        
        // On doit ajouter l'avion manuellement pour tester la météo
        // car on ne peut pas atterrir en orageux
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Cannot take off: weather is stormy');
        
        $stormyAirport->takeOff($plane);
    }

    public function testPlaneNotInAirportCannotTakeOff(): void
    {
        $plane = new Plane();
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is not in this airport');
        
        $this->airport->takeOff($plane);
    }

    public function testPlaneCannotTakeOffFromWrongAirport(): void
    {
        $airport1 = new Airport(20, $this->sunnyWeather);
        $airport2 = new Airport(20, $this->sunnyWeather);
        $plane = new Plane();
        
        $airport1->land($plane);
        
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Plane is not in this airport');
        
        $airport2->takeOff($plane);
    }

    // ==================== TESTS DE CAPACITÉ ====================

    public function testIsFullReturnsTrueWhenFull(): void
    {
        $tinyAirport = new Airport(1, $this->sunnyWeather);
        $plane = new Plane();
        
        $this->assertFalse($tinyAirport->isFull());
        
        $tinyAirport->land($plane);
        
        $this->assertTrue($tinyAirport->isFull());
    }

    public function testCanChangeCapacity(): void
    {
        $this->airport->setCapacity(30);
        $this->assertEquals(30, $this->airport->getCapacity());
    }

    public function testCannotReduceCapacityBelowCurrentPlaneCount(): void
    {
        $plane = new Plane();
        $this->airport->land($plane);
        
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('New capacity cannot be less than current number of planes');
        
        $this->airport->setCapacity(0);
    }

    // ==================== TESTS D'INTÉGRATION ====================

    public function testFullLandingAndTakeOffSequence(): void
    {
        $plane1 = new Plane();
        $plane2 = new Plane();
        
        $this->airport->land($plane1);
        $this->airport->land($plane2);
        $this->assertEquals(2, $this->airport->planeCount());
        
        $this->airport->takeOff($plane1);
        $this->assertEquals(1, $this->airport->planeCount());
        $this->assertFalse($this->airport->hasPlane($plane1));
        $this->assertTrue($this->airport->hasPlane($plane2));
        
        $this->airport->land($plane1);
        $this->assertEquals(2, $this->airport->planeCount());
    }

    public function testMultiplePlanesOperations(): void
    {
        $planes = [];
        for ($i = 0; $i < 5; $i++) {
            $planes[] = new Plane();
        }
        
        foreach ($planes as $plane) {
            $this->airport->land($plane);
        }
        
        $this->assertEquals(5, $this->airport->planeCount());
        
        $this->airport->takeOff($planes[0]);
        $this->airport->takeOff($planes[2]);
        
        $this->assertEquals(3, $this->airport->planeCount());
        $this->assertFalse($this->airport->hasPlane($planes[0]));
        $this->assertTrue($this->airport->hasPlane($planes[1]));
        $this->assertFalse($this->airport->hasPlane($planes[2]));
    }

    public function testPlaneCountIsConsistent(): void
    {
        $plane = new Plane();
        
        $this->assertEquals(0, $this->airport->planeCount());
        
        $this->airport->land($plane);
        $this->assertEquals(1, $this->airport->planeCount());
        
        $this->airport->takeOff($plane);
        $this->assertEquals(0, $this->airport->planeCount());
    }

    // ==================== TESTS EDGE CASES ====================

    public function testAirportWithZeroCapacity(): void
    {
        $zeroCapacityAirport = new Airport(0, $this->sunnyWeather);
        $plane = new Plane();
        
        $this->assertTrue($zeroCapacityAirport->isFull());
        
        $this->expectException(\RuntimeException::class);
        $zeroCapacityAirport->land($plane);
    }
}