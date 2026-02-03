# 🛫 Airport Challenge (PHP 8)

Exercice de **Test Driven Development (TDD)** en PHP 8.

## Objectif

Implémenter la logique de contrôle du trafic aérien à l'aéroport en suivant les **6 User Stories** fournies.

## 📋 User Stories (Récits Utilisateurs)

### **US-1 : Atterrir un avion**
**En tant que** contrôleur aérien  
**Je veux** pouvoir donner l'instruction à un avion d'atterrir à l'aéroport  
**Afin de** pouvoir transporter des passagers vers leur destination  

---

### **US-2 : Faire décoller un avion**
**En tant que** contrôleur aérien  
**Je veux** pouvoir donner l'instruction à un avion de décoller de l'aéroport et confirmer qu'il n'est plus dans l'aéroport  
**Afin de** pouvoir transporter des passagers vers leur destination  

---

### **US-3 : Empêcher l'atterrissage si l'aéroport est plein**
**En tant que** contrôleur aérien  
**Pour** garantir la sécurité  
**Je veux** empêcher l'atterrissage quand l'aéroport est plein  

---

### **US-4 : Capacité par défaut modifiable**
**En tant que** concepteur du système  
**Afin de** ce que le logiciel puisse être utilisé pour différents aéroports  
**Je veux** une capacité d'aéroport par défaut qui peut être surchargée si nécessaire  

---

### **US-5 : Empêcher le décollage par mauvais temps**
**En tant que** contrôleur aérien  
**Pour** garantir la sécurité  
**Je veux** empêcher le décollage quand le temps est orageux  

---

### **US-6 : Empêcher l'atterrissage par mauvais temps**
**En tant que** contrôleur aérien  
**Pour** garantir la sécurité  
**Je veux** empêcher l'atterrissage quand le temps est orageux  

---

## 🚀 Démarrage

```bash
# 1. Installer les dépendances
composer install

# 2. Lancer les tests (doivent échouer au début)
composer test

# 3. Implémenter les méthodes dans src/
# 4. Relancer les tests jusqu'à ce qu'ils passent tous !
```

## 📁 Structure

`src/Plane.php` - Représente un avion (état: en vol ou au sol)
`src/Airport.php` - Gère les atterrissages, décollages, capacité
`src/Weather.php` - Génère la météo (ensoleillé ou orageux)

## ⚠️ Règles importantes
- Un avion ne peut pas atterrir deux fois sans décoller entre temps
- Un avion ne peut pas décoller s'il n'est pas dans cet aéroport
- La météo est aléatoire - utiliser des stubs dans les tests
- L'aéroport a une capacité par défaut de 20 (modifiable)

---
