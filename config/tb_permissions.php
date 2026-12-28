
<?php

return [

    'administration' => [
        'users.view',
        'users.create',
        'users.update',
        'users.suspend',
        'roles.view',
        'roles.manage',
        'memberships.manage',
        'settings.manage',
    ],

    'organizations' => [
        'organizations.view',
        'organizations.create',
        'organizations.update',
        'organizations.manage',
        'stock_locations.view',
        'stock_locations.manage',
    ],

    'patients' => [
        'patients.view',
        'patients.create',
        'patients.update',
        'patients.transfer',
        'patients.export',
    ],

    'clinical' => [
        'treatments.view',
        'treatments.create',
        'treatments.update',
        'treatments.complete',
        'prescriptions.view',
        'prescriptions.create',
        'prescriptions.approve',
    ],

    'adherence' => [
        'adherence.view',
        'adherence.manage',
        'vst.view',
        'vst.review',
        'devices.view',
        'devices.configure',
        'devices.assign',
        'devices.return',
    ],

    'inventory' => [
        'inventory.view',
        'inventory.catalog.manage',
        'inventory.receive',
        'inventory.transfer',
        'inventory.accept',
        'inventory.adjust',
        'inventory.write_off',
    ],

    'pharmacy' => [
        'medicines.view',
        'medicines.manage',
        'dispensing.view',
        'dispensing.create',
        'dispensing.reverse',
        'dispensing.receipts.view',
    ],

    'assets' => [
        'assets.view',
        'assets.create',
        'assets.update',
        'assets.transfer',
        'assets.accept',
        'assets.maintenance',
        'assets.write_off',
    ],

    'audits' => [
        'audits.view',
        'audits.create',
        'audits.perform',
        'audits.approve',
    ],

    'assistance' => [
        'assistance.view',
        'assistance.eligibility.manage',
        'assistance.batches.create',
        'assistance.batches.approve',
        'vouchers.view',
        'vouchers.issue',
        'vouchers.redeem',
        'vouchers.reconcile',
        'goods.view',
        'goods.distribute',
        'goods.reconcile',
    ],

    'confirmations' => [
        'confirmations.view',
        'confirmations.verify',
        'confirmations.alternative.record',
        'confirmations.alternative.approve',
        'confirmation_methods.manage',
    ],

    'reporting' => [
        'reports.view',
        'reports.export',
        'dashboard.view',
    ],

    'security' => [
        'audit_logs.view',
        'security.manage',
    ],

];
