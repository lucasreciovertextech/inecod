<?php

return [
    'specialties' => [
        'model' => \App\Models\Specialty::class,
        'label' => 'Especialidad',
        'route' => 'specialties',
        'has_active' => false,
        'usage_relations' => ['doctorData'],
    ],
    'practices' => [
        'model' => \App\Models\Practice::class,
        'label' => 'Práctica',
        'route' => 'practices',
        'has_active' => true,
        'usage_relations' => ['appointments', 'studies'],
    ],
    'medical-insurances' => [
        'model' => \App\Models\MedicalInsurance::class,
        'label' => 'Obra social',
        'route' => 'medical-insurances',
        'has_active' => true,
        'usage_relations' => ['patients', 'appointments'],
    ],
    'categories' => [
        'model' => \App\Models\Category::class,
        'label' => 'Categoría',
        'route' => 'categories',
        'has_active' => true,
        'usage_relations' => ['doctorData'],
    ],
    'document-types' => [
        'model' => \App\Models\DocumentType::class,
        'label' => 'Tipo de documento',
        'route' => 'document-types',
        'has_active' => false,
        'usage_relations' => ['patients'],
    ],
    'marital-statuses' => [
        'model' => \App\Models\MaritalStatus::class,
        'label' => 'Estado civil',
        'route' => 'marital-statuses',
        'has_active' => true,
        'usage_relations' => ['patients'],
    ],
];
