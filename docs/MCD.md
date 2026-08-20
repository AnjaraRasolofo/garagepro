# Modèle conceptuel de données — Garage professionnel

## Modules couverts

| Domaine | Entités principales |
|---|---|
| Clients | `Customer`, `Vehicle` |
| Planification | `Appointment` |
| Atelier | `Repair`, `Diagnostic`, `RepairLine`, `RepairLineEmployee`, `RepairLinePart` |
| Devis | `Quote`, `QuoteItem`, `ServiceCatalog` |
| Stock | `Part`, `Category`, `Warehouse`, `Inventory`, `StockMovement` |
| Achats | `Supplier`, `PurchaseOrder`, `PurchaseOrderItem` |
| Facturation | `Invoice`, `InvoiceItem`, `Payment`, `PaymentMethod` |
| Qualité | `QualityControl`, `Delivery` |
| SAV | `Warranty`, `Complaint` |
| Sécurité | `User`, `Employee`, `Department`, `AuditLog` |
| Documents | `Document` |

## Relations majeures

```mermaid
erDiagram
    CUSTOMER ||--o{ VEHICLE : owns
    CUSTOMER ||--o{ APPOINTMENT : requests
    VEHICLE ||--o{ APPOINTMENT : concerns
    APPOINTMENT o|--o| REPAIR : becomes
    VEHICLE ||--o{ REPAIR : receives
    REPAIR ||--o{ DIAGNOSTIC : contains
    REPAIR ||--o{ QUOTE : receives
    QUOTE ||--|{ QUOTE_ITEM : contains
    REPAIR ||--|{ REPAIR_LINE : contains
    REPAIR_LINE ||--o{ REPAIR_LINE_EMPLOYEE : assigned
    REPAIR_LINE ||--o{ REPAIR_LINE_PART : consumes
    PART ||--o{ INVENTORY : stocked
    WAREHOUSE ||--o{ INVENTORY : contains
    SUPPLIER ||--o{ PURCHASE_ORDER : receives
    PURCHASE_ORDER ||--|{ PURCHASE_ORDER_ITEM : contains
    REPAIR ||--o| INVOICE : generates
    INVOICE ||--o{ PAYMENT : receives
    REPAIR ||--o| QUALITY_CONTROL : checked
    REPAIR ||--o| DELIVERY : delivered
    REPAIR_LINE ||--o| WARRANTY : covered
    CUSTOMER ||--o{ COMPLAINT : submits
```

## Règles métier implémentées

1. Le véhicule d’un rendez-vous doit appartenir au client indiqué.
2. Un devis contient au moins une ligne et recalcule ses montants côté serveur.
3. Un devis accepté ne peut plus être remis dans un autre statut.
4. Une facture ne peut être créée qu’une seule fois par ordre de réparation.
5. Les paiements validés ne peuvent pas dépasser le solde de la facture.
6. Une réception fournisseur ne peut pas dépasser la quantité commandée.
7. Le stock disponible et le stock réservé ne peuvent pas devenir négatifs.
8. Une livraison nécessite un contrôle qualité conforme.
9. Une garantie doit avoir une date de fin postérieure à sa date de début.
10. La résolution est obligatoire lorsqu’une réclamation est clôturée comme résolue.
11. Les comptes inactifs sont refusés par le système d’authentification.
12. Les fichiers sont limités à 10 Mo et aux formats PDF/JPEG/PNG/WebP.

Les montants sont stockés en `DECIMAL` et transmis sous forme de chaînes JSON pour éviter les erreurs d’arrondi.
