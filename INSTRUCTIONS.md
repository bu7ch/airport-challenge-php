# Guide TDD - Airport Challenge

## Étape 1 : Configuration

```bash
composer install
./vendor/bin/phpunit --version
```

## Étape 2 : Ordre d'implémentation suggéré

### 1. Commencer par Plane (le plus simple)

Fichier : `src/Plane.php`

**User Stories couvertes :** US-1, US-2 (partiellement)

À implémenter :
- `isFlying()` : retourne true si l'avion est en vol
- `land(Airport $airport)` : fait atterrir l'avion
- `takeOff()` : fait décoller l'avion  
- `getCurrentAirport()` : retourne l'aéroport actuel ou null

Contraintes :
- Un avion commence en vol (`flying = true`)
- Ne peut pas atterrir si déjà au sol (RuntimeException)
- Ne peut pas décoller si déjà en vol (RuntimeException)

---

### 2. Implémenter Weather

Fichier : `src/Weather.php`

**User Stories couvertes :** US-5, US-6 (partiellement)

À implémenter :
- `isStormy()` : retourne true si orageux (20% probabilité), false si ensoleillé (80%)

Astuce : Utilisez `mt_rand(1, 100) <= 20` pour 20% de chance
ou `Random\Randomizer` pour PHP 8.2+

---

### 3. Implémenter Airport (le plus complexe)

Fichier : `src/Airport.php`

**User Stories couvertes :** Toutes (US-1 à US-6)

Constructeur :
- Paramètre optionnel `capacity` (défaut: 20) → **US-4**
- Paramètre optionnel `Weather` (pour l'injection dans les tests)

Méthodes à implémenter :

#### `land(Plane $plane)` - **US-1, US-3, US-6**
Règles métier :
1. Refuser si orageux (**US-6**)  
   → `RuntimeException: "Cannot land: weather is stormy"`
2. Refuser si plein (**US-3**)  
   → `RuntimeException: "Cannot land: airport is full"`
3. Refuser si avion déjà présent  
   → `RuntimeException: "Plane is already in the airport"`
4. Refuser si avion déjà au sol ailleurs  
   → `RuntimeException: "Plane is already on the ground somewhere else"`
5. Sinon : appeler `$plane->land($this)` et ajouter au tableau

#### `takeOff(Plane $plane)` - **US-2, US-5**
Règles métier :
1. Refuser si orageux (**US-5**)  
   → `RuntimeException: "Cannot take off: weather is stormy"`
2. Refuser si avion pas dans cet aéroport  
   → `RuntimeException: "Plane is not in this airport"`
3. Sinon : appeler `$plane->takeOff()` et retirer du tableau

#### Méthodes utilitaires

| Méthode | Description | User Story |
|---------|-------------|------------|
| `isFull()` : bool | Vérifie si capacité atteinte | **US-3** |
| `hasPlane(Plane $plane)` : bool | Vérifie si avion présent | **US-2** |
| `planeCount()` : int | Nombre d'avions actuels | - |
| `getCapacity()` : int | Retourne la capacité | **US-4** |
| `setCapacity(int $capacity)` : void | Modifie la capacité | **US-4** |
| `getWeather()` : Weather | Pour les tests | - |

Règles pour `setCapacity()` :
- Refuser si nouvelle capacité < nombre d'avions actuel
- `InvalidArgumentException: "New capacity cannot be less than current number of planes"`

---

## Étape 3 : Gestion des erreurs

Lancer des exceptions appropriées :

```php
throw new \RuntimeException('Message descriptif');
throw new \InvalidArgumentException('Message pour args invalides');
```

---

## Étape 4 : Tests à faire passer

Voir les fichiers dans `tests/` - ne pas les modifier !

Commandes utiles :
```bash
# Un test spécifique
./vendor/bin/phpunit --filter testPlaneCanLand

# Avec output détaillé
./vendor/bin/phpunit --testdox

# Couverture de code
./vendor/bin/phpunit --coverage-html coverage
```

---

## Checklist de validation des User Stories

| US | Description | Test associé | Statut |
|----|-------------|--------------|--------|
| US-1 | Atterrir un avion | `testPlaneCanLand` | ⬜ |
| US-2 | Faire décoller un avion | `testPlaneCanTakeOff` | ⬜ |
| US-3 | Empêcher si plein | `testPlaneCannotLandWhenAirportIsFull` | ⬜ |
| US-4 | Capacité modifiable | `testAirportCanHaveCustomCapacity` | ⬜ |
| US-5 | Pas de décollage si orageux | `testPlaneCannotTakeOffWhenStormy` | ⬜ |
| US-6 | Pas d'atterrissage si orageux | `testPlaneCannotLandWhenStormy` | ⬜ |

---

## Conseils

1. **Lisez les tests d'abord** - ils définissent le comportement attendu
2. **Commencez simple** - faites passer un test à la fois
3. **Utilisez les mocks** - regardez comment `Weather` est mocké dans les tests
4. **Types stricts** - ajoutez `declare(strict_types=1);` en haut de chaque fichier
5. **Types des paramètres** - utilisez les type hints PHP 8

Bonne pratique TDD ! 🚀
