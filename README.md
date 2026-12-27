# PHMS — Printing House Management System

Multi-tenant platform for printing presses, implemented from the SRS
(`Printing_House_Management_System_Full_Documentation.docx`, v2.0, 2026-12-25).

Stack: Laravel 12, Filament 5 (admin panel), Laravel Sanctum (REST API `/api/v1`),
MySQL. The web/admin platform ships first, with the API contracts in place for the
later Flutter app, as required by the SRS roadmap (section 26).

## Quick start (this machine)

MySQL is expected to be reachable on 127.0.0.1:3306 with database `phms`
(XAMPP root, empty password). Configuration lives in `.env`:

```
DB_CONNECTION=mysql
DB_DATABASE=phms
DB_USERNAME=root
DB_PASSWORD=
```

```powershell
composer install
php artisan migrate:fresh --seed
php artisan serve            # http://127.0.0.1:8000
```

Admin panel: http://127.0.0.1:8000/admin

Seeded accounts (password for every account: `password`):

| Email | Role |
|---|---|
| admin@phms.test | Platform Super Admin (manages presses) |
| owner@addis.test | Printing Press Owner (Addis Printing PLC) |
| designer@addis.test | Graphic Designer |
| production@addis.test | Production Manager |
| store@addis.test | Storekeeper |

## What is implemented

### Multi-tenancy (SRS 4, 20)
- `printing_presses` tenants with platform approval/suspend/reactivate actions
  and audit reasons; `press_memberships` links users to presses with a role and branch.
- Tenant resolution from an authenticated membership/session or Sanctum token
  (`TenantContext`) — client-supplied press ids are never trusted.
- Every tenant-owned table carries `printing_press_id`; the `BelongsToPress` model
  trait applies a global query scope and stamps new records.
- Cross-tenant isolation is exercised in the seeder (second press sees 0 customers).

### Roles and permissions (SRS 4)
- Role matrix in `App\Support\PermissionCatalog` (owner, manager, sales, designer,
  design approver, production manager, operator, storekeeper, cashier, accountant,
  QC, delivery) exposed as `Gate` abilities (`module.action`).
- Enforced on Filament resources (navigation + create/edit/delete) and API controllers.

### Catalogue and dynamic services (SRS 6, 7.7)
- Service categories, services with configurable specification fields (label, type,
  unit, options, required, order), optional add-ons, tiered packages, workflow templates
  with ordered stages.
- Staff can configure services without code deployment.

### Pricing engine (SRS 9)
- Whitelisted strategies only: fixed, per-item, area, area×quantity, length, weight,
  package/tier, variant, page/side, setup+production, manual. No user-entered formulas.
- Immutable pricing snapshots stored on quotation/order items (method, inputs, rates,
  add-ons, discount, tax, total). Catalogue changes never alter confirmed transactions.
- Units carry dimensions (length/area/quantity/weight/volume); conversions validate
  dimensional compatibility.

### Sales flow (SRS 7.4, 12)
- Customers, quotations with engine-computed lines, conversion to orders, job tickets,
  invoices, receipts with allocations and partial payments.

### Design studio (SRS 13)
- Design tasks with assignments, artwork versions (original retained on the private
  disk), comments, approvals recorded against the exact version; a new version
  supersedes prior approval; production start is blocked without required approval.

### Production, wastage, quality (SRS 8, 14, 15)
- Production jobs created from order items using the service workflow template;
  stage transitions with history; output recording; holds/pauses via status changes.
- Wastage records capture quantity, unit, material, job/stage, reason, category
  (normal/abnormal), cost from inventory valuation, approvals; wastage posts a
  traceable stock movement and is reported separately (waste ÷ material input %,
  plus issued/consumed/wasted/returned/unreconciled reconciliation).
- Quality inspections and rework tables are in place for the QC flows.

### Inventory and purchasing (SRS 10, 11)
- Item catalogue, warehouses, balances, movement ledger (receipt, issue, consumption,
  return, transfer, adjustment, wastage, supplier return) with row-level locking,
  weighted-average costing, non-negative stock, reversal-based corrections.
- Suppliers, purchase orders with items, goods receipts that post stock and update PO status.

### Finance (SRS 16)
- Invoices from orders (snapshots), receipts with invoice/order balance updates,
  financial transaction ledger, expense categories/expenses, cash accounts.

### API (`/api/v1`, SRS 22)
Auth (login/logout/me), dashboard, services, customers CRUD, quotations
(create/convert), orders, design tasks + artwork upload + approvals, production
stage completion, consumption and wastage entry, inventory items/receipts/issues/
transfers, wastage reports. All authenticated, tenant-scoped and permission-checked.

## Deliberate scope notes
- Printing presses seeded: one active demo tenant plus an empty second tenant for
  isolation testing.
- Formulas and tax rates are configuration/data, not code constants.
- Flutter mobile app, customer portal, offline mode and statutory accounting remain
  later phases per the SRS roadmap; the API surface here is the contract for them.
