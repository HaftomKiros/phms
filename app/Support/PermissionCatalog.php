<?php

namespace App\Support;

/**
 * Role -> permission matrix implementing the SRS roles (section 4).
 * Permissions are module.action strings, checked through the Gate.
 */
class PermissionCatalog
{
    public const ROLES = [
        'owner', 'manager', 'sales', 'designer', 'design_approver',
        'production_manager', 'operator', 'storekeeper', 'cashier',
        'accountant', 'qc', 'delivery',
    ];

    public const ROLE_LABELS = [
        'owner' => 'Printing Press Owner',
        'manager' => 'Press Administrator / Manager',
        'sales' => 'Sales Officer / Receptionist',
        'designer' => 'Graphic Designer',
        'design_approver' => 'Design Approver / Customer Liaison',
        'production_manager' => 'Production Manager',
        'operator' => 'Production Operator',
        'storekeeper' => 'Storekeeper',
        'cashier' => 'Cashier',
        'accountant' => 'Accountant',
        'qc' => 'Quality Controller',
        'delivery' => 'Delivery Officer',
    ];

    /** Everything a role may do; owner/manager get a wildcard. */
    public static function matrix(): array
    {
        $all = self::allPermissions();

        return [
            'owner' => $all,
            'manager' => $all,
            'sales' => [
                'customers.view', 'customers.create', 'customers.edit',
                'quotations.view', 'quotations.create', 'quotations.edit',
                'orders.view', 'orders.create',
                'services.view', 'design.view',
            ],
            'designer' => [
                'design.view', 'design.update', 'design.upload', 'services.view', 'orders.view',
            ],
            'design_approver' => [
                'design.view', 'design.approve', 'orders.view', 'services.view',
            ],
            'production_manager' => [
                'production.view', 'production.schedule', 'production.update',
                'production.complete', 'wastage.view', 'wastage.record', 'wastage.approve',
                'quality.view', 'inventory.view', 'services.view', 'orders.view',
            ],
            'operator' => [
                'production.view', 'production.update', 'production.output',
                'wastage.record', 'inventory.view', 'orders.view',
            ],
            'storekeeper' => [
                'inventory.view', 'inventory.adjust', 'inventory.transfer',
                'purchasing.view', 'purchasing.receive', 'orders.view',
            ],
            'cashier' => [
                'finance.view', 'payments.record', 'orders.view', 'invoices.view',
            ],
            'accountant' => [
                'finance.view', 'expenses.record', 'invoices.view', 'payments.view',
                'reports.view', 'orders.view', 'purchasing.view',
            ],
            'qc' => [
                'quality.view', 'quality.inspect', 'quality.rework', 'production.view',
            ],
            'delivery' => [
                'delivery.view', 'delivery.record', 'orders.view',
            ],
        ];
    }

    public static function allPermissions(): array
    {
        return [
            // tenancy & staff
            'presses.view', 'presses.manage', 'staff.view', 'staff.manage',
            // catalogue
            'services.view', 'services.manage', 'pricing.manage',
            // sales
            'customers.view', 'customers.create', 'customers.edit',
            'quotations.view', 'quotations.create', 'quotations.edit', 'quotations.approve',
            'orders.view', 'orders.create', 'orders.edit',
            // design
            'design.view', 'design.update', 'design.upload', 'design.approve',
            // production
            'production.view', 'production.schedule', 'production.update',
            'production.complete', 'production.output',
            'wastage.view', 'wastage.record', 'wastage.approve',
            'quality.view', 'quality.inspect', 'quality.rework',
            'delivery.view', 'delivery.record',
            // inventory & purchasing
            'inventory.view', 'inventory.adjust', 'inventory.transfer',
            'purchasing.view', 'purchasing.manage', 'purchasing.receive',
            // finance & reports
            'finance.view', 'payments.record', 'expenses.record',
            'invoices.view', 'invoices.manage', 'reports.view',
        ];
    }
}
