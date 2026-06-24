<?php

return [
    [
        'label' => 'Turnos',
        'icon' => 'fa-solid fa-calendar-days',
        'route' => 'appointments.index',
        'active' => 'appointments.*',
    ],
    [
        'label' => 'Pacientes',
        'icon' => 'fa-solid fa-user-injured',
        'route' => 'patients.index',
        'active' => 'patients.*',
    ],
    [
        'label' => 'Médicos',
        'icon' => 'fa-solid fa-user-doctor',
        'route' => 'doctors.index',
        'active' => 'doctors.*',
    ],
    [
        'label' => 'Historias clínicas',
        'icon' => 'fa-solid fa-file-medical',
        'route' => 'medical-records.index',
        'active' => 'medical-records.*',
    ],
    [
        'label' => 'Estudios',
        'icon' => 'fa-solid fa-microscope',
        'route' => 'studies.index',
        'active' => 'studies.*',
    ],
    [
        'label' => 'Cirugías',
        'icon' => 'fa-solid fa-kit-medical',
        'route' => 'surgeries.index',
        'active' => 'surgeries.*',
    ],
    [
        'label' => 'Catálogos',
        'icon' => 'fa-solid fa-folder-tree',
        'active' => 'catalogs.*',
        'children' => [
            ['label' => 'Especialidades', 'route' => 'catalogs.specialties.index', 'active' => 'catalogs.specialties.*'],
            ['label' => 'Prácticas', 'route' => 'catalogs.practices.index', 'active' => 'catalogs.practices.*'],
            ['label' => 'Obras sociales', 'route' => 'catalogs.medical-insurances.index', 'active' => 'catalogs.medical-insurances.*'],
            ['label' => 'Categorías', 'route' => 'catalogs.categories.index', 'active' => 'catalogs.categories.*'],
            ['label' => 'Tipos de documento', 'route' => 'catalogs.document-types.index', 'active' => 'catalogs.document-types.*'],
            ['label' => 'Estados civiles', 'route' => 'catalogs.marital-statuses.index', 'active' => 'catalogs.marital-statuses.*'],
        ],
    ],
];
