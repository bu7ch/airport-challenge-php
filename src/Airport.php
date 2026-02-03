<?php

declare(strict_types=1);

namespace AirportChallenge;

/**
 * EXERCICE : Implémentez cette classe
 * 
 * Gère les opérations aéroportuaires : atterrissage, décollage, capacité.
 * 
 * CONSTANTES :
 * - DEFAULT_CAPACITY = 20
 * 
 * CONSTRUCTEUR :
 * - __construct(int $capacity = self::DEFAULT_CAPACITY, ?Weather $weather = null)
 * 
 * MÉTHODES REQUISES :
 * 
 * Opérations :
 * - land(Plane $plane) : void - fait atterrir un avion
 * - takeOff(Plane $plane) : void - fait décoller un avion
 * 
 * Getters :
 * - getCapacity() : int
 * - planeCount() : int
 * - hasPlane(Plane $plane) : bool
 * - isFull() : bool
 * - getWeather() : Weather
 * 
 * Setter :
 * - setCapacity(int $capacity) : void
 * 
 * RÈGLES MÉTIER pour land():
 * 1. Refuser si orageux (RuntimeException: "Cannot land: weather is stormy")
 * 2. Refuser si plein (RuntimeException: "Cannot land: airport is full")
 * 3. Refuser si avion déjà présent (RuntimeException: "Plane is already in the airport")
 * 4. Refuser si avion déjà au sol ailleurs (RuntimeException: "Plane is already on the ground somewhere else")
 * 5. Sinon : appeler $plane->land($this) et ajouter au tableau
 * 
 * RÈGLES MÉTIER pour takeOff():
 * 1. Refuser si orageux (RuntimeException: "Cannot take off: weather is stormy")
 * 2. Refuser si avion pas dans cet aéroport (RuntimeException: "Plane is not in this airport")
 * 3. Sinon : appeler $plane->takeOff() et retirer du tableau
 * 
 * RÈGLES pour setCapacity():
 * - Refuser si nouvelle capacité < nombre d'avions actuel
 */
class Airport
{
    // TODO: Propriétés nécessaires
    // private array $planes = [];
    // private Weather $weather;
    // private int $capacity;
    
    // TODO: Constante DEFAULT_CAPACITY = 20
    
    // TODO: Implémentez toutes les méthodes requises
}