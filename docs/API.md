# API professionnelle du garage

Toutes les routes `/api/**`, sauf `/api/login`, nécessitent un JWT.

## Recherche, historiques et statistiques

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/api/intelligence/search?q=...` | Recherche globale relationnelle |
| GET | `/api/intelligence/customers/{id}/history` | Historique complet client |
| GET | `/api/intelligence/vehicles/{id}/history` | Historique complet véhicule |
| GET | `/api/intelligence/employees/{id}/history` | Activité et productivité employé |
| GET | `/api/intelligence/repairs/{id}/timeline` | Chronologie complète d’un ordre |
| GET | `/api/intelligence/stock/history` | Mouvements filtrables du stock |
| GET | `/api/intelligence/dashboard` | Indicateurs consolidés |

Filtres reconnus selon la route : `q`, `dateFrom`, `dateTo`, `partId`, `warehouseId`, `type`, `status`, `search`, `page` et `limit`.

## Interface Twig

L’interface commence sur `/login`, puis `/app/dashboard`. Elle comporte des pages professionnelles pour clients, véhicules, réparations, employés, stock, facturation, rendez-vous, devis, fournisseurs, réclamations et règles de gestion.

## Atelier

| Méthode | Route | Fonction |
|---|---|---|
| GET | `/api/workshop/appointments` | Rendez-vous planifiés |
| POST | `/api/workshop/appointments` | Créer un rendez-vous |
| PATCH | `/api/workshop/appointments/{id}/status` | Changer son statut |
| POST | `/api/workshop/repairs/{id}/diagnostics` | Ajouter un diagnostic |
| POST | `/api/workshop/repairs/{id}/quality-control` | Contrôler les travaux |
| POST | `/api/workshop/repairs/{id}/delivery` | Livrer le véhicule |

## Devis et paiements

| Méthode | Route | Fonction |
|---|---|---|
| GET/POST | `/api/sales/services` | Catalogue de prestations |
| POST | `/api/sales/quotes` | Créer un devis et ses lignes |
| PATCH | `/api/sales/quotes/{id}/status` | Accepter/refuser un devis |
| GET/POST | `/api/sales/payment-methods` | Modes de paiement |
| POST | `/api/sales/invoices/{id}/payments` | Encaisser un paiement |

Exemple de devis :

```json
{
  "repairId": 1,
  "validUntil": "2026-09-15",
  "taxRate": 0.20,
  "discount": 10000,
  "items": [
    {"type": "SERVICE", "description": "Diagnostic moteur", "quantity": 1, "unitPrice": 80000},
    {"type": "PART", "partId": 2, "description": "Filtre à huile", "quantity": 1, "unitPrice": 35000}
  ]
}
```

## Approvisionnement

| Méthode | Route | Fonction |
|---|---|---|
| GET/POST | `/api/procurement/suppliers` | Fournisseurs |
| GET/POST | `/api/procurement/warehouses` | Magasins |
| POST | `/api/procurement/purchase-orders` | Commande d’achat |
| POST | `/api/procurement/purchase-orders/{id}/receive` | Réception et entrée en stock |

## Service après-vente

| Méthode | Route | Fonction |
|---|---|---|
| POST | `/api/after-sales/warranties` | Créer une garantie |
| GET/POST | `/api/after-sales/complaints` | Réclamations |
| PATCH | `/api/after-sales/complaints/{id}/status` | Traiter une réclamation |
| POST | `/api/documents` | Importer une photo ou un PDF |

## Rôles reconnus

`ROLE_ADMIN`, `ROLE_MANAGER`, `ROLE_RECEPTIONIST`, `ROLE_WORKSHOP_MANAGER`, `ROLE_MECHANIC`, `ROLE_STOREKEEPER`, `ROLE_CASHIER`, `ROLE_ACCOUNTANT`.

## Codes HTTP

| Code | Signification |
|---:|---|
| 200 | Lecture ou modification réussie |
| 201 | Ressource créée |
| 401 | JWT absent ou invalide |
| 403 | Rôle insuffisant |
| 404 | Ressource introuvable |
| 409 | Doublon ou conflit métier |
| 422 | Données ou règle métier invalides |
| 500 | Erreur interne masquée en production |
