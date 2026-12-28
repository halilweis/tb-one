
<?php

return [

    'Super Administrator' => [
        'administration.*',
        'organizations.*',
        'security.*',
        'dashboard.view',
    ],

    'Programme Manager' => [
        'organizations.view',
        'inventory.view',
        'assets.view',
        'audits.view',
        'audits.approve',
        'assistance.view',
        'assistance.eligibility.manage',
        'assistance.batches.approve',
        'confirmation_methods.manage',
        'reports.view',
        'reports.export',
        'dashboard.view',
    ],

    'Regional Coordinator' => [
        'organizations.view',
        'patients.view',
        'treatments.view',
        'adherence.view',
        'inventory.view',
        'assets.view',
        'assistance.view',
        'reports.view',
        'dashboard.view',
    ],

    'Facility Administrator' => [
        'organizations.view',
        'users.view',
        'patients.view',
        'inventory.view',
        'assets.view',
        'assistance.view',
        'reports.view',
        'dashboard.view',
    ],

    'Doctor' => [
        'patients.view',
        'patients.create',
        'patients.update',
        'patients.transfer',
        'clinical.*',
        'adherence.view',
        'adherence.manage',
        'vst.view',
        'vst.review',
        'devices.view',
        'devices.assign',
        'devices.return',
        'dashboard.view',
    ],

    'Nurse' => [
        'patients.view',
        'treatments.view',
        'prescriptions.view',
        'adherence.view',
        'adherence.manage',
        'vst.view',
        'vst.review',
        'devices.view',
        'devices.assign',
        'devices.return',
        'dashboard.view',
    ],

    'Pharmacist' => [
        'patients.view',
        'prescriptions.view',
        'medicines.view',
        'inventory.view',
        'dispensing.view',
        'dispensing.create',
        'dispensing.receipts.view',
        'confirmations.view',
        'dashboard.view',
    ],

    'Warehouse Manager' => [
        'organizations.view',
        'stock_locations.view',
        'inventory.view',
        'inventory.receive',
        'inventory.transfer',
        'inventory.accept',
        'assets.view',
        'assets.transfer',
        'assets.accept',
        'dashboard.view',
    ],

    'Asset Manager' => [
        'organizations.view',
        'stock_locations.view',
        'assets.view',
        'assets.create',
        'assets.update',
        'assets.transfer',
        'assets.accept',
        'assets.maintenance',
        'devices.view',
        'devices.configure',
        'audits.view',
        'dashboard.view',
    ],

    'Auditor' => [
        'organizations.view',
        'assets.view',
        'inventory.view',
        'audits.view',
        'audits.create',
        'audits.perform',
        'audit_logs.view',
        'dashboard.view',
    ],

    'Social Assistance Officer' => [
        'patients.view',
        'assistance.view',
        'assistance.batches.create',
        'vouchers.view',
        'vouchers.issue',
        'vouchers.redeem',
        'vouchers.reconcile',
        'goods.view',
        'goods.distribute',
        'goods.reconcile',
        'confirmations.view',
        'confirmations.alternative.record',
        'dashboard.view',
    ],

    'Reporting Officer' => [
        'reports.view',
        'reports.export',
        'dashboard.view',
    ],

];
