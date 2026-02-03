<?php

declare(strict_types=1);

namespace AirportChallenge;

/**
 * EXERCICE : Implémentez cette classe
 * 
 * Un avion peut être :
 * - En vol (flying = true)
 * - Au sol dans un aéroport (flying = false, currentAirport = Airport)
 * 
 * Méthodes requises :
 * - land(Airport $airport) : fait atterrir l'avion
 * - takeOff() : fait décoller l'avion  
 * - isFlying() : bool - retourne l'état de vol
 * - getCurrentAirport() : ?Airport - retourne l'aéroport actuel ou null
 * 
 * Règles :
 * - Un avion commence en vol (constructeur)
 * - Ne peut pas atterrir si déjà au sol (RuntimeException)
 * - Ne peut pas décoller si déjà en vol (RuntimeException)
 */

class Plane
{
    // TODO: Déclarez les propriétés nécessaires
    // private bool $flying = true;
    // private ?Airport $currentAirport = null;

    // TODO: Implémentez les méthodes
}